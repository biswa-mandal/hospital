<?php

// Only patient accounts use email verification.
function startPatientLogin($user, $next)
{
    if ($user['role'] !== 'user') {
        restartLogin('expired');
    }
    session_regenerate_id(true);
    $previous = $_SESSION['pending_login'] ?? [];
    $_SESSION = ['login_csrf_token' => bin2hex(random_bytes(32))];

    if (isset($previous['code_hash']) && $previous['user_id'] === (int) $user['id']
        && $previous['version'] === (int) $user['session_version']
        && $previous['email'] === $user['email']
        && $previous['deadline'] > time()
        && ($previous['sent_at'] ?? 0) + 60 > time()) {
        $_SESSION['pending_login'] = $previous;
        showCodeForm('wait');
    }

    $_SESSION['pending_login'] = [
        'user_id' => (int) $user['id'],
        'email' => $user['email'],
        'version' => (int) $user['session_version'],
        'role' => $user['role'],
        'next' => hospital_safe_next($next),
        'deadline' => time() + 900,
        'attempts' => 0
    ];

    sendLoginCode();
}

function showCodeForm($message = '')
{
    $_SESSION['otp_message'] = $message;
    header('Location: /hospital/index.php?otp=1', true, 303);
    exit;
}

function restartLogin($reason)
{
    $next = hospital_safe_next($_SESSION['pending_login']['next'] ?? '');
    $role = $_SESSION['pending_login']['role'] ?? 'user';
    unset($_SESSION['pending_login'], $_SESSION['otp_message']);
    header('Location: /hospital/index.php?login=1&login_error=' . $reason . '&role=' . rawurlencode($role) . '&next=' . rawurlencode($next), true, 303);
    exit;
}

function checkLoginRequest()
{
    if (hospital_is_logged_in()) {
        header('Location: ' . hospital_login_destination());
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['csrf_token'] ?? null)
        || !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        exit('Form expired. Please return to LifeSpring and sign in again.');
    }

    if (empty($_SESSION['pending_login']) || $_SESSION['pending_login']['deadline'] <= time()) {
        restartLogin('expired');
    }
}

// Recheck the account before resending a code or completing sign-in.
function pendingAccount()
{
    global $conn;
    $pending = $_SESSION['pending_login'];
    $user = mysqli_execute_query($conn,
        "SELECT id, user_name, email, role, session_version FROM register WHERE id = ? AND role = 'user' AND is_active = 1",
        [$pending['user_id']]
    )->fetch_assoc();

    if (!$user || $user['email'] !== $pending['email'] || $user['role'] !== $pending['role']
        || (int) $user['session_version'] !== $pending['version']) {
        restartLogin('expired');
    }
    return $user;
}

function sendLoginCode()
{
    // Always use the stored account email, even if the form submits another address.
    $account = pendingAccount();
    $pending = &$_SESSION['pending_login'];
    if (isset($pending['code_hash']) && $pending['sent_at'] + 60 > time()) {
        showCodeForm('wait');
    }

    $config = is_file('../config.local.php') ? require '../config.local.php' : [];
    $sender = trim(getenv('GMAIL_ADDRESS') ?: ($config['gmail_address'] ?? ''));
    $password = str_replace(' ', '', getenv('GMAIL_APP_PASSWORD') ?: ($config['gmail_app_password'] ?? ''));
    if (!filter_var($sender, FILTER_VALIDATE_EMAIL) || $password === '') {
        error_log('LifeSpring login email requires a Gmail sender address and app password.');
        showCodeForm('unavailable');
    }

    require_once '../includes/email.php';
    $code = (string) random_int(100000, 999999);
    try {
        $mail = gmailSender($sender, $password);
        $mail->addAddress($account['email']);
        $mail->Subject = 'Your LifeSpring sign-in code';
        $mail->Body = "Your LifeSpring sign-in code is $code.\n\nIt expires in five minutes. "
                    . "Do not share this code. If you did not request it, please ignore this email.";
        $mail->send();
    } catch (PHPMailer\PHPMailer\Exception $e) {
        error_log('LifeSpring could not send the login email. Check SMTP settings.');
        showCodeForm('send');
    }

    // Only replace a previous code after successful delivery to the mail server.
    $pending['code_hash'] = password_hash($code, PASSWORD_DEFAULT);
    $pending['sent_at'] = time();
    $pending['expires_at'] = min(time() + 300, $pending['deadline']);
    showCodeForm('sent');
}

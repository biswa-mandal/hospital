<?php
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /hospital/index.php?register=1');
    exit;
}

$next = hospital_safe_next(isset($_POST['next']) ? $_POST['next'] : '');

$csrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token']
    : '';
if (!isset($_SESSION['login_csrf_token'])
    || !hash_equals($_SESSION['login_csrf_token'], $csrfToken)) {
    header('Location: /hospital/index.php?register=1&register_error=1');
    exit;
}

$name = isset($_POST['user_name']) && is_string($_POST['user_name'])
    ? trim($_POST['user_name'])
    : '';
$email = isset($_POST['email']) && is_string($_POST['email'])
    ? trim($_POST['email'])
    : '';
$password = isset($_POST['password']) && is_string($_POST['password'])
    ? $_POST['password']
    : '';

$role = $_POST['role'] ?? 'user';
$selected = $role === 'doctor' ? 'doctor' : 'user';
if (!in_array($role, ['user', 'doctor'], true) || $name === '' || mb_strlen($name) > 100 || strlen($email) > 100
    || str_ends_with(strtolower($email), '.invalid')
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8 || str_contains($password, "\0")) {
    header('Location: /hospital/index.php?register=1&register_error=1&role=' . $selected . '&next=' . rawurlencode($next));
    exit;
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once '../includes/db.php';

    // MySQL allows matching names but requires a different email for each account.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO register (user_name, email, password, role)
            VALUES (?, ?, ?, ?)";

    $insert = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($insert, 'ssss', $name, $email, $passwordHash, $role);
    mysqli_stmt_execute($insert);
    mysqli_stmt_close($insert);

} catch (mysqli_sql_exception $e) {
    // Reopen registration so the user can enter a different email.
    if ($e->getCode() === 1062) {
        header('Location: /hospital/index.php?register=1&register_error=email_exists&role=' . $role . '&next=' . rawurlencode($next));
        exit;
    }

    header('Location: /hospital/index.php?register=1&register_error=database&role=' . $selected . '&next=' . rawurlencode($next));
    exit;
}

registrationComplete($role, $next);

<?php

require_once 'redirect.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Discard any staff verification requests left from the old login flow.
if (isset($_SESSION['pending_login']) && ($_SESSION['pending_login']['role'] ?? '') !== 'user') {
    unset($_SESSION['pending_login'], $_SESSION['otp_message']);
}

// Check the account again on every request, including after an admin disables it.
if (isset($_SESSION['user_id'])) {
    require_once 'db.php';
    $account = mysqli_execute_query($conn,
        "SELECT user_name, email, role, is_active, session_version FROM register WHERE id = ?",
        [$_SESSION['user_id']]
    )->fetch_assoc();

    if (!$account || !$account['is_active']
        || (int) $account['session_version'] !== ($_SESSION['session_version'] ?? 0)) {
        $_SESSION = [];
        session_regenerate_id(true);
    } else {
        $_SESSION['user_role'] = $account['role'];
        $_SESSION['user_name'] = $account['user_name'];
        $_SESSION['user_email'] = $account['email'];
    }
}

if (!isset($_SESSION['login_csrf_token'])) {
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
}

function hospital_is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function hospital_is_admin()
{
    return hospital_is_logged_in() && $_SESSION['user_role'] === 'admin';
}

function hospital_is_doctor()
{
    return hospital_is_logged_in() && $_SESSION['user_role'] === 'doctor';
}

function hospital_login_destination($next = '')
{
    if (hospital_is_admin()) {
        return '/hospital/pages/admin.php';
    }
    if (hospital_is_doctor()) {
        return '/hospital/pages/doctor_dashboard.php';
    }
    return hospital_safe_next($next);
}

// Staff reach this after password verification. Patients also verify their email code.
function hospital_sign_in($user, $next = '')
{
    session_regenerate_id(true);
    $_SESSION = [
        'user_id' => (int) $user['id'],
        'session_version' => (int) $user['session_version'],
        'user_name' => $user['user_name'],
        'user_email' => $user['email'],
        'user_role' => $user['role'],
        'login_csrf_token' => bin2hex(random_bytes(32))
    ];
    header('Location: ' . hospital_login_destination($next), true, 303);
    exit;
}

function hospital_require_login()
{
    if (!hospital_is_logged_in()) {
        $next = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/hospital/index.php';
        $next = hospital_safe_next($next);
        header('Location: /hospital/index.php?auth_required=1&next=' . rawurlencode($next));
        exit;
    }
}


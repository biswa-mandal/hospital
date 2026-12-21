<?php

require_once '../includes/auth.php';
require_once '../includes/login_code.php';

checkLoginRequest();
$pending = $_SESSION['pending_login'];

if (empty($pending['code_hash']) || time() >= $pending['expires_at']) {
    showCodeForm('expired');
}

$code = is_string($_POST['otp'] ?? null) ? trim($_POST['otp']) : '';
if (!preg_match('/^[0-9]{6}$/D', $code) || !password_verify($code, $pending['code_hash'])) {
    $_SESSION['pending_login']['attempts']++;
    if ($_SESSION['pending_login']['attempts'] >= 5) {
        restartLogin('attempts');
    }
    showCodeForm('invalid');
}

// Check that the patient account is still active before signing in.
require_once '../includes/db.php';
$user = pendingAccount();
hospital_sign_in($user, $pending['next']);

<?php
require_once '../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /hospital/index.php?login=1');
    exit;
}

$next = hospital_safe_next(isset($_POST['next']) ? $_POST['next'] : '');

$csrfToken = isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
    ? $_POST['csrf_token']
    : '';
if (!isset($_SESSION['login_csrf_token'])
    || !hash_equals($_SESSION['login_csrf_token'], $csrfToken)) {
    header('Location: /hospital/index.php?login=1&login_error=expired&next=' . rawurlencode($next));
    exit;
}

if (hospital_is_logged_in()) {
    header('Location: ' . hospital_login_destination());
    exit;
}

$role = $_POST['role'] ?? 'user';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
require_once '../includes/db.php';

// Doctors who registered before completing their profile can still sign in.
$sql = "SELECT r.id, r.user_name, r.email, r.role, r.session_version,
               CASE WHEN d.id IS NULL THEN r.password ELSE d.password END AS password
        FROM register r LEFT JOIN doctors d ON d.account_id = r.id AND r.role = 'doctor'
        WHERE r.email = ? AND r.is_active = 1 AND (d.id IS NULL OR d.email = r.email) LIMIT 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// The selected role must match the saved account. It cannot grant permissions.
if (!in_array($role, ['user', 'doctor', 'admin'], true) || !$user || $user['role'] !== $role || empty($user['password'])
    || $password === '' || str_contains($password, "\0") || !password_verify($password, $user['password'])) {
    $selected = in_array($role, ['user', 'doctor', 'admin'], true) ? $role : 'user';
    header('Location: /hospital/index.php?login=1&login_error=1&role=' . $selected . '&next=' . rawurlencode($next));
    exit;
}

// Short demo passwords are only usable on the computer running Laragon.
if ($user['role'] === 'doctor' && strlen($password) < 8
    && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1', '::ffff:127.0.0.1'], true)) {
    header('Location: /hospital/index.php?login=1&role=doctor&login_error=local');
    exit;
}

if ($user['role'] === 'doctor' || $user['role'] === 'admin') {
    hospital_sign_in($user);
}

require_once '../includes/login_code.php';
startPatientLogin($user, $next);

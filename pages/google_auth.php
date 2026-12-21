<?php

session_start();
require_once '../includes/redirect.php';

function googleOauthFailure($message, $details, $statusCode = 400)
{
    error_log('Google OAuth error: ' . $details);
    http_response_code($statusCode);
    echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    exit;
}

$config = require 'google_auth_config.php';
if (
    $config['client_id'] === '' ||
    $config['client_secret'] === '' ||
    $config['redirect_uri'] === ''
) {
    googleOauthFailure(
        'Google sign-in is not configured. Set the required Google OAuth environment variables and try again.',
        'Google OAuth environment variables are missing.',
        503
    );
}

if (!function_exists('curl_init')) {
    googleOauthFailure(
        'Google sign-in is unavailable because PHP cURL is not enabled.',
        'PHP cURL extension is unavailable.',
        500
    );
}

if (!isset($_GET['code'])) {
    if (isset($_GET['error'])) {
        googleOauthFailure('Google sign-in was cancelled or could not be completed.', 'Google returned an OAuth error.');
    }

    $state = bin2hex(random_bytes(32));
    $_SESSION['google_oauth_state'] = $state;
    $_SESSION['google_next'] = hospital_safe_next($_GET['next'] ?? '');

    $authorizationUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => $config['client_id'],
        'redirect_uri' => $config['redirect_uri'],
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'state' => $state
    ]);

    header('Location: ' . $authorizationUrl, true, 302);
    exit;
}

$authorizationCode = $_GET['code'];
if (!is_string($authorizationCode) || $authorizationCode === '') {
    googleOauthFailure('Google sign-in could not be completed. Please try again.', 'Google authorization code was invalid.');
}

$expectedState = $_SESSION['google_oauth_state'] ?? '';
$next = $_SESSION['google_next'] ?? '/hospital/index.php';
unset($_SESSION['google_oauth_state'], $_SESSION['google_next']);

$returnedState = $_GET['state'] ?? '';
if ($expectedState === '' || !is_string($returnedState) || !hash_equals($expectedState, $returnedState)) {
    googleOauthFailure('Google sign-in could not be verified. Please try again.', 'OAuth state validation failed.');
}

$tokenRequest = curl_init('https://oauth2.googleapis.com/token');
curl_setopt_array($tokenRequest, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query([
        'code' => $authorizationCode,
        'client_id' => $config['client_id'],
        'client_secret' => $config['client_secret'],
        'redirect_uri' => $config['redirect_uri'],
        'grant_type' => 'authorization_code'
    ]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_TIMEOUT => 15
]);

$tokenResponse = curl_exec($tokenRequest);
$tokenHttpStatus = curl_getinfo($tokenRequest, CURLINFO_HTTP_CODE);
$tokenCurlError = curl_error($tokenRequest);
curl_close($tokenRequest);

if ($tokenResponse === false) {
    googleOauthFailure('Could not contact Google. Please try again.', $tokenCurlError, 502);
}

$tokenData = json_decode($tokenResponse, true);
if ($tokenHttpStatus < 200 || $tokenHttpStatus >= 300 || !is_array($tokenData) || empty($tokenData['access_token'])) {
    googleOauthFailure('Google sign-in failed. Please try again.', 'Google token exchange failed with HTTP ' . $tokenHttpStatus . '.', 502);
}

$profileRequest = curl_init('https://openidconnect.googleapis.com/v1/userinfo');
curl_setopt_array($profileRequest, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $tokenData['access_token']],
    CURLOPT_TIMEOUT => 15
]);

$profileResponse = curl_exec($profileRequest);
$profileHttpStatus = curl_getinfo($profileRequest, CURLINFO_HTTP_CODE);
$profileCurlError = curl_error($profileRequest);
curl_close($profileRequest);

if ($profileResponse === false) {
    googleOauthFailure('Could not retrieve your Google profile. Please try again.', $profileCurlError, 502);
}

$profile = json_decode($profileResponse, true);
if (
    $profileHttpStatus < 200 ||
    $profileHttpStatus >= 300 ||
    !is_array($profile) ||
    empty($profile['sub']) ||
    empty($profile['email']) ||
    ($profile['email_verified'] ?? false) !== true ||
    empty($profile['name'])
) {
    googleOauthFailure('Google did not provide a verified email and profile. Please try another account.', 'Google profile response was incomplete or unverified.', 403);
}

// Find the patient's account by verified email, never by their name.
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once '../includes/db.php';

    $email = $profile['email'];
    $sql = 'SELECT id, user_name, email, role, is_active, session_version FROM register WHERE email = ?';
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && !$user['is_active']) {
        googleOauthFailure('Please contact the hospital for help signing in.', 'Inactive account.', 403);
    }
    if ($user && $user['role'] !== 'user') {
        googleOauthFailure('Doctors and administrators must sign in with their email and password.', 'Staff password required.', 403);
    }

    // A first-time Google user needs no separate registration form.
    if (!$user) {
        $name = $profile['name'];
        $passwordHash = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);

        $sql = "INSERT INTO register (user_name, email, password, role) VALUES (?, ?, ?, 'user')";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $passwordHash);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);
        registrationComplete('user', $next, true);
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        googleOauthFailure('This email is already registered. Please retry Google sign-in.', 'Duplicate email during Google sign-in.', 409);
    }
    googleOauthFailure('Could not sign you in. Please try again later.', 'Database error ' . $e->getCode(), 500);
}

require_once '../includes/login_code.php';
startPatientLogin($user, $next);

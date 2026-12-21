<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !isset($_POST['csrf_token'])
    || !is_string($_POST['csrf_token'])
    || !isset($_SESSION['login_csrf_token'])
    || !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])) {
    header('Location: /hospital/index.php');
    exit;
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $cookie['path'],
        $cookie['domain'],
        $cookie['secure'],
        $cookie['httponly']
    );
}

session_destroy();

header('Location: /hospital/index.php?logged_out=1');
exit();
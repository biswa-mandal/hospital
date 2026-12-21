<?php
require_once '../includes/auth.php';

header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');

if (!hospital_is_logged_in()) {
    header('Location: /hospital/index.php?login=1&role=admin');
    exit;
}

if (!hospital_is_admin()) {
    http_response_code(403);
    exit('Access denied. Administrator access is required.');
}

define('ADMIN_PORTAL', true);
date_default_timezone_set('Asia/Kolkata');
require '../includes/portal_helpers.php';
require '../includes/doctor_fields.php';

$menu = [
    'dashboard' => 'Dashboard',
    'appointments' => 'Manage Appointments',
    'doctors' => 'Manage Doctors',
    'patients' => 'Manage Patients',
    'departments' => 'Manage Departments',
    'messages' => 'Contact Messages',
    'reports' => 'Reports & Analytics',
    'settings' => 'Hospital Settings',
    'profile' => 'Admin Profile'
];

$section = $_GET['section'] ?? 'dashboard';
if (!is_string($section) || !isset($menu[$section])) {
    http_response_code(404);
    exit('Page not found.');
}

$today = date('Y-m-d');
$statuses = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
$admin_id = (int) $_SESSION['user_id'];
$hospital = oneRow("SELECT * FROM hospital_settings WHERE id = 1");
$search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
$like = '%' . $search . '%';
$selected = (int) ($_GET['id'] ?? 0);
$notice = $_SESSION['admin_notice'] ?? '';
unset($_SESSION['admin_notice']);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['csrf_token'] ?? null)
        || !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        exit('Form expired. Reload the page and try again.');
    }

    try {
        require '../includes/admin/actions.php';
        $_SESSION['admin_notice'] = $notice;
        $return = ['section' => $section];
        if ($search !== '') {
            $return['search'] = $search;
        }
        if ($section === 'appointments' && in_array($_GET['status'] ?? '', $statuses, true)) {
            $return['status'] = $_GET['status'];
        }
        if ($section === 'appointments' && ($_GET['date'] ?? '') === $today) {
            $return['date'] = $today;
        }
        if ($section === 'messages' && isset($_GET['unread'])) {
            $return['unread'] = 1;
        }
        header('Location: admin.php?' . http_build_query($return), true, 303);
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (mysqli_sql_exception $e) {
        $error = $e->getCode() === 1062 ? 'That email or department name is already in use.' : 'Could not save changes. Please refresh and try again.';
    }
}

if ($section === 'reports') {
    require '../includes/admin/report_data.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($menu[$section]) ?> | <?= escape($hospital['name']) ?></title>
    <?php include '../includes/portal_styles.php'; ?>
</head>
<body>
<?php include '../includes/portal_menu.php'; ?>
<main>
    <header>
        <div>
            <small>ADMIN PORTAL</small>
            <h1><?= escape($menu[$section]) ?></h1>
        </div>
        <a class="account" href="?section=profile">
            <b><?= escape(mb_strtoupper(mb_substr($_SESSION['user_name'], 0, 1))) ?></b>
            <?= escape($_SESSION['user_name']) ?>
        </a>
    </header>

    <?php if ($error) { ?><p class="alert" role="alert"><?= escape($error) ?></p><?php } ?>
    <?php if ($notice) { ?><p class="success" role="status"><?= escape($notice) ?></p><?php } ?>

    <?php require '../includes/admin/' . $section . '.php'; ?>
</main>
</body>
</html>

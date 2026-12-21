<?php

require_once '../includes/auth.php';

header('Cache-Control: private, no-store');
header('Referrer-Policy: no-referrer');
header('X-Frame-Options: DENY');

if (!hospital_is_logged_in()) {
    header('Location: /hospital/index.php?login=1&role=doctor');
    exit;
}

if (!hospital_is_doctor()) {
    http_response_code(403);
    exit('Access denied. Please sign in with a doctor account.');
}

define('DOCTOR_PORTAL', true);
require '../includes/portal_helpers.php';
require '../includes/doctor_fields.php';
date_default_timezone_set('Asia/Kolkata');

$menu = [
    'dashboard' => 'Dashboard',
    'requests' => 'Booking Requests',
    'schedule' => 'My Schedule',
    'appointments' => 'All Appointments',
    'profile' => 'My Profile'
];
$section = $_GET['section'] ?? 'dashboard';
if (!is_string($section) || !isset($menu[$section])) {
    http_response_code(404);
    exit('Page not found.');
}

// Only the signed-in account determines which doctor and patients are visible.
$account_id = (int) $_SESSION['user_id'];
$doctor = oneRow("SELECT d.id, d.name, d.specialization, d.qualification, d.experience, d.fees,
                         d.availability, d.image, d.is_active, departments.is_active AS department_active
                  FROM doctors d LEFT JOIN departments ON departments.name = d.specialization
                  WHERE d.account_id = ?", [$account_id]);
$active = $doctor && $doctor['is_active'];
$hospital = oneRow("SELECT * FROM hospital_settings WHERE id = 1");
$notice = $_SESSION['doctor_notice'] ?? '';
unset($_SESSION['doctor_notice']);
$error = '';

// Keep the same list open after acting on a request.
$search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';
$statuses = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
$filter = in_array($_GET['status'] ?? '', $statuses, true) ? $_GET['status'] : '';
$date = is_string($_GET['date'] ?? null) ? $_GET['date'] : '';
if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts)
    || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
    $date = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['csrf_token'] ?? null)
        || !hash_equals($_SESSION['login_csrf_token'], $_POST['csrf_token'])) {
        http_response_code(403);
        exit('Form expired. Reload the page and try again.');
    }

    try {
        $action = field('action');

        if ($action === 'save_profile') {
            $values = doctorFields($doctor);
            $values[] = $account_id;

            if ($doctor) {
                query("UPDATE doctors SET name = ?, specialization = ?, qualification = ?,
                       experience = ?, fees = ?, availability = ?, image = ? WHERE account_id = ?", $values);
                $notice = 'Your profile has been saved.';
            } else {
                // A new profile starts private. The hospital publishes it after review.
                query("INSERT INTO doctors (name, specialization, qualification, experience, fees,
                       availability, image, account_id, email, password, is_active)
                       SELECT ?, ?, ?, ?, ?, ?, ?, id, email, password, 0
                       FROM register WHERE id = ? AND role = 'doctor' AND is_active = 1", $values);
                if ($conn->affected_rows !== 1) {
                    throw new InvalidArgumentException('Please sign in again before saving your profile.');
                }
                $notice = 'Profile submitted. The hospital can now review it for publication.';
            }
        } elseif ($active && in_array($action, ['approve', 'decline', 'complete'], true)) {
            $appointment_id = (int) field('id');

            // Check assignment and current status in the update itself, even for an old open tab.
            $sql = "UPDATE appointments a JOIN doctors d ON d.id = a.doctor_id ";
            $owner = " WHERE a.id = ? AND d.account_id = ? AND d.is_active = 1 ";

            if ($action === 'approve') {
                query($sql . "SET a.status = 'Confirmed', a.confirmed_by = ?, a.confirmed_at = CURRENT_TIMESTAMP"
                      . $owner . "AND a.status = 'Pending'", [$account_id, $appointment_id, $account_id]);
                $notice = 'Appointment approved. The patient can now print the confirmation slip.';
            } elseif ($action === 'decline') {
                query($sql . "SET a.status = 'Cancelled'" . $owner . "AND a.status = 'Pending'",
                      [$appointment_id, $account_id]);
                $notice = 'Booking declined. The patient will see Cancelled.';
            } else {
                query($sql . "SET a.status = 'Completed'" . $owner . "AND a.status = 'Confirmed'",
                      [$appointment_id, $account_id]);
                $notice = 'Consultation marked as completed.';
            }

            if ($conn->affected_rows !== 1) {
                throw new InvalidArgumentException('This booking is unavailable or its status has already changed.');
            }
        } else {
            throw new InvalidArgumentException('This action is unavailable for your account.');
        }

        $_SESSION['doctor_notice'] = $notice;
        $return = ['section' => $section];
        if ($search !== '') $return['search'] = $search;
        if ($date !== '') $return['date'] = $date;
        if ($filter !== '') $return['status'] = $filter;
        header('Location: doctor_dashboard.php?' . http_build_query($return), true, 303);
        exit;
    } catch (InvalidArgumentException $e) {
        $error = $e->getMessage();
    } catch (mysqli_sql_exception $e) {
        $error = 'Unable to save changes. Reload the page and try again.';
    }
}

$today = date('Y-m-d');
$doctor_name = $doctor['name'] ?? $_SESSION['user_name'];
$photo = $doctor['image'] ?? 'doctor-placeholder.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= escape($menu[$section]) ?> | Doctor Portal</title>
    <?php include '../includes/portal_styles.php'; ?>
    <style>
        .welcome {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 24px;
            background: linear-gradient(115deg, #103c51, #096c74);
            border-radius: 16px;
            margin-bottom: 20px;
            color: white;
        }
        .welcome h2 { font-size: 24px; }
        .welcome small { color: #c5efee; font-size: 14px; }
        .welcome .person img { object-fit: cover; object-position: top; border-radius: 50%; height: 68px; width: 68px; border: 3px solid #ffffffaa; }
        .welcome a { background: white; color: #075966; }
        .welcome a:hover { background: #dff5f5; }
        .setup .panel { display: flex; flex-direction: column; align-items: flex-start; }
        .setup h2 { margin-top: 12px; }
        .setup p { margin-bottom: 20px; }
        .setup a { margin-top: auto; }
        .doctor-stats { grid-template-columns: repeat(4, minmax(0,1fr)); }
        .doctor-stats a:first-child { border-color: #edd6a0; border-top-color: #db9625; }
        .doctor-stats a:nth-child(3) { border-top-color: #588bc8; }
        .agenda { display: grid; grid-template-columns: minmax(0, 3fr) minmax(260px, 2fr); gap: 20px; }
        .visit { border-top: 1px solid #dfebef; margin-top: 18px; padding-top: 18px; }
        .visit .inline { flex-wrap: wrap; }
        .visit .patient { min-width: 100px; flex: 1; }
        .visit time { font-size: 14px; font-weight: 600; color: #076973; display: block; }
        .visit details { margin-top: 8px; font-size: 14px; color: #466074; }
        .visit summary { cursor: pointer; color: #006f77; }
        .visit .decline { background: white; border-color: #e3bec6; color: #9c2e46; }
        .visit .decline:hover { background: #ffe8ed; }
        .date-block { min-width: 55px; text-align: center; padding: 7px; border-radius: 9px; background: #e8f5f6; color: #076973; }
        .date-block b { display: block; font-size: 19px; line-height: 1.2; }
        .date-block small { color: inherit; }
        @media (max-width: 1300px) { .agenda { grid-template-columns: 1fr; gap: 0; } }
        @media (max-width: 680px) {
            .doctor-stats { grid-template-columns: 1fr 1fr; }
            .visit .inline { width: 100%; }
            .visit .inline button { flex: 1; }
            .welcome { padding: 18px; }
            .welcome .person div { min-width: 0; }
            .welcome h2 { font-size: 20px; }
        }
    </style>
</head>
<body>
<?php include '../includes/portal_menu.php'; ?>
<main>
    <header>
        <div>
            <small>DOCTOR PORTAL</small>
            <h1><?= escape($menu[$section]) ?></h1>
        </div>
        <span><?= date('l, d F Y') ?> · IST</span>
    </header>

    <?php if ($error) { ?><p class="alert" role="alert"><?= escape($error) ?></p><?php } ?>
    <?php if ($notice) { ?><p class="success" role="status"><?= escape($notice) ?></p><?php } ?>

    <?php if ($section === 'dashboard' || $section === 'profile') { ?>
        <section class="welcome">
            <div class="person">
                <img src="../assets/<?= rawurlencode($photo) ?>" alt="">
                <div>
                    <h2><?= escape($doctor_name) ?></h2>
                    <small><?= escape($doctor['specialization'] ?? $_SESSION['user_email']) ?></small>
                    <small><?= escape($doctor['availability'] ?? 'Set up your professional profile') ?></small>
                </div>
            </div>
            <?php if ($section === 'dashboard' && $doctor) { ?>
                <a class="button" href="?section=profile">Edit profile</a>
            <?php } ?>
        </section>
    <?php } ?>

    <?php if (!$doctor && $section !== 'profile') { ?>
        <div class="columns setup">
            <section class="panel">
                <span class="badge confirmed">Existing listing</span>
                <h2>Already in the doctor directory?</h2>
                <p>Ask the hospital administrator to link <strong><?= escape($_SESSION['user_email']) ?></strong> to your listing. Your assigned bookings will appear here once linked.</p>
                <a href="doctor.php">Check the doctor directory &rarr;</a>
            </section>
            <section class="panel">
                <span class="badge completed">New listing</span>
                <h2>Set up your profile</h2>
                <p>Add your qualifications, photo, consultation fee and availability. The hospital will review your profile before patients can book with you.</p>
                <a class="button" href="?section=profile">Create profile</a>
            </section>
        </div>
    <?php } elseif (!$doctor) { ?>
        <p class="panel">Already in the <a href="doctor.php">doctor directory</a>? Ask the administrator to link your email to that listing before creating a new profile.</p>
    <?php } elseif (!$active) { ?>
        <p class="panel">Your profile is private. The hospital must activate it before you can receive or manage bookings.</p>
    <?php } elseif (!$doctor['department_active']) { ?>
        <p class="panel">Your department is currently closed for new bookings. You can still manage existing visits.</p>
    <?php } ?>

    <?php if ($section === 'profile') { ?>
        <?php
        $departments = query("SELECT * FROM departments WHERE is_active = 1 OR name = ? ORDER BY name", [$doctor['specialization'] ?? '']);
        ?>
        <section class="panel">
            <h2>Professional details</h2>
            <p>Signed in as <?= escape($_SESSION['user_email']) ?>. Patients see these details in the doctor directory when your profile is active.</p>
            <form method="post" enctype="multipart/form-data" class="fields">
                <?php actionFields('save_profile'); ?>
                <?php if (!$doctor) $doctor = ['name' => $doctor_name]; ?>
                <?php include '../includes/doctor_form.php'; ?>
                <div class="toolbar full">
                    <button>Save profile</button>
                    <a href="doctor_dashboard.php">Back to dashboard</a>
                </div>
            </form>
        </section>
    <?php } elseif ($active) { ?>
        <?php include '../includes/doctor_visits.php'; ?>
    <?php } ?>
</main>
</body>
</html>

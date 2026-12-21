<?php
if (!defined('ADMIN_PORTAL')) exit;

$counts = oneRow("SELECT COUNT(*) AS total, COUNT(CASE WHEN appointment_date = ? THEN 1 END) AS today FROM appointments", [$today]);
$messages = oneRow("SELECT COUNT(*) AS total, COUNT(CASE WHEN is_read = 0 THEN 1 END) AS unread FROM contacts");
$cards = [
    ['Total doctors', oneRow("SELECT COUNT(*) AS total FROM doctors")['total'], 'doctors'],
    ['Total patients', oneRow("SELECT COUNT(*) AS total FROM register WHERE role = 'user'")['total'], 'patients'],
    ['Appointments', $counts['total'], 'appointments'],
    ["Today's appointments", $counts['today'], 'appointments&date=' . $today],
];
foreach ($statuses as $status) {
    $count = oneRow("SELECT COUNT(*) AS total FROM appointments WHERE status = ?", [$status]);
    $cards[] = [$status, $count['total'], 'appointments&status=' . $status];
}
$cards[] = ['Total messages', $messages['total'], 'messages'];
$cards[] = ['Unread messages', $messages['unread'], 'messages&unread=1'];

// Fill in days and months without appointments as zero.
$monday = strtotime('monday this week');
$firstMonth = strtotime('first day of this month -5 months');
$week = [];
$months = [];
for ($i = 0; $i < 7; $i++) {
    $week[date('D d', strtotime("+$i days", $monday))] = 0;
}
for ($i = 0; $i < 6; $i++) {
    $months[date('M Y', strtotime("+$i months", $firstMonth))] = 0;
}
$days = query("SELECT appointment_date, COUNT(*) AS total FROM appointments
               WHERE appointment_date BETWEEN ? AND ? GROUP BY appointment_date",
               [date('Y-m-d', $firstMonth), date('Y-m-d', max(strtotime('sunday this week'), strtotime('last day of this month')))]);
foreach ($days as $day) {
    $time = strtotime($day['appointment_date']);
    if ($time >= $monday && $time <= strtotime('sunday this week')) {
        $week[date('D d', $time)] = $day['total'];
    }
    $month = date('M Y', $time);
    if (isset($months[$month])) {
        $months[$month] += $day['total'];
    }
}

$recent = query("SELECT a.*, d.name AS doctor, d.specialization FROM appointments a
                 JOIN doctors d ON a.doctor_id = d.id ORDER BY a.id DESC LIMIT 6");
?>
<p class="intro">Welcome back, <?= escape($_SESSION['user_name']) ?>! &nbsp; <?= date('l, d F Y') ?></p>
<div class="cards">
    <?php foreach ($cards as [$label, $number, $link]) { ?>
        <a class="stat" href="?section=<?= escape($link) ?>">
            <b><?= $number ?></b><span><?= escape($label) ?></span>
        </a>
    <?php } ?>
</div>
<div class="columns">
    <?php chart('Appointments this week', $week); ?>
    <?php chart('Monthly appointments', $months); ?>
</div>
<section class="panel">
    <div class="row">
        <h2>Recent appointments</h2>
        <a href="?section=appointments">Manage all &rarr;</a>
    </div>
    <div class="scroll">
        <table>
            <thead><tr><th>Patient</th><th>Department</th><th>Doctor</th><th>Visit (IST)</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $visit) { ?>
                <tr>
                    <td><a href="?section=appointments&amp;id=<?= $visit['id'] ?>"><?= escape($visit['patient_name']) ?></a></td>
                    <td><?= escape($visit['specialization']) ?></td>
                    <td><?= escape($visit['doctor']) ?></td>
                    <td><?= appointmentTime($visit) ?></td>
                    <td><?php statusBadge($visit['status']); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php if (!$recent->num_rows) { ?><p>No appointments yet.</p><?php } ?>
    </div>
</section>

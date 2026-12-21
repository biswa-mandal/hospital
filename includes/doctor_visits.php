<?php
if (!defined('DOCTOR_PORTAL')) exit;

// The profile ID comes from the signed-in doctor's account.
$doctor_id = $doctor['id'];

function showVisits($visits, $empty)
{
    if (!$visits->num_rows) {
        echo '<p>' . escape($empty) . '</p>';
    }
    foreach ($visits as $visit) {
        $time = strtotime($visit['appointment_date'] . ' ' . $visit['appointment_time']);
        ?>
        <article class="visit">
            <div class="row">
                <div class="date-block">
                    <b><?= date('d', $time) ?></b>
                    <small><?= date('M Y', $time) ?></small>
                </div>
                <div class="patient">
                    <strong><?= escape($visit['patient_name']) ?></strong>
                    <time datetime="<?= date('c', $time) ?>"><?= date('D · g:i', $time) ?>&nbsp;<?= date('A', $time) ?></time>
                </div>
                <?php statusBadge($visit['status']); ?>
                <?php if (in_array($visit['status'], ['Pending', 'Confirmed'], true)) { ?>
                    <form method="post" class="inline">
                        <?php csrfField(); ?>
                        <input type="hidden" name="id" value="<?= $visit['id'] ?>">
                        <?php if ($visit['status'] === 'Pending') { ?>
                            <button name="action" value="approve">Approve</button>
                            <button class="decline" name="action" value="decline"
                                    onclick="return confirm('Decline this request and cancel the appointment?')">Decline</button>
                        <?php } else { ?>
                            <button name="action" value="complete"
                                    onclick="return confirm('Has this consultation finished?')">Complete</button>
                        <?php } ?>
                    </form>
                <?php } ?>
            </div>
            <details>
                <summary>Patient details</summary>
                <p>Age <?= escape($visit['age'] ?? 'unknown') ?> · <?= escape($visit['gender'] ?? 'Not provided') ?></p>
                <p>Phone <?= escape($visit['phone'] ?: 'Unavailable') ?> · Email <?= escape($visit['email'] ?: 'Unavailable') ?></p>
                <p>Booking code <strong><?= escape($visit['booking_code']) ?></strong></p>
                <?php if ($visit['message']) { ?><p><?= escape($visit['message']) ?></p><?php } ?>
            </details>
        </article>
        <?php
    }
}

if ($section === 'dashboard') {
    $summary = oneRow("SELECT COUNT(*) AS total,
                       COUNT(CASE WHEN status = 'Pending' THEN 1 END) AS pending,
                       COUNT(CASE WHEN status = 'Confirmed' AND appointment_date = ? THEN 1 END) AS today,
                       COUNT(CASE WHEN status = 'Completed' THEN 1 END) AS completed
                       FROM appointments WHERE doctor_id = ?", [$today, $doctor_id]);
    $requests = query("SELECT * FROM appointments WHERE doctor_id = ? AND status = 'Pending'
                       ORDER BY appointment_date, appointment_time LIMIT 5", [$doctor_id]);
    $todayVisits = query("SELECT * FROM appointments WHERE doctor_id = ? AND status = 'Confirmed'
                          AND appointment_date = ? ORDER BY appointment_time", [$doctor_id, $today]);
    ?>
    <div class="cards doctor-stats">
        <a class="stat" href="?section=requests"><b><?= $summary['pending'] ?></b><span>Awaiting approval</span></a>
        <a class="stat" href="?section=schedule&amp;date=<?= $today ?>"><b><?= $summary['today'] ?></b><span>Today's schedule</span></a>
        <a class="stat" href="?section=appointments&amp;status=Completed"><b><?= $summary['completed'] ?></b><span>Completed visits</span></a>
        <a class="stat" href="?section=appointments"><b><?= $summary['total'] ?></b><span>All appointments</span></a>
    </div>
    <div class="agenda">
        <section class="panel">
            <div class="row"><h2>Booking requests</h2><a href="?section=requests">View all &rarr;</a></div>
            <?php showVisits($requests, 'No requests awaiting your approval.'); ?>
        </section>
        <section class="panel">
            <div class="row"><h2>Today’s schedule</h2><a href="?section=schedule">Schedule &rarr;</a></div>
            <?php showVisits($todayVisits, 'No confirmed visits for today.'); ?>
        </section>
    </div>
    <?php
    return;
}

$sql = "SELECT * FROM appointments WHERE doctor_id = ?";
$values = [$doctor_id];
if ($section === 'requests') {
    $sql .= " AND status = 'Pending'";
} elseif ($section === 'schedule') {
    $sql .= " AND status = 'Confirmed'";
    if ($date === '') {
        $sql .= " AND appointment_date >= ?";
        $values[] = $today;
    }
} elseif ($filter !== '') {
    $sql .= " AND status = ?";
    $values[] = $filter;
}
if ($date !== '') {
    $sql .= " AND appointment_date = ?";
    $values[] = $date;
}
if ($search !== '') {
    $sql .= " AND patient_name LIKE ?";
    $values[] = '%' . $search . '%';
}
$order = $section === 'appointments' ? 'appointment_date DESC, appointment_time DESC' : 'appointment_date, appointment_time';
$visits = query($sql . ' ORDER BY ' . $order, $values);
?>
<section class="panel">
    <form class="toolbar" method="get">
        <input type="hidden" name="section" value="<?= $section ?>">
        <label>Patient
            <input type="search" name="search" placeholder="Search by patient name" value="<?= escape($search) ?>">
        </label>
        <label>Visit date <input type="date" name="date" value="<?= escape($date) ?>"></label>
        <?php if ($section === 'appointments') { ?>
            <label>Status
                <select name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statuses as $status) { ?>
                        <option <?= $filter === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php } ?>
                </select>
            </label>
        <?php } ?>
        <button>Filter</button>
        <a href="?section=<?= $section ?>">Clear</a>
    </form>
    <h2><?= $visits->num_rows ?> <?= $visits->num_rows === 1 ? 'visit' : 'visits' ?></h2>
    <?php showVisits($visits, 'No matching appointments.'); ?>
</section>

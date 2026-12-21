<?php
if (!defined('ADMIN_PORTAL')) exit;

$filter = $_GET['status'] ?? '';
$sql = "SELECT a.*, d.name AS doctor, d.specialization, d.account_id, d.is_active AS doctor_active
        FROM appointments a JOIN doctors d ON a.doctor_id = d.id
        WHERE (a.patient_name LIKE ? OR a.booking_code = ? OR d.name LIKE ? OR d.specialization LIKE ?)";
$values = [$like, $search, $like, $like];
if (in_array($filter, $statuses, true)) {
    $sql .= " AND a.status = ?";
    $values[] = $filter;
}
if ($selected) {
    $sql .= " AND a.id = ?";
    $values[] = $selected;
}
if (($_GET['date'] ?? '') === $today) {
    $sql .= " AND a.appointment_date = ?";
    $values[] = $today;
}
$visits = query($sql . " ORDER BY a.id DESC", $values);
?>
<section class="panel">
    <p>Only the assigned doctor can approve a request. Set up or link their login in Manage Doctors.</p>
    <?php searchForm('Patient, booking code, doctor or department'); ?>
    <div class="row">
        <h2><?= $visits->num_rows ?> appointments</h2>
        <a href="?section=appointments&amp;date=<?= $today ?>">Today only</a>
    </div>
    <div class="scroll">
        <table>
            <thead><tr><th>Patient / booking code</th><th>Contact</th><th>Doctor / department</th><th>Visit (IST)</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($visits as $visit) { ?>
                <tr>
                    <td>
                        <?php if ($visit['user_id']) { ?>
                            <a href="?section=patients&amp;id=<?= $visit['user_id'] ?>"><?= escape($visit['patient_name']) ?></a>
                        <?php } else { ?>
                            <b><?= escape($visit['patient_name']) ?></b>
                        <?php } ?>
                        <code><?= escape($visit['booking_code']) ?></code>
                    </td>
                    <td><?= escape($visit['phone'] ?: '—') ?><small><?= escape($visit['email'] ?: '—') ?></small></td>
                    <td>
                        <?= escape($visit['doctor']) ?><small><?= escape($visit['specialization']) ?></small>
                        <?php if ($visit['status'] === 'Pending' && (!$visit['account_id'] || !$visit['doctor_active'])) { ?>
                            <a href="?section=doctors&amp;id=<?= (int) $visit['doctor_id'] ?>">
                                <?= !$visit['account_id'] ? 'Set up doctor login' : 'Review inactive doctor' ?>
                            </a>
                        <?php } ?>
                    </td>
                    <td><?= appointmentTime($visit) ?></td>
                    <td>
                        <?php statusBadge($visit['status']); ?>
                        <?php if (in_array($visit['status'], ['Pending', 'Confirmed'], true)) { ?>
                            <form method="post" class="inline" onsubmit="return confirm('Update this appointment?')">
                                <?php actionFields('appointment_status', $visit['id']); ?>
                                <input type="hidden" name="previous_status" value="<?= escape($visit['status']) ?>">
                                <?php if ($visit['status'] === 'Confirmed') { ?>
                                    <button name="status" value="Completed">Complete</button>
                                <?php } ?>
                                <button class="secondary" name="status" value="Cancelled">Cancel</button>
                            </form>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php if (!$visits->num_rows) { ?><p>No matching appointments.</p><?php } ?>
    </div>
</section>

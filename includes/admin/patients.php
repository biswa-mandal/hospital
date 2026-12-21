<?php
if (!defined('ADMIN_PORTAL')) exit;

searchForm('Search by name, email or patient ID');
if ($selected) {
    $patient = oneRow("SELECT id, user_name, email, registered_at, is_active FROM register WHERE id = ? AND role = 'user'", [$selected]);
    if (!$patient) {
        echo '<p>Patient not found.</p>';
        return;
    }
    $visits = query("SELECT a.*, d.name AS doctor, d.specialization FROM appointments a
                     JOIN doctors d ON d.id = a.doctor_id WHERE a.user_id = ?
                     ORDER BY a.appointment_date DESC, a.appointment_time DESC", [$selected]);
    ?>
    <section class="panel">
        <div class="row">
            <h2>#<?= $selected ?> · <?= escape($patient['user_name']) ?></h2>
            <?php activeButton('patient_active', $patient); ?>
        </div>
        <p><?= escape($patient['email']) ?> · Registered <?= escape($patient['registered_at'] ?? 'Unknown') ?></p>
        <h2>Appointment history</h2>
        <p>Patient details are shown as entered for each booking. An account can book for a family member.</p>
        <div class="scroll">
            <table>
                <thead><tr><th>Patient</th><th>Age / gender</th><th>Phone</th><th>Visit (IST)</th><th>Doctor</th><th>Status</th></tr></thead>
                <tbody>
                <?php foreach ($visits as $visit) { ?>
                    <tr>
                        <td><a href="?section=appointments&amp;id=<?= $visit['id'] ?>"><?= escape($visit['patient_name']) ?></a></td>
                        <td><?= escape($visit['age'] ?? '—') ?> / <?= escape($visit['gender'] ?? '—') ?></td>
                        <td><?= escape($visit['phone'] ?: '—') ?></td>
                        <td>
                            <?= appointmentTime($visit) ?>
                            <?php if (in_array($visit['status'], ['Pending','Confirmed']) && strtotime($visit['appointment_date'].' '.$visit['appointment_time']) >= time()) { ?>
                                <small>Upcoming</small>
                            <?php } ?>
                        </td>
                        <td><?= escape($visit['doctor']) ?><small><?= escape($visit['specialization']) ?></small></td>
                        <td><?php statusBadge($visit['status']); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <?php if (!$visits->num_rows) { ?><p>No appointments linked to this account.</p><?php } ?>
        </div>
    </section>
    <?php
    return;
}
$patients = query("SELECT id, user_name, email, registered_at, is_active,
                   (SELECT COUNT(*) FROM appointments WHERE user_id = register.id) AS total
                   FROM register WHERE role = 'user' AND (user_name LIKE ? OR email LIKE ? OR id = ?)
                   ORDER BY id DESC", [$like, $like, (int) $search]);
?>
<section class="panel">
    <h2>Patient accounts</h2>
    <div class="scroll">
        <table>
            <thead><tr><th>Patient</th><th>Email</th><th>Registered</th><th>Visits</th><th>Account</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($patients as $patient) { ?>
                <tr>
                    <td><a href="?section=patients&amp;id=<?= $patient['id'] ?>">#<?= $patient['id'] ?> · <?= escape($patient['user_name']) ?></a></td>
                    <td><?= escape($patient['email']) ?></td>
                    <td><?= escape($patient['registered_at'] ?? 'Unknown') ?></td>
                    <td><?= $patient['total'] ?></td>
                    <td><?= $patient['is_active'] ? 'Active' : 'Inactive' ?></td>
                    <td><?php activeButton('patient_active', $patient); ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <?php if (!$patients->num_rows) { ?><p>No patients found.</p><?php } ?>
    </div>
</section>

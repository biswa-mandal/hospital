<?php
if (!defined('ADMIN_PORTAL')) exit;

$action = field('action');
$id = (int) ($_POST['id'] ?? 0);
$notice = 'Changes saved.';

if ($action === 'appointment_status') {
    $status = field('status');
    // Only the assigned doctor can confirm. Staff can cancel or close a confirmed visit.
    $previous = field('previous_status', 20);
    if (!(($previous === 'Pending' && $status === 'Cancelled') ||
          ($previous === 'Confirmed' && in_array($status, ['Completed', 'Cancelled'], true)))) {
        throw new InvalidArgumentException('Only the assigned doctor can approve a pending appointment.');
    }
    query("UPDATE appointments SET status = ? WHERE id = ? AND status = ?", [$status, $id, $previous]);
    if (!$conn->affected_rows) {
        $current = oneRow("SELECT status FROM appointments WHERE id = ?", [$id]);
        if (!$current || $current['status'] !== $status) {
            throw new InvalidArgumentException('This appointment has changed. Review its latest status before saving.');
        }
    }
    $notice = 'Appointment status saved. The patient can see the update on the Status page.';

} elseif ($action === 'link_doctor') {
    // A doctor cannot claim another person's patients by matching their name.
    $account = oneRow("SELECT id FROM register WHERE role = 'doctor' AND email = ? AND is_active = 1", [field('email')]);
    if (!$account) {
        throw new InvalidArgumentException('Enter the registered email of an active doctor account.');
    }
    if (oneRow("SELECT id FROM doctors WHERE account_id = ?", [$account['id']])) {
        throw new InvalidArgumentException('This account already has a doctor profile.');
    }
    query("UPDATE doctors d JOIN register r ON r.id = ?
           SET d.account_id = r.id, d.email = r.email, d.password = r.password
           WHERE d.id = ? AND d.account_id IS NULL AND r.email = ? AND r.role = 'doctor' AND r.is_active = 1",
          [$account['id'], $id, field('email')]);
    if (!$conn->affected_rows) {
        throw new InvalidArgumentException('The profile is already linked or unavailable.');
    }
    $notice = 'Doctor account linked. This doctor can now review the assigned appointments.';

} elseif ($action === 'save_department') {
    $name = field('name');
    $description = field('description', 500, false);
    if ($id) {
        query("UPDATE departments SET name = ?, description = ? WHERE id = ?", [$name, $description, $id]);
    } else {
        query("INSERT INTO departments (name, description) VALUES (?, ?)", [$name, $description]);
    }

} elseif ($action === 'save_doctor') {
    require '../includes/admin/save_doctor.php';

} elseif (in_array($action, ['doctor_active', 'department_active', 'patient_active'], true)) {
    $active = field('active');
    if (!in_array($active, ['0', '1'], true)) {
        throw new InvalidArgumentException('Invalid account or listing status.');
    }
    if ($action === 'doctor_active') {
        query("UPDATE doctors SET is_active = ? WHERE id = ?", [$active, $id]);
    } elseif ($action === 'department_active') {
        query("UPDATE departments SET is_active = ? WHERE id = ?", [$active, $id]);
    } else {
        query("UPDATE register SET is_active = ?, session_version = session_version + 1
               WHERE id = ? AND role = 'user' AND is_active <> ?", [$active, $id, $active]);
    }

} elseif ($action === 'read_message') {
    query("UPDATE contacts SET is_read = 1 WHERE id = ?", [$id]);
    $notice = 'Message marked as read.';

} elseif ($action === 'delete_message') {
    query("DELETE FROM contacts WHERE id = ?", [$id]);
    $notice = 'Message deleted.';

} elseif ($action === 'save_settings') {
    $email = field('email');
    $phone = field('phone', 30);
    $emergency = field('emergency_phone', 30);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)
        || !preg_match('/^\+?[0-9][0-9 ()-]+$/D', $phone)
        || !preg_match('/^\+?[0-9][0-9 ()-]+$/D', $emergency)) {
        throw new InvalidArgumentException('Check the email address and phone numbers.');
    }
    query("UPDATE hospital_settings SET name = ?, address = ?, phone = ?, email = ?,
           opening_hours = ?, emergency_phone = ?, logo = ? WHERE id = 1",
        [field('name', 120), field('address', 255), $phone, $email,
         field('opening_hours', 120), $emergency, savePhoto($hospital['logo'])]);

} elseif ($action === 'save_profile') {
    $admin = oneRow("SELECT password, session_version FROM register WHERE id = ? AND role = 'admin'", [$admin_id]);
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $email = field('email');
    if (!$admin || !is_string($current) || !password_verify($current, $admin['password'])) {
        throw new InvalidArgumentException('Please check your current password.');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Please enter a valid email address.');
    }
    $hash = $admin['password'];
    if ($new !== '') {
        if (!is_string($new) || strlen($new) < 8 || strlen($new) > 72 || str_contains($new, "\0")
            || $new !== ($_POST['confirm_password'] ?? '')) {
            throw new InvalidArgumentException('Use 8 to 72 bytes for the password and confirm it exactly.');
        }
        $hash = password_hash($new, PASSWORD_DEFAULT);
    }
    query("UPDATE register SET email = ?, password = ?, session_version = session_version + 1
           WHERE id = ? AND role = 'admin' AND session_version = ?", [$email, $hash, $admin_id, $admin['session_version']]);
    if (!$conn->affected_rows) {
        throw new InvalidArgumentException('The profile changed. Please sign in again.');
    }
    session_regenerate_id(true);
    $_SESSION['session_version']++;
    $_SESSION['user_email'] = $email;
    $_SESSION['login_csrf_token'] = bin2hex(random_bytes(32));
    $notice = 'Profile updated. Other sessions have been signed out.';
} else {
    throw new InvalidArgumentException('Unknown action.');
}

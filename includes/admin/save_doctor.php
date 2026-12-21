<?php
if (!defined('ADMIN_PORTAL')) exit;

$email = field('email', 100, false);
$password = $_POST['password'] ?? '';
if (!is_string($password) || ($password !== '' && (strlen($password) < 8
    || strlen($password) > 72 || str_contains($password, "\0")))) {
    throw new InvalidArgumentException('Enter a password of 8 to 72 bytes.');
}
if ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || str_ends_with(strtolower($email), '.invalid'))) {
    throw new InvalidArgumentException('Enter a valid doctor email address.');
}

// Save the account and the listing together. A failed save must leave both unchanged.
$conn->begin_transaction();
try {
    $doctor = $id ? oneRow("SELECT id, image, specialization, account_id FROM doctors WHERE id = ? FOR UPDATE", [$id]) : null;
    if ($id && !$doctor) {
        throw new InvalidArgumentException('Doctor not found.');
    }
    $account_id = $doctor['account_id'] ?? null;
    if (isset($_POST['previous_account']) && (int) $_POST['previous_account'] !== (int) $account_id) {
        throw new InvalidArgumentException('The linked account changed. Reopen this doctor before saving.');
    }

    // An existing listing may still be edited before the hospital has its login details.
    $needs_login = !$id || $account_id || $email !== '' || $password !== '';
    if ($needs_login && ($email === '' || (!$account_id && $password === ''))) {
        throw new InvalidArgumentException('Enter both email and password to create the doctor login.');
    }

    $hash = null;
    if ($needs_login) {
        $other = oneRow("SELECT id FROM register WHERE email = ? AND id <> ?", [$email, $account_id ?? 0]);
        if ($other) {
            throw new InvalidArgumentException('That email is already registered. Use a different email or link the existing doctor account.');
        }
        $name = field('name');
        if ($account_id) {
            $account = oneRow("SELECT email, password FROM register WHERE id = ? AND role = 'doctor' FOR UPDATE", [$account_id]);
            if (!$account) {
                throw new InvalidArgumentException('The linked doctor account could not be found.');
            }
            $hash = $account['password'];
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
            }
            // A new email or password signs the doctor out of older sessions.
            $changed = (int) ($account['email'] !== $email || $password !== '');
            query("UPDATE register SET user_name = ?, email = ?, password = ?, session_version = session_version + ?
                   WHERE id = ? AND role = 'doctor'", [$name, $email, $hash, $changed, $account_id]);
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            query("INSERT INTO register (user_name, email, password, role) VALUES (?, ?, ?, 'doctor')",
                  [$name, $email, $hash]);
            $account_id = $conn->insert_id;
        }
    }

    $values = doctorFields($doctor);
    $values[] = $account_id;
    $values[] = $email !== '' ? $email : null;
    $values[] = $hash;

    if ($id) {
        $values[] = $id;
        query("UPDATE doctors SET name = ?, specialization = ?, qualification = ?, experience = ?,
               fees = ?, availability = ?, image = ?, account_id = ?, email = ?, password = ? WHERE id = ?", $values);
    } else {
        query("INSERT INTO doctors (name, specialization, qualification, experience, fees, availability,
               image, account_id, email, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", $values);
    }
    $conn->commit();
    $notice = 'Doctor saved.';
} catch (Throwable $e) {
    $conn->rollback();
    throw $e;
}

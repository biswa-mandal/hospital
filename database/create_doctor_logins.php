<?php
// Run from the hospital folder in a private terminal. Passwords are printed once.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once 'includes/db.php';

$logins = [];
$conn->begin_transaction();
try {
    // Skip any profile that already has an account or credentials.
    $doctors = $conn->query("SELECT id, name FROM doctors
        WHERE account_id IS NULL AND (email IS NULL OR email = '')
        AND (password IS NULL OR password = '') ORDER BY id FOR UPDATE");

    foreach ($doctors as $doctor) {
        $id = (int) $doctor['id'];
        $email = 'doctor' . $id . '@lifespring.test';
        $password = bin2hex(random_bytes(12));
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // The generated address is a login name. Only patients receive email codes.
        mysqli_execute_query($conn,
            "INSERT INTO register (user_name, email, password, role, is_active)
             VALUES (?, ?, ?, 'doctor', 1)", [$doctor['name'], $email, $hash]);
        $account_id = $conn->insert_id;

        mysqli_execute_query($conn,
            "UPDATE doctors SET account_id = ?, email = ?, password = ?
             WHERE id = ? AND account_id IS NULL", [$account_id, $email, $hash, $id]);
        if ($conn->affected_rows !== 1) {
            throw new RuntimeException('The doctor record changed.');
        }

        $logins[] = [$id, $doctor['name'], $account_id, $email, $password];
    }
    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    fwrite(STDERR, "Could not set up doctor accounts. Check for duplicate emails. No changes saved.\n");
    exit(1);
}

if (!$logins) {
    echo "No doctors need new accounts.\n";
    exit;
}

fputcsv(STDOUT, ['Doctor ID', 'Doctor', 'Account ID', 'Login email', 'Initial password']);
foreach ($logins as $login) {
    fputcsv(STDOUT, $login);
}

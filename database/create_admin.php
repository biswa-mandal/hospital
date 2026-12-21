<?php
// Run from the project folder: php database/create_admin.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once 'includes/db.php';

echo "New administrator email: ";
$email = trim(fgets(STDIN));

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    exit("Enter a valid email address.\n");
}

$password = bin2hex(random_bytes(12));
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    mysqli_execute_query($conn,
        "INSERT INTO register (user_name, email, password, role) VALUES ('Administrator', ?, ?, 'admin')",
        [$email, $hash]
    );
} catch (mysqli_sql_exception $e) {
    exit($e->getCode() === 1062 ? "Email already registered. Use a new administrator email.\n" : "Could not create the administrator.\n");
}

echo "Administrator created. Password: $password\n";
echo "Sign in with the regular Login button, then change the password in Admin Profile.\n";


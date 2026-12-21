<?php

$host = "localhost";
$username = "root";
$db_password = "";
$database = "hospital_db";

$conn = mysqli_connect(
    $host,
    $username,
    $db_password,
    $database
);

if (!$conn) {
    die("Database connection failed.");
}

mysqli_set_charset($conn, "utf8mb4");

?>

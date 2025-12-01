<?php
$host = getenv('DB_HOST') ?: 'db.luddy.indiana.edu';
$user = getenv('DB_USER') ?: 'i494f25_team05';
$pass = getenv('DB_PASSWORD') ?: 'YOURPASSWORD';
$db   = getenv('DB_NAME') ?: 'i494f25_team05';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// Connection successful; suppress output to keep pages clean during beta.
?>

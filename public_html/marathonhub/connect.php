<?php
// ----------------------------
// LOCAL TEST MODE SWITCH
// ----------------------------
// If running on localhost, DISABLE database connection.
// If running on CGI (cgi.luddy.indiana.edu), ENABLE database.

$isLocal = in_array($_SERVER['SERVER_NAME'], ['localhost', '127.0.0.1']);

if ($isLocal) {
    // Local mode — NO DATABASE CONNECTION
    $conn = null;
    return;  // Stop here so nothing below runs
}

// ----------------------------
// REAL DATABASE (CGI SERVER)
// ----------------------------
$host = getenv('DB_HOST') ?: 'db.luddy.indiana.edu';
$user = getenv('DB_USER') ?: 'i494f25_team05';
$pass = getenv('DB_PASSWORD') ?: 'YOURPASSWORD';
$db   = getenv('DB_NAME') ?: 'i494f25_team05';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
?>

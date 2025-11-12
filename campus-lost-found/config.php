<?php
// config.php
$host = "localhost";
$user = "root";
$pass = "";    // default for XAMPP; change if you set a different MySQL password
$db   = "lostfound_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
session_start();
?>

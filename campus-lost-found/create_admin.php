<?php
include 'config.php';

$username = 'admin';
$password_plain = 'admin123'; // change to something stronger
$hashed = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed);
if ($stmt->execute()) {
    echo "Admin created. Username: $username | Password: $password_plain";
} else {
    echo "Error or admin exists: " . $conn->error;
}
$stmt->close();
?>

<?php
include 'db_connect.php';

$username = 'frank';
$password_plain = '123456'; // your desired password
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hash);

if ($stmt->execute()) {
    echo "Admin created: $username with password $password_plain";
} else {
    echo "Error: " . $stmt->error;
}
?>

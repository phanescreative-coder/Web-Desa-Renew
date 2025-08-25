<?php
require_once 'config/database.php';

$username = 'admin'; // ganti jika mau username lain
$password_plain = 'admin123'; // ganti password sesuai keinginan
$password_hash = password_hash($password_plain, PASSWORD_DEFAULT);

$sql = "INSERT INTO admins (username, password_hash) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('ss', $username, $password_hash);
$stmt->execute();

echo "Admin berhasil dibuat!";
?>

<?php
// File: generate_password.php
// Jalankan sekali untuk generate password hash

$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br><br>";
echo "Copy hash di atas, lalu update ke database!";
?>
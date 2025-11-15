<?php
// File: fix_admin.php
// Jalankan SEKALI untuk fix password admin

require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

// Password yang ingin digunakan
$new_password = "admin123";

// Hash password dengan benar
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update password admin
$query = "UPDATE users SET password = :password WHERE username = 'admin'";
$stmt = $conn->prepare($query);
$stmt->bindParam(':password', $hashed_password);

if ($stmt->execute()) {
    echo "<h2 style='color: green;'>✅ Password admin berhasil diperbaiki!</h2>";
    echo "<p>Password baru: <strong>admin123</strong></p>";
    echo "<p>Hash: <code>" . $hashed_password . "</code></p>";
    echo "<br><a href='login.php'>Klik di sini untuk login</a>";
    echo "<br><br><strong>PENTING: Hapus file ini (fix_admin.php) setelah selesai!</strong>";
} else {
    echo "<h2 style='color: red;'>❌ Gagal update password!</h2>";
}
?>
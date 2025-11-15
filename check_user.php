<?php
// File: check_user.php
// Untuk mengecek apakah user admin ada di database

require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

echo "<h2>🔍 Cek Data User di Database</h2>";

// Cek semua user
$query = "SELECT * FROM users";
$stmt = $conn->query($query);
$users = $stmt->fetchAll();

if (count($users) > 0) {
    echo "<h3>✅ Total User: " . count($users) . "</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Username</th>
            <th>Nama Lengkap</th>
            <th>Role</th>
            <th>Status</th>
            <th>Password Hash (20 karakter pertama)</th>
          </tr>";
    
    foreach ($users as $user) {
        echo "<tr>";
        echo "<td>" . $user['id_user'] . "</td>";
        echo "<td><strong>" . $user['username'] . "</strong></td>";
        echo "<td>" . $user['nama_lengkap'] . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td>" . $user['status'] . "</td>";
        echo "<td>" . substr($user['password'], 0, 20) . "...</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Test login
    echo "<hr>";
    echo "<h3>🧪 Test Login</h3>";
    
    $test_username = 'admin';
    $test_password = 'admin123';
    
    $query = "SELECT * FROM users WHERE username = :username AND status = 'aktif'";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $test_username);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch();
        echo "✅ User '<strong>$test_username</strong>' ditemukan di database<br>";
        echo "Status: " . $user['status'] . "<br>";
        
        if (password_verify($test_password, $user['password'])) {
            echo "<strong style='color: green;'>✅ Password BENAR! Login seharusnya berhasil.</strong><br>";
        } else {
            echo "<strong style='color: red;'>❌ Password SALAH! Hash password bermasalah.</strong><br>";
            
            // Generate hash baru
            $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
            echo "<br><strong>Solusi:</strong> Jalankan SQL ini di phpMyAdmin:<br>";
            echo "<code>UPDATE users SET password = '$new_hash' WHERE username = 'admin';</code>";
        }
    } else {
        echo "<strong style='color: red;'>❌ User '<strong>$test_username</strong>' TIDAK DITEMUKAN atau TIDAK AKTIF!</strong><br>";
        echo "<br><strong>Solusi:</strong> Jalankan SQL ini di phpMyAdmin:<br>";
        
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "<code>INSERT INTO users (username, password, nama_lengkap, email, role, status) 
              VALUES ('admin', '$new_hash', 'Administrator', 'admin@sekolah.com', 'admin', 'aktif');</code>";
    }
    
} else {
    echo "<h3 style='color: red;'>❌ Tidak ada user di database!</h3>";
    
    // Generate SQL untuk insert user admin
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);
    echo "<br><strong>Solusi:</strong> Jalankan SQL ini di phpMyAdmin:<br>";
    echo "<code>INSERT INTO users (username, password, nama_lengkap, email, role, status) 
          VALUES ('admin', '$new_hash', 'Administrator', 'admin@sekolah.com', 'admin', 'aktif');</code>";
}

echo "<hr>";
echo "<p><a href='login.php'>Kembali ke Login</a></p>";
echo "<p><strong>PENTING: Hapus file ini (check_user.php) setelah selesai!</strong></p>";
?>
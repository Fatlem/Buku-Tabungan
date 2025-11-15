<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_jenis = clean($_POST['nama_jenis']);
    $minimal_setor = floatval($_POST['minimal_setor']);
    $minimal_saldo = floatval($_POST['minimal_saldo']);
    $keterangan = clean($_POST['keterangan']);
    
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "INSERT INTO jenis_tabungan (nama_jenis, minimal_setor, minimal_saldo, keterangan) 
              VALUES (:nama_jenis, :minimal_setor, :minimal_saldo, :keterangan)";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nama_jenis', $nama_jenis);
    $stmt->bindParam(':minimal_setor', $minimal_setor);
    $stmt->bindParam(':minimal_saldo', $minimal_saldo);
    $stmt->bindParam(':keterangan', $keterangan);
    
    if ($stmt->execute()) {
        setAlert('success', 'Jenis tabungan berhasil ditambahkan!');
    } else {
        setAlert('error', 'Gagal menambahkan jenis tabungan!');
    }
}

header("Location: index.php");
exit();
?>
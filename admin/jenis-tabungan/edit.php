<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_jenis = intval($_POST['id_jenis']);
    $nama_jenis = clean($_POST['nama_jenis']);
    $minimal_setor = floatval($_POST['minimal_setor']);
    $minimal_saldo = floatval($_POST['minimal_saldo']);
    $keterangan = clean($_POST['keterangan']);
    
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "UPDATE jenis_tabungan 
              SET nama_jenis = :nama_jenis, 
                  minimal_setor = :minimal_setor, 
                  minimal_saldo = :minimal_saldo, 
                  keterangan = :keterangan 
              WHERE id_jenis = :id_jenis";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':nama_jenis', $nama_jenis);
    $stmt->bindParam(':minimal_setor', $minimal_setor);
    $stmt->bindParam(':minimal_saldo', $minimal_saldo);
    $stmt->bindParam(':keterangan', $keterangan);
    $stmt->bindParam(':id_jenis', $id_jenis);
    
    if ($stmt->execute()) {
        setAlert('success', 'Jenis tabungan berhasil diupdate!');
    } else {
        setAlert('error', 'Gagal mengupdate jenis tabungan!');
    }
}

header("Location: index.php");
exit();
?>
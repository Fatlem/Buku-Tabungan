<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$id_jenis = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_jenis > 0) {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Cek apakah jenis tabungan sedang digunakan
    $check = $conn->prepare("SELECT COUNT(*) as total FROM nasabah WHERE id_jenis_tabungan = :id_jenis");
    $check->bindParam(':id_jenis', $id_jenis);
    $check->execute();
    $result = $check->fetch();
    
    if ($result['total'] > 0) {
        setAlert('error', 'Jenis tabungan tidak bisa dihapus karena sedang digunakan oleh ' . $result['total'] . ' nasabah!');
    } else {
        $query = "DELETE FROM jenis_tabungan WHERE id_jenis = :id_jenis";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id_jenis', $id_jenis);
        
        if ($stmt->execute()) {
            setAlert('success', 'Jenis tabungan berhasil dihapus!');
        } else {
            setAlert('error', 'Gagal menghapus jenis tabungan!');
        }
    }
}

header("Location: index.php");
exit();
?>
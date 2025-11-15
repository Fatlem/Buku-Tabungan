<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$id_nasabah = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_nasabah > 0) {
    $database = new Database();
    $conn = $database->getConnection();
    
    // Cek apakah nasabah punya transaksi
    $check = $conn->prepare("SELECT COUNT(*) as total FROM transaksi WHERE id_nasabah = :id_nasabah");
    $check->bindParam(':id_nasabah', $id_nasabah);
    $check->execute();
    $result = $check->fetch();
    
    if ($result['total'] > 0) {
        setAlert('error', 'Nasabah tidak bisa dihapus karena memiliki ' . $result['total'] . ' transaksi!');
    } else {
        // Get foto untuk dihapus
        $query = "SELECT foto FROM nasabah WHERE id_nasabah = :id_nasabah";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id_nasabah', $id_nasabah);
        $stmt->execute();
        $nasabah = $stmt->fetch();
        
        // Hapus nasabah
        $query = "DELETE FROM nasabah WHERE id_nasabah = :id_nasabah";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':id_nasabah', $id_nasabah);
        
        if ($stmt->execute()) {
            // Hapus foto jika bukan default
            if ($nasabah && $nasabah['foto'] != 'default.jpg') {
                $fotoPath = '../../uploads/nasabah/' . $nasabah['foto'];
                if (file_exists($fotoPath)) {
                    unlink($fotoPath);
                }
            }
            
            setAlert('success', 'Nasabah berhasil dihapus!');
        } else {
            setAlert('error', 'Gagal menghapus nasabah!');
        }
    }
}

header("Location: index.php");
exit();
?>
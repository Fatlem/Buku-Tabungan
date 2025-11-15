<?php
require_once '../../../config/database.php';
require_once '../../../includes/functions.php';

requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_rekening = clean($_POST['no_rekening']);
    
    $database = new Database();
    $conn = $database->getConnection();
    
    $query = "SELECT n.*, jt.minimal_setor, jt.minimal_saldo
              FROM nasabah n 
              JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
              WHERE n.no_rekening = :no_rekening AND n.status = 'aktif'
              LIMIT 1";
    
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':no_rekening', $no_rekening);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $data = $stmt->fetch();
        echo json_encode([
            'status' => 'success',
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Nasabah tidak ditemukan atau tidak aktif!'
        ]);
    }
}
?>
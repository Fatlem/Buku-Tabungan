<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';
require_once '../../vendor/autoload.php';

requireLogin();

$id_nasabah = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_nasabah == 0) {
    die('ID Nasabah tidak valid!');
}

$database = new Database();
$conn = $database->getConnection();

// Get nasabah
$queryNasabah = "SELECT n.*, jt.nama_jenis 
                 FROM nasabah n 
                 JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
                 WHERE n.id_nasabah = :id_nasabah";
$stmtNasabah = $conn->prepare($queryNasabah);
$stmtNasabah->bindParam(':id_nasabah', $id_nasabah);
$stmtNasabah->execute();
$nasabah = $stmtNasabah->fetch();

if (!$nasabah) {
    die('Data nasabah tidak ditemukan!');
}

// Get transaksi
$queryTransaksi = "SELECT * FROM transaksi 
                   WHERE id_nasabah = :id_nasabah 
                   ORDER BY tanggal_transaksi ASC";
$stmtTransaksi = $conn->prepare($queryTransaksi);
$stmtTransaksi->bindParam(':id_nasabah', $id_nasabah);
$stmtTransaksi->execute();
$transaksi = $stmtTransaksi->fetchAll();

// Buat HTML
$html = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; color: #333; margin-bottom: 5px; }
        h3 { text-align: center; margin-top: 0; color: #666; }
        .header { margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; }
        .transaksi-table { width: 100%; border-collapse: collapse; }
        .transaksi-table th { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }
        .transaksi-table td { 
            border: 1px solid #ddd; 
            padding: 8px; 
        }
        .transaksi-table tr:nth-child(even) { background-color: #f2f2f2; }
        .setor { color: green; font-weight: bold; }
        .tarik { color: red; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>BUKU TABUNGAN</h2>
        <h3>EL</h3>
    </div>
    
    <table class="info-table">
        <tr>
            <td width="150"><strong>No Rekening</strong></td>
            <td>: ' . $nasabah['no_rekening'] . '</td>
        </tr>
        <tr>
            <td><strong>Nama Nasabah</strong></td>
            <td>: ' . $nasabah['nama_lengkap'] . '</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>: ' . $nasabah['nis'] . '</td>
        </tr>
        <tr>
            <td><strong>Kelas</strong></td>
            <td>: ' . $nasabah['kelas'] . '</td>
        </tr>
        <tr>
            <td><strong>Jenis Tabungan</strong></td>
            <td>: ' . $nasabah['nama_jenis'] . '</td>
        </tr>
        <tr>
            <td><strong>Tanggal Buka</strong></td>
            <td>: ' . date('d/m/Y', strtotime($nasabah['tanggal_buka'])) . '</td>
        </tr>
        <tr>
            <td><strong>Saldo Terakhir</strong></td>
            <td>: <strong style="color: #4CAF50;">' . formatRupiah($nasabah['saldo']) . '</strong></td>
        </tr>
    </table>
    
    <h3>Mutasi Transaksi</h3>
    <table class="transaksi-table">
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="80">Tanggal</th>
                <th width="120">No Transaksi</th>
                <th width="60">Jenis</th>
                <th width="100">Nominal</th>
                <th width="100">Saldo</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
foreach ($transaksi as $trx) {
    $jenis_class = $trx['jenis_transaksi'] == 'setor' ? 'setor' : 'tarik';
    $jenis_text = $trx['jenis_transaksi'] == 'setor' ? 'SETOR' : 'TARIK';
    
    $html .= '
            <tr>
                <td align="center">' . $no++ . '</td>
                <td>' . date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) . '</td>
                <td>' . $trx['no_transaksi'] . '</td>
                <td class="' . $jenis_class . '">' . $jenis_text . '</td>
                <td align="right">' . formatRupiah($trx['nominal']) . '</td>
                <td align="right"><strong>' . formatRupiah($trx['saldo_sesudah']) . '</strong></td>
                <td>' . ($trx['keterangan'] ? $trx['keterangan'] : '-') . '</td>
            </tr>';
}

$html .= '
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dicetak pada: ' . date('d/m/Y H:i:s') . '</p>
        <p>Petugas: ' . $_SESSION['nama_lengkap'] . '</p>
    </div>
</body>
</html>';

// Generate PDF
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'margin_left' => 15,
    'margin_right' => 15,
    'margin_top' => 15,
    'margin_bottom' => 15
]);

$mpdf->SetTitle('Buku Tabungan - ' . $nasabah['nama_lengkap']);
$mpdf->WriteHTML($html);
$mpdf->Output('Buku_Tabungan_' . $nasabah['no_rekening'] . '.pdf', 'I');
?>
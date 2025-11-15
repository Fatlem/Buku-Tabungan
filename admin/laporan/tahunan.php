<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Filter
$tahun = isset($_GET['tahun']) ? clean($_GET['tahun']) : date('Y');

// Get rekap per bulan
$query = "SELECT 
            DATE_FORMAT(tanggal_transaksi, '%Y-%m') as bulan,
            COUNT(*) as total_transaksi,
            SUM(CASE WHEN jenis_transaksi = 'setor' THEN nominal ELSE 0 END) as total_setor,
            SUM(CASE WHEN jenis_transaksi = 'tarik' THEN nominal ELSE 0 END) as total_tarik
          FROM transaksi
          WHERE YEAR(tanggal_transaksi) = :tahun
          GROUP BY DATE_FORMAT(tanggal_transaksi, '%Y-%m')
          ORDER BY bulan ASC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':tahun', $tahun);
$stmt->execute();
$rekap = $stmt->fetchAll();

// Hitung total tahunan
$grand_total_setor = 0;
$grand_total_tarik = 0;
$grand_total_transaksi = 0;
foreach ($rekap as $r) {
    $grand_total_setor += $r['total_setor'];
    $grand_total_tarik += $r['total_tarik'];
    $grand_total_transaksi += $r['total_transaksi'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Tahunan - Sistem Buku Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../dashboard.php">
                <i class="fas fa-piggy-bank"></i> Sistem Buku Tabungan
            </a>
            <div class="d-flex">
                <span class="text-white me-3">Halo, <?= $_SESSION['nama_lengkap'] ?></span>
                <a href="../../logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Laporan Tahunan</li>
            </ol>
        </nav>

        <h2><i class="fas fa-calendar"></i> Laporan Transaksi Tahunan</h2>

        <!-- Filter -->
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Pilih Tahun</label>
                        <select class="form-select" name="tahun" required>
                            <?php for($y = date('Y'); $y >= 2020; $y--): ?>
                            <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                        <button type="button" onclick="window.print()" class="btn btn-success">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary -->
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h5>Total Transaksi</h5>
                        <h2><?= number_format($grand_total_transaksi) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5>Total Setor</h5>
                        <h2><?= formatRupiah($grand_total_setor) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <h5>Total Tarik</h5>
                        <h2><?= formatRupiah($grand_total_tarik) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Rekap -->
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-chart-line"></i> Rekap Per Bulan - Tahun <?= $tahun ?></h5>
            </div>
            <div class="card-body">
                <?php if (count($rekap) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Bulan</th>
                                <th>Total Transaksi</th>
                                <th>Total Setor</th>
                                <th>Total Tarik</th>
                                <th>Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $bulan_indo = [
                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                            ];
                            
                            foreach($rekap as $r): 
                                $parts = explode('-', $r['bulan']);
                                $selisih = $r['total_setor'] - $r['total_tarik'];
                            ?>
                            <tr>
                                <td><strong><?= $bulan_indo[$parts[1]] . ' ' . $parts[0] ?></strong></td>
                                <td><?= number_format($r['total_transaksi']) ?></td>
                                <td class="text-success"><?= formatRupiah($r['total_setor']) ?></td>
                                <td class="text-danger"><?= formatRupiah($r['total_tarik']) ?></td>
                                <td class="<?= $selisih >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <strong><?= formatRupiah($selisih) ?></strong>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th>TOTAL:</th>
                                <th><?= number_format($grand_total_transaksi) ?></th>
                                <th class="text-success"><?= formatRupiah($grand_total_setor) ?></th>
                                <th class="text-danger"><?= formatRupiah($grand_total_tarik) ?></th>
                                <th
                                    class="<?= ($grand_total_setor - $grand_total_tarik) >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <strong><?= formatRupiah($grand_total_setor - $grand_total_tarik) ?></strong>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada transaksi pada tahun ini.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
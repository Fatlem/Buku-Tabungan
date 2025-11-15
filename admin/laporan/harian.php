<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Filter tanggal
$tanggal = isset($_GET['tanggal']) ? clean($_GET['tanggal']) : date('Y-m-d');

// Get transaksi harian
$query = "SELECT t.*, n.nama_lengkap, n.no_rekening, n.kelas, u.nama_lengkap as petugas
          FROM transaksi t
          JOIN nasabah n ON t.id_nasabah = n.id_nasabah
          JOIN users u ON t.id_petugas = u.id_user
          WHERE DATE(t.tanggal_transaksi) = :tanggal
          ORDER BY t.tanggal_transaksi ASC";
$stmt = $conn->prepare($query);
$stmt->bindParam(':tanggal', $tanggal);
$stmt->execute();
$transaksi = $stmt->fetchAll();

// Hitung total
$total_setor = 0;
$total_tarik = 0;
foreach ($transaksi as $t) {
    if ($t['jenis_transaksi'] == 'setor') {
        $total_setor += $t['nominal'];
    } else {
        $total_tarik += $t['nominal'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Harian - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Laporan Harian</li>
            </ol>
        </nav>

        <h2><i class="fas fa-calendar-day"></i> Laporan Transaksi Harian</h2>

        <!-- Filter -->
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET" class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Pilih Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" value="<?= $tanggal ?>" required>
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
                        <h2><?= count($transaksi) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5>Total Setor</h5>
                        <h2><?= formatRupiah($total_setor) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white">
                    <div class="card-body text-center">
                        <h5>Total Tarik</h5>
                        <h2><?= formatRupiah($total_tarik) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-list"></i> Daftar Transaksi - <?= date('d F Y', strtotime($tanggal)) ?></h5>
            </div>
            <div class="card-body">
                <?php if (count($transaksi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Waktu</th>
                                <th>No Transaksi</th>
                                <th>Nasabah</th>
                                <th>Kelas</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Saldo Akhir</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach($transaksi as $t): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= date('H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                <td><small><code><?= $t['no_transaksi'] ?></code></small></td>
                                <td>
                                    <strong><?= $t['nama_lengkap'] ?></strong><br>
                                    <small class="text-muted"><?= $t['no_rekening'] ?></small>
                                </td>
                                <td><?= $t['kelas'] ?></td>
                                <td>
                                    <?php if($t['jenis_transaksi'] == 'setor'): ?>
                                    <span class="badge bg-success">SETOR</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">TARIK</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= formatRupiah($t['nominal']) ?></td>
                                <td><strong><?= formatRupiah($t['saldo_sesudah']) ?></strong></td>
                                <td><?= $t['petugas'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="6" class="text-end">Total:</th>
                                <th>
                                    <div class="text-success">+ <?= formatRupiah($total_setor) ?></div>
                                    <div class="text-danger">- <?= formatRupiah($total_tarik) ?></div>
                                </th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada transaksi pada tanggal ini.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
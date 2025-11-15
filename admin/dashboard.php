<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Get statistik sederhana
$stats = [
    'total_nasabah' => 0,
    'total_saldo' => 0,
    'transaksi_hari_ini' => 0,
    'setor_hari_ini' => 0
];

$result = $conn->query("SELECT COUNT(*) as total FROM nasabah WHERE status = 'aktif'");
$stats['total_nasabah'] = $result->fetch()['total'];

$result = $conn->query("SELECT SUM(saldo) as total FROM nasabah WHERE status = 'aktif'");
$stats['total_saldo'] = $result->fetch()['total'] ?? 0;

$result = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE()");
$stats['transaksi_hari_ini'] = $result->fetch()['total'];

$result = $conn->query("SELECT SUM(nominal) as total FROM transaksi WHERE DATE(tanggal_transaksi) = CURDATE() AND jenis_transaksi = 'setor'");
$stats['setor_hari_ini'] = $result->fetch()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Buku Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .card-stat {
        border-radius: 10px;
        transition: transform 0.2s;
    }

    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .menu-card {
        transition: all 0.3s;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .menu-card:hover {
        border-color: #0d6efd;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .icon-large {
        font-size: 3rem;
        margin-bottom: 1rem;
    }
    </style>
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark sticky-top shadow">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-piggy-bank"></i> Sistem Buku Tabungan
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="fas fa-user-circle"></i> <?= $_SESSION['nama_lengkap'] ?>
                </span>
                <a href="../logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2><i class="fas fa-tachometer-alt text-primary"></i> Dashboard</h2>
                <p class="text-muted">Selamat datang di Sistem Buku Tabungan El</p>
            </div>
            <div class="text-end">
                <small class="text-muted">
                    <i class="fas fa-calendar"></i> <?= date('l, d F Y') ?><br>
                    <i class="fas fa-clock"></i> <?= date('H:i:s') ?> WIB
                </small>
            </div>
        </div>

        <?php showAlert(); ?>

        <!-- Statistik Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card card-stat bg-primary text-white border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x mb-2 opacity-75"></i>
                        <h5 class="card-title">Total Nasabah</h5>
                        <h2 class="display-4 fw-bold"><?= number_format($stats['total_nasabah']) ?></h2>
                        <small>Nasabah Aktif</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat bg-success text-white border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-wallet fa-3x mb-2 opacity-75"></i>
                        <h5 class="card-title">Total Saldo</h5>
                        <h2 class="fw-bold"><?= formatRupiah($stats['total_saldo']) ?></h2>
                        <small>Saldo Keseluruhan</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat bg-warning text-white border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-exchange-alt fa-3x mb-2 opacity-75"></i>
                        <h5 class="card-title">Transaksi Hari Ini</h5>
                        <h2 class="display-4 fw-bold"><?= number_format($stats['transaksi_hari_ini']) ?></h2>
                        <small>Total Transaksi</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-stat bg-info text-white border-0 h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-arrow-down fa-3x mb-2 opacity-75"></i>
                        <h5 class="card-title">Setoran Hari Ini</h5>
                        <h2 class="fw-bold"><?= formatRupiah($stats['setor_hari_ini']) ?></h2>
                        <small>Total Setoran</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Utama -->
        <div class="card border-0 shadow mb-4">
            <div class="card-header bg-white border-0 pt-3">
                <h4 class="mb-0"><i class="fas fa-th-large text-primary"></i> Menu Utama</h4>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- MASTER DATA -->
                    <div class="col-12">
                        <h6 class="text-muted text-uppercase mb-3"><i class="fas fa-database"></i> Master Data</h6>
                    </div>

                    <!-- Data Nasabah -->
                    <div class="col-md-4">
                        <a href="nasabah/index.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-users icon-large text-primary"></i>
                                    <h5 class="card-title">Data Nasabah</h5>
                                    <p class="card-text text-muted">
                                        Kelola data nasabah, tambah, edit, dan hapus
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Jenis Tabungan -->
                    <div class="col-md-4">
                        <a href="jenis-tabungan/index.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-list icon-large text-info"></i>
                                    <h5 class="card-title">Jenis Tabungan</h5>
                                    <p class="card-text text-muted">
                                        Kelola jenis-jenis tabungan
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- TRANSAKSI -->
                    <div class="col-12 mt-4">
                        <h6 class="text-muted text-uppercase mb-3"><i class="fas fa-exchange-alt"></i> Transaksi</h6>
                    </div>

                    <!-- Setor Tunai -->
                    <div class="col-md-4">
                        <a href="transaksi/setor.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-arrow-down icon-large text-success"></i>
                                    <h5 class="card-title">Setor Tunai</h5>
                                    <p class="card-text text-muted">
                                        Proses transaksi setoran nasabah
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Tarik Tunai -->
                    <div class="col-md-4">
                        <a href="transaksi/tarik.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-arrow-up icon-large text-danger"></i>
                                    <h5 class="card-title">Tarik Tunai</h5>
                                    <p class="card-text text-muted">
                                        Proses transaksi penarikan nasabah
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Mutasi Transaksi -->
                    <div class="col-md-4">
                        <a href="transaksi/mutasi.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-history icon-large text-primary"></i>
                                    <h5 class="card-title">Mutasi Transaksi</h5>
                                    <p class="card-text text-muted">
                                        Lihat mutasi transaksi nasabah
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- LAPORAN -->
                    <div class="col-12 mt-4">
                        <h6 class="text-muted text-uppercase mb-3"><i class="fas fa-chart-bar"></i> Laporan</h6>
                    </div>

                    <!-- Laporan Harian -->
                    <div class="col-md-3">
                        <a href="laporan/harian.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar-day icon-large text-success"></i>
                                    <h6 class="card-title">Laporan Harian</h6>
                                    <p class="card-text text-muted small">
                                        Transaksi per hari
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Laporan Bulanan -->
                    <div class="col-md-3">
                        <a href="laporan/bulanan.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt icon-large text-info"></i>
                                    <h6 class="card-title">Laporan Bulanan</h6>
                                    <p class="card-text text-muted small">
                                        Transaksi per bulan
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Laporan Tahunan -->
                    <div class="col-md-3">
                        <a href="laporan/tahunan.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar icon-large text-primary"></i>
                                    <h6 class="card-title">Laporan Tahunan</h6>
                                    <p class="card-text text-muted small">
                                        Rekap per tahun
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Laporan Transaksi -->
                    <div class="col-md-3">
                        <a href="laporan/transaksi.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-file-alt icon-large text-warning"></i>
                                    <h6 class="card-title">Laporan Transaksi</h6>
                                    <p class="card-text text-muted small">
                                        Semua transaksi
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Laporan Saldo -->
                    <div class="col-md-3">
                        <a href="laporan/saldo.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-money-bill-wave icon-large text-success"></i>
                                    <h6 class="card-title">Laporan Saldo</h6>
                                    <p class="card-text text-muted small">
                                        Saldo semua nasabah
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Cetak Buku Tabungan -->
                    <div class="col-md-3">
                        <a href="nasabah/index.php" class="text-decoration-none">
                            <div class="card menu-card h-100 text-center">
                                <div class="card-body">
                                    <i class="fas fa-print icon-large text-danger"></i>
                                    <h6 class="card-title">Cetak Buku</h6>
                                    <p class="card-text text-muted small">
                                        Cetak buku tabungan
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="card border-0 shadow">
            <div class="card-header bg-white border-0 pt-3">
                <h4 class="mb-0"><i class="fas fa-history text-primary"></i> Transaksi Terbaru</h4>
            </div>
            <div class="card-body">
                <?php
                $query = "SELECT t.*, n.nama_lengkap, n.no_rekening, u.nama_lengkap as petugas
                          FROM transaksi t
                          JOIN nasabah n ON t.id_nasabah = n.id_nasabah
                          JOIN users u ON t.id_petugas = u.id_user
                          ORDER BY t.tanggal_transaksi DESC
                          LIMIT 10";
                $stmt = $conn->query($query);
                $transaksi = $stmt->fetchAll();
                ?>

                <?php if (count($transaksi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>No Transaksi</th>
                                <th>Nasabah</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Saldo Akhir</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transaksi as $t): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                <td><small><code><?= $t['no_transaksi'] ?></code></small></td>
                                <td>
                                    <strong><?= $t['nama_lengkap'] ?></strong><br>
                                    <small class="text-muted"><?= $t['no_rekening'] ?></small>
                                </td>
                                <td>
                                    <?php if($t['jenis_transaksi'] == 'setor'): ?>
                                    <span class="badge bg-success">SETOR</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">TARIK</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?= formatRupiah($t['nominal']) ?></strong></td>
                                <td class="text-primary"><strong><?= formatRupiah($t['saldo_sesudah']) ?></strong></td>
                                <td><small><?= $t['petugas'] ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Belum ada transaksi.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-3 bg-dark text-white text-center">
        <p class="mb-0">© 2025 Sistem Buku Tabungan El. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Update waktu real-time
    setInterval(function() {
        let now = new Date();
        let time = now.toLocaleTimeString('id-ID');
        // Bisa ditambahkan update waktu jika mau
    }, 1000);
    </script>
</body>

</html>
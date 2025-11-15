<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Filter
$no_rekening = isset($_GET['no_rekening']) ? clean($_GET['no_rekening']) : '';
$dari = isset($_GET['dari']) ? clean($_GET['dari']) : date('Y-m-01');
$sampai = isset($_GET['sampai']) ? clean($_GET['sampai']) : date('Y-m-d');

$transaksi = [];
$nasabah = null;

if ($no_rekening) {
    // Get nasabah
    $queryNasabah = "SELECT * FROM nasabah WHERE no_rekening = :no_rekening";
    $stmtNasabah = $conn->prepare($queryNasabah);
    $stmtNasabah->bindParam(':no_rekening', $no_rekening);
    $stmtNasabah->execute();
    $nasabah = $stmtNasabah->fetch();
    
    if ($nasabah) {
        // Get transaksi
        $queryTransaksi = "SELECT t.*, u.nama_lengkap as petugas
                          FROM transaksi t
                          JOIN users u ON t.id_petugas = u.id_user
                          WHERE t.id_nasabah = :id_nasabah
                          AND DATE(t.tanggal_transaksi) BETWEEN :dari AND :sampai
                          ORDER BY t.tanggal_transaksi ASC";
        $stmtTransaksi = $conn->prepare($queryTransaksi);
        $stmtTransaksi->bindParam(':id_nasabah', $nasabah['id_nasabah']);
        $stmtTransaksi->bindParam(':dari', $dari);
        $stmtTransaksi->bindParam(':sampai', $sampai);
        $stmtTransaksi->execute();
        $transaksi = $stmtTransaksi->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutasi Transaksi - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Mutasi Transaksi</li>
            </ol>
        </nav>

        <h2><i class="fas fa-exchange-alt"></i> Mutasi Transaksi Nasabah</h2>

        <!-- Form Filter -->
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">No Rekening</label>
                            <input type="text" class="form-control" name="no_rekening" value="<?= $no_rekening ?>"
                                required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" class="form-control" name="dari" value="<?= $dari ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="sampai" value="<?= $sampai ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php if ($nasabah): ?>
        <!-- Data Nasabah -->
        <div class="card mt-3">
            <div class="card-header bg-info text-white">
                <h5><i class="fas fa-user"></i> Data Nasabah</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="150">No Rekening</th>
                                <td>: <?= $nasabah['no_rekening'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td>: <?= $nasabah['nama_lengkap'] ?></td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>: <?= $nasabah['kelas'] ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <th width="150">NIS</th>
                                <td>: <?= $nasabah['nis'] ?></td>
                            </tr>
                            <tr>
                                <th>Saldo</th>
                                <td>: <strong class="text-success"><?= formatRupiah($nasabah['saldo']) ?></strong></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>: <span class="badge bg-success"><?= $nasabah['status'] ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Mutasi -->
        <div class="card mt-3">
            <div class="card-header bg-primary text-white d-flex justify-content-between">
                <h5><i class="fas fa-list"></i> Daftar Transaksi</h5>
                <small>Periode: <?= date('d/m/Y', strtotime($dari)) ?> -
                    <?= date('d/m/Y', strtotime($sampai)) ?></small>
            </div>
            <div class="card-body">
                <?php if (count($transaksi) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>No Transaksi</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Saldo Awal</th>
                                <th>Saldo Akhir</th>
                                <th>Keterangan</th>
                                <th>Petugas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            $total_setor = 0;
                            $total_tarik = 0;
                            foreach($transaksi as $t): 
                                if ($t['jenis_transaksi'] == 'setor') {
                                    $total_setor += $t['nominal'];
                                } else {
                                    $total_tarik += $t['nominal'];
                                }
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
                                <td><small><code><?= $t['no_transaksi'] ?></code></small></td>
                                <td>
                                    <?php if($t['jenis_transaksi'] == 'setor'): ?>
                                    <span class="badge bg-success">SETOR</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">TARIK</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= formatRupiah($t['nominal']) ?></td>
                                <td><?= formatRupiah($t['saldo_sebelum']) ?></td>
                                <td><strong><?= formatRupiah($t['saldo_sesudah']) ?></strong></td>
                                <td><?= $t['keterangan'] ?: '-' ?></td>
                                <td><?= $t['petugas'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Total:</th>
                                <th>
                                    <div class="text-success">Setor: <?= formatRupiah($total_setor) ?></div>
                                    <div class="text-danger">Tarik: <?= formatRupiah($total_tarik) ?></div>
                                </th>
                                <th colspan="4"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada transaksi pada periode ini.
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php elseif ($no_rekening): ?>
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i> Nasabah dengan no rekening <strong><?= $no_rekening ?></strong>
            tidak ditemukan!
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Filter
$dari = isset($_GET['dari']) ? clean($_GET['dari']) : date('Y-m-01');
$sampai = isset($_GET['sampai']) ? clean($_GET['sampai']) : date('Y-m-d');
$jenis = isset($_GET['jenis']) ? clean($_GET['jenis']) : '';

// Build query
$query = "SELECT t.*, n.nama_lengkap, n.no_rekening, n.kelas, u.nama_lengkap as petugas
          FROM transaksi t
          JOIN nasabah n ON t.id_nasabah = n.id_nasabah
          JOIN users u ON t.id_petugas = u.id_user
          WHERE DATE(t.tanggal_transaksi) BETWEEN :dari AND :sampai";

if ($jenis) {
    $query .= " AND t.jenis_transaksi = :jenis";
}

$query .= " ORDER BY t.tanggal_transaksi DESC";

$stmt = $conn->prepare($query);
$stmt->bindParam(':dari', $dari);
$stmt->bindParam(':sampai', $sampai);
if ($jenis) {
    $stmt->bindParam(':jenis', $jenis);
}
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
    <title>Laporan Transaksi - Sistem Buku Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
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
                <li class="breadcrumb-item active">Laporan Transaksi</li>
            </ol>
        </nav>

        <h2><i class="fas fa-file-alt"></i> Laporan Transaksi</h2>

        <!-- Filter -->
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" name="dari" value="<?= $dari ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" name="sampai" value="<?= $sampai ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Jenis Transaksi</label>
                        <select class="form-select" name="jenis">
                            <option value="">Semua</option>
                            <option value="setor" <?= $jenis == 'setor' ? 'selected' : '' ?>>Setor</option>
                            <option value="tarik" <?= $jenis == 'tarik' ? 'selected' : '' ?>>Tarik</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                        </div>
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
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> Daftar Transaksi</h5>
                <button onclick="window.print()" class="btn btn-sm btn-light">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
            <div class="card-body">
                <?php if (count($transaksi) > 0): ?>
                <div class="table-responsive">
                    <table id="tableTransaksi" class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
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
                                <td><?= date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])) ?></td>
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
                    <i class="fas fa-info-circle"></i> Tidak ada transaksi pada periode ini.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#tableTransaksi').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 25,
            "order": [
                [1, 'desc']
            ]
        });
    });
    </script>
</body>

</html>
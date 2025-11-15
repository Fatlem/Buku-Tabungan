<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Filter
$status = isset($_GET['status']) ? clean($_GET['status']) : 'aktif';
$id_jenis = isset($_GET['id_jenis']) ? intval($_GET['id_jenis']) : 0;

// Get jenis tabungan untuk filter
$query_jenis = "SELECT * FROM jenis_tabungan ORDER BY nama_jenis ASC";
$stmt_jenis = $conn->query($query_jenis);
$jenis_tabungan = $stmt_jenis->fetchAll();

// Build query nasabah
$query = "SELECT n.*, jt.nama_jenis 
          FROM nasabah n 
          JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
          WHERE n.status = :status";

if ($id_jenis > 0) {
    $query .= " AND n.id_jenis_tabungan = :id_jenis";
}

$query .= " ORDER BY n.saldo DESC";

$stmt = $conn->prepare($query);
$stmt->bindParam(':status', $status);
if ($id_jenis > 0) {
    $stmt->bindParam(':id_jenis', $id_jenis);
}
$stmt->execute();
$nasabah_list = $stmt->fetchAll();

// Hitung total
$total_nasabah = count($nasabah_list);
$total_saldo = 0;
foreach ($nasabah_list as $n) {
    $total_saldo += $n['saldo'];
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saldo - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Laporan Saldo</li>
            </ol>
        </nav>

        <h2><i class="fas fa-wallet"></i> Laporan Saldo Nasabah</h2>

        <!-- Filter -->
        <div class="card mt-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Status Nasabah</label>
                        <select class="form-select" name="status" required>
                            <option value="aktif" <?= $status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                            <option value="nonaktif" <?= $status == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Tabungan</label>
                        <select class="form-select" name="id_jenis">
                            <option value="0">Semua Jenis</option>
                            <?php foreach($jenis_tabungan as $jenis): ?>
                            <option value="<?= $jenis['id_jenis'] ?>"
                                <?= $id_jenis == $jenis['id_jenis'] ? 'selected' : '' ?>>
                                <?= $jenis['nama_jenis'] ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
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
            <div class="col-md-6">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <h5>Total Nasabah</h5>
                        <h2><?= number_format($total_nasabah) ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <h5>Total Saldo</h5>
                        <h2><?= formatRupiah($total_saldo) ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="card mt-3">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> Daftar Saldo Nasabah</h5>
                <button onclick="window.print()" class="btn btn-sm btn-light">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
            <div class="card-body">
                <?php if ($total_nasabah > 0): ?>
                <div class="table-responsive">
                    <table id="tableSaldo" class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>No Rekening</th>
                                <th>NIS</th>
                                <th>Nama Nasabah</th>
                                <th>Kelas</th>
                                <th>Jenis Tabungan</th>
                                <th>Saldo</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach($nasabah_list as $n): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $n['no_rekening'] ?></strong></td>
                                <td><?= $n['nis'] ?></td>
                                <td><?= $n['nama_lengkap'] ?></td>
                                <td><?= $n['kelas'] ?></td>
                                <td><span class="badge bg-info"><?= $n['nama_jenis'] ?></span></td>
                                <td><strong class="text-success"><?= formatRupiah($n['saldo']) ?></strong></td>
                                <td>
                                    <a href="cetak_buku.php?id=<?= $n['id_nasabah'] ?>" class="btn btn-sm btn-primary"
                                        target="_blank" title="Cetak Buku Tabungan">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="6" class="text-end">TOTAL SALDO:</th>
                                <th colspan="2"><strong class="text-success"><?= formatRupiah($total_saldo) ?></strong>
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> Tidak ada data nasabah.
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
        $('#tableSaldo').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 25,
            "order": [
                [6, 'desc']
            ]
        });
    });
    </script>
</body>

</html>
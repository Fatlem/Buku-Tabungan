<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$id_nasabah = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_nasabah == 0) {
    header("Location: index.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get data nasabah
$query = "SELECT n.*, jt.nama_jenis, jt.minimal_setor, jt.minimal_saldo
          FROM nasabah n
          LEFT JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
          WHERE n.id_nasabah = :id_nasabah";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id_nasabah', $id_nasabah);
$stmt->execute();
$nasabah = $stmt->fetch();

if (!$nasabah) {
    setAlert('error', 'Data nasabah tidak ditemukan!');
    header("Location: index.php");
    exit();
}

// Get transaksi terakhir
$query_transaksi = "SELECT t.*, u.nama_lengkap as petugas
                    FROM transaksi t
                    JOIN users u ON t.id_petugas = u.id_user
                    WHERE t.id_nasabah = :id_nasabah
                    ORDER BY t.tanggal_transaksi DESC
                    LIMIT 10";
$stmt_transaksi = $conn->prepare($query_transaksi);
$stmt_transaksi->bindParam(':id_nasabah', $id_nasabah);
$stmt_transaksi->execute();
$transaksi = $stmt_transaksi->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nasabah - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item"><a href="index.php">Data Nasabah</a></li>
                <li class="breadcrumb-item active">Detail Nasabah</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="fas fa-user"></i> Detail Nasabah</h2>
            <div>
                <a href="edit.php?id=<?= $nasabah['id_nasabah'] ?>" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        <img src="../../uploads/nasabah/<?= $nasabah['foto'] ?>" alt="Foto"
                            class="img-fluid rounded-circle mb-3"
                            style="width: 150px; height: 150px; object-fit: cover;"
                            onerror="this.src='../../uploads/nasabah/default.jpg'">
                        <h4><?= $nasabah['nama_lengkap'] ?></h4>
                        <p class="text-muted"><?= $nasabah['no_rekening'] ?></p>

                        <?php if($nasabah['status'] == 'aktif'): ?>
                        <span class="badge bg-success">Aktif</span>
                        <?php else: ?>
                        <span class="badge bg-danger">Non-Aktif</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-body">
                        <h5 class="card-title">Saldo</h5>
                        <h2 class="text-success"><?= formatRupiah($nasabah['saldo']) ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5><i class="fas fa-info-circle"></i> Informasi Nasabah</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="200">No Rekening</th>
                                <td><strong><?= $nasabah['no_rekening'] ?></strong></td>
                            </tr>
                            <tr>
                                <th>NIS</th>
                                <td><?= $nasabah['nis'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td><?= $nasabah['nama_lengkap'] ?></td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td><?= $nasabah['kelas'] ?></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td><?= $nasabah['alamat'] ?></td>
                            </tr>
                            <tr>
                                <th>Nama Wali</th>
                                <td><?= $nasabah['nama_wali'] ?></td>
                            </tr>
                            <tr>
                                <th>No HP Wali</th>
                                <td><?= $nasabah['no_hp'] ?></td>
                            </tr>
                            <tr>
                                <th>Jenis Tabungan</th>
                                <td>
                                    <strong><?= $nasabah['nama_jenis'] ?></strong><br>
                                    <small class="text-muted">
                                        Min. Setor: <?= formatRupiah($nasabah['minimal_setor']) ?> |
                                        Min. Saldo: <?= formatRupiah($nasabah['minimal_saldo']) ?>
                                    </small>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Buka</th>
                                <td><?= date('d F Y', strtotime($nasabah['tanggal_buka'])) ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php if($nasabah['status'] == 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-history"></i> Transaksi Terakhir</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($transaksi) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>No Transaksi</th>
                                        <th>Jenis</th>
                                        <th>Nominal</th>
                                        <th>Saldo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($transaksi as $t): ?>
                                    <tr>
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
                                        <td><strong><?= formatRupiah($t['saldo_sesudah']) ?></strong></td>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
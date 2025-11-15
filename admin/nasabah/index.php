<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Get semua nasabah dengan join jenis tabungan
$query = "SELECT n.*, jt.nama_jenis 
          FROM nasabah n 
          LEFT JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
          ORDER BY n.created_at DESC";
$stmt = $conn->query($query);
$nasabah_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nasabah - Sistem Buku Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
</head>

<body>
    <!-- Navbar -->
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

    <div class="container-fluid mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Data Nasabah</li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="fas fa-users"></i> Data Nasabah</h2>
            <a href="tambah.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Nasabah Baru
            </a>
        </div>

        <?php showAlert(); ?>

        <!-- Tabel Nasabah -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tableNasabah" class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>No Rekening</th>
                                <th>NIS</th>
                                <th>Nama Lengkap</th>
                                <th>Kelas</th>
                                <th>Jenis Tabungan</th>
                                <th>Saldo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach($nasabah_list as $nasabah): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <img src="../../uploads/nasabah/<?= $nasabah['foto'] ?>" alt="Foto"
                                        class="rounded-circle" width="40" height="40"
                                        onerror="this.src='../../uploads/nasabah/default.jpg'">
                                </td>
                                <td><strong><?= $nasabah['no_rekening'] ?></strong></td>
                                <td><?= $nasabah['nis'] ?></td>
                                <td><?= $nasabah['nama_lengkap'] ?></td>
                                <td><?= $nasabah['kelas'] ?></td>
                                <td>
                                    <span class="badge bg-info"><?= $nasabah['nama_jenis'] ?></span>
                                </td>
                                <td><strong class="text-success"><?= formatRupiah($nasabah['saldo']) ?></strong></td>
                                <td>
                                    <?php if($nasabah['status'] == 'aktif'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                    <span class="badge bg-danger">Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="edit.php?id=<?= $nasabah['id_nasabah'] ?>" class="btn btn-warning"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="detail.php?id=<?= $nasabah['id_nasabah'] ?>" class="btn btn-info"
                                            title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="hapus.php?id=<?= $nasabah['id_nasabah'] ?>" class="btn btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus nasabah ini?')"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#tableNasabah').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/id.json"
            },
            "pageLength": 25,
            "order": [
                [0, 'asc']
            ]
        });
    });
    </script>
</body>

</html>
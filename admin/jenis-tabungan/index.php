<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Get semua jenis tabungan
$query = "SELECT * FROM jenis_tabungan ORDER BY nama_jenis ASC";
$stmt = $conn->query($query);
$jenis_list = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jenis Tabungan - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Jenis Tabungan</li>
            </ol>
        </nav>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2><i class="fas fa-list"></i> Jenis Tabungan</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Jenis Tabungan
            </button>
        </div>

        <?php showAlert(); ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Nama Jenis Tabungan</th>
                                <th>Minimal Setor</th>
                                <th>Minimal Saldo</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            foreach($jenis_list as $jenis): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><strong><?= $jenis['nama_jenis'] ?></strong></td>
                                <td><?= formatRupiah($jenis['minimal_setor']) ?></td>
                                <td><?= formatRupiah($jenis['minimal_saldo']) ?></td>
                                <td><?= $jenis['keterangan'] ?></td>
                                <td>
                                    <button class="btn btn-warning btn-sm"
                                        onclick="editJenis(<?= htmlspecialchars(json_encode($jenis)) ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="hapus.php?id=<?= $jenis['id_jenis'] ?>" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="tambah.php">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Jenis Tabungan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Jenis Tabungan</label>
                            <input type="text" class="form-control" name="nama_jenis" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Minimal Setor</label>
                            <input type="number" class="form-control" name="minimal_setor" value="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Minimal Saldo</label>
                            <input type="number" class="form-control" name="minimal_saldo" value="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="edit.php">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Jenis Tabungan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_jenis" id="edit_id_jenis">
                        <div class="mb-3">
                            <label class="form-label">Nama Jenis Tabungan</label>
                            <input type="text" class="form-control" name="nama_jenis" id="edit_nama_jenis" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Minimal Setor</label>
                            <input type="number" class="form-control" name="minimal_setor" id="edit_minimal_setor"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Minimal Saldo</label>
                            <input type="number" class="form-control" name="minimal_saldo" id="edit_minimal_saldo"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" id="edit_keterangan" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editJenis(data) {
        document.getElementById('edit_id_jenis').value = data.id_jenis;
        document.getElementById('edit_nama_jenis').value = data.nama_jenis;
        document.getElementById('edit_minimal_setor').value = data.minimal_setor;
        document.getElementById('edit_minimal_saldo').value = data.minimal_saldo;
        document.getElementById('edit_keterangan').value = data.keterangan;

        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }
    </script>
</body>

</html>
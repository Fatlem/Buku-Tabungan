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
$query = "SELECT * FROM nasabah WHERE id_nasabah = :id_nasabah";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id_nasabah', $id_nasabah);
$stmt->execute();
$nasabah = $stmt->fetch();

if (!$nasabah) {
    setAlert('error', 'Data nasabah tidak ditemukan!');
    header("Location: index.php");
    exit();
}

// Get jenis tabungan
$query_jenis = "SELECT * FROM jenis_tabungan ORDER BY nama_jenis ASC";
$stmt_jenis = $conn->query($query_jenis);
$jenis_tabungan = $stmt_jenis->fetchAll();

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = clean($_POST['nis']);
    $nama_lengkap = clean($_POST['nama_lengkap']);
    $kelas = clean($_POST['kelas']);
    $alamat = clean($_POST['alamat']);
    $no_hp = clean($_POST['no_hp']);
    $nama_wali = clean($_POST['nama_wali']);
    $id_jenis_tabungan = intval($_POST['id_jenis_tabungan']);
    $status = clean($_POST['status']);
    
    // Handle upload foto
    $foto = $nasabah['foto'];
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $fileTmp = $_FILES['foto']['tmp_name'];
        $fileSize = $_FILES['foto']['size'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($fileExt, $allowed) && $fileSize <= 2097152) {
            $newFilename = uniqid() . '.' . $fileExt;
            $uploadPath = '../../uploads/nasabah/' . $newFilename;
            
            if (move_uploaded_file($fileTmp, $uploadPath)) {
                // Hapus foto lama jika bukan default
                if ($nasabah['foto'] != 'default.jpg' && file_exists('../../uploads/nasabah/' . $nasabah['foto'])) {
                    unlink('../../uploads/nasabah/' . $nasabah['foto']);
                }
                $foto = $newFilename;
            }
        }
    }
    
    try {
        $query = "UPDATE nasabah SET 
                  nis = :nis, 
                  nama_lengkap = :nama_lengkap, 
                  kelas = :kelas, 
                  alamat = :alamat, 
                  no_hp = :no_hp, 
                  nama_wali = :nama_wali, 
                  id_jenis_tabungan = :id_jenis_tabungan, 
                  foto = :foto,
                  status = :status
                  WHERE id_nasabah = :id_nasabah";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':nama_lengkap', $nama_lengkap);
        $stmt->bindParam(':kelas', $kelas);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':no_hp', $no_hp);
        $stmt->bindParam(':nama_wali', $nama_wali);
        $stmt->bindParam(':id_jenis_tabungan', $id_jenis_tabungan);
        $stmt->bindParam(':foto', $foto);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id_nasabah', $id_nasabah);
        
        if ($stmt->execute()) {
            setAlert('success', 'Data nasabah berhasil diupdate!');
            header("Location: detail.php?id=" . $id_nasabah);
            exit();
        }
    } catch (Exception $e) {
        setAlert('error', 'Gagal mengupdate nasabah: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nasabah - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Edit Nasabah</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h4><i class="fas fa-user-edit"></i> Form Edit Nasabah</h4>
                    </div>
                    <div class="card-body">
                        <?php showAlert(); ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIS</label>
                                    <input type="text" class="form-control" name="nis" value="<?= $nasabah['nis'] ?>"
                                        required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_lengkap"
                                        value="<?= $nasabah['nama_lengkap'] ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kelas</label>
                                    <select class="form-select" name="kelas" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php for($i=1; $i<=6; $i++): ?>
                                        <option value="<?= $i ?>A" <?= $nasabah['kelas'] == $i.'A' ? 'selected' : '' ?>>
                                            <?= $i ?> A</option>
                                        <option value="<?= $i ?>B" <?= $nasabah['kelas'] == $i.'B' ? 'selected' : '' ?>>
                                            <?= $i ?> B</option>
                                        <option value="<?= $i ?>C" <?= $nasabah['kelas'] == $i.'C' ? 'selected' : '' ?>>
                                            <?= $i ?> C</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Tabungan</label>
                                    <select class="form-select" name="id_jenis_tabungan" required>
                                        <?php foreach($jenis_tabungan as $jenis): ?>
                                        <option value="<?= $jenis['id_jenis'] ?>"
                                            <?= $nasabah['id_jenis_tabungan'] == $jenis['id_jenis'] ? 'selected' : '' ?>>
                                            <?= $jenis['nama_jenis'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat"
                                    rows="3"><?= $nasabah['alamat'] ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Wali</label>
                                    <input type="text" class="form-control" name="nama_wali"
                                        value="<?= $nasabah['nama_wali'] ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No HP Wali</label>
                                    <input type="text" class="form-control" name="no_hp"
                                        value="<?= $nasabah['no_hp'] ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" name="status" required>
                                        <option value="aktif" <?= $nasabah['status'] == 'aktif' ? 'selected' : '' ?>>
                                            Aktif</option>
                                        <option value="nonaktif"
                                            <?= $nasabah['status'] == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload Foto Baru (Opsional)</label>
                                    <input type="file" class="form-control" name="foto" accept="image/*">
                                    <small class="text-muted">Foto saat ini: <?= $nasabah['foto'] ?></small>
                                </div>
                            </div>

                            <div class="alert alert-warning">
                                <strong><i class="fas fa-exclamation-triangle"></i> Perhatian:</strong>
                                <ul class="mb-0">
                                    <li>No Rekening tidak bisa diubah</li>
                                    <li>Saldo tidak bisa diubah melalui form ini</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning btn-lg">
                                    <i class="fas fa-save"></i> Update Data Nasabah
                                </button>
                                <a href="detail.php?id=<?= $id_nasabah ?>" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
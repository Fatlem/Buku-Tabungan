<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Get jenis tabungan untuk dropdown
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
    $tanggal_buka = date('Y-m-d');
    
    // Generate nomor rekening otomatis
    $no_rekening = 'REK' . date('ym') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Handle upload foto
    $foto = 'default.jpg';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto']['name'];
        $fileTmp = $_FILES['foto']['tmp_name'];
        $fileSize = $_FILES['foto']['size'];
        $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($fileExt, $allowed) && $fileSize <= 2097152) { // 2MB
            $newFilename = uniqid() . '.' . $fileExt;
            $uploadPath = '../../uploads/nasabah/' . $newFilename;
            
            if (move_uploaded_file($fileTmp, $uploadPath)) {
                $foto = $newFilename;
            }
        }
    }
    
    try {
        // Insert nasabah
        $query = "INSERT INTO nasabah 
                  (no_rekening, nis, nama_lengkap, kelas, alamat, no_hp, nama_wali, 
                   id_jenis_tabungan, saldo, tanggal_buka, foto, status) 
                  VALUES 
                  (:no_rekening, :nis, :nama_lengkap, :kelas, :alamat, :no_hp, :nama_wali, 
                   :id_jenis_tabungan, 0, :tanggal_buka, :foto, 'aktif')";
        
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':no_rekening', $no_rekening);
        $stmt->bindParam(':nis', $nis);
        $stmt->bindParam(':nama_lengkap', $nama_lengkap);
        $stmt->bindParam(':kelas', $kelas);
        $stmt->bindParam(':alamat', $alamat);
        $stmt->bindParam(':no_hp', $no_hp);
        $stmt->bindParam(':nama_wali', $nama_wali);
        $stmt->bindParam(':id_jenis_tabungan', $id_jenis_tabungan);
        $stmt->bindParam(':tanggal_buka', $tanggal_buka);
        $stmt->bindParam(':foto', $foto);
        
        if ($stmt->execute()) {
            setAlert('success', 'Nasabah berhasil ditambahkan! No Rekening: ' . $no_rekening);
            header("Location: index.php");
            exit();
        }
    } catch (Exception $e) {
        setAlert('error', 'Gagal menambahkan nasabah: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nasabah - Sistem Buku Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="index.php">Data Nasabah</a></li>
                <li class="breadcrumb-item active">Tambah Nasabah</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4><i class="fas fa-user-plus"></i> Form Tambah Nasabah Baru</h4>
                    </div>
                    <div class="card-body">
                        <?php showAlert(); ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">NIS <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nis" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_lengkap" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Kelas <span class="text-danger">*</span></label>
                                    <select class="form-select" name="kelas" required>
                                        <option value="">-- Pilih Kelas --</option>
                                        <?php for($i=1; $i<=6; $i++): ?>
                                        <option value="<?= $i ?>A"><?= $i ?> A</option>
                                        <option value="<?= $i ?>B"><?= $i ?> B</option>
                                        <option value="<?= $i ?>C"><?= $i ?> C</option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Jenis Tabungan <span class="text-danger">*</span></label>
                                    <select class="form-select" name="id_jenis_tabungan" required>
                                        <option value="">-- Pilih Jenis Tabungan --</option>
                                        <?php foreach($jenis_tabungan as $jenis): ?>
                                        <option value="<?= $jenis['id_jenis'] ?>">
                                            <?= $jenis['nama_jenis'] ?> (Min. Setor:
                                            <?= formatRupiah($jenis['minimal_setor']) ?>)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3"></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Wali</label>
                                    <input type="text" class="form-control" name="nama_wali">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No HP Wali</label>
                                    <input type="text" class="form-control" name="no_hp" placeholder="08xxxxxxxxxxxx">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Upload Foto (Opsional)</label>
                                <input type="file" class="form-control" name="foto" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, GIF. Maksimal 2MB</small>
                            </div>

                            <div class="alert alert-info">
                                <strong><i class="fas fa-info-circle"></i> Info:</strong>
                                <ul class="mb-0">
                                    <li>Nomor rekening akan digenerate otomatis</li>
                                    <li>Saldo awal akan dimulai dari Rp 0</li>
                                    <li>Status nasabah otomatis "Aktif"</li>
                                </ul>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Simpan Nasabah
                                </button>
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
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
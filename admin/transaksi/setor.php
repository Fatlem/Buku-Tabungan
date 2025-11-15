<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

requireLogin();

$database = new Database();
$conn = $database->getConnection();

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_rekening = clean($_POST['no_rekening']);
    $nominal = floatval($_POST['nominal']);
    $keterangan = clean($_POST['keterangan']);
    
    if ($nominal <= 0) {
        setAlert('error', 'Nominal harus lebih dari 0!');
    } else {
        try {
            $conn->beginTransaction();
            
            // Cek nasabah
            $queryNasabah = "SELECT n.*, jt.minimal_setor 
                            FROM nasabah n 
                            JOIN jenis_tabungan jt ON n.id_jenis_tabungan = jt.id_jenis
                            WHERE n.no_rekening = :no_rekening AND n.status = 'aktif' 
                            LIMIT 1";
            $stmtNasabah = $conn->prepare($queryNasabah);
            $stmtNasabah->bindParam(':no_rekening', $no_rekening);
            $stmtNasabah->execute();
            
            if ($stmtNasabah->rowCount() == 0) {
                throw new Exception("Nasabah tidak ditemukan atau tidak aktif!");
            }
            
            $nasabah = $stmtNasabah->fetch();
            
            // Validasi minimal setor
            if ($nominal < $nasabah['minimal_setor']) {
                throw new Exception("Minimal setoran adalah " . formatRupiah($nasabah['minimal_setor']));
            }
            
            // Hitung saldo
            $saldo_sebelum = $nasabah['saldo'];
            $saldo_sesudah = $saldo_sebelum + $nominal;
            
            // Generate nomor transaksi
            $no_transaksi = generateNoTransaksi();
            $tanggal_transaksi = date('Y-m-d H:i:s');
            
            // Insert transaksi
            $queryTransaksi = "INSERT INTO transaksi 
                (no_transaksi, id_nasabah, tanggal_transaksi, jenis_transaksi, 
                 nominal, saldo_sebelum, saldo_sesudah, keterangan, id_petugas) 
                VALUES 
                (:no_transaksi, :id_nasabah, :tanggal_transaksi, 'setor', 
                 :nominal, :saldo_sebelum, :saldo_sesudah, :keterangan, :id_petugas)";
            
            $stmtTransaksi = $conn->prepare($queryTransaksi);
            $stmtTransaksi->bindParam(':no_transaksi', $no_transaksi);
            $stmtTransaksi->bindParam(':id_nasabah', $nasabah['id_nasabah']);
            $stmtTransaksi->bindParam(':tanggal_transaksi', $tanggal_transaksi);
            $stmtTransaksi->bindParam(':nominal', $nominal);
            $stmtTransaksi->bindParam(':saldo_sebelum', $saldo_sebelum);
            $stmtTransaksi->bindParam(':saldo_sesudah', $saldo_sesudah);
            $stmtTransaksi->bindParam(':keterangan', $keterangan);
            $stmtTransaksi->bindParam(':id_petugas', $_SESSION['id_user']);
            $stmtTransaksi->execute();
            
            // Update saldo nasabah
            $queryUpdate = "UPDATE nasabah SET saldo = :saldo WHERE id_nasabah = :id_nasabah";
            $stmtUpdate = $conn->prepare($queryUpdate);
            $stmtUpdate->bindParam(':saldo', $saldo_sesudah);
            $stmtUpdate->bindParam(':id_nasabah', $nasabah['id_nasabah']);
            $stmtUpdate->execute();
            
            $conn->commit();
            
            setAlert('success', 'Transaksi setor berhasil! No Transaksi: ' . $no_transaksi);
            $_SESSION['last_transaction'] = $no_transaksi;
            
        } catch (Exception $e) {
            $conn->rollBack();
            setAlert('error', 'Error: ' . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setor Tunai - Sistem Buku Tabungan</title>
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
                <li class="breadcrumb-item active">Setor Tunai</li>
            </ol>
        </nav>

        <h2><i class="fas fa-arrow-down text-success"></i> Transaksi Setor Tunai</h2>

        <?php showAlert(); ?>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5><i class="fas fa-plus-circle"></i> Form Setor Tunai</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="formSetor">
                            <div class="mb-3">
                                <label class="form-label">No Rekening <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="no_rekening" id="no_rekening"
                                        required>
                                    <button class="btn btn-primary" type="button" id="btnCari">
                                        <i class="fas fa-search"></i> Cari
                                    </button>
                                </div>
                            </div>

                            <div id="dataNasabah" style="display: none;">
                                <div class="alert alert-info">
                                    <h5>Data Nasabah:</h5>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td width="150">Nama</td>
                                            <td>: <strong id="nama_nasabah"></strong></td>
                                        </tr>
                                        <tr>
                                            <td>NIS</td>
                                            <td>: <span id="nis"></span></td>
                                        </tr>
                                        <tr>
                                            <td>Kelas</td>
                                            <td>: <span id="kelas"></span></td>
                                        </tr>
                                        <tr>
                                            <td>Saldo Sekarang</td>
                                            <td>: <strong class="text-primary" id="saldo"></strong></td>
                                        </tr>
                                    </table>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Nominal Setor <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control" name="nominal" id="nominal" required
                                            min="0" step="1000">
                                    </div>
                                    <small class="text-muted">Minimal setor: <span id="min_setor">-</span></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Keterangan</label>
                                    <textarea class="form-control" name="keterangan" rows="2"></textarea>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-save"></i> Proses Setor Tunai
                                    </button>
                                    <a href="../dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-info-circle"></i> Petunjuk</h5>
                        <ol>
                            <li>Masukkan nomor rekening nasabah</li>
                            <li>Klik tombol "Cari" untuk validasi</li>
                            <li>Masukkan nominal setoran</li>
                            <li>Klik "Proses Setor Tunai"</li>
                            <li>Cetak bukti untuk nasabah</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <script>
    $(document).ready(function() {
        $('#btnCari').click(function() {
            var no_rekening = $('#no_rekening').val();

            if (no_rekening == '') {
                alert('Masukkan nomor rekening!');
                return;
            }

            $.ajax({
                url: 'ajax/cari_nasabah.php',
                method: 'POST',
                data: {
                    no_rekening: no_rekening
                },
                dataType: 'json',
                success: function(response) {
                    if (response.status == 'success') {
                        $('#nama_nasabah').text(response.data.nama_lengkap);
                        $('#nis').text(response.data.nis);
                        $('#kelas').text(response.data.kelas);
                        $('#saldo').text('Rp ' + formatNumber(response.data.saldo));
                        $('#min_setor').text('Rp ' + formatNumber(response.data
                            .minimal_setor));
                        $('#nominal').attr('min', response.data.minimal_setor);
                        $('#dataNasabah').slideDown();
                    } else {
                        alert(response.message);
                        $('#dataNasabah').slideUp();
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat mencari data!');
                }
            });
        });

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        $('#formSetor').submit(function(e) {
            return confirm('Yakin proses transaksi setor tunai?');
        });
    });
    </script>
</body>

</html>
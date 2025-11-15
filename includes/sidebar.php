<?php
// Determine active menu
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

function isActive($page, $dir = '') {
    global $current_page, $current_dir;
    if ($dir && $current_dir == $dir) return 'active';
    if ($current_page == $page) return 'active';
    return '';
}
?>

<!-- Sidebar -->
<div class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('dashboard.php') ?>" href="<?= $base_url ?>admin/dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>

            <!-- Divider -->
            <hr class="my-2">
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>MASTER DATA</span>
            </h6>

            <!-- Nasabah -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('', 'nasabah') ?>" href="<?= $base_url ?>admin/nasabah/index.php">
                    <i class="fas fa-users"></i> Data Nasabah
                </a>
            </li>

            <!-- Jenis Tabungan -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('', 'jenis-tabungan') ?>"
                    href="<?= $base_url ?>admin/jenis-tabungan/index.php">
                    <i class="fas fa-list"></i> Jenis Tabungan
                </a>
            </li>

            <!-- Divider -->
            <hr class="my-2">
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>TRANSAKSI</span>
            </h6>

            <!-- Setor Tunai -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('setor.php') ?>" href="<?= $base_url ?>admin/transaksi/setor.php">
                    <i class="fas fa-arrow-down text-success"></i> Setor Tunai
                </a>
            </li>

            <!-- Tarik Tunai -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('tarik.php') ?>" href="<?= $base_url ?>admin/transaksi/tarik.php">
                    <i class="fas fa-arrow-up text-danger"></i> Tarik Tunai
                </a>
            </li>

            <!-- Mutasi -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('mutasi.php') ?>" href="<?= $base_url ?>admin/transaksi/mutasi.php">
                    <i class="fas fa-exchange-alt"></i> Mutasi Transaksi
                </a>
            </li>

            <!-- Divider -->
            <hr class="my-2">
            <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
                <span>LAPORAN</span>
            </h6>

            <!-- Laporan Harian -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('harian.php') ?>" href="<?= $base_url ?>admin/laporan/harian.php">
                    <i class="fas fa-calendar-day"></i> Laporan Harian
                </a>
            </li>

            <!-- Laporan Bulanan -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('bulanan.php') ?>" href="<?= $base_url ?>admin/laporan/bulanan.php">
                    <i class="fas fa-calendar-alt"></i> Laporan Bulanan
                </a>
            </li>

            <!-- Laporan Tahunan -->
            <li class="nav-item">
                <a class="nav-link <?= isActive('tahunan.php') ?>" href="<?= $base_url ?>admin/laporan/tahunan.php">
                    <i class="fas fa-calendar"></i> Laporan Tahunan
                </a>
            </li>

            <!-- Divider -->
            <hr class="my-2">

            <!-- Logout -->
            <li class="nav-item">
                <a class="nav-link text-danger" href="<?= $base_url ?>logout.php"
                    onclick="return confirm('Yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
.sidebar {
    position: fixed;
    top: 56px;
    bottom: 0;
    left: 0;
    z-index: 100;
    padding: 0;
    box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1);
    overflow-y: auto;
}

.sidebar .nav-link {
    font-weight: 500;
    color: #333;
    padding: 0.75rem 1rem;
    border-left: 3px solid transparent;
}

.sidebar .nav-link:hover {
    background-color: #e9ecef;
    color: #0d6efd;
}

.sidebar .nav-link.active {
    color: #0d6efd;
    background-color: #e7f1ff;
    border-left-color: #0d6efd;
}

.sidebar .nav-link i {
    margin-right: 0.5rem;
    width: 20px;
    text-align: center;
}

.sidebar-heading {
    font-size: .75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
</style>
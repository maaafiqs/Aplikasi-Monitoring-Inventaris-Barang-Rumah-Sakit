<?php
// Ambil nama file saat ini untuk menentukan menu aktif
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div id="sidebar" class="d-flex flex-column flex-shrink-0 p-3 min-vh-100" style="width: 250px; background-color: #6A0DAD; color: white; transition: width 0.3s;">
    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-hospital-user me-2"></i>
        <span class="fs-4 sidebar-text">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="dashboard.php" class="nav-link text-white <?= ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <i class="fas fa-home me-2"></i> <span class="sidebar-text">Home</span>
            </a>
        </li>
        <li>
            <a href="barang.php" class="nav-link text-white <?= ($current_page == 'barang.php') ? 'active' : ''; ?>">
                <i class="fas fa-box-open me-2"></i> <span class="sidebar-text">Data Barang</span>
            </a>
        </li>
        <li>
            <a href="maintenance.php" class="nav-link text-white <?= ($current_page == 'maintenance.php') ? 'active' : ''; ?>">
                <i class="fas fa-tools me-2"></i> <span class="sidebar-text">Pemeliharaan</span>
            </a>
        </li>
        <li>
            <a href="laporan_kerusakan.php" class="nav-link text-white <?= ($current_page == 'laporan_kerusakan.php') ? 'active' : ''; ?>">
                <i class="fas fa-exclamation-triangle me-2"></i> <span class="sidebar-text">Laporan Kerusakan</span>
            </a>
        </li>
        <li>
            <a href="laporan.php" class="nav-link text-white <?= ($current_page == 'laporan.php') ? 'active' : ''; ?>">
                <i class="fas fa-file-alt me-2"></i> <span class="sidebar-text">Laporan</span>
            </a>
        </li>
        <li>
            <a href="tambah_pengguna.php" class="nav-link text-white <?= ($current_page == 'tambah_pengguna.php') ? 'active' : ''; ?>">
                <i class="fas fa-user-plus me-2"></i> <span class="sidebar-text">Tambah Pengguna</span>
            </a>
        </li>
    </ul>
    <hr>
    <div>
        <a href="../../auth/logout.php" class="btn btn-danger w-100 d-flex align-items-center justify-content-center">
            <i class="fas fa-sign-out-alt"></i> <span class="sidebar-text ms-2">Logout</span>
        </a>
    </div>
</div>
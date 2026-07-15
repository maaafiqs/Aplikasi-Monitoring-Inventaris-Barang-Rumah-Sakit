<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit();
}

// 1. Query Statistik Barang
$query_barang = "SELECT
    COUNT(*) as total_jenis_barang,
    COALESCE(SUM(jumlah), 0) as total_kuantitas_barang,
    COALESCE(SUM(CASE WHEN kondisi IN ('Rusak Ringan', 'Rusak Berat') THEN 1 ELSE 0 END), 0) as perlu_perbaikan,
    COALESCE(SUM(CASE WHEN kondisi = 'Baik' THEN 1 ELSE 0 END), 0) as kondisi_baik
FROM barang";

$result_barang = mysqli_query($conn, $query_barang);
if (!$result_barang) {
    die("Error Query Barang: " . mysqli_error($conn));
}
$d_barang = mysqli_fetch_assoc($result_barang);

// 2. Query Statistik Laporan (Terpisah agar lebih aman)
$query_laporan = "SELECT COUNT(*) as laporan_baru FROM laporan_kerusakan WHERE status_laporan = 'Baru'";
$result_laporan = mysqli_query($conn, $query_laporan);
$laporan_baru = ($result_laporan) ? mysqli_fetch_assoc($result_laporan)['laporan_baru'] : 0;

// Gabungkan ke array stats
$stats = [
    'total_jenis_barang' => $d_barang['total_jenis_barang'],
    'total_kuantitas_barang' => $d_barang['total_kuantitas_barang'],
    'perlu_perbaikan' => $d_barang['perlu_perbaikan'],
    'kondisi_baik' => $d_barang['kondisi_baik'],
    'laporan_baru' => $laporan_baru
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RSU Syifa Medika</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Style untuk Sidebar Collapsed */
        .sidebar-collapsed {
            width: 80px !important;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .nav-link {
            text-align: center;
            padding-left: 0;
            padding-right: 0;
        }
        .sidebar-collapsed .nav-link i, 
        .sidebar-collapsed .d-flex.align-items-center i,
        .sidebar-collapsed > a i {
            margin-right: 0 !important;
        }
        .sidebar-collapsed > a {
            justify-content: center !important;
            margin-right: 0 !important;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <button class="btn btn-outline-secondary mb-3" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <h3>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
            <p class="text-muted">Ini adalah halaman utama untuk mengelola inventaris RSU Syifa Medika.</p>

            <div class="mb-3">
                <a href="tambah_pengguna.php" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i>Tambah Pengguna</a>
            </div>

            <div class="row mt-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card text-white mb-3" style="background-color: #6A0DAD;">
                        <div class="card-body">
                            <h5 class="card-title">Total Jenis Barang</h5>
                            <p class="card-text display-6"><?= htmlspecialchars($stats['total_jenis_barang']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card text-white bg-success mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Barang Kondisi Baik</h5>
                            <p class="card-text display-6"><?= htmlspecialchars($stats['kondisi_baik']); ?> Unit</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card text-white bg-warning mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Barang Rusak</h5>
                            <p class="card-text display-6"><?= htmlspecialchars($stats['perlu_perbaikan']); ?> Unit</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="laporan_kerusakan.php" class="text-decoration-none">
                        <div class="card text-white bg-danger mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Laporan Kerusakan Baru</h5>
                                <p class="card-text display-6"><?= htmlspecialchars($stats['laporan_baru']); ?> Laporan</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script untuk Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
        });
    </script>
</body>
</html>
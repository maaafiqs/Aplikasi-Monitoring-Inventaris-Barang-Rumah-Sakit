<?php
session_start();
include '../../config/koneksi.php';

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "kepala_bagian") {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit;
}

// Deteksi Unit berdasarkan Username
$username_session = strtolower($_SESSION['username']);
$filter_lokasi = "";
$nama_unit = "Semua Unit";
$where_barang = "";
$where_laporan = "";
$where_maintenance = "";

if (strpos($username_session, 'keuangan') !== false) {
    $filter_lokasi = "Keuangan";
    $nama_unit = "Unit Keuangan";
} elseif (strpos($username_session, 'kepegawaian') !== false) {
    $filter_lokasi = "Kepegawaian";
    $nama_unit = "Unit Kepegawaian";
}

if (!empty($filter_lokasi)) {
    $where_barang = "WHERE lokasi LIKE '%$filter_lokasi%'";
    $where_laporan = "WHERE b.lokasi LIKE '%$filter_lokasi%'";
    $where_maintenance = "WHERE b.lokasi LIKE '%$filter_lokasi%'";
}

// Query untuk mengambil statistik inventaris
$query_stats = "SELECT 
    (SELECT COALESCE(SUM(jumlah), 0) FROM barang $where_barang) as total_barang,
    (SELECT COUNT(*) FROM laporan_kerusakan lk JOIN barang b ON lk.id_barang = b.id_barang $where_laporan) as total_laporan,
    (SELECT COUNT(*) FROM laporan_kerusakan lk JOIN barang b ON lk.id_barang = b.id_barang $where_laporan AND status_laporan = 'Baru') as laporan_baru,
    (SELECT COUNT(*) FROM laporan_kerusakan lk JOIN barang b ON lk.id_barang = b.id_barang $where_laporan AND status_laporan = 'Diproses') as laporan_diproses
";

$result_stats = mysqli_query($conn, $query_stats);
$stats = $result_stats ? mysqli_fetch_assoc($result_stats) : null;

// Fallback jika query gagal
$stats = $stats ?: [
    'total_barang' => 0, 'total_laporan' => 0, 'laporan_baru' => 0, 'laporan_diproses' => 0
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring - Kepala Unit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #6A0DAD;">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-user-tie me-2"></i> Kepala Bagian Inventaris (<?= htmlspecialchars($nama_unit); ?>)
            </a>
            <div class="d-flex align-items-center">
                <span class="navbar-text me-3">
                    Halo, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                </span>
                <a href="../../auth/logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <h3>Dashboard Monitoring Inventaris</h3>
                <p class="text-muted">Pantau inventaris, pemeliharaan, dan laporan kerusakan di unit Anda.</p>
            </div>
        </div>

        <!-- Kartu Statistik -->
        <div class="row mt-2 mb-4">
            <div class="col-md-3">
                <div class="card text-white mb-3" style="background-color: #6A0DAD;">
                    <div class="card-body">
                        <h5 class="card-title">Total Inventaris</h5>
                        <p class="card-text display-6"><?= htmlspecialchars($stats['total_barang']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Laporan</h5>
                        <p class="card-text display-6"><?= htmlspecialchars($stats['total_laporan']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Laporan Baru</h5>
                        <p class="card-text display-6"><?= htmlspecialchars($stats['laporan_baru']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Laporan Kerusakan Diproses</h5>
                        <p class="card-text display-6"><?= htmlspecialchars($stats['laporan_diproses']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nav Tabs -->
        <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="laporan-tab" data-bs-toggle="tab" data-bs-target="#laporan" type="button" role="tab"><i class="fas fa-exclamation-triangle me-2"></i>Laporan Kerusakan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="barang-tab" data-bs-toggle="tab" data-bs-target="#barang" type="button" role="tab"><i class="fas fa-box me-2"></i>Data Barang</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="maintenance-tab" data-bs-toggle="tab" data-bs-target="#maintenance" type="button" role="tab"><i class="fas fa-tools me-2"></i>Riwayat Pemeliharaan</button>
            </li>
        </ul>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="tab-content" id="myTabContent">
                    
                    <!-- Tab Laporan Kerusakan -->
                    <div class="tab-pane fade show active" id="laporan" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Pelapor</th>
                                        <th>Deskripsi Kerusakan</th>
                                        <th>Tanggal Lapor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $query_laporan = "SELECT lk.deskripsi_kerusakan, lk.tanggal_laporan, lk.status_laporan, b.nama_barang, u.username as nama_pelapor
                                                      FROM laporan_kerusakan lk
                                                      JOIN barang b ON lk.id_barang = b.id_barang
                                                      JOIN users u ON lk.id_user_pelapor = u.id_user
                                                      $where_laporan
                                                      ORDER BY lk.tanggal_laporan DESC";
                                    $exec_laporan = mysqli_query($conn, $query_laporan);
                                    
                                    if ($exec_laporan && mysqli_num_rows($exec_laporan) > 0) {
                                        while($d = mysqli_fetch_array($exec_laporan)){
                                            $badge = "bg-secondary";
                                            if($d['status_laporan'] == 'Baru') $badge = "bg-primary";
                                            if($d['status_laporan'] == 'Diproses') $badge = "bg-warning text-dark";
                                            if($d['status_laporan'] == 'Selesai') $badge = "bg-success";
            
                                            echo "<tr>
                                                    <td>$no</td>
                                                    <td>" . htmlspecialchars($d['nama_barang']) . "</td>
                                                    <td>" . htmlspecialchars($d['nama_pelapor']) . "</td>
                                                    <td>" . htmlspecialchars($d['deskripsi_kerusakan']) . "</td>
                                                    <td>" . date('d M Y H:i', strtotime($d['tanggal_laporan'])) . "</td>
                                                    <td><span class='badge $badge'>" . htmlspecialchars($d['status_laporan']) . "</span></td>
                                                  </tr>";
                                            $no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='text-center text-muted'>Tidak ada data laporan.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Data Barang -->
                    <div class="tab-pane fade" id="barang" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Barang</th>
                                        <th>Nama Barang</th>
                                        <th>Merk</th>
                                        <th>Kategori</th>
                                        <th>No. Seri</th>
                                        <th>Tahun Beli</th>
                                        <th>Tahun Buat</th>
                                        <th>Jumlah</th>
                                        <th>Kondisi</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no_barang = 1;
                                    $q_barang = mysqli_query($conn, "SELECT * FROM barang $where_barang ORDER BY nama_barang ASC");
                                    while ($b = mysqli_fetch_assoc($q_barang)) {
                                        echo "<tr>
                                            <td>" . $no_barang++ . "</td>
                                            <td>" . htmlspecialchars($b['kode_barang']) . "</td>
                                            <td>" . htmlspecialchars($b['nama_barang']) . "</td>
                                            <td>" . htmlspecialchars($b['merk'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['kategori'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['nomor_seri'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['tahun_pembelian'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['tahun_pembuatan'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['jumlah']) . "</td>
                                            <td>" . htmlspecialchars($b['kondisi']) . "</td>
                                            <td>" . htmlspecialchars($b['lokasi']) . "</td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Maintenance -->
                    <div class="tab-pane fade" id="maintenance" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Barang</th>
                                        <th>Keterangan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $q_maint = mysqli_query($conn, "SELECT p.*, b.nama_barang FROM pemeliharaan p JOIN barang b ON p.id_barang = b.id_barang $where_maintenance ORDER BY p.tanggal_pemeliharaan DESC");
                                    while ($m = mysqli_fetch_assoc($q_maint)) {
                                        echo "<tr>
                                            <td>" . date('d-m-Y', strtotime($m['tanggal_pemeliharaan'])) . "</td>
                                            <td>" . htmlspecialchars($m['nama_barang']) . "</td>
                                            <td>" . htmlspecialchars($m['keterangan']) . "</td>
                                            <td>" . htmlspecialchars($m['status_pemeliharaan']) . "</td>
                                        </tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
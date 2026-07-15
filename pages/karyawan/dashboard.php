<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || !in_array($_SESSION['role'], ['keuangan', 'kepegawaian'])) {
    header("Location: ../../auth/login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$role = $_SESSION['role'];
$filter_lokasi = "";

if ($role == 'keuangan') {
    $filter_lokasi = "WHERE lokasi LIKE '%Keuangan%'";
} elseif ($role == 'kepegawaian') {
    $filter_lokasi = "WHERE lokasi LIKE '%Kepegawaian%'";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Karyawan - RSU Syifa Medika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #6A0DAD;">
        <div class="container">
            <a class="navbar-brand" href="#">Karyawan Panel</a>
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                    <strong>Halo, <?php echo $_SESSION['username']; ?></strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
                    <li><a class="dropdown-item" href="profil.php">Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="../../auth/logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'sukses_lapor') {
                echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                        <strong>Laporan berhasil dikirim!</strong> Anda dapat memantaunya di riwayat di bawah ini.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
            } elseif ($_GET['pesan'] == 'gagal_lapor') {
                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                        <strong>Gagal mengirim laporan.</strong> Silakan coba lagi.
                        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                      </div>";
            }
        }
        ?>
        <div class="row mb-5">
            <div class="col-md-12 text-center">
                <h3>Dashboard Pelaporan Kerusakan</h3>
                <p class="text-muted">Anda login sebagai <strong>Karyawan <?= ucfirst($_SESSION['role']); ?></strong></p>
                <a href="lapor.php" class="btn btn-lg shadow" style="background-color: #6A0DAD; color: white;">
                    + Buat Laporan Baru
                </a>
            </div>
        </div>

        <!-- Nav Tabs -->
        <ul class="nav nav-tabs mb-3" id="karyawanTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="laporan-tab" data-bs-toggle="tab" data-bs-target="#laporan" type="button" role="tab"><i class="fas fa-history me-2"></i>Riwayat Laporan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="barang-tab" data-bs-toggle="tab" data-bs-target="#barang" type="button" role="tab"><i class="fas fa-box me-2"></i>Daftar Barang Unit</button>
            </li>
        </ul>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="tab-content" id="karyawanTabContent">
                    
                    <!-- Tab Riwayat Laporan -->
                    <div class="tab-pane fade show active" id="laporan" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Keluhan / Kerusakan</th>
                                        <th>Tanggal Lapor</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    // Query hanya mengambil data milik user yang sedang login
                                    $query = mysqli_query($conn, "SELECT lk.*, b.nama_barang, b.kode_barang 
                                                                  FROM laporan_kerusakan lk
                                                                  JOIN barang b ON lk.id_barang = b.id_barang 
                                                                  WHERE lk.id_user_pelapor = '$id_user' 
                                                                  ORDER BY lk.tanggal_laporan DESC");
                                    
                                    if (!$query) {
                                        echo "<tr><td colspan='5' class='text-center text-danger'>Terjadi kesalahan data: " . mysqli_error($conn) . "</td></tr>";
                                    } elseif (mysqli_num_rows($query) > 0) {
                                        while($d = mysqli_fetch_array($query)){
                                            // Styling Badge Status
                                            $statusColor = 'bg-secondary';
                                            if($d['status_laporan'] == 'Baru') $statusColor = 'bg-primary';
                                            if($d['status_laporan'] == 'Diproses') $statusColor = 'bg-warning text-dark';
                                            if($d['status_laporan'] == 'Selesai') $statusColor = 'bg-success';
        
                                            echo "<tr>
                                                    <td>$no</td>
                                                    <td><b>" . htmlspecialchars($d['kode_barang']) . "</b> - " . htmlspecialchars($d['nama_barang']) . "</td>
                                                    <td>{$d['deskripsi_kerusakan']}</td>
                                                    <td>" . date('d M Y H:i', strtotime($d['tanggal_laporan'])) . "</td>
                                                    <td><span class='badge $statusColor'>{$d['status_laporan']}</span></td>
                                                  </tr>";
                                            $no++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada laporan yang Anda buat.</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Daftar Barang -->
                    <div class="tab-pane fade" id="barang" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama Barang</th>
                                        <th>Merk</th>
                                        <th>Kategori</th>
                                        <th>Jumlah</th>
                                        <th>Kondisi</th>
                                        <th>Lokasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no_b = 1;
                                    $q_barang = mysqli_query($conn, "SELECT * FROM barang $filter_lokasi ORDER BY nama_barang ASC");
                                    while ($b = mysqli_fetch_assoc($q_barang)) {
                                        echo "<tr>
                                            <td>" . $no_b++ . "</td>
                                            <td>" . htmlspecialchars($b['kode_barang']) . "</td>
                                            <td>" . htmlspecialchars($b['nama_barang']) . "</td>
                                            <td>" . htmlspecialchars($b['merk'] ?? '-') . "</td>
                                            <td>" . htmlspecialchars($b['kategori'] ?? '-') . "</td>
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

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
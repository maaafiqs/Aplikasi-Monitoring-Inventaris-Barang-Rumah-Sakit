<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || !in_array($_SESSION['role'], ['keuangan', 'kepegawaian'])) {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Kerusakan - RSU Syifa Medika</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #6A0DAD;">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-hospital-user me-2"></i> Karyawan Panel
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../../auth/logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Form Laporan Kerusakan Barang</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        if (isset($_GET['pesan'])) {
                            if ($_GET['pesan'] == 'sukses') {
                                echo "<div class='alert alert-success'>Laporan berhasil dikirim. Terima kasih.</div>";
                            } else {
                                echo "<div class='alert alert-danger'>Gagal mengirim laporan. Silakan coba lagi.</div>";
                            }
                        }
                        ?>
                        <form action="proses_lapor.php" method="post">
                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Pilih Barang yang Rusak</label>
                                <select class="form-select" name="id_barang" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $role = $_SESSION['role'];
                                    $where_clause = "";

                                    if ($role == 'keuangan') {
                                        $where_clause = "WHERE lokasi LIKE '%Keuangan%'";
                                    } elseif ($role == 'kepegawaian') {
                                        $where_clause = "WHERE lokasi LIKE '%Kepegawaian%'";
                                    }

                                    // Filter hanya barang dengan kondisi 'Baik'
                                    // Ini mencegah munculnya nama barang yang sama berulang kali karena adanya pecahan stok (Baik/Rusak)
                                    if ($where_clause != "") {
                                        $where_clause .= " AND kondisi = 'Baik'";
                                    } else {
                                        $where_clause = "WHERE kondisi = 'Baik'";
                                    }

                                    $barang_result = mysqli_query($conn, "SELECT id_barang, nama_barang, lokasi FROM barang $where_clause ORDER BY nama_barang ASC");
                                    if ($barang_result) {
                                        while ($barang_data = mysqli_fetch_assoc($barang_result)) {
                                            echo "<option value='{$barang_data['id_barang']}'>" . htmlspecialchars($barang_data['nama_barang']) . " (" . htmlspecialchars($barang_data['lokasi']) . ")</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi_kerusakan" class="form-label">Jelaskan Kerusakannya</label>
                                <textarea class="form-control" name="deskripsi_kerusakan" rows="4" placeholder="Contoh: Layar monitor bergaris, tidak bisa menyala." required></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-paper-plane me-2"></i> Kirim Laporan
                                </button>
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
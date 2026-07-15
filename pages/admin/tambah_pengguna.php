<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit();
}

$notif = "";
if (isset($_POST['tambah_pengguna'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);
    $role_pilihan = $_POST['role_utama'];
    
    $role_db = $role_pilihan;
    if ($role_pilihan == 'karyawan') {
        $role_db = $_POST['sub_role_karyawan'];
    }

    if (mysqli_query($conn, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role_db')")) {
        $notif = "<div class='alert alert-success alert-dismissible fade show'>Pengguna berhasil ditambahkan! Username: <b>$user</b> <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } else {
        $notif = "<div class='alert alert-danger alert-dismissible fade show'>Gagal menambah pengguna: " . mysqli_error($conn) . " <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pengguna - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div class="d-flex">
        <?php include 'sidebar.php'; ?>
        <div class="flex-grow-1 p-4">
            <h3><i class="fas fa-user-plus me-2"></i>Tambah Pengguna Baru</h3>
            <p class="text-muted">Form untuk mendaftarkan pengguna baru ke dalam sistem.</p>
            <hr>
            <?php echo $notif; ?>
            <div class="card shadow-sm" style="max-width: 600px;">
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Unit</label>
                            <input type="text" name="nama_lengkap" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Role / Jabatan</label>
                            <select name="role_utama" id="role_utama" class="form-select" required onchange="cekRole()">
                                <option value="">-- Pilih Role --</option>
                                <option value="admin">Admin</option>
                                <option value="kepala_bagian">Kepala Bagian Inventaris</option>
                                <option value="karyawan">Karyawan</option>
                            </select>
                        </div>
                        <div class="mb-3" id="divisi_karyawan" style="display: none;">
                            <label class="form-label">Pilih Divisi / Unit</label>
                            <select name="sub_role_karyawan" class="form-select">
                                <option value="keuangan">Keuangan</option>
                                <option value="kepegawaian">Kepegawaian</option>
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="tambah_pengguna" class="btn btn-primary" style="background-color: #6A0DAD; border-color: #6A0DAD;">
                                <i class="fas fa-save me-2"></i> Simpan Pengguna
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
    function cekRole() {
        var role = document.getElementById('role_utama').value;
        var divisi = document.getElementById('divisi_karyawan');
        if (role === 'karyawan') {
            divisi.style.display = 'block';
        } else {
            divisi.style.display = 'none';
        }
    }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
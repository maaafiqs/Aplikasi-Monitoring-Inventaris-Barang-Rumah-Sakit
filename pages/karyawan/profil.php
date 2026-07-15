<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || !in_array($_SESSION['role'], ['keuangan', 'kepegawaian'])) {
    header("Location: ../../auth/login.php?pesan=belum_login");
    exit();
}

$id_user = $_SESSION['id_user'];
$pesan = '';

// Proses update password
if(isset($_POST['update_password'])){
    $password_baru = mysqli_real_escape_string($conn, $_POST['password_baru']);
    $konfirmasi_password = mysqli_real_escape_string($conn, $_POST['konfirmasi_password']);

    if(empty($password_baru) || empty($konfirmasi_password)){
        $pesan = "<div class='alert alert-warning'>Password tidak boleh kosong.</div>";
    } else if($password_baru !== $konfirmasi_password){
        $pesan = "<div class='alert alert-danger'>Konfirmasi password tidak cocok.</div>";
    } else {
        // Hash password baru sebelum disimpan. Pastikan kolom password di DB cukup panjang (misal: VARCHAR 255)
        $password_hashed = password_hash($password_baru, PASSWORD_DEFAULT);
        
        $update = mysqli_query($conn, "UPDATE users SET password='$password_hashed' WHERE id_user='$id_user'");
        
        if($update){
            $pesan = "<div class='alert alert-success'>Password berhasil diperbarui.</div>";
        } else {
            $pesan = "<div class='alert alert-danger'>Gagal memperbarui password.</div>";
        }
    }
}

// Ambil data user dari database
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id_user'");
$user = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - RSU Syifa Medika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark mb-4" style="background-color: #6A0DAD;">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Karyawan Panel</a>
            <a href="dashboard.php" class="btn btn-sm btn-outline-light">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h4 class="mb-0" style="color: #6A0DAD;">Profil Saya</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $pesan; ?>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" value="<?php echo $user['nama_lengkap']; ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo $user['username']; ?>" readonly>
                        </div>
                        <hr>
                        <form method="POST">
                            <h5 class="mb-3">Ubah Password</h5>
                            <div class="mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="konfirmasi_password" class="form-control" required>
                            </div>
                            <button type="submit" name="update_password" class="btn text-white" style="background-color: #6A0DAD;">Update Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
session_start();
include '../config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

// Cek user di database
$query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);

    // Set Session
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $data['role'];
    $_SESSION['status'] = "login";
    $_SESSION['id_user'] = $data['id_user'];

    // REDIRECT SESUAI ROLE (Logika Inti)
    if ($data['role'] == "admin") {
        header("Location: ../pages/admin/dashboard.php");
    } else if ($data['role'] == "karyawan" || $data['role'] == "keuangan" || $data['role'] == "kepegawaian") {
        header("Location: ../pages/karyawan/dashboard.php");
    } else if ($data['role'] == "kepala_bagian" || $data['role'] == "kepala_bagian") {
        header("Location: ../pages/kepala_unit/dashboard.php");
    } else {
        header("Location: login.php?pesan=role_tidak_dikenali");
    }
    exit;

} else {
    // Jika salah
    header("Location: login.php?pesan=gagal");
    exit;
}
?>
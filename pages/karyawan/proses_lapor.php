<?php
session_start();
include '../../config/koneksi.php';

// Cek Security
if ($_SESSION['status'] != "login" || !in_array($_SESSION['role'], ['keuangan', 'kepegawaian'])) {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

// Cek apakah request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dan session
    $id_barang = intval($_POST['id_barang']);
    $deskripsi_kerusakan = mysqli_real_escape_string($conn, $_POST['deskripsi_kerusakan']);
    $id_user_pelapor = intval($_SESSION['id_user']); // Ambil ID user dari session

    // Validasi dasar
    if (empty($id_barang) || empty($deskripsi_kerusakan) || empty($id_user_pelapor)) {
        header("location: lapor.php?pesan=gagal_data_tidak_lengkap");
        exit;
    }

    // Query untuk insert laporan menggunakan prepared statement
    $query = "INSERT INTO laporan_kerusakan (id_barang, id_user_pelapor, deskripsi_kerusakan) VALUES (?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "iis", $id_barang, $id_user_pelapor, $deskripsi_kerusakan);
        if (mysqli_stmt_execute($stmt)) {
            // Ambil nama barang untuk log
            $q_nama_barang = mysqli_query($conn, "SELECT nama_barang FROM barang WHERE id_barang = '$id_barang'");
            $nama_barang_log = mysqli_fetch_assoc($q_nama_barang)['nama_barang'];

            // Log aktivitas
            $username = $_SESSION['username'];
            $deskripsi_log = "Karyawan $username melaporkan kerusakan pada: " . $nama_barang_log;
            mysqli_query($conn, "INSERT INTO aktivitas (id_user, deskripsi) VALUES ('$id_user_pelapor', '$deskripsi_log')");

            header("location: dashboard.php?pesan=sukses_lapor");
        } else {
            header("location: dashboard.php?pesan=gagal_lapor");
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);
} else {
    header("location: lapor.php");
}
?>
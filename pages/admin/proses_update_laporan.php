<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

// Ambil ID laporan dan aksi dari URL
$id_laporan = isset($_GET['id']) ? intval($_GET['id']) : 0;
$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

if ($id_laporan > 0 && ($aksi == 'proses' || $aksi == 'selesai')) {
    
    // Tentukan status baru berdasarkan aksi
    $status_baru = '';
    if ($aksi == 'proses') {
        $status_baru = 'Diproses';
    } elseif ($aksi == 'selesai') {
        $status_baru = 'Selesai';
    }

    // Query update menggunakan prepared statement untuk keamanan
    $query = "UPDATE laporan_kerusakan SET status_laporan = ? WHERE id_laporan = ?";
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $status_baru, $id_laporan);
        if (mysqli_stmt_execute($stmt)) {
            // Ambil nama barang untuk log
            $q_nama_barang = mysqli_query($conn, "SELECT b.nama_barang FROM laporan_kerusakan lk JOIN barang b ON lk.id_barang = b.id_barang WHERE lk.id_laporan = '$id_laporan'");
            $nama_barang_log = mysqli_fetch_assoc($q_nama_barang)['nama_barang'];

            // Log aktivitas
            $id_user = $_SESSION['id_user'];
            $username = $_SESSION['username'];
            $deskripsi_log = "Admin $username mengubah status laporan untuk '$nama_barang_log' menjadi '$status_baru'";
            mysqli_query($conn, "INSERT INTO aktivitas (id_user, deskripsi) VALUES ('$id_user', '$deskripsi_log')");

            header("location: laporan_kerusakan.php?pesan=sukses_update");
        } else {
            header("location: laporan_kerusakan.php?pesan=gagal_update");
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_close($conn);

} else {
    // Jika parameter tidak valid, kembalikan ke halaman laporan
    header("location: laporan_kerusakan.php");
}
?>
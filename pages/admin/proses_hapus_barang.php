<?php
session_start();
include '../../config/koneksi.php';

// Cek login dan pastikan role adalah admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Hapus data terkait di tabel laporan terlebih dahulu agar tidak error Foreign Key
    $query_laporan = "DELETE FROM laporan_kerusakan WHERE id_barang='$id'";
    mysqli_query($conn, $query_laporan);

    $query = "DELETE FROM barang WHERE id_barang='$id'";

    if (mysqli_query($conn, $query)) {
        header("location: barang.php?pesan=hapus_sukses");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("location: barang.php");
}
?>
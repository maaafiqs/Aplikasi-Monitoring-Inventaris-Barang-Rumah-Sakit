<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

// Cek apakah request adalah POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form dan pastikan tipe datanya benar
    $id_barang = intval($_POST['id_barang']);
    $tanggal_pemeliharaan = mysqli_real_escape_string($conn, $_POST['tanggal_pemeliharaan']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $biaya = intval($_POST['biaya']);
    $status_pemeliharaan = mysqli_real_escape_string($conn, $_POST['status_pemeliharaan']);

    // Validasi dasar (memastikan data tidak kosong)
    if (empty($id_barang) || empty($tanggal_pemeliharaan) || empty($keterangan) || !isset($_POST['biaya']) || empty($status_pemeliharaan)) {
        header("location: maintenance.php?pesan=gagal_tambah_data_tidak_lengkap");
        exit;
    }

    // Query untuk insert data pemeliharaan menggunakan prepared statement
    $query = "INSERT INTO pemeliharaan (id_barang, tanggal_pemeliharaan, keterangan, biaya, status_pemeliharaan) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        // Bind parameter ke query: i = integer, s = string
        mysqli_stmt_bind_param($stmt, "issis", $id_barang, $tanggal_pemeliharaan, $keterangan, $biaya, $status_pemeliharaan);

        // Eksekusi statement
        if (mysqli_stmt_execute($stmt)) {
            // Ambil nama barang untuk log
            $q_nama_barang = mysqli_query($conn, "SELECT nama_barang FROM barang WHERE id_barang = '$id_barang'");
            $nama_barang_log = mysqli_fetch_assoc($q_nama_barang)['nama_barang'];

            // Log aktivitas
            $id_user = $_SESSION['id_user'];
            $username = $_SESSION['username'];
            $deskripsi_log = "Admin $username menambahkan jadwal pemeliharaan untuk: " . $nama_barang_log;
            mysqli_query($conn, "INSERT INTO aktivitas (id_user, deskripsi) VALUES ('$id_user', '$deskripsi_log')");

            header("location: maintenance.php?pesan=sukses_tambah");
        } else {
            header("location: maintenance.php?pesan=gagal_tambah");
        }
        mysqli_stmt_close($stmt);
    } else {
        header("location: maintenance.php?pesan=gagal_prepare");
    }
    mysqli_close($conn);
} else {
    // Jika bukan POST, redirect ke halaman maintenance
    header("location: maintenance.php");
}
?>
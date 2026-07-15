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
    // Ambil data dari form
    $id_pemeliharaan = intval($_POST['id_pemeliharaan']);
    $id_barang = intval($_POST['id_barang']);
    $tanggal_pemeliharaan = mysqli_real_escape_string($conn, $_POST['tanggal_pemeliharaan']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $biaya = intval($_POST['biaya']);
    $status_pemeliharaan = mysqli_real_escape_string($conn, $_POST['status_pemeliharaan']);

    // Validasi dasar
    if (empty($id_pemeliharaan) || empty($id_barang) || empty($tanggal_pemeliharaan) || empty($keterangan) || !isset($_POST['biaya']) || empty($status_pemeliharaan)) {
        header("location: maintenance.php?pesan=gagal_edit_data_tidak_lengkap");
        exit;
    }

    // Query update menggunakan prepared statement
    $query = "UPDATE pemeliharaan SET id_barang = ?, tanggal_pemeliharaan = ?, keterangan = ?, biaya = ?, status_pemeliharaan = ? WHERE id_pemeliharaan = ?";
    
    $stmt = mysqli_prepare($conn, $query);

    if ($stmt) {
        // Bind parameter: i=int, s=string. 
        // Urutan: id_barang(i), tgl(s), ket(s), biaya(i), status(s), id_pem(i)
        mysqli_stmt_bind_param($stmt, "issisi", $id_barang, $tanggal_pemeliharaan, $keterangan, $biaya, $status_pemeliharaan, $id_pemeliharaan);

        if (mysqli_stmt_execute($stmt)) {
            // Ambil nama barang untuk log (opsional, agar log lebih informatif)
            $q_nama = mysqli_query($conn, "SELECT nama_barang FROM barang WHERE id_barang = '$id_barang'");
            $nama_barang = ($q_nama && mysqli_num_rows($q_nama) > 0) ? mysqli_fetch_assoc($q_nama)['nama_barang'] : 'Unknown';

            // Log aktivitas
            $id_user = $_SESSION['id_user'];
            $username = $_SESSION['username'];
            $deskripsi_log = "Admin $username mengubah data pemeliharaan untuk: " . $nama_barang;
            mysqli_query($conn, "INSERT INTO aktivitas (id_user, deskripsi) VALUES ('$id_user', '$deskripsi_log')");

            header("location: maintenance.php?pesan=sukses_edit");
        } else {
            header("location: maintenance.php?pesan=gagal_edit");
        }
        mysqli_stmt_close($stmt);
    } else {
        header("location: maintenance.php?pesan=gagal_prepare");
    }
    mysqli_close($conn);
} else {
    header("location: maintenance.php");
}
?>
<?php
session_start();
include '../../config/koneksi.php';

// Cek login
if ($_SESSION['status'] != "login") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

$kode = mysqli_real_escape_string($conn, $_POST['kode_barang']);
$nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
$merk = mysqli_real_escape_string($conn, $_POST['merk']);
$kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
$no_seri = mysqli_real_escape_string($conn, $_POST['nomor_seri']);
$thn_beli = mysqli_real_escape_string($conn, $_POST['tahun_pembelian']);
$thn_buat = mysqli_real_escape_string($conn, $_POST['tahun_pembuatan']);
$jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
$kondisi = mysqli_real_escape_string($conn, $_POST['kondisi']);
$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

// Cek Duplikasi (Kode Barang + Kondisi yang sama, atau Nomor Seri yang sama)
$cek = mysqli_query($conn, "SELECT id_barang FROM barang WHERE (kode_barang='$kode' AND kondisi='$kondisi') OR (nomor_seri='$no_seri' AND nomor_seri != '-' AND nomor_seri != '')");
if (mysqli_num_rows($cek) > 0) {
    header("location: barang.php?pesan=gagal_duplikat");
    exit;
}

$query = "INSERT INTO barang (kode_barang, nama_barang, merk, kategori, nomor_seri, tahun_pembelian, tahun_pembuatan, jumlah, kondisi, lokasi) VALUES ('$kode', '$nama', '$merk', '$kategori', '$no_seri', '$thn_beli', '$thn_buat', '$jumlah', '$kondisi', '$lokasi')";

if (mysqli_query($conn, $query)) {
    header("location: barang.php?pesan=tambah_sukses");
} else {
    echo "Gagal menambahkan data: " . mysqli_error($conn);
}
?>
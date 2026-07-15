<?php
session_start();
include '../../config/koneksi.php';

// Cek login
if ($_SESSION['status'] != "login") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

$id = $_POST['id_barang'];
$kode = mysqli_real_escape_string($conn, $_POST['kode_barang']);
$nama = mysqli_real_escape_string($conn, $_POST['nama_barang']);
$merk = mysqli_real_escape_string($conn, $_POST['merk']);
$kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
$no_seri = mysqli_real_escape_string($conn, $_POST['nomor_seri']);
$thn_beli = mysqli_real_escape_string($conn, $_POST['tahun_pembelian']);
$thn_buat = mysqli_real_escape_string($conn, $_POST['tahun_pembuatan']);
$lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);

// Ambil input pecahan stok
$jml_baik = intval($_POST['jml_baik']);
$jml_rr   = intval($_POST['jml_rusak_ringan']);
$jml_rb   = intval($_POST['jml_rusak_berat']);

// Validasi total tidak boleh 0
if (($jml_baik + $jml_rr + $jml_rb) <= 0) {
    header("location: barang.php?pesan=gagal_jumlah_kosong");
    exit;
}

// Ambil data lama untuk referensi kondisi awal
$q_old = mysqli_query($conn, "SELECT kondisi FROM barang WHERE id_barang='$id'");
$d_old = mysqli_fetch_assoc($q_old);
$kondisi_awal = $d_old['kondisi'];

// Array untuk mapping input ke kondisi database
$stok_map = [
    'Baik' => $jml_baik,
    'Rusak Ringan' => $jml_rr,
    'Rusak Berat' => $jml_rb
];

$success = true;

foreach ($stok_map as $kondisi_target => $jumlah_target) {
    if ($jumlah_target > 0) {
        // Cek apakah ini kondisi yang sedang diedit (pertahankan ID lama)
        if ($kondisi_target == $kondisi_awal) {
            $query = "UPDATE barang SET kode_barang='$kode', nama_barang='$nama', merk='$merk', kategori='$kategori', nomor_seri='$no_seri', tahun_pembelian='$thn_beli', tahun_pembuatan='$thn_buat', jumlah='$jumlah_target', kondisi='$kondisi_target', lokasi='$lokasi' WHERE id_barang='$id'";
            if (!mysqli_query($conn, $query)) $success = false;
        } else {
            // Untuk kondisi lain, cek apakah sudah ada baris lain dengan kode & kondisi sama
            // ATAU cek apakah ada variasi kode dengan suffix (misal: KODE-RR)
            
            // Tentukan suffix berdasarkan kondisi
            $suffix = '';
            if ($kondisi_target == 'Baik') $suffix = '-B';
            elseif ($kondisi_target == 'Rusak Ringan') $suffix = '-RR';
            elseif ($kondisi_target == 'Rusak Berat') $suffix = '-RB';
            
            // Karena kode utama ($kode) pasti digunakan oleh barang utama ($id),
            // maka pecahan stok (row baru) HARUS menggunakan suffix agar unik.
            $kode_target = $kode . $suffix;

            // Cek apakah barang dengan kode target & kondisi ini sudah ada?
            $cek_exist = mysqli_query($conn, "SELECT id_barang FROM barang WHERE kode_barang='$kode_target' AND kondisi='$kondisi_target' AND id_barang != '$id'");
            
            if (mysqli_num_rows($cek_exist) > 0) {
                // Jika ada, update baris tersebut (tambah jumlah atau replace? Disini kita replace agar sesuai input user)
                $id_exist = mysqli_fetch_assoc($cek_exist)['id_barang'];
                // Pastikan kode barang juga terupdate ke format yang benar (jika sebelumnya beda)
                $query = "UPDATE barang SET kode_barang='$kode_target', nama_barang='$nama', merk='$merk', kategori='$kategori', nomor_seri='$no_seri', tahun_pembelian='$thn_beli', tahun_pembuatan='$thn_buat', jumlah='$jumlah_target', lokasi='$lokasi' WHERE id_barang='$id_exist'";
                if (!mysqli_query($conn, $query)) $success = false;
            } else {
                // Jika belum ada, buat baris baru (INSERT)
                // Gunakan $kode_target yang sudah diberi suffix jika diperlukan
                $query = "INSERT INTO barang (kode_barang, nama_barang, merk, kategori, nomor_seri, tahun_pembelian, tahun_pembuatan, jumlah, kondisi, lokasi) VALUES ('$kode_target', '$nama', '$merk', '$kategori', '$no_seri', '$thn_beli', '$thn_buat', '$jumlah_target', '$kondisi_target', '$lokasi')";
                if (!mysqli_query($conn, $query)) {
                    $success = false;
                    // Debugging: echo mysqli_error($conn); 
                }
            }
        }
    } else {
        // Jika jumlah 0, tapi ini adalah baris utama yang sedang diedit, kita tidak menghapusnya sembarangan karena mungkin ada relasi FK.
        // Namun jika user mengosongkan stok kondisi ini, idealnya dihapus atau dibiarkan 0.
        // Untuk keamanan data, kita biarkan logic di atas (hanya update/insert jika > 0).
        // Jika kondisi awal sekarang jadi 0, kita update jadi 0 atau hapus?
        if ($kondisi_target == $kondisi_awal) {
             // Opsional: Hapus jika 0, tapi hati-hati dengan foreign key. Lebih aman update ke 0 atau user hapus manual.
             // Disini kita skip, artinya jika user set 0 untuk kondisi awal, baris itu tidak terupdate jumlahnya (tetap lama) atau kita paksa update 0?
             // Mari kita paksa update jadi 0 agar akurat, nanti user bisa hapus manual.
             mysqli_query($conn, "UPDATE barang SET jumlah=0 WHERE id_barang='$id'");
        }
    }
}

if ($success) {
    header("location: barang.php?pesan=edit_sukses");
} else {
    echo "Gagal memproses data: " . mysqli_error($conn);
}
?>
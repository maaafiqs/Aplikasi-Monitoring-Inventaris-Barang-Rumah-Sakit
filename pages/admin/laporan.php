<?php
session_start();
include '../../config/koneksi.php';

// Atur Zona Waktu ke WITA (Banjarbaru)
date_default_timezone_set("Asia/Makassar");

// Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

$jenis_laporan = isset($_GET['jenis_laporan']) ? $_GET['jenis_laporan'] : '';
$judul_laporan = '';
$query = '';
$headers = [];
$columns = []; // Array baru untuk memetakan kolom database secara spesifik
$data_rows = [];

if (!empty($jenis_laporan)) {
    switch ($jenis_laporan) {
        case 'inventaris_keseluruhan':
            $judul_laporan = "Laporan Inventaris Keseluruhan";
            $headers = ["No", "Kode Barang", "Nama Barang", "Jumlah", "Kondisi", "Lokasi"];
            // Kolom database yang akan dipanggil sesuai urutan header
            $columns = ['kode_barang', 'nama_barang', 'jumlah', 'kondisi', 'lokasi']; 
            $query = "SELECT kode_barang, nama_barang, jumlah, kondisi, lokasi FROM barang ORDER BY nama_barang ASC";
            break;

        case 'stok_per_lokasi':
            $judul_laporan = "Laporan Stok Barang per Lokasi";
            $headers = ["No", "Lokasi", "Nama Barang", "Jumlah", "Kondisi"];
            $columns = ['lokasi', 'nama_barang', 'jumlah', 'kondisi'];
            $query = "SELECT lokasi, nama_barang, jumlah, kondisi FROM barang ORDER BY lokasi, nama_barang ASC";
            break;

        case 'kondisi_barang':
            $judul_laporan = "Laporan Kondisi Barang";
            $headers = ["No", "Kondisi", "Nama Barang", "Jumlah", "Lokasi"];
            $columns = ['kondisi', 'nama_barang', 'jumlah', 'lokasi'];
            $query = "SELECT kondisi, nama_barang, jumlah, lokasi FROM barang ORDER BY FIELD(kondisi, 'Baik', 'Rusak Ringan', 'Rusak Berat'), nama_barang ASC";
            break;

        case 'rekap_per_kondisi':
            $judul_laporan = "Laporan Rekapitulasi Jumlah Barang per Kondisi";
            $headers = ["No", "Kondisi", "Total Jenis Barang", "Total Kuantitas Unit"];
            $columns = ['kondisi', 'total_item', 'total_kuantitas'];
            // Menggunakan CAST agar aman jika kolom jumlah berupa varchar
            $query = "SELECT kondisi, COUNT(*) as total_item, SUM(CAST(jumlah AS UNSIGNED)) as total_kuantitas FROM barang GROUP BY kondisi ORDER BY FIELD(kondisi, 'Baik', 'Rusak Ringan', 'Rusak Berat')";
            break;

        case 'rekap_per_lokasi':
            $judul_laporan = "Laporan Rekapitulasi Jumlah Barang per Lokasi";
            $headers = ["No", "Lokasi", "Total Jenis Barang", "Total Kuantitas Unit"];
            $columns = ['lokasi', 'total_item', 'total_kuantitas'];
            // Perbaikan Query: Memastikan field jumlah dihitung sebagai angka
            $query = "SELECT lokasi, COUNT(*) as total_item, SUM(CAST(jumlah AS UNSIGNED)) as total_kuantitas FROM barang GROUP BY lokasi ORDER BY lokasi ASC";
            break;

        case 'barang_bermasalah':
            $judul_laporan = "Laporan Barang yang Perlu Perhatian (Rusak)";
            $headers = ["No", "Kode Barang", "Nama Barang", "Jumlah", "Kondisi", "Lokasi"];
            $columns = ['kode_barang', 'nama_barang', 'jumlah', 'kondisi', 'lokasi'];
            $query = "SELECT kode_barang, nama_barang, jumlah, kondisi, lokasi FROM barang WHERE kondisi IN ('Rusak Ringan', 'Rusak Berat') ORDER BY FIELD(kondisi, 'Rusak Berat', 'Rusak Ringan'), nama_barang ASC";
            break;
    }

    if ($query) {
        $result = mysqli_query($conn, $query);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $data_rows[] = $row;
            }
        } else {
            // Debugging jika query error
            echo "Error Query: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris - RSU Syifa Medika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #area-cetak, #area-cetak * {
                visibility: visible;
            }
            #area-cetak {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
        /* Style untuk Sidebar Collapsed */
        .sidebar-collapsed {
            width: 80px !important;
        }
        .sidebar-collapsed .sidebar-text {
            display: none;
        }
        .sidebar-collapsed .nav-link {
            text-align: center;
            padding-left: 0;
            padding-right: 0;
        }
        .sidebar-collapsed .nav-link i, 
        .sidebar-collapsed .d-flex.align-items-center i,
        .sidebar-collapsed > a i {
            margin-right: 0 !important;
        }
        .sidebar-collapsed > a {
            justify-content: center !important;
            margin-right: 0 !important;
        }
    </style>
</head>
<body onload="startTime()">

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <button class="btn btn-outline-secondary mb-3 no-print" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>

            <div class="card no-print">
                <div class="card-header">
                    <h3>Pilih Jenis Laporan</h3>
                </div>
                <div class="card-body">
                    <form action="laporan.php" method="GET">
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <label for="jenis_laporan" class="form-label">Jenis Laporan</label>
                                <select name="jenis_laporan" id="jenis_laporan" class="form-select" required>
                                    <option value="">-- Pilih Laporan --</option>
                                    <option value="inventaris_keseluruhan" <?= $jenis_laporan == 'inventaris_keseluruhan' ? 'selected' : '' ?>>1. Laporan Inventaris Keseluruhan</option>
                                    <option value="stok_per_lokasi" <?= $jenis_laporan == 'stok_per_lokasi' ? 'selected' : '' ?>>2. Laporan Stok Barang per Lokasi</option>
                                    <option value="kondisi_barang" <?= $jenis_laporan == 'kondisi_barang' ? 'selected' : '' ?>>3. Laporan Kondisi Barang</option>
                                    <option value="rekap_per_kondisi" <?= $jenis_laporan == 'rekap_per_kondisi' ? 'selected' : '' ?>>4. Rekapitulasi per Kondisi</option>
                                    <option value="rekap_per_lokasi" <?= $jenis_laporan == 'rekap_per_lokasi' ? 'selected' : '' ?>>5. Rekapitulasi per Lokasi</option>
                                    <option value="barang_bermasalah" <?= $jenis_laporan == 'barang_bermasalah' ? 'selected' : '' ?>>6. Laporan Barang Bermasalah (Rusak)</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-eye"></i> Tampilkan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (!empty($jenis_laporan) && !empty($data_rows)) : ?>
            <div class="card mt-4" id="area-cetak">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0"><?= htmlspecialchars($judul_laporan) ?></h4>
                        <p class="mb-0 text-muted">
                            RSU Syifa Medika Banjarbaru - Dicetak pada: 
                            <span id="waktu-realtime" class="no-print fw-bold"><?= date('d F Y H:i:s') ?> WITA</span>
                            <span class="d-none d-print-inline"><?= date('d F Y H:i') ?> WITA</span>
                        </p>
                    </div>
                    <button onclick="window.print()" class="btn btn-success no-print"><i class="fas fa-print"></i> Cetak</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <?php foreach ($headers as $header) : ?>
                                        <th><?= htmlspecialchars($header) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; foreach ($data_rows as $row) : ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <?php foreach ($columns as $col) : ?>
                                            <td>
                                                <?= isset($row[$col]) ? htmlspecialchars($row[$col]) : '-' ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php elseif (!empty($jenis_laporan) && empty($data_rows)) : ?>
                <div class="alert alert-warning mt-4">
                    Tidak ada data untuk ditampilkan pada laporan "<?= htmlspecialchars($judul_laporan) ?>".
                </div>
            <?php endif; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>    
    <script>
        // Script untuk Toggle Sidebar
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
        });

        // Script Waktu Realtime (Berjalan setiap detik)
        function startTime() {
            const today = new Date();
            let h = today.getHours();
            let m = today.getMinutes();
            let s = today.getSeconds();
            
            // Tambahkan nol di depan angka < 10
            m = checkTime(m);
            s = checkTime(s);
            
            // Format Tanggal Indonesia
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            const dateStr = today.toLocaleDateString('id-ID', options);

            const timeString = dateStr + " " + h + ":" + m + ":" + s + " WITA";
            
            // Update elemen jika ada
            const el = document.getElementById('waktu-realtime');
            if(el) {
                el.innerHTML = timeString;
                setTimeout(startTime, 1000);
            }
        }

        function checkTime(i) {
            if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
            return i;
        }
    </script>
</body>
</html>
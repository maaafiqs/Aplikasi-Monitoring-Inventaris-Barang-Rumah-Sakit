<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || ($_SESSION['role'] != "admin" && $_SESSION['role'] != "keuangan" && $_SESSION['role'] != "kepegawaian")) {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - RSU Syifa Medika</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
</head>
<body>

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3>Daftar Barang Inventaris</h3>
            </div>

            <?php
            if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal_duplikat') {
                echo "<div class='alert alert-danger alert-dismissible fade show'><strong>Gagal!</strong> Kode Barang atau Nomor Seri sudah terdaftar. <button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
            }
            ?>

            <div class="d-flex justify-content-end align-items-center mb-3">
                <?php if ($_SESSION['role'] == 'admin') { ?>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
                <?php } ?>
            </div>

            <!-- Filter & Pencarian -->
            <div class="card mb-3">
                <div class="card-body p-3">
                    <form action="" method="GET">
                        <div class="row g-2">
                            <div class="col-md-3">
                                <input type="text" name="cari" class="form-control" placeholder="Cari Nama/Kode/Seri..." value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
                            </div>
                            <div class="col-md-2">
                                <select name="kategori" class="form-select">
                                    <option value="">- Semua Kategori -</option>
                                    <?php 
                                    $cats = ['Umum', 'Elektronik', 'Alat Medis', 'Furniture', 'Kendaraan'];
                                    foreach($cats as $c) {
                                        $sel = (isset($_GET['kategori']) && $_GET['kategori'] == $c) ? 'selected' : '';
                                        echo "<option value='$c' $sel>$c</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="kondisi" class="form-select">
                                    <option value="">- Semua Kondisi -</option>
                                    <option value="Baik" <?= (isset($_GET['kondisi']) && $_GET['kondisi'] == 'Baik') ? 'selected' : '' ?>>Baik</option>
                                    <option value="Rusak Ringan" <?= (isset($_GET['kondisi']) && $_GET['kondisi'] == 'Rusak Ringan') ? 'selected' : '' ?>>Rusak Ringan</option>
                                    <option value="Rusak Berat" <?= (isset($_GET['kondisi']) && $_GET['kondisi'] == 'Rusak Berat') ? 'selected' : '' ?>>Rusak Berat</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <input type="number" name="thn_beli" class="form-control" placeholder="Thn Beli" value="<?= isset($_GET['thn_beli']) ? htmlspecialchars($_GET['thn_beli']) : '' ?>">
                            </div>
                            <div class="col-md-1">
                                <input type="number" name="thn_buat" class="form-control" placeholder="Thn Buat" value="<?= isset($_GET['thn_buat']) ? htmlspecialchars($_GET['thn_buat']) : '' ?>">
                            </div>
                            <?php if ($_SESSION['role'] == 'admin') { ?>
                            <div class="col-md-2">
                                <select name="lokasi" class="form-select">
                                    <option value="">- Semua Lokasi -</option>
                                    <option value="Ruang Keuangan" <?= (isset($_GET['lokasi']) && $_GET['lokasi'] == 'Ruang Keuangan') ? 'selected' : '' ?>>Ruang Keuangan</option>
                                    <option value="Ruang Kepegawaian" <?= (isset($_GET['lokasi']) && $_GET['lokasi'] == 'Ruang Kepegawaian') ? 'selected' : '' ?>>Ruang Kepegawaian</option>
                                </select>
                            </div>
                            <?php } ?>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="example1" class="table table-bordered table-striped" style="width: 100%">
                        <thead class="text-white" style="background-color: #6A0DAD;">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Merk</th>
                            <th>Kategori</th>
                            <th>No. Seri</th>
                            <th>Tahun Beli</th>
                            <th>Tahun Buat</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <?php if ($_SESSION['role'] == 'admin') { ?>
                            <th>Aksi</th>
                            <?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $role = $_SESSION['role'];
                        $where_clause = "WHERE 1=1";

                        if ($role == 'keuangan') {
                            $where_clause .= " AND lokasi LIKE '%Keuangan%'";
                        } elseif ($role == 'kepegawaian') {
                            $where_clause .= " AND lokasi LIKE '%Kepegawaian%'";
                        }

                        // Filter Pencarian
                        if (isset($_GET['cari']) && !empty($_GET['cari'])) {
                            $cari = mysqli_real_escape_string($conn, $_GET['cari']);
                            $where_clause .= " AND (nama_barang LIKE '%$cari%' OR kode_barang LIKE '%$cari%' OR nomor_seri LIKE '%$cari%' OR merk LIKE '%$cari%')";
                        }

                        // Filter Kategori
                        if (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
                            $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
                            $where_clause .= " AND kategori = '$kategori'";
                        }
                        // Filter Kondisi
                        if (isset($_GET['kondisi']) && !empty($_GET['kondisi'])) {
                            $kondisi = mysqli_real_escape_string($conn, $_GET['kondisi']);
                            $where_clause .= " AND kondisi = '$kondisi'";
                        }
                        // Filter Tahun
                        if (isset($_GET['thn_beli']) && !empty($_GET['thn_beli'])) {
                            $thn_beli = mysqli_real_escape_string($conn, $_GET['thn_beli']);
                            $where_clause .= " AND tahun_pembelian = '$thn_beli'";
                        }
                        if (isset($_GET['thn_buat']) && !empty($_GET['thn_buat'])) {
                            $thn_buat = mysqli_real_escape_string($conn, $_GET['thn_buat']);
                            $where_clause .= " AND tahun_pembuatan = '$thn_buat'";
                        }
                        // Filter Lokasi (Khusus Admin)
                        if (isset($_GET['lokasi']) && !empty($_GET['lokasi']) && $_SESSION['role'] == 'admin') {
                            $lokasi = mysqli_real_escape_string($conn, $_GET['lokasi']);
                            $where_clause .= " AND lokasi = '$lokasi'";
                        }

                        $query = "SELECT * FROM barang $where_clause ORDER BY nama_barang ASC";
                        $result = mysqli_query($conn, $query);

                        if (!$result) {
                            echo "<tr><td colspan='7' class='text-center text-danger'>Error: " . mysqli_error($conn) . ".<br>Pastikan tabel 'barang' sudah ada di database.</td></tr>";
                        } else {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($row['merk'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['kategori'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['nomor_seri'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['tahun_pembelian'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['tahun_pembuatan'] ?? '-'); ?></td>
                                <td><?= htmlspecialchars($row['jumlah']); ?></td>
                                <td>
                                    <?php 
                                        $kondisi = htmlspecialchars($row['kondisi']);
                                        $badge_class = 'bg-secondary';
                                        if ($kondisi == 'Baik') {
                                            $badge_class = 'bg-success';
                                        } elseif ($kondisi == 'Rusak Ringan') {
                                            $badge_class = 'bg-warning';
                                        } elseif ($kondisi == 'Rusak Berat') {
                                            $badge_class = 'bg-danger';
                                        }
                                    ?>
                                    <span class="badge <?= $badge_class; ?>"><?= $kondisi; ?></span>
                                </td>
                                <td><?= htmlspecialchars($row['lokasi']); ?></td>
                                <?php if ($_SESSION['role'] == 'admin') { ?>
                                <td>
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modal-edit<?= $row['id_barang']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="proses_hapus_barang.php?id=<?= $row['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="modal-edit<?= $row['id_barang']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Data Barang</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="proses_edit_barang.php" method="post">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">
                                                <div class="mb-3">
                                                    <label for="kode_barang" class="form-label">Kode Barang</label>
                                                    <input type="text" class="form-control" name="kode_barang" value="<?= htmlspecialchars($row['kode_barang']); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                                    <input type="text" class="form-control" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']); ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Merk / Brand</label>
                                                    <input type="text" class="form-control" name="merk" value="<?= htmlspecialchars($row['merk'] ?? ''); ?>">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Kategori</label>
                                                    <select class="form-select" name="kategori">
                                                        <option value="Umum" <?= ($row['kategori'] ?? '') == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                                                        <option value="Elektronik" <?= ($row['kategori'] ?? '') == 'Elektronik' ? 'selected' : ''; ?>>Elektronik</option>
                                                        <option value="Alat Medis" <?= ($row['kategori'] ?? '') == 'Alat Medis' ? 'selected' : ''; ?>>Alat Medis</option>
                                                        <option value="Furniture" <?= ($row['kategori'] ?? '') == 'Furniture' ? 'selected' : ''; ?>>Furniture</option>
                                                        <option value="Kendaraan" <?= ($row['kategori'] ?? '') == 'Kendaraan' ? 'selected' : ''; ?>>Kendaraan</option>
                                                    </select>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">No. Seri</label>
                                                        <input type="text" class="form-control" name="nomor_seri" value="<?= htmlspecialchars($row['nomor_seri'] ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Thn Beli</label>
                                                        <input type="number" class="form-control" name="tahun_pembelian" value="<?= htmlspecialchars($row['tahun_pembelian'] ?? ''); ?>">
                                                    </div>
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label">Thn Buat</label>
                                                        <input type="number" class="form-control" name="tahun_pembuatan" value="<?= htmlspecialchars($row['tahun_pembuatan'] ?? ''); ?>">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Pengaturan Stok & Kondisi</label>
                                                    <p class="text-muted small mb-2">Anda dapat memecah stok ke kondisi lain jika diperlukan.</p>
                                                    
                                                    <div class="input-group mb-2">
                                                        <span class="input-group-text" style="width: 120px;">Baik</span>
                                                        <input type="number" class="form-control" name="jml_baik" value="<?= ($row['kondisi'] == 'Baik') ? $row['jumlah'] : 0; ?>" min="0">
                                                        <span class="input-group-text">Unit</span>
                                                    </div>
                                                    
                                                    <div class="input-group mb-2">
                                                        <span class="input-group-text" style="width: 120px;">Rusak Ringan</span>
                                                        <input type="number" class="form-control" name="jml_rusak_ringan" value="<?= ($row['kondisi'] == 'Rusak Ringan') ? $row['jumlah'] : 0; ?>" min="0">
                                                        <span class="input-group-text">Unit</span>
                                                    </div>
                                                    
                                                    <div class="input-group mb-3">
                                                        <span class="input-group-text" style="width: 120px;">Rusak Berat</span>
                                                        <input type="number" class="form-control" name="jml_rusak_berat" value="<?= ($row['kondisi'] == 'Rusak Berat') ? $row['jumlah'] : 0; ?>" min="0">
                                                        <span class="input-group-text">Unit</span>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="lokasi" class="form-label">Lokasi</label>
                                                    <select class="form-select" name="lokasi" required>
                                                        <option value="Ruang Keuangan" <?= ($row['lokasi'] == 'Ruang Keuangan') ? 'selected' : ''; ?>>Ruang Keuangan</option>
                                                        <option value="Ruang Kepegawaian" <?= ($row['lokasi'] == 'Ruang Kepegawaian') ? 'selected' : ''; ?>>Ruang Kepegawaian</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php }
                        } ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="modal-tambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_tambah_barang.php" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" name="kode_barang" placeholder="Contoh: INV/2023/001" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nama barang" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Merk / Brand</label>
                            <input type="text" class="form-control" name="merk" placeholder="Contoh: Samsung, Ikea, dll">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori">
                                <option value="Umum">Umum</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Alat Medis">Alat Medis</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Kendaraan">Kendaraan</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">No. Seri</label>
                                <input type="text" class="form-control" name="nomor_seri">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Thn Beli</label>
                                <input type="number" class="form-control" name="tahun_pembelian" placeholder="2023">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Thn Buat</label>
                                <input type="number" class="form-control" name="tahun_pembuatan" placeholder="2023">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" name="jumlah" placeholder="Masukkan jumlah" required>
                        </div>
                        <div class="mb-3">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <select class="form-select" name="kondisi" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <select class="form-select" name="lokasi" required>
                                <option value="">-- Pilih Lokasi --</option>
                                <option value="Ruang Keuangan">Ruang Keuangan</option>
                                <option value="Ruang Kepegawaian">Ruang Kepegawaian</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <!-- Bootstrap 5 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables & Plugins -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#example1').DataTable({
                "responsive": false,
                "lengthChange": false,
                "autoWidth": false,
            });
        });
    </script>
</body>
</html>
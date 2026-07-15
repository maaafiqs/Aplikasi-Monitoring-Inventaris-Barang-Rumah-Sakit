<?php
session_start();
include '../../config/koneksi.php';

// Cek apakah user sudah login dan role-nya admin
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("location: ../../auth/login.php?pesan=belum_login");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemeliharaan - RSU Syifa Medika</title>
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
                <h3>Daftar Pemeliharaan</h3>
                <form method="GET" class="d-flex">
                    <select name="filter_lokasi" class="form-select form-select-sm" onchange="this.form.submit()" style="width: 200px;">
                        <option value="">-- Semua Ruang --</option>
                        <?php
                        $q_lokasi = mysqli_query($conn, "SELECT DISTINCT lokasi FROM barang WHERE lokasi IS NOT NULL AND lokasi != '' ORDER BY lokasi ASC");
                        while ($l = mysqli_fetch_assoc($q_lokasi)) {
                            $selected = (isset($_GET['filter_lokasi']) && $_GET['filter_lokasi'] == $l['lokasi']) ? 'selected' : '';
                            echo '<option value="' . htmlspecialchars($l['lokasi']) . '" ' . $selected . '>' . htmlspecialchars($l['lokasi']) . '</option>';
                        }
                        ?>
                    </select>
                </form>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Ruang</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $where_sql = "";
                        if (isset($_GET['filter_lokasi']) && !empty($_GET['filter_lokasi'])) {
                            $lokasi_filter = mysqli_real_escape_string($conn, $_GET['filter_lokasi']);
                            $where_sql = " WHERE b.lokasi = '$lokasi_filter' ";
                        }

                        // Query untuk mengambil data pemeliharaan dengan join ke tabel barang
                        $query = "SELECT p.*, b.nama_barang, b.lokasi 
                                    FROM pemeliharaan p 
                                    JOIN barang b ON p.id_barang = b.id_barang 
                                    $where_sql
                                    ORDER BY p.tanggal_pemeliharaan DESC";
                        $result = mysqli_query($conn, $query);

                        // Cek jika query gagal
                        if (!$result) {
                            echo "<tr><td colspan='7' class='text-center text-danger'>Error: " . mysqli_error($conn) . ".<br>Pastikan tabel 'pemeliharaan' dan 'barang' sudah ada di database.</td></tr>";
                        } else {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($row['lokasi']); ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal_pemeliharaan'])); ?></td>
                                <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                <td>Rp <?= number_format($row['biaya'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['status_pemeliharaan'] == 'Selesai') : ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php elseif ($row['status_pemeliharaan'] == 'Dalam Proses') : ?>
                                        <span class="badge bg-warning">Dalam Proses</span>
                                    <?php else : ?>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($row['status_pemeliharaan']); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modal-edit<?= $row['id_pemeliharaan']; ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="proses_hapus_pemeliharaan.php?id=<?= $row['id_pemeliharaan']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="modal-edit<?= $row['id_pemeliharaan']; ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Data Pemeliharaan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="proses_edit_pemeliharaan.php" method="post">
                                            <div class="modal-body">
                                                <input type="hidden" name="id_pemeliharaan" value="<?= $row['id_pemeliharaan']; ?>">
                                                <div class="mb-3">
                                                    <label for="id_barang" class="form-label">Nama Barang</label>
                                                    <select class="form-select" name="id_barang" required>
                                                        <?php
                                                        $barang_result = mysqli_query($conn, "SELECT id_barang, nama_barang, kondisi, nomor_seri FROM barang ORDER BY nama_barang ASC");
                                                        while ($barang_data = mysqli_fetch_assoc($barang_result)) {
                                                            $selected = ($barang_data['id_barang'] == $row['id_barang']) ? 'selected' : '';
                                                            $label = htmlspecialchars($barang_data['nama_barang']);
                                                            if (!empty($barang_data['nomor_seri']) && $barang_data['nomor_seri'] != '-') {
                                                                $label .= " (SN: " . htmlspecialchars($barang_data['nomor_seri']) . ")";
                                                            }
                                                            $label .= " [" . htmlspecialchars($barang_data['kondisi']) . "]";
                                                            echo "<option value='{$barang_data['id_barang']}' $selected>" . $label . "</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan</label>
                                                    <input type="date" class="form-control" name="tanggal_pemeliharaan" value="<?= $row['tanggal_pemeliharaan']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="keterangan" class="form-label">Keterangan</label>
                                                    <textarea class="form-control" name="keterangan" rows="3" required><?= htmlspecialchars($row['keterangan']); ?></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="biaya" class="form-label">Biaya</label>
                                                    <input type="number" class="form-control" name="biaya" value="<?= $row['biaya']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="status_pemeliharaan" class="form-label">Status</label>
                                                    <select class="form-select" name="status_pemeliharaan" required>
                                                        <option value="Dalam Proses" <?= ($row['status_pemeliharaan'] == 'Dalam Proses') ? 'selected' : ''; ?>>Dalam Proses</option>
                                                        <option value="Selesai" <?= ($row['status_pemeliharaan'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modal-tambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Pemeliharaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses_tambah_pemeliharaan.php" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tambah_lokasi" class="form-label">Pilih Ruang</label>
                            <select class="form-select" id="tambah_lokasi" required>
                                <option value="">-- Pilih Ruang --</option>
                                <?php
                                $q_lokasi_tambah = mysqli_query($conn, "SELECT DISTINCT lokasi FROM barang WHERE lokasi IS NOT NULL AND lokasi != '' ORDER BY lokasi ASC");
                                while ($l = mysqli_fetch_assoc($q_lokasi_tambah)) {
                                    echo '<option value="' . htmlspecialchars($l['lokasi']) . '">' . htmlspecialchars($l['lokasi']) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_barang" class="form-label">Nama Barang</label>
                            <select class="form-select" name="id_barang" id="tambah_id_barang" required disabled>
                                <option value="">-- Pilih Ruang Terlebih Dahulu --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_pemeliharaan" class="form-label">Tanggal Pemeliharaan</label>
                            <input type="date" class="form-control" name="tanggal_pemeliharaan" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Masukkan keterangan..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="biaya" class="form-label">Biaya</label>
                            <input type="number" class="form-control" name="biaya" placeholder="Masukkan biaya..." required>
                        </div>
                        <div class="mb-3">
                            <label for="status_pemeliharaan" class="form-label">Status</label>
                            <select class="form-select" name="status_pemeliharaan" required>
                                <option value="Dalam Proses">Dalam Proses</option>
                                <option value="Selesai">Selesai</option>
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
                "responsive": true,
                "lengthChange": false,
                "autoWidth": false,
            });

            // Data Barang untuk filtering (PHP to JS)
            const dataBarang = <?php
                $barang_list = [];
                $q_barang_all = mysqli_query($conn, "SELECT id_barang, nama_barang, lokasi, kondisi, nomor_seri FROM barang ORDER BY nama_barang ASC");
                while ($b = mysqli_fetch_assoc($q_barang_all)) {
                    $barang_list[] = [
                        'id' => $b['id_barang'],
                        'nama' => $b['nama_barang'],
                        'lokasi' => $b['lokasi'],
                        'kondisi' => $b['kondisi'],
                        'seri' => $b['nomor_seri']
                    ];
                }
                echo json_encode($barang_list);
            ?>;

            $('#tambah_lokasi').change(function() {
                const lokasi = $(this).val();
                const barangSelect = $('#tambah_id_barang');
                
                barangSelect.empty();
                
                if (lokasi) {
                    barangSelect.prop('disabled', false);
                    barangSelect.append('<option value="">-- Pilih Barang --</option>');
                    const filtered = dataBarang.filter(item => item.lokasi === lokasi);
                    filtered.forEach(item => {
                        let label = item.nama;
                        if (item.seri && item.seri !== '-' && item.seri !== '') {
                            label += ' (SN: ' + item.seri + ')';
                        }
                        label += ' [' + item.kondisi + ']';
                        barangSelect.append(new Option(label, item.id));
                    });
                } else {
                    barangSelect.prop('disabled', true);
                    barangSelect.append('<option value="">-- Pilih Ruang Terlebih Dahulu --</option>');
                }
            });
        });
    </script>
</body>
</html>
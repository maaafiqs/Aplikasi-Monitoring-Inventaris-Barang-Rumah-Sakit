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
    <title>Laporan Kerusakan Masuk - RSU Syifa Medika</title>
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
                <h3>Laporan Kerusakan dari Karyawan</h3>
            </div>
            <?php
            if (isset($_GET['pesan'])) {
                if ($_GET['pesan'] == 'sukses_update') {
                    echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                            Status laporan berhasil diperbarui.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
                } elseif ($_GET['pesan'] == 'gagal_update') {
                    echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            Gagal memperbarui status laporan.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
                }
            }
            ?>
            <div class="card">
                <div class="card-body">
                    <table id="laporanTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tgl Laporan</th>
                                <th>Nama Barang</th>
                                <th>Unit</th>
                                <th>Deskripsi Kerusakan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Query untuk mengambil data laporan dengan join ke tabel barang dan users
                            $query = "SELECT lk.*, b.nama_barang, u.username as nama_pelapor
                                        FROM laporan_kerusakan lk
                                        JOIN barang b ON lk.id_barang = b.id_barang
                                        JOIN users u ON lk.id_user_pelapor = u.id_user
                                        ORDER BY lk.tanggal_laporan DESC";
                            $result = mysqli_query($conn, $query);

                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $status = htmlspecialchars($row['status_laporan']);
                                    $badge_class = 'bg-secondary';
                                    if ($status == 'Baru') $badge_class = 'bg-primary';
                                    if ($status == 'Diproses') $badge_class = 'bg-warning text-dark';
                                    if ($status == 'Selesai') $badge_class = 'bg-success';
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_laporan'])); ?></td>
                                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_pelapor']); ?></td>
                                    <td><?= htmlspecialchars($row['deskripsi_kerusakan']); ?></td>
                                    <td><span class="badge <?= $badge_class; ?>"><?= $status; ?></span></td>
                                    <td>
                                        <?php if ($status == 'Baru') : ?>
                                            <a href="proses_update_laporan.php?id=<?= $row['id_laporan']; ?>&aksi=proses" class="btn btn-info btn-sm" title="Proses Laporan Ini">
                                                <i class="fas fa-cogs"></i> Proses
                                            </a>
                                        <?php elseif ($status == 'Diproses') : ?>
                                            <a href="proses_update_laporan.php?id=<?= $row['id_laporan']; ?>&aksi=selesai" class="btn btn-success btn-sm" title="Tandai Selesai">
                                                <i class="fas fa-check"></i> Selesai
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted fst-italic">Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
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
            $('#laporanTable').DataTable();
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RSU Syifa Medika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa;
            background-image: linear-gradient(to top, #e9d5ff, #ffffff);
        }
        .card-login { margin-top: 100px; border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-login">
                    <div class="card-header text-center text-white" style="background-color: #6A0DAD; border-radius: 15px 15px 0 0;">
                        <h4 class="mb-0">RSU Syifa Medika</h4>
                        <small>Aplikasi Monitoring Inventaris</small>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php 
                        if(isset($_GET['pesan'])){
                            if($_GET['pesan']=="gagal"){
                                echo "<div class='alert alert-danger'>Username/Password Salah!</div>";
                            } else if ($_GET['pesan'] == "logout") {
                                echo "<div class='alert alert-success'>Anda telah berhasil logout.</div>";
                            } else if ($_GET['pesan'] == "belum_login") {
                                echo "<div class='alert alert-warning'>Anda harus login untuk mengakses halaman tersebut.</div>";
                            }
                        }
                        ?>

                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn text-white" style="background-color: #6A0DAD;">LOGIN</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">
                        &copy; 2025 IT RSU Syifa Medika
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
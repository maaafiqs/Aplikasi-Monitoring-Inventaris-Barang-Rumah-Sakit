<?php
// Memulai session
session_start();

// Menghapus semua variabel session
session_unset();

// Menghancurkan session
session_destroy();

// Mengalihkan pengguna ke halaman login dengan pesan bahwa mereka telah berhasil logout.
header("Location: login.php?pesan=logout");
exit();

?>
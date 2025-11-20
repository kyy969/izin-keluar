<?php
include 'config.php';

// Catat aktivitas logout
if (isset($_SESSION['user_id'])) {
    $koneksi->query("INSERT INTO aktivitas (pengguna_id, aksi, deskripsi) VALUES ({$_SESSION['user_id']}, 'LOGOUT', 'User logout dari sistem')");
}

// Hapus session
session_unset();
session_destroy();

// Redirect ke login
redirect('login.php');
?>
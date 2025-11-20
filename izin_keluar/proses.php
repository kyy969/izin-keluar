<?php
include 'config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

switch ($action) {
    case 'batal':
        // Batalkan izin (hanya untuk siswa pemilik izin)
        if (isSiswa()) {
            $siswa_id = $_SESSION['siswa_id'];
            $koneksi->query("UPDATE izin_keluar SET status='dibatalkan' WHERE id=$id AND siswa_id=$siswa_id AND status='menunggu'");
            $_SESSION['success'] = "Izin berhasil dibatalkan!";
        }
        break;
        
    case 'selesai':
        // Tandai izin sebagai selesai
        if (isSiswa()) {
            $siswa_id = $_SESSION['siswa_id'];
            $koneksi->query("UPDATE izin_keluar SET status='selesai' WHERE id=$id AND siswa_id=$siswa_id AND status='disetujui'");
            $_SESSION['success'] = "Izin ditandai sebagai selesai!";
        }
        break;
}

// Redirect kembali ke halaman sebelumnya
header("Location: " . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit();
?>
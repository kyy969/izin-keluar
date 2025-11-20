<?php
include 'config.php';

// Cek login
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Anda belum login']);
    exit;
}

$action = $_GET['action'];
$pelanggaran_id = (int)$_GET['id'];

try {
    if ($action == 'selesai') {
        // Update status pelanggaran menjadi selesai
        $result = $koneksi->query("UPDATE pelanggaran SET status_sanksi = 'selesai' WHERE id = $pelanggaran_id");
        
        if ($result) {
            echo json_encode(['success' => true]);
        } else {
            throw new Exception("Gagal memperbarui status");
        }
    } else {
        throw new Exception("Aksi tidak valid");
    }
} catch (Exception $e) {
    error_log("Pelanggaran Processing Error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
<?php
// get_sanksi_otomatis.php
include 'config.php';

// Cek apakah parameter durasi ada
if (!isset($_GET['durasi'])) {
    echo json_encode(['success' => false, 'message' => 'Parameter durasi tidak ditemukan']);
    exit;
}

 $durasi = (int)$_GET['durasi'];

try {
    // Cari jenis sanksi yang sesuai berdasarkan rentang waktu
    $sql = "SELECT * FROM jenis_sanksi WHERE ? BETWEEN waktu_min AND waktu_max ORDER BY waktu_min DESC LIMIT 1";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $durasi);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $sanksi = $result->fetch_assoc();
        echo json_encode(['success' => true, 'sanksi' => $sanksi]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Tidak ada sanksi yang sesuai']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
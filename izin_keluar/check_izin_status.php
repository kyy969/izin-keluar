<?php
include 'config.php';

// Cek login
if (!isLoggedIn()) {
    echo json_encode(['updated' => false]);
    exit;
}

// Cek perubahan status izin
$last_check = isset($_SESSION['last_izin_check']) ? $_SESSION['last_izin_check'] : date('Y-m-d H:i:s', strtotime('-5 minutes'));

$query = "SELECT COUNT(*) as total FROM izin_keluar WHERE updated_at > '$last_check'";
$result = $koneksi->query($query);
$count = $result->fetch_assoc()['total'];

// Update last check time
$_SESSION['last_izin_check'] = date('Y-m-d H:i:s');

echo json_encode(['updated' => $count > 0]);
?>
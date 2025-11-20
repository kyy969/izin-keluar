<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isAdmin()) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['error' => 'Akses ditolak']);
    exit;
}

if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    echo json_encode(['error' => 'ID tidak valid']);
    exit;
}

$id = (int)$_GET['id'];

try {
    $sql = "
        SELECT p.*, ik.kode_izin, s.nis, s.nama_siswa, s.kelas, s.jurusan, 
               ik.tanggal_izin, ik.jam_keluar, ik.jam_kembali,
               js.nama_sanksi as jenis_sanksi_nama
        FROM pelanggaran p
        JOIN izin_keluar ik ON p.izin_id = ik.id
        JOIN siswa s ON p.siswa_id = s.id
        LEFT JOIN jenis_sanksi js ON p.sanksi_id = js.id
        WHERE p.id = ?
    ";
    
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode($data);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Server error: ' . $e->getMessage()]);
}
?>
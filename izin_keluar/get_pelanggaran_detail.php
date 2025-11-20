<?php
include 'config.php';

// Cek login
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Anda belum login']);
    exit;
}

$pelanggaran_id = (int)$_GET['id'];

// Ambil detail pelanggaran
$query = "
    SELECT p.*, ik.kode_izin, s.nama_siswa, s.kelas, s.jurusan
    FROM pelanggaran p
    JOIN izin_keluar ik ON p.izin_id = ik.id
    JOIN siswa s ON ik.siswa_id = s.id
    WHERE p.id = $pelanggaran_id
";

$result = $koneksi->query($query);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    echo json_encode($data);
} else {
    echo json_encode(['error' => 'Data tidak ditemukan']);
}
?>
<?php
include 'config.php';

// Cek login
if (!isLoggedIn()) {
    echo json_encode(['error' => 'Anda belum login']);
    exit;
}

$izin_id = (int)$_GET['id'];

// Ambil detail izin
$query = "
    SELECT ik.*, s.nama_siswa, s.kelas, s.jurusan, 
           ji.nama_izin,
           p.id as pelanggaran_id, p.jenis_pelanggaran, p.durasi_terlambat, p.sanksi, p.status_sanksi
    FROM izin_keluar ik
    LEFT JOIN siswa s ON ik.siswa_id = s.id
    LEFT JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id
    LEFT JOIN pelanggaran p ON ik.id = p.izin_id
    WHERE ik.id = $izin_id
";

$result = $koneksi->query($query);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();
    
    // Hitung jam kembali seharusnya
    $jam_keluar = new DateTime($data['jam_keluar']);
    $durasi_izin = isset($data['durasi_izin']) ? (int)$data['durasi_izin'] : 60;
    $jam_kembali_seharusnya = clone $jam_keluar;
    $jam_kembali_seharusnya->add(new DateInterval('PT' . $durasi_izin . 'M'));
    
    $data['jam_kembali_seharusnya'] = $jam_kembali_seharusnya->format('H:i');
    
    // Format pelanggaran
    if ($data['pelanggaran_id']) {
        $data['pelanggaran'] = [
            'id' => $data['pelanggaran_id'],
            'jenis_pelanggaran' => $data['jenis_pelanggaran'],
            'durasi_terlambat' => $data['durasi_terlambat'],
            'sanksi' => $data['sanksi'],
            'status_sanksi' => $data['status_sanksi']
        ];
    }
    
    echo json_encode($data);
} else {
    echo json_encode(['error' => 'Data tidak ditemukan']);
}
?>
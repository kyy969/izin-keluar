<?php
include 'config.php';

header('Content-Type: application/json');

 $response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $izin_id = isset($_POST['izin_id']) ? (int)$_POST['izin_id'] : 0;
    $durasi_terlambat = isset($_POST['durasi_terlambat']) ? (int)$_POST['durasi_terlambat'] : 0;
    
    if ($izin_id > 0 && $durasi_terlambat > 0) {
        // Ambil data izin
        $izin_query = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id");
        if ($izin_query->num_rows > 0) {
            $izin = $izin_query->fetch_assoc();
            $siswa_id = $izin['siswa_id'];
            
            // Cek apakah sudah ada pelanggaran untuk izin ini
            $cek_pelanggaran = $koneksi->query("SELECT * FROM pelanggaran WHERE izin_id = $izin_id");
            
            if ($cek_pelanggaran->num_rows == 0) {
                // Ambil aturan sanksi yang sesuai
                $query_aturan = "SELECT * FROM aturan_sanksi WHERE durasi_minimal <= $durasi_terlambat ORDER BY durasi_minimal DESC LIMIT 1";
                $result_aturan = $koneksi->query($query_aturan);
                
                if ($result_aturan->num_rows > 0) {
                    $aturan = $result_aturan->fetch_assoc();
                    $jenis_sanksi = $aturan['jenis_pelanggaran'];
                    $sanksi = $aturan['sanksi'];
                } else {
                    // Default sanksi
                    $jenis_sanksi = 'ringan';
                    $sanksi = 'Membersihkan kelas selama 15 menit';
                }
                
                // Simpan pelanggaran
                $insert = $koneksi->query("INSERT INTO pelanggaran (izin_id, siswa_id, jenis_pelanggaran, durasi_terlambat, sanksi) 
                                        VALUES ($izin_id, $siswa_id, '$jenis_sanksi', $durasi_terlambat, '$sanksi')");
                
                if ($insert) {
                    $response['success'] = true;
                    $response['jenis_sanksi'] = $jenis_sanksi;
                    $response['sanksi'] = $sanksi;
                    $response['sanksi_color'] = getSanksiColor($jenis_sanksi);
                } else {
                    $response['message'] = 'Gagal menyimpan pelanggaran: ' . $koneksi->error;
                }
            } else {
                $response['message'] = 'Pelanggaran sudah tercatat';
            }
        } else {
            $response['message'] = 'Data izin tidak ditemukan';
        }
    } else {
        $response['message'] = 'Parameter tidak valid';
    }
} else {
    $response['message'] = 'Metode request tidak valid';
}

echo json_encode($response);

function getSanksiColor($jenis_sanksi) {
    switch (strtolower($jenis_sanksi)) {
        case 'ringan':
            return 'warning';
        case 'sedang':
            return 'info';
        case 'berat':
            return 'danger';
        default:
            return 'secondary';
    }
}
?>
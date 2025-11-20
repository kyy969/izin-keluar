<?php
include 'config.php';

// Cek data siswa
 $siswa_query = $koneksi->query("SELECT id, nis, nama_siswa FROM siswa LIMIT 1");
if ($siswa_query->num_rows > 0) {
    $siswa = $siswa_query->fetch_assoc();
    $siswa_id = $siswa['id'];
    echo "Siswa ID: " . $siswa_id . " - " . $siswa['nama_siswa'] . "<br>";
    
    // Cek data jenis izin
    $jenis_izin_query = $koneksi->query("SELECT id, nama_izin FROM jenis_izin LIMIT 1");
    if ($jenis_izin_query->num_rows > 0) {
        $jenis_izin = $jenis_izin_query->fetch_assoc();
        $jenis_izin_id = $jenis_izin['id'];
        echo "Jenis Izin ID: " . $jenis_izin_id . " - " . $jenis_izin['nama_izin'] . "<br>";
        
        // Buat izin uji
        $tanggal_izin = date('Y-m-d');
        $jam_keluar = date('H:i', strtotime('-30 minutes'));
        $alasan = 'Izin untuk testing timer';
        $status = 'disetujui';
        
        $insert = $koneksi->query("INSERT INTO izin_keluar (siswa_id, jenis_izin_id, tanggal_izin, jam_keluar, alasan, status, created_at) 
                                VALUES ($siswa_id, $jenis_izin_id, '$tanggal_izin', '$jam_keluar', '$alasan', '$status', NOW())");
        
        if ($insert) {
            echo "Berhasil membuat izin uji dengan ID: " . $koneksi->insert_id;
        } else {
            echo "Gagal membuat izin uji: " . $koneksi->error;
        }
    } else {
        echo "Tidak ada data jenis izin";
    }
} else {
    echo "Tidak ada data siswa";
}
?>
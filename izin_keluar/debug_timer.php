<?php
include 'config.php';

echo "<h1>Debug Timer</h1>";

// 1. Cek apakah ada izin yang memenuhi kriteria timer
echo "<h2>1. Cek Izin yang Memenuhi Kriteria Timer</h2>";
 $query = "SELECT ik.*, s.nama_siswa, s.kelas, s.jurusan 
          FROM izin_keluar ik 
          JOIN siswa s ON ik.siswa_id = s.id 
          WHERE ik.status = 'disetujui' AND (ik.jam_kembali IS NULL OR ik.jam_kembali = '')";

 $result = $koneksi->query($query);
if ($result->num_rows > 0) {
    echo "<p>Ditemukan " . $result->num_rows . " izin yang memenuhi kriteria timer:</p>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Nama Siswa</th><th>Kelas</th><th>Status</th><th>Jam Keluar</th><th>Jam Kembali</th></tr>";
    
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama_siswa'] . "</td>";
        echo "<td>" . $row['kelas'] . " " . $row['jurusan'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>" . $row['jam_keluar'] . "</td>";
        echo "<td>" . ($row['jam_kembali'] ?: 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Tidak ada izin yang memenuhi kriteria timer.</p>";
    
    // Tampilkan semua izin untuk debugging
    echo "<h3>Semua Izin:</h3>";
    $all_query = "SELECT ik.*, s.nama_siswa, s.kelas, s.jurusan 
                 FROM izin_keluar ik 
                 JOIN siswa s ON ik.siswa_id = s.id 
                 LIMIT 10";
    $all_result = $koneksi->query($all_query);
    
    if ($all_result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nama Siswa</th><th>Status</th><th>Jam Keluar</th><th>Jam Kembali</th></tr>";
        
        while ($row = $all_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . $row['nama_siswa'] . "</td>";
            echo "<td>" . $row['status'] . "</td>";
            echo "<td>" . $row['jam_keluar'] . "</td>";
            echo "<td>" . ($row['jam_kembali'] ?: 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Tidak ada data izin sama sekali.</p>";
    }
}

// 2. Cek struktur tabel
echo "<h2>2. Struktur Tabel</h2>";
echo "<h3>Struktur Tabel izin_keluar:</h3>";
 $structure = $koneksi->query("DESCRIBE izin_keluar");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($row = $structure->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "<td>" . $row['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 3. Buat izin uji jika tidak ada
echo "<h2>3. Buat Izin Uji</h2>";

// Cek apakah ada siswa
 $siswa_query = "SELECT id, nama_siswa FROM siswa LIMIT 1";
 $siswa_result = $koneksi->query($siswa_query);

if ($siswa_result->num_rows > 0) {
    $siswa = $siswa_result->fetch_assoc();
    $siswa_id = $siswa['id'];
    
    // Cek apakah ada jenis izin
    $jenis_izin_query = "SELECT id, nama_izin FROM jenis_izin LIMIT 1";
    $jenis_izin_result = $koneksi->query($jenis_izin_query);
    
    if ($jenis_izin_result->num_rows > 0) {
        $jenis_izin = $jenis_izin_result->fetch_assoc();
        $jenis_izin_id = $jenis_izin['id'];
        
        // Hapus izin uji yang mungkin sudah ada
        $koneksi->query("DELETE FROM izin_keluar WHERE alasan LIKE '%Izin untuk testing timer%'");
        
        // Buat izin uji
        $tanggal_izin = date('Y-m-d');
        $jam_keluar = date('H:i', strtotime('-30 minutes'));
        $alasan = 'Izin untuk testing timer';
        $status = 'disetujui';
        
        $insert = $koneksi->query("INSERT INTO izin_keluar (siswa_id, jenis_izin_id, tanggal_izin, jam_keluar, alasan, status, created_at) 
                                VALUES ($siswa_id, $jenis_izin_id, '$tanggal_izin', '$jam_keluar', '$alasan', '$status', NOW())");
        
        if ($insert) {
            $izin_id = $koneksi->insert_id;
            echo "<p style='color: green;'>✓ Berhasil membuat izin uji dengan ID: $izin_id</p>";
            echo "<p>Silakan refresh halaman daftar-izin.php untuk melihat timer.</p>";
        } else {
            echo "<p style='color: red;'>✗ Gagal membuat izin uji: " . $koneksi->error . "</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Tidak ada data jenis izin.</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Tidak ada data siswa.</p>";
}
?>
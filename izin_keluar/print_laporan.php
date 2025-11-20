<?php
// Program Print Laporan dari Database

// Koneksi database (sesuaikan dengan database Anda)
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_siswa_keluar'; // Ganti dengan nama database Anda

// Buat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Query data - sesuaikan dengan tabel Anda
$sql = "SELECT id, nama, tanggal, alasan FROM izin_keluar ORDER BY tanggal DESC"; // Ganti dengan query yang sesuai
$result = $conn->query($sql);

// Fungsi untuk format laporan
function formatLaporan($result) {
    $laporan = "LAPORAN IZIN KELUAR\n";
    $laporan .= "Dicetak pada: " . date('Y-m-d H:i:s') . "\n";
    $laporan .= str_repeat("=", 50) . "\n\n";
    
    // Header tabel - PERBAIKAN DI SINI
    $laporan .= sprintf("%-5s %-20s %-15s %-30s\n", "ID", "Nama", "Tanggal", "Alasan");
    $laporan .= str_repeat("-", 70) . "\n";
    
    // Data
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $laporan .= sprintf("%-5d %-20s %-15s %-30s\n", 
                               $row['id'], 
                               $row['nama'], 
                               $row['tanggal'], 
                               $row['alasan']);
        }
    } else {
        $laporan .= "Tidak ada data ditemukan.\n";
    }
    
    $laporan .= str_repeat("=", 50) . "\n";
    $laporan .= "Total: " . $result->num_rows . " record\n";
    
    return $laporan;
}

// Generate laporan
$laporan = formatLaporan($result);

// Cetak ke layar
echo $laporan;

// Simpan ke file
$filename = "laporan_izin_keluar_" . date('Ymd_His') . ".txt";
file_put_contents($filename, $laporan);
echo "\nLaporan telah disimpan ke file: $filename\n";

// Tutup koneksi
$conn->close();
?>
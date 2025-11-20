<?php
$host = "localhost";
$username = "root";
$password = "";  // Kosong di XAMPP default
$database = "db_izin_siswa_smkmbi";

// Buat koneksi
$koneksi = new mysqli($host, $username, $password);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if ($koneksi->query($sql) === TRUE) {
    echo "Database berhasil dibuat/ada<br>";
} else {
    echo "Error creating database: " . $koneksi->error;
}

// Pilih database
$koneksi->select_db($database);

// Buat tabel jika belum ada
$sql = "CREATE TABLE IF NOT EXISTS siswa (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(10) NOT NULL,
    nama VARCHAR(50) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    alasan_izin TEXT,
    tanggal_izin DATE,
    status ENUM('pending', 'disetujui', 'ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($koneksi->query($sql) === TRUE) {
    echo "Tabel siswa berhasil dibuat/ada<br>";
} else {
    echo "Error creating table: " . $koneksi->error;
}

echo "Koneksi database berhasil!";
?>
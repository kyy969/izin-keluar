<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_siswa_keluar';

$koneksi = new mysqli($host, $username, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

session_start();
?>
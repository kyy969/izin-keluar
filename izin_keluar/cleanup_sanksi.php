<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isAdmin()) {
    $_SESSION['error'] = 'Akses ditolak';
    header('Location: login.php');
    exit;
}

// Konfirmasi ekstra
if (!isset($_GET['confirm']) || $_GET['confirm'] !== 'yes') {
    $_SESSION['error'] = 'Konfirmasi diperlukan untuk membersihkan data';
    header('Location: sanksi.php');
    exit;
}

try {
    echo "<h3>Memulai proses pembersihan data sanksi...</h3>";
    
    // 1. Hapus SEMUA data pelanggaran
    $result1 = $koneksi->query("DELETE FROM pelanggaran");
    echo "<p>✓ Data pelanggaran dihapus: " . $koneksi->affected_rows . " baris</p>";
    
    // 2. Hapus SEMUA data jenis_sanksi
    $result2 = $koneksi->query("DELETE FROM jenis_sanksi");
    echo "<p>✓ Data jenis sanksi dihapus: " . $koneksi->affected_rows . " baris</p>";
    
    // 3. Reset auto increment
    $koneksi->query("ALTER TABLE pelanggaran AUTO_INCREMENT = 1");
    $koneksi->query("ALTER TABLE jenis_sanksi AUTO_INCREMENT = 1");
    echo "<p>✓ Auto increment direset</p>";
    
    // 4. Insert data sanksi default yang BERSIH
    $default_sanksi = [
        ['Teguran Lisan', 'Siswa diberikan teguran lisan oleh guru piket', 1, 30],
        ['Peringatan Tertulis', 'Siswa membuat surat pernyataan dan diberikan peringatan tertulis', 31, 60],
        ['Pekerjaan Khusus', 'Siswa diberikan tugas khusus seperti membersihkan area tertentu', 61, 120],
        ['Pemanggilan Orang Tua', 'Orang tua siswa dipanggil untuk pembinaan', 121, 240],
        ['Skorsing', 'Siswa diberikan skorsing mengikuti pelajaran', 241, 480]
    ];
    
    $stmt = $koneksi->prepare("INSERT INTO jenis_sanksi (nama_sanksi, deskripsi, waktu_min, waktu_max) VALUES (?, ?, ?, ?)");
    $insert_count = 0;
    
    foreach ($default_sanksi as $sanksi) {
        $stmt->bind_param("ssii", $sanksi[0], $sanksi[1], $sanksi[2], $sanksi[3]);
        if ($stmt->execute()) {
            $insert_count++;
        }
    }
    
    echo "<p>✓ Data sanksi default ditambahkan: " . $insert_count . " jenis sanksi</p>";
    
    // 5. Verifikasi data
    $check_sanksi = $koneksi->query("SELECT COUNT(*) as total FROM jenis_sanksi");
    $total_sanksi = $check_sanksi->fetch_assoc()['total'];
    
    $check_pelanggaran = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran");
    $total_pelanggaran = $check_pelanggaran->fetch_assoc()['total'];
    
    echo "<h4>Verifikasi:</h4>";
    echo "<p>• Total jenis sanksi: " . $total_sanksi . "</p>";
    echo "<p>• Total pelanggaran: " . $total_pelanggaran . "</p>";
    
    $_SESSION['success'] = 'Data sanksi berhasil dibersihkan total! Sekarang hanya ada ' . $total_sanksi . ' jenis sanksi default.';
    
    echo "<p><strong>Proses selesai! Redirect dalam 3 detik...</strong></p>";
    echo "<script>setTimeout(function(){ window.location.href = 'sanksi.php'; }, 3000);</script>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    $_SESSION['error'] = 'Error: ' . $e->getMessage();
    echo "<script>setTimeout(function(){ window.location.href = 'sanksi.php'; }, 5000);</script>";
}
?>
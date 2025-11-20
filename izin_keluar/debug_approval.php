<?php
include 'config.php';

echo "<h3>Debug Approval System</h3>";
echo "<pre>";

// Cek session
echo "=== SESSION DATA ===\n";
print_r($_SESSION);

// Cek database connection
echo "\n=== DATABASE CONNECTION ===\n";
echo "Connected: " . ($koneksi ? "YES" : "NO") . "\n";
if ($koneksi) {
    echo "Database: " . $koneksi->host_info . "\n";
}

// Cek tables
echo "\n=== TABLES CHECK ===\n";
$tables = ['izin_keluar', 'siswa', 'jenis_izin', 'pengguna'];
foreach ($tables as $table) {
    $result = $koneksi->query("SHOW TABLES LIKE '$table'");
    echo "$table: " . ($result->num_rows > 0 ? "EXISTS" : "MISSING") . "\n";
}

// Cek data izin menunggu
echo "\n=== PENDING REQUESTS ===\n";
$result = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'");
$count = $result->fetch_assoc()['total'];
echo "Pending requests: $count\n";

if ($count > 0) {
    $result = $koneksi->query("SELECT ik.*, s.nama_siswa FROM izin_keluar ik JOIN siswa s ON ik.siswa_id = s.id WHERE ik.status = 'menunggu' LIMIT 3");
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Siswa: {$row['nama_siswa']}, Tanggal: {$row['tanggal_izin']}\n";
    }
}

echo "</pre>";

// Test approval process
if (isset($_GET['test'])) {
    echo "<h4>Testing Approval Process</h4>";
    
    // Cari izin untuk testing
    $test_izin = $koneksi->query("SELECT id FROM izin_keluar WHERE status = 'menunggu' LIMIT 1");
    if ($test_izin->num_rows > 0) {
        $izin_id = $test_izin->fetch_assoc()['id'];
        echo "<a href='approval.php?action=setuju&id=$izin_id' target='_blank'>Test Approve</a> | ";
        echo "<a href='approval.php?action=tolak&id=$izin_id&catatan=Test' target='_blank'>Test Reject</a>";
    } else {
        echo "No pending requests to test";
    }
}
?>

<br><br>
<a href="?test=1">Run Tests</a> | 
<a href="approval.php">Back to Approval</a>
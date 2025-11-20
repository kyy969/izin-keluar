<?php
include 'config.php';

// Cek apakah user sudah login dan merupakan admin
if (!isLoggedIn() || !isAdmin()) {
    die("Akses ditolak! Hanya admin yang bisa mengakses halaman ini.");
}

echo "<h2>Setup Database Jenis Sanksi</h2>";
echo "<p>Script ini akan membersihkan data lama dan menambahkan data sanksi default.</p>";

try {
    // 1. Hapus semua data yang ada di tabel jenis_sanksi
    echo "<p>1. Menghapus data lama...</p>";
    $koneksi->query("TRUNCATE TABLE jenis_sanksi");
    echo "<span class='text-success'>✓ Data lama berhasil dihapus</span><br>";

    // 2. Tambahkan data sanksi default dengan rentang waktu
    echo "<p>2. Menambahkan data sanksi baru...</p>";
    
    $data_sanksi = [
        [
            'nama_sanksi' => 'Keterlambatan 0-5 menit',
            'deskripsi' => 'Sanksi untuk keterlambatan 0-5 menit',
            'waktu_min' => 0,
            'waktu_max' => 5
        ],
        [
            'nama_sanksi' => 'Keterlambatan 6-10 menit',
            'deskripsi' => 'Sanksi untuk keterlambatan 6-10 menit',
            'waktu_min' => 6,
            'waktu_max' => 10
        ],
        [
            'nama_sanksi' => 'Keterlambatan 11-15 menit',
            'deskripsi' => 'Sanksi untuk keterlambatan 11-15 menit',
            'waktu_min' => 11,
            'waktu_max' => 15
        ],
        [
            'nama_sanksi' => 'Keterlambatan 16-30 menit',
            'deskripsi' => 'Sanksi untuk keterlambatan 16-30 menit',
            'waktu_min' => 16,
            'waktu_max' => 30
        ],
        [
            'nama_sanksi' => 'Keterlambatan > 30 menit',
            'deskripsi' => 'Sanksi untuk keterlambatan lebih dari 30 menit',
            'waktu_min' => 31,
            'waktu_max' => 999
        ]
    ];
    
    foreach ($data_sanksi as $index => $sanksi) {
        $nama_sanksi = $koneksi->real_escape_string($sanksi['nama_sanksi']);
        $deskripsi = $koneksi->real_escape_string($sanksi['deskripsi']);
        $waktu_min = (int)$sanksi['waktu_min'];
        $waktu_max = (int)$sanksi['waktu_max'];
        
        $sql = "INSERT INTO jenis_sanksi (nama_sanksi, deskripsi, waktu_min, waktu_max) 
                VALUES ('$nama_sanksi', '$deskripsi', $waktu_min, $waktu_max)";
        
        if ($koneksi->query($sql)) {
            echo "<span class='text-success'>✓ " . $sanksi['nama_sanksi'] . " berhasil ditambahkan</span><br>";
        } else {
            echo "<span class='text-danger'>✗ Gagal menambahkan " . $sanksi['nama_sanksi'] . ": " . $koneksi->error . "</span><br>";
        }
    }
    
    echo "<hr>";
    echo "<h3>Setup Selesai!</h3>";
    echo "<p>Database jenis_sanksi telah berhasil diisi dengan " . count($data_sanksi) . " data.</p>";
    echo "<p><a href='sanksi.php' class='btn btn-primary'>Kembali ke Halaman Sanksi</a></p>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>Error:</strong> " . $e->getMessage();
    echo "</div>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database Jenis Sanksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .text-success {
            color: #28a745;
            font-weight: bold;
        }
        .text-danger {
            color: #dc3545;
            font-weight: bold;
        }
        .btn {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Konten akan diisi oleh PHP di atas -->
    </div>
</body>
</html>
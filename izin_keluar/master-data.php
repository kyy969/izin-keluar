<?php
include 'config.php';

// Tentukan halaman aktif berdasarkan nama file
 $current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk menambahkan class active
function isActive($page_name) {
    global $current_page;
    return ($current_page == $page_name) ? 'active' : '';
}

// Redirect jika belum login atau bukan admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Ambil statistik untuk master data
 $total_siswa = 0;
 $total_sanksi = 0;

try {
    $query = $koneksi->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
    if ($query) $total_siswa = $query->fetch_assoc()['total'];
    
    $query = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran WHERE status_sanksi = 'aktif'");
    if ($query) $total_sanksi = $query->fetch_assoc()['total'];
} catch (Exception $e) {
    error_log("Error master data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Master Data - Sistem Izin Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #34495e;
        }
        
        body {
            background-color: #f8f9fa;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 1.5rem;
            cursor: pointer;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        
        .card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .card-title {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .card-text {
            color: #6c757d;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            color: #6c757d;
        }
        
        .page-header {
            margin-bottom: 2rem;
        }
        
        .page-header h1 {
            font-size: 2rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .page-header p {
            color: #6c757d;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .card-icon {
                font-size: 2.5rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .page-header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Master Data</li>
            </ol>
        </nav>
        
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-database me-2"></i>Master Data</h1>
            <p>Kelola data master siswa dan sanksi</p>
        </div>
        
        <!-- Master Data Cards -->
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="siswa.php" class="text-decoration-none">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="card-icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <h3 class="card-title">Data Siswa</h3>
                            <p class="card-text">Kelola data siswa, kelas, dan jurusan</p>
                            <div class="stat-number"><?php echo $total_siswa; ?></div>
                            <small class="text-muted">Total Siswa</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="sanksi.php" class="text-decoration-none">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="card-icon text-danger">
                                <i class="fas fa-gavel"></i>
                            </div>
                            <h3 class="card-title">Data Sanksi</h3>
                            <p class="card-text">Kelola data sanksi dan pelanggaran siswa</p>
                            <div class="stat-number"><?php echo $total_sanksi; ?></div>
                            <small class="text-muted">Sanksi Aktif</small>
                        </div>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="laporan.php" class="text-decoration-none">
                    <div class="card text-center">
                        <div class="card-body">
                            <div class="card-icon text-success">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                            <h3 class="card-title">Laporan</h3>
                            <p class="card-text">Lihat laporan dan statistik sistem</p>
                            <div class="stat-number">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <small class="text-muted">Menuju Laporan</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        
        <!-- Quick Info -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
                        <p class="card-text">
                            Master Data adalah bagian penting dari sistem ini yang mengelola data dasar seperti data siswa dan data sanksi. 
                            Pastikan data selalu terupdate untuk kelancaran sistem.
                        </p>
                        <div class="alert alert-info">
                            <i class="fas fa-lightbulb me-2"></i>
                            <strong>Tips:</strong> Klik pada kartu di atas untuk mengakses menu yang diinginkan.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
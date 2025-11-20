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

// Ambil statistik untuk admin
 $user_id = $_SESSION['user_id'];

// Inisialisasi variabel
 $total_siswa = 0;
 $total_izin = 0;
 $menunggu = 0;
 $disetujui = 0;
 $ditolak = 0;
 $laporan_bulan_ini = 0;

try {
    // Statistik untuk admin - menggunakan prepared statements
    $query = $koneksi->query("SELECT COUNT(*) as total FROM siswa WHERE status = 'aktif'");
    if ($query) $total_siswa = $query->fetch_assoc()['total'];
    
    $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar");
    if ($query) $total_izin = $query->fetch_assoc()['total'];
    
    $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'");
    if ($query) $menunggu = $query->fetch_assoc()['total'];
    
    $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'disetujui'");
    if ($query) $disetujui = $query->fetch_assoc()['total'];
    
    $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'ditolak'");
    if ($query) $ditolak = $query->fetch_assoc()['total'];
    
    // Data untuk laporan bulan ini
    $bulan_ini = date('m');
    $tahun_ini = date('Y');
    $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE MONTH(tanggal_izin) = $bulan_ini AND YEAR(tanggal_izin) = $tahun_ini");
    if ($query) $laporan_bulan_ini = $query->fetch_assoc()['total'];
    
} catch (Exception $e) {
    error_log("Error dashboard: " . $e->getMessage());
    $error_message = "Terjadi kesalahan saat memuat data. Silakan coba lagi.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - SMK Mamba'ul Ihsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        img {
            width: 100px;
            height: 100px;
        }

        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #34495e;
        }
        
        /* Sidebar untuk desktop */
        .sidebar {
            background-color: #343a40;
            color: white;
            height: 100vh;
            position: fixed;
            width: 250px;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease-in-out;
        }
        
        /* Konten utama */
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
            transition: margin-left 0.3s ease-in-out;
        }
        
        /* Navbar */
        .navbar {
            margin-left: 250px;
            transition: margin-left 0.3s ease-in-out;
        }
        
        /* === SIDEBAR NAVIGATION === */
        .sidebar .nav-link {
            color: #adb5bd !important;
            padding: 10px 15px;
            margin: 2px 0;
            border-radius: 5px;
            transition: all 0.3s ease;
            background: transparent !important;
            position: relative;
            overflow: hidden;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }

        .sidebar .nav-link:hover::before {
            left: 100%;
        }

        .sidebar .nav-link:hover {
            color: #fff !important;
            background: rgba(46, 204, 113, 0.2) !important;
            backdrop-filter: blur(8px);
            border-left: 3px solid #2ecc71;
        }

        .sidebar .nav-link.active {
            color: #fff !important;
            background: rgba(46, 204, 113, 0.3) !important;
            backdrop-filter: blur(10px);
            border-left: 3px solid #2ecc71 !important;
            font-weight: 600;
        }

        /* Pastikan tidak ada override */
        .nav-pills .nav-link.active, 
        .nav-pills .show > .nav-link {
            background-color: transparent !important;
        }
        
        /* Tombol toggle sidebar untuk mobile */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1050;
            background: #343a40;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 8px 12px;
            font-size: 1.2rem;
        }
        
        /* Overlay untuk mobile saat sidebar terbuka */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        
        /* Statistics Cards */
        .stat-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.2);
        }
        
        .stat-card .card-body {
            padding: 1.5rem;
        }
        
        .stat-card .card-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .badge-notif {
            font-size: 0.7em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Status Badge */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-menunggu { background-color: #fff3cd; color: #856404; }
        .status-disetujui { background-color: #d1edff; color: #0c5460; }
        .status-ditolak { background-color: #f8d7da; color: #721c24; }
        
        /* Card Improvements */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.5rem;
            border-radius: 15px 15px 0 0 !important;
        }
        
        /* Table Improvements */
        .table th {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem;
        }
        
        .table td {
            padding: 0.75rem;
            vertical-align: middle;
        }
        
        /* Alert Improvements */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
        }
        
        .alert-info {
            border-left-color: var(--primary);
        }
        
        .alert-success {
            border-left-color: var(--success);
        }
        
        /* Quick Actions */
        .quick-action-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 15px;
            text-decoration: none;
            color: inherit;
        }
        
        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            text-decoration: none;
            color: inherit;
        }
        
        /* Responsif untuk tablet dan mobile */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content, .navbar {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
            
            .stat-card .card-title {
                font-size: 1.8rem;
            }
            
            .stat-card .card-body {
                padding: 1.25rem;
            }
        }
        
        /* Responsif untuk mobile kecil */
        @media (max-width: 575.98px) {
            .main-content {
                padding: 15px 10px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .stat-card .card-title {
                font-size: 1.5rem;
            }
            
            .stat-card .fa-3x {
                font-size: 2em !important;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .card-header h5 {
                font-size: 1.1rem;
            }
            
            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 1rem;
            }
            
            .navbar-text {
                text-align: center;
                margin-top: 0.5rem;
            }
        }
        
        /* Efek transisi untuk konten */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Tombol Toggle Sidebar untuk Mobile -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <!-- Overlay untuk Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="p-3 text-center">
            <img src="logo.png" alt="">
            <h5><?php echo getPengaturan('nama_sekolah'); ?></h5>
            <small class="text-muted">Sistem Izin Keluar</small>
        </div>
        
        <hr class="bg-secondary">
        
        <ul class="nav nav-pills flex-column p-2">
            <!-- Menu Dashboard -->
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo isActive('index.php'); ?>">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            

              
             <li class="nav-item">
                <a href="siswa.php" class="nav-link <?php echo isActive('siswa.php'); ?>">
                    <i class="fas fa-database me-2"></i> Master Data
                </a>
            </li>
            

            
            <!-- Menu Ajukan Izin -->
            <li class="nav-item">
                <a href="admin-ajukan-izin.php" class="nav-link <?php echo isActive('admin-ajukan-izin.php'); ?>">
                    <i class="fas fa-plus-circle me-2"></i> Ajukan Izin
                </a>
            </li>
            
            <!-- Menu Daftar Izin -->
            <li class="nav-item">
                <a href="daftar-izin.php" class="nav-link <?php echo isActive('daftar-izin.php'); ?>">
                    <i class="fas fa-list me-2"></i> Daftar Izin
                    <?php 
                    // Hitung izin pending untuk notifikasi
                    try {
                        $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
                        if ($pending_count > 0) {
                            echo '<span class="badge bg-warning badge-notif float-end">'.$pending_count.'</span>';
                        }
                    } catch (Exception $e) {
                        error_log("Error counting pending izin: " . $e->getMessage());
                    }
                    ?>
                </a>
            </li>

             <!-- Menu Laporan (aktif) -->
            <li class="nav-item">
                <a href="laporan.php" class="nav-link <?php echo isActive('laporan.php'); ?>">
                    <i class="fas fa-chart-bar me-2"></i> Laporan
                </a>
            </li>
            
            <!-- Menu Logout -->
            <li class="nav-item mt-3">
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-user-shield me-2"></i> 
                <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                <small class="badge bg-light text-dark ms-2">Administrator</small>
            </span>
            <div class="navbar-text">
                <i class="fas fa-calendar me-1"></i>
                <?php echo date('d F Y'); ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content fade-in">
        <div class="container-fluid">
            <!-- Error Message -->
            <?php if (isset($error_message)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $error_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-primary">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin
                </h2>
                <div class="text-muted">
                    Selamat datang, <strong><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></strong>
                </div>
            </div>
            
            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                    <div class="card stat-card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="card-title mb-1"><?php echo $total_siswa; ?></h3>
                                    <p class="card-text mb-0">Total Siswa</p>
                                </div>
                                <div>
                                    <i class="fas fa-users fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                    <div class="card stat-card text-white bg-info">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="card-title mb-1"><?php echo $total_izin; ?></h3>
                                    <p class="card-text mb-0">Total Izin</p>
                                </div>
                                <div>
                                    <i class="fas fa-paper-plane fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                    <div class="card stat-card text-white bg-warning">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="card-title mb-1"><?php echo $menunggu; ?></h3>
                                    <p class="card-text mb-0">Menunggu</p>
                                </div>
                                <div>
                                    <i class="fas fa-clock fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4">
                    <div class="card stat-card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="card-title mb-1"><?php echo $disetujui; ?></h3>
                                    <p class="card-text mb-0">Disetujui</p>
                                </div>
                                <div>
                                    <i class="fas fa-check fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="fas fa-rocket me-2"></i>Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <a href="admin-ajukan-izin.php" class="card quick-action-card text-center p-3 border">
                                        <div class="card-body">
                                            <i class="fas fa-paper-plane fa-2x text-primary mb-2"></i>
                                            <h6>Ajukan Izin</h6>
                                            <small class="text-muted">Untuk siswa</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <a href="siswa.php" class="card quick-action-card text-center p-3 border">
                                        <div class="card-body">
                                            <i class="fas fa-users fa-2x text-info mb-2"></i>
                                            <h6>Data Siswa</h6>
                                            <small class="text-muted"><?php echo $total_siswa; ?> siswa</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <a href="daftar-izin.php" class="card quick-action-card text-center p-3 border">
                                        <div class="card-body">
                                            <i class="fas fa-list fa-2x text-secondary mb-2"></i>
                                            <h6>Daftar Izin</h6>
                                            <small class="text-muted"><?php echo $total_izin; ?> total</small>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-3 col-sm-6 mb-3">
                                    <a href="laporan.php" class="card quick-action-card text-center p-3 border">
                                        <div class="card-body">
                                            <i class="fas fa-chart-bar fa-2x text-success mb-2"></i>
                                            <h6>Laporan</h6>
                                            <small class="text-muted"><?php echo $laporan_bulan_ini; ?> izin bulan ini</small>
                                        </div>
                                    </a>
                                </div>
                                 <div class="col-md-3 col-sm-6 mb-3">
                                    <a href="siswa.php" class="card quick-action-card text-center p-3 border">
                                        <div class="card-body">
                                            <i class="fas fa-database me-2"></i>
                                            <h6>Master Data</h6>
                                            <small class="text-muted"><?php echo $total_izin; ?> total</small>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Sistem</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h6><i class="fas fa-user-shield me-2"></i>Anda login sebagai <strong>Administrator</strong></h6>
                                <p class="mb-2">Fitur yang tersedia untuk Anda:</p>
                                <ul class="mb-0">
                                    <li>✅ Management data siswa</li>
                                    <li>✅ Monitoring aktivitas sistem</li>
                                    <li>✅ Ajukan izin untuk siswa</li>
                                    <li>✅ Generate laporan izin keluar</li>
                                </ul>
                            </div>
                            
                            <div class="text-center py-3">
                                <i class="fas fa-user-shield fa-4x text-primary mb-3"></i>
                                <h4>Admin System</h4>
                                <p class="text-muted mb-0">Sistem Izin Keluar - Versi 1.0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar untuk mobile
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
            }
            
            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);
            
            // Tutup sidebar saat link diklik (untuk mobile)
            const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        toggleSidebar();
                    }
                });
            });
            
            // Handle resize window
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
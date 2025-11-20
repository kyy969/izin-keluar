<?php
include 'config.php';

// Tentukan halaman aktif berdasarkan nama file
 $current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk menambahkan class active
function isActive($page_name) {
    global $current_page;
    return ($current_page == $page_name) ? 'active' : '';
}

// Fungsi untuk mengecek apakah sub menu aktif
function isSubActive($page_names) {
    global $current_page;
    if (is_array($page_names)) {
        return in_array($current_page, $page_names) ? 'active' : '';
    }
    return ($current_page == $page_names) ? 'active' : '';
}

// Redirect jika bukan admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Proses tambah sanksi
if (isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $nama_sanksi = $koneksi->real_escape_string($_POST['nama_sanksi']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    
    try {
        $koneksi->query("INSERT INTO jenis_sanksi (nama_sanksi, deskripsi) VALUES ('$nama_sanksi', '$deskripsi')");
        $_SESSION['success'] = "Jenis sanksi berhasil ditambahkan!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('pengaturan_sanksi.php');
}

// Proses edit sanksi
if (isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = (int)$_POST['id'];
    $nama_sanksi = $koneksi->real_escape_string($_POST['nama_sanksi']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    
    try {
        $koneksi->query("UPDATE jenis_sanksi SET nama_sanksi = '$nama_sanksi', deskripsi = '$deskripsi' WHERE id = $id");
        $_SESSION['success'] = "Jenis sanksi berhasil diperbarui!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('pengaturan_sanksi.php');
}

// Proses hapus sanksi
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        // Cek apakah sanksi ini sedang digunakan
        $check = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran WHERE jenis_pelanggaran = (SELECT nama_sanksi FROM jenis_sanksi WHERE id = $id)");
        $result = $check->fetch_assoc();
        
        if ($result['total'] > 0) {
            $_SESSION['error'] = "Tidak dapat menghapus sanksi ini karena sedang digunakan!";
        } else {
            $koneksi->query("DELETE FROM jenis_sanksi WHERE id = $id");
            $_SESSION['success'] = "Jenis sanksi berhasil dihapus!";
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('pengaturan_sanksi.php');
}

// Ambil data jenis sanksi
try {
    $query = $koneksi->query("SELECT * FROM jenis_sanksi ORDER BY nama_sanksi ASC");
    $jenis_sanksi = [];
    while ($row = $query->fetch_assoc()) {
        $jenis_sanksi[] = $row;
    }
} catch (Exception $e) {
    error_log("Error fetching jenis sanksi: " . $e->getMessage());
    $jenis_sanksi = [];
}

// Hitung notifikasi untuk sidebar
try {
    $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
    $sanksi_count = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran WHERE status_sanksi = 'aktif'")->fetch_assoc()['total'];
} catch (Exception $e) {
    error_log("Error counting notifications: " . $e->getMessage());
    $pending_count = $sanksi_count = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Sanksi - Sistem Izin Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #3498db;
            --primary-light: #ebf5fb;
            --secondary: #2c3e50;
            --success: #27ae60;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #f8f9fa;
            --dark: #34495e;
            --border: #e3e6f0;
            --shadow: rgba(0, 0, 0, 0.08);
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
        
        img {
            width: 100px;
            height: 100px;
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
        
        /* CSS khusus untuk halaman pengaturan sanksi */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow);
            margin-bottom: 1.5rem;
            background: white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(0,0,0,0.12);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 1.25rem 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }
        
        .card-header h5 {
            margin-bottom: 0;
            font-weight: 600;
            color: var(--dark);
            font-size: 1.1rem;
        }
        
        /* Table Improvements */
        .table-container {
            border-radius: 0 0 12px 12px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background-color: var(--primary-light);
            color: var(--dark);
            border: none;
            padding: 1rem 0.75rem;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 1px solid var(--border);
        }
        
        .table td {
            padding: 0.85rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
            color: #555;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: #f8fafc;
        }
        
        /* Action buttons */
        .table-actions {
            white-space: nowrap;
            width: 100px;
        }
        
        .btn-action {
            padding: 0.35rem 0.6rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        /* Header actions */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        /* Alert Improvements */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            box-shadow: 0 2px 10px var(--shadow);
            padding: 1rem 1.25rem;
        }
        
        .alert-success {
            border-left-color: var(--success);
            background: linear-gradient(135deg, #f0f9f4, #e8f5e8);
            color: #155724;
        }
        
        .alert-danger {
            border-left-color: var(--danger);
            background: linear-gradient(135deg, #fdf2f2, #fde8e8);
            color: #721c24;
        }
        
        .alert-info {
            border-left-color: var(--primary);
            background: linear-gradient(135deg, #f0f8ff, #e8f4fd);
            color: #0c5460;
        }
        
        /* Button improvements */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 1.25rem;
            border: none;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
            background: linear-gradient(135deg, #2980b9, #3498db);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.4);
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
            background: linear-gradient(135deg, #c0392b, #e74c3c);
        }
        
        /* Main header */
        .page-header {
            margin-bottom: 1.5rem;
        }
        
        .page-header h2 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        /* Badge styles */
        .badge {
            font-weight: 500;
            padding: 0.35rem 0.6rem;
            font-size: 0.75rem;
        }
        
        .bg-info {
            background: linear-gradient(135deg, #3498db, #2980b9) !important;
        }
        
        .bg-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22) !important;
        }
        
        .bg-success {
            background: linear-gradient(135deg, #27ae60, #2ecc71) !important;
        }
        
        /* Empty state */
        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }
        
        .empty-state h5 {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        /* Sanksi card */
        .sanksi-card {
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .sanksi-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        
        .sanksi-card .sanksi-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .sanksi-card .sanksi-title {
            font-weight: 600;
            color: var(--dark);
            font-size: 1rem;
        }
        
        /* Dropdown Menu di Sidebar */
        .sidebar .dropdown-menu {
            position: static;
            border: none;
            background-color: rgba(0, 0, 0, 0.1);
            border-radius: 0;
            padding-left: 1.5rem;
            width: 100%;
        }

        .sidebar .dropdown-item {
            color: #adb5bd;
            padding: 0.5rem 1rem;
            margin: 0.2rem 0;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar .dropdown-item:hover {
            background-color: rgba(46, 204, 113, 0.2);
            color: #fff;
        }

        .sidebar .dropdown-item.active {
            background-color: rgba(46, 204, 113, 0.3);
            color: #fff;
            font-weight: 600;
        }

        .sidebar .dropdown-toggle::after {
            display: inline-block;
            margin-left: auto;
            vertical-align: middle;
            content: "";
            border-top: 0.3em solid;
            border-right: 0.3em solid transparent;
            border-bottom: 0;
            border-left: 0.3em solid transparent;
            transition: transform 0.3s ease;
        }

        .sidebar .dropdown-toggle.show::after {
            transform: rotate(180deg);
        }
        
        /* Modal styling */
        .modal-header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        /* Form styling */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 0.75rem 1rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        
        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--dark);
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
            
            .main-content {
                padding: 20px 15px;
            }
            
            /* Perbaikan untuk tabel pada mobile */
            .table-responsive {
                border-radius: 0 0 12px 12px;
            }
            
            .table th, .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
            
            /* Perbaikan untuk header actions pada mobile */
            .header-actions {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }
        }
        
        /* Responsif untuk perangkat sangat kecil (mobile portrait) */
        @media (max-width: 575.98px) {
            .page-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }
            
            .page-header h2 {
                font-size: 1.5rem;
            }
            
            .card-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 1rem;
            }
            
            .card-header h5 {
                font-size: 1rem;
            }
            
            .table th, .table td {
                padding: 0.6rem 0.4rem;
                font-size: 0.75rem;
            }
            
            /* Perbaikan untuk tombol aksi pada mobile */
            .table-actions {
                width: 80px;
            }
            
            .btn-action {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
        }
        
        /* Efek transisi untuk konten */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(15px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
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
            <img src="logo.png" alt="Logo Sekolah">
            <h5><?php echo getPengaturan('nama_sekolah'); ?></h5>
            <small class="text-muted">Sistem Izin Keluar</small>
        </div>
        
        <hr class="bg-secondary mx-3">
        
        <ul class="nav nav-pills flex-column p-2">
            <!-- Menu Dashboard -->
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo isActive('index.php'); ?>">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <!-- Menu Master Data dengan Dropdown -->
            <li class="nav-item">
                <a class="nav-link dropdown-toggle <?php echo isSubActive(['siswa.php', 'sanksi.php', 'pengaturan_sanksi.php']); ?>" 
                   href="#" id="masterDataDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-database me-2"></i> Master Data
                </a>
                <ul class="dropdown-menu <?php echo isSubActive(['siswa.php', 'sanksi.php', 'pengaturan_sanksi.php']) ? 'show' : ''; ?>" aria-labelledby="masterDataDropdown">
                    <li>
                        <a class="dropdown-item <?php echo isActive('siswa.php'); ?>" href="siswa.php">
                            <i class="fas fa-users me-2"></i> Data Siswa
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item <?php echo isActive('sanksi.php'); ?>" href="sanksi.php">
                            <i class="fas fa-gavel me-2"></i> Data Sanksi
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item <?php echo isActive('pengaturan_sanksi.php'); ?>" href="pengaturan_sanksi.php">
                            <i class="fas fa-cog me-2"></i> Pengaturan Sanksi
                        </a>
                    </li>
                </ul>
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
            
            <!-- Menu Laporan -->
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
            <!-- Header Section -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>
                            <i class="fas fa-cog me-2 text-primary"></i>Pengaturan Sanksi
                        </h2>
                        <p class="text-muted mb-0">Kelola jenis-jenis sanksi yang tersedia dalam sistem</p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="fas fa-plus me-2"></i> Tambah Sanksi
                        </button>
                    </div>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-list me-2 text-primary"></i>Daftar Jenis Sanksi
                        <small class="text-muted ms-2">Total: <?php echo count($jenis_sanksi); ?> jenis sanksi</small>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Sanksi</th>
                                        <th>Deskripsi</th>
                                        <th class="table-actions text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($jenis_sanksi) > 0): ?>
                                        <?php $no = 1; foreach ($jenis_sanksi as $sanksi): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td>
                                                <strong><?php echo $sanksi['nama_sanksi']; ?></strong>
                                            </td>
                                            <td>
                                                <?php echo $sanksi['deskripsi'] ?: '-'; ?>
                                            </td>
                                            <td class="table-actions text-center">
                                                <button type="button" class="btn btn-primary btn-action btn-sm" 
                                                        data-bs-toggle="modal" data-bs-target="#editModal"
                                                        data-id="<?php echo $sanksi['id']; ?>"
                                                        data-nama="<?php echo $sanksi['nama_sanksi']; ?>"
                                                        data-deskripsi="<?php echo $sanksi['deskripsi']; ?>"
                                                        title="Edit Sanksi">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                
                                                <a href="pengaturan_sanksi.php?action=hapus&id=<?php echo $sanksi['id']; ?>" 
                                                   class="btn btn-danger btn-action btn-sm"
                                                   onclick="return confirm('Apakah Anda yakin ingin menghapus jenis sanksi ini?')"
                                                   title="Hapus Sanksi">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="empty-state">
                                                <i class="fas fa-gavel text-muted"></i>
                                                <h5 class="text-muted">Belum ada data jenis sanksi</h5>
                                                <p class="text-muted mb-0">Silakan tambahkan jenis sanksi terlebih dahulu</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Sanksi -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-plus me-2"></i> Tambah Jenis Sanksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="pengaturan_sanksi.php">
                    <input type="hidden" name="action" value="tambah">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_sanksi" class="form-label">Nama Sanksi</label>
                            <input type="text" class="form-control" id="nama_sanksi" name="nama_sanksi" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Sanksi -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i> Edit Jenis Sanksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="pengaturan_sanksi.php">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_sanksi" class="form-label">Nama Sanksi</label>
                            <input type="text" class="form-control" id="edit_nama_sanksi" name="nama_sanksi" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // JavaScript untuk sidebar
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

            // Handle dropdown menu di sidebar
            const dropdownToggles = document.querySelectorAll('.sidebar .dropdown-toggle');
            
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const dropdownMenu = this.nextElementSibling;
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    
                    // Tutup semua dropdown lain
                    document.querySelectorAll('.sidebar .dropdown-menu').forEach(menu => {
                        if (menu !== dropdownMenu) {
                            menu.classList.remove('show');
                        }
                    });
                    
                    document.querySelectorAll('.sidebar .dropdown-toggle').forEach(toggler => {
                        if (toggler !== this) {
                            toggler.classList.remove('show');
                            toggler.setAttribute('aria-expanded', 'false');
                        }
                    });
                    
                    // Toggle dropdown saat ini
                    dropdownMenu.classList.toggle('show');
                    this.classList.toggle('show');
                    this.setAttribute('aria-expanded', !isExpanded);
                });
            });

            // Handler untuk modal edit
            var editModal = document.getElementById('editModal');
            
            editModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var nama = button.getAttribute('data-nama');
                var deskripsi = button.getAttribute('data-deskripsi');
                
                document.getElementById('edit_id').value = id;
                document.getElementById('edit_nama_sanksi').value = nama;
                document.getElementById('edit_deskripsi').value = deskripsi;
            });

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (alert && alert.classList.contains('show')) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
        });
    </script>
</body>
</html>
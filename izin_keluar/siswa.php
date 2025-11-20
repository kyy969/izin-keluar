<?php
include_once 'config.php';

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

// Tambah siswa baru
if (isset($_POST['tambah_siswa'])) {
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nama_wali = $_POST['nama_wali'];
    
    try {
        // Generate NIS otomatis dan unik (format: tahun + 4 digit random)
        do {
            $tahun = date('Y');
            $random = sprintf('%04d', mt_rand(1, 9999));
            $nis = $tahun . $random;
            
            // Cek keunikan NIS
            $stmt_check = $koneksi->prepare("SELECT nis FROM siswa WHERE nis = ?");
            $stmt_check->bind_param("s", $nis);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
        } while ($result_check->num_rows > 0);
        
        // Insert siswa baru dengan prepared statement
        $stmt_siswa = $koneksi->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, jurusan, nama_wali, status) VALUES (?, ?, ?, ?, ?, 'aktif')");
        $stmt_siswa->bind_param("sssss", $nis, $nama_siswa, $kelas, $jurusan, $nama_wali);
        $stmt_siswa->execute();
        
        $siswa_id = $stmt_siswa->insert_id;
        
        // Buat akun pengguna
        $username = $nis;
        $password_default = 'password';
        $hashed_password = password_hash($password_default, PASSWORD_DEFAULT);
        $peran = 'siswa';
        
        $stmt_pengguna = $koneksi->prepare("INSERT INTO pengguna (username, password, peran, siswa_id) VALUES (?, ?, ?, ?)");
        $stmt_pengguna->bind_param("sssi", $username, $hashed_password, $peran, $siswa_id);
        $stmt_pengguna->execute();
        
        $_SESSION['success'] = "Siswa berhasil ditambahkan! NIS: $nis. Password default: '$password_default'";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

// Edit siswa
if (isset($_POST['edit_siswa'])) {
    $id = (int)$_POST['id'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jurusan = $_POST['jurusan'];
    $nama_wali = $_POST['nama_wali'];
    
    try {
        $stmt = $koneksi->prepare("UPDATE siswa SET nama_siswa = ?, kelas = ?, jurusan = ?, nama_wali = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $nama_siswa, $kelas, $jurusan, $nama_wali, $id);
        $stmt->execute();
        
        $_SESSION['success'] = "Data siswa berhasil diperbarui!";
        
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('siswa.php');
}

// Hapus siswa single
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    try {
        // Hapus data terkait di tabel pengguna terlebih dahulu
        $stmt_pengguna = $koneksi->prepare("DELETE FROM pengguna WHERE siswa_id = ?");
        $stmt_pengguna->bind_param("i", $id);
        $stmt_pengguna->execute();

        // Hapus data siswa
        $stmt_siswa = $koneksi->prepare("DELETE FROM siswa WHERE id = ?");
        $stmt_siswa->bind_param("i", $id);
        $stmt_siswa->execute();
        
        $_SESSION['success'] = "Siswa berhasil dihapus!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    redirect('siswa.php');
}

// Hapus siswa massal
if (isset($_GET['hapus_massal'])) {
    if (isset($_GET['siswa_ids']) && !empty($_GET['siswa_ids'])) {
        $siswa_ids = explode(',', $_GET['siswa_ids']);
        $deleted_count = 0;
        $error_count = 0;
        
        // Siapkan statement di luar loop untuk efisiensi
        $stmt_pengguna = $koneksi->prepare("DELETE FROM pengguna WHERE siswa_id = ?");
        $stmt_siswa = $koneksi->prepare("DELETE FROM siswa WHERE id = ?");
        
        foreach ($siswa_ids as $siswa_id) {
            $id = (int)$siswa_id;
            if ($id > 0) {
                try {
                    $koneksi->begin_transaction(); // Mulai transaksi

                    // Hapus dari tabel pengguna
                    $stmt_pengguna->bind_param("i", $id);
                    $stmt_pengguna->execute();

                    // Hapus dari tabel siswa
                    $stmt_siswa->bind_param("i", $id);
                    $stmt_siswa->execute();
                    
                    $koneksi->commit(); // Commit jika berhasil
                    $deleted_count++;
                } catch (Exception $e) {
                    $koneksi->rollback(); // Rollback jika gagal
                    $error_count++;
                    error_log("Error deleting student ID $id: " . $e->getMessage());
                }
            }
        }
        
        if ($deleted_count > 0) {
            $_SESSION['success'] = "Berhasil menghapus $deleted_count siswa.";
        }
        if ($error_count > 0) {
            $_SESSION['error'] = "Gagal menghapus $error_count siswa. Mungkin ada data terkait di tabel lain.";
        }
    } else {
        $_SESSION['error'] = "Tidak ada siswa yang dipilih!";
    }
    redirect('siswa.php');
}

// Query data siswa dengan prepared statement
 $stmt = $koneksi->prepare("SELECT id, nis, nama_siswa, kelas, jurusan, nama_wali FROM siswa WHERE status = 'aktif' ORDER BY kelas, nama_siswa");
 $stmt->execute();
 $query = $stmt->get_result();

// Hitung notifikasi untuk sidebar dengan prepared statement
try {
    $stmt_pending = $koneksi->prepare("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'");
    $stmt_pending->execute();
    $pending_count = $stmt_pending->get_result()->fetch_assoc()['total'];
    
    $stmt_sanksi = $koneksi->prepare("SELECT COUNT(*) as total FROM pelanggaran WHERE status_sanksi = 'aktif'");
    $stmt_sanksi->execute();
    $sanksi_count = $stmt_sanksi->get_result()->fetch_assoc()['total'];
    
    $approval_count = $pending_count; // Asumsikan approval count sama dengan pending

} catch (Exception $e) {
    error_log("Error counting notifications: " . $e->getMessage());
    $pending_count = $approval_count = $sanksi_count = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Siswa - Sistem Izin Keluar</title>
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

        .nav-pills .nav-link.active, 
        .nav-pills .show > .nav-link {
            background-color: transparent !important;
        }
        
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
        
        .checkbox-cell {
            width: 45px;
            text-align: center;
            padding: 0.85rem 0.5rem !important;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            cursor: pointer;
            border: 1.5px solid #ddd;
            transition: all 0.2s ease;
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-check-input:focus {
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        
        .selected-row {
            background-color: var(--primary-light) !important;
        }
        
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
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .selected-count {
            background: var(--primary);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
            box-shadow: 0 2px 8px rgba(52, 152, 219, 0.3);
        }
        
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
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.4);
            background: linear-gradient(135deg, #c0392b, #e74c3c);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            box-shadow: 0 2px 8px rgba(149, 165, 166, 0.3);
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #7f8c8d, #95a5a6);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            box-shadow: 0 2px 8px rgba(243, 156, 18, 0.3);
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #e67e22, #f39c12);
        }
        
        .page-header {
            margin-bottom: 1.5rem;
        }
        
        .page-header h2 {
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .badge {
            font-weight: 500;
            padding: 0.35rem 0.6rem;
            font-size: 0.75rem;
        }
        
        .bg-info {
            background: linear-gradient(135deg, #3498db, #2980b9) !important;
        }
        
        .bg-pink {
            background: linear-gradient(135deg, #e84393, #fd79a8) !important;
        }
        
        .bg-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d) !important;
        }
        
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
        
        .search-box {
            position: relative;
            max-width: 300px;
        }
        
        .search-box .form-control {
            padding-left: 2.5rem;
            border-radius: 8px;
            border: 1px solid var(--border);
        }
        
        .search-box .search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 5;
        }
        
        .loading-indicator {
            display: none;
            text-align: center;
            padding: 1rem;
        }
        
        .loading-indicator i {
            font-size: 1.5rem;
            color: var(--primary);
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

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
            
            .table-responsive {
                border-radius: 0 0 12px 12px;
            }
            
            .table th, .table td {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
            
            .table th:nth-child(2), 
            .table td:nth-child(2) {
                display: none;
            }
            
            .header-actions {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start;
            }
            
            .selected-count {
                font-size: 0.7rem;
                padding: 0.3rem 0.6rem;
            }
            
            .modal-dialog {
                margin: 1rem;
            }
            
            .modal-body .row {
                margin-bottom: 0;
            }
            
            .modal-body .col-md-6,
            .modal-body .col-md-4 {
                margin-bottom: 1rem;
            }
        }
        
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
            
            .table th:nth-child(5), 
            .table td:nth-child(5) {
                display: none;
            }
            
            .table th, .table td {
                padding: 0.6rem 0.4rem;
                font-size: 0.75rem;
            }
            
            .checkbox-cell {
                width: 35px;
                padding: 0.6rem 0.3rem !important;
            }
            
            .form-check-input {
                width: 16px;
                height: 16px;
            }
            
            .table-actions {
                width: 80px;
            }
            
            .btn-action {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .modal-dialog {
                margin: 0.5rem;
            }
            
            .modal-header h5 {
                font-size: 1.1rem;
            }
            
            .modal-body {
                padding: 1rem;
            }
            
            .modal-footer {
                padding: 0.75rem;
            }
            
            .modal-footer .btn {
                padding: 0.4rem 0.8rem;
                font-size: 0.85rem;
            }
        }
        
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
    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="sidebar" id="sidebar">
        <div class="p-3 text-center">
            <img src="logo.png" alt="Logo Sekolah">
            <h5><?php echo getPengaturan('nama_sekolah'); ?></h5>
            <small class="text-muted">Sistem Izin Keluar</small>
        </div>
        
        <hr class="bg-secondary mx-3">
        
        <ul class="nav nav-pills flex-column p-2">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo isActive('index.php'); ?>">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link dropdown-toggle <?php echo isSubActive(['siswa.php', 'sanksi.php']); ?>" 
                   href="#" id="masterDataDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-database me-2"></i> Master Data
                </a>
                <ul class="dropdown-menu <?php echo isSubActive(['siswa.php', 'sanksi.php']) ? 'show' : ''; ?>" aria-labelledby="masterDataDropdown">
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
                </ul>
            </li>
            
            <li class="nav-item">
                <a href="admin-ajukan-izin.php" class="nav-link <?php echo isActive('admin-ajukan-izin.php'); ?>">
                    <i class="fas fa-plus-circle me-2"></i> Ajukan Izin
                </a>
            </li>
            
            <li class="nav-item">
                <a href="daftar-izin.php" class="nav-link <?php echo isActive('daftar-izin.php'); ?>">
                    <i class="fas fa-list me-2"></i> Daftar Izin
                    <?php if ($pending_count > 0): ?>
                        <span class="badge bg-warning badge-notif float-end"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="laporan.php" class="nav-link <?php echo isActive('laporan.php'); ?>">
                    <i class="fas fa-chart-bar me-2"></i> Laporan
                </a>
            </li>
            
            <li class="nav-item mt-3">
                <a href="logout.php" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
    </div>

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

    <div class="main-content fade-in">
        
        <div class="container-fluid">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>
                            <i class="fas fa-users me-2 text-primary"></i>Data Siswa
                        </h2>
                        <p class="text-muted mb-0">Kelola data siswa dan informasi terkait</p>
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahSiswaModal">
                        <i class="fas fa-plus me-1"></i> Tambah Siswa
                    </button>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2 text-primary"></i>Daftar Siswa Aktif
                            <small class="text-muted ms-2">Total: <?php echo $query ? $query->num_rows : 0; ?> siswa</small>
                        </h5>
                        <div class="header-actions">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" id="searchInput" class="form-control" placeholder="Cari siswa...">
                            </div>
                            <span id="selectedCount" class="selected-count d-none">0 terpilih</span>
                            <button type="button" class="btn btn-danger btn-sm" id="hapusMassalBtn" disabled>
                                <i class="fas fa-trash me-1"></i> Hapus Terpilih
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-container">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th class="checkbox-cell">
                                            <input type="checkbox" id="selectAll" class="form-check-input">
                                        </th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Konsentrasi</th>
                                        <th>Wali Kelas</th>
                                        <th class="table-actions text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="siswaTableBody">
                                    <?php if ($query && $query->num_rows > 0): ?>
                                        <?php while ($row = $query->fetch_assoc()): ?>
                                        <tr>
                                            <td class="checkbox-cell">
                                                <input type="checkbox" name="siswa_ids" value="<?php echo $row['id']; ?>" class="siswa-checkbox form-check-input">
                                            </td>
                                            <td>
                                                <strong class="text-primary"><?php echo $row['nis']; ?></strong>
                                            </td>
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($row['nama_siswa']); ?></div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['kelas']); ?></span>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?php echo htmlspecialchars($row['jurusan']); ?></small>
                                            </td>
                                            <td>
                                                <small><?php echo htmlspecialchars($row['nama_wali'] ?: '-'); ?></small>
                                            </td>
                                            <td class="table-actions text-center">
                                                <button type="button" class="btn btn-warning btn-action btn-sm edit-siswa" 
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-nis="<?php echo $row['nis']; ?>"
                                                        data-nama="<?php echo htmlspecialchars($row['nama_siswa']); ?>"
                                                        data-kelas="<?php echo htmlspecialchars($row['kelas']); ?>"
                                                        data-jurusan="<?php echo htmlspecialchars($row['jurusan']); ?>"
                                                        data-wali="<?php echo htmlspecialchars($row['nama_wali']); ?>"
                                                        title="Edit Siswa">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="siswa.php?hapus=<?php echo $row['id']; ?>" 
                                                   class="btn btn-danger btn-action btn-sm"
                                                   onclick="return confirm('Hapus siswa <?php echo addslashes($row['nama_siswa']); ?>?')"
                                                   title="Hapus Siswa">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="empty-state">
                                                <i class="fas fa-users text-muted"></i>
                                                <h5 class="text-muted">Belum ada data siswa</h5>
                                                <p class="text-muted mb-0">Klik tombol "Tambah Siswa" untuk menambahkan data siswa pertama</p>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="loading-indicator" id="loadingIndicator">
                            <i class="fas fa-spinner"></i>
                            <p class="mt-2 mb-0">Memuat data...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Siswa -->
    <div class="modal fade" id="tambahSiswaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user-plus me-2 text-primary"></i>Tambah Siswa Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_siswa" class="form-control" required placeholder="Masukkan nama lengkap siswa">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konsentrasi</label>
                            <select name="jurusan" class="form-select" required>
                                <option value="">Pilih Konsentrasi</option>
                                <option value="RPL">RPL - Rekayasa Perangkat Lunak</option>
                                <option value="KULINER">KULINER - Tata Boga</option>
                                <option value="ATPH">ATPH - Agribisnis Tanaman</option>
                                <option value="DPB">DPB - Desain produksi busana</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Wali Kelas</label>
                            <input type="text" name="nama_wali" class="form-control" required placeholder="Masukkan nama wali kelas">
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> 
                            NIS akan dibuat otomatis dan akun login dibuat dengan password default "password"
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" name="tambah_siswa" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Siswa -->
    <div class="modal fade" id="editSiswaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-user-edit me-2 text-warning"></i>Edit Data Siswa
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" id="edit_nis" class="form-control" readonly>
                            <small class="text-muted">NIS tidak dapat diubah</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_siswa" id="edit_nama_siswa" class="form-control" required placeholder="Masukkan nama lengkap siswa">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select name="kelas" id="edit_kelas" class="form-select" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X">X</option>
                                <option value="XI">XI</option>
                                <option value="XII">XII</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konsentrasi</label>
                            <select name="jurusan" id="edit_jurusan" class="form-select" required>
                                <option value="">Pilih Konsentrasi</option>
                                <option value="RPL">RPL - Rekayasa Perangkat Lunak</option>
                                <option value="KULINER">KULINER - Tata Boga</option>
                                <option value="ATPH">ATPH - Agribisnis Tanaman</option>
                                <option value="DPB">DPB - Desain produksi busana</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Wali Kelas</label>
                            <input type="text" name="nama_wali" id="edit_nama_wali" class="form-control" required placeholder="Masukkan nama wali kelas">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" name="edit_siswa" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
            }
            
            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);
            
            const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        toggleSidebar();
                    }
                });
            });
            
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                }
            });

            const dropdownToggles = document.querySelectorAll('.sidebar .dropdown-toggle');
            
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const dropdownMenu = this.nextElementSibling;
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    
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
                    
                    dropdownMenu.classList.toggle('show');
                    this.classList.toggle('show');
                    this.setAttribute('aria-expanded', !isExpanded);
                });
            });

            const selectAll = document.getElementById('selectAll');
            const siswaCheckboxes = document.querySelectorAll('.siswa-checkbox');
            const hapusMassalBtn = document.getElementById('hapusMassalBtn');
            const selectedCount = document.getElementById('selectedCount');

            function updateSelection() {
                let selected = 0;
                siswaCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        selected++;
                        checkbox.closest('tr').classList.add('selected-row');
                    } else {
                        checkbox.closest('tr').classList.remove('selected-row');
                    }
                });
                
                if (selected > 0) {
                    selectedCount.textContent = selected + ' terpilih';
                    selectedCount.classList.remove('d-none');
                    hapusMassalBtn.disabled = false;
                } else {
                    selectedCount.classList.add('d-none');
                    hapusMassalBtn.disabled = true;
                }
                
                if (selectAll) {
                    selectAll.checked = selected === siswaCheckboxes.length;
                    selectAll.indeterminate = selected > 0 && selected < siswaCheckboxes.length;
                }
            }

            if (selectAll) {
                selectAll.addEventListener('change', function() {
                    siswaCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateSelection();
                });
            }

            siswaCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });

            if (hapusMassalBtn) {
                hapusMassalBtn.addEventListener('click', function() {
                    const selectedIds = [];
                    siswaCheckboxes.forEach(checkbox => {
                        if (checkbox.checked) {
                            selectedIds.push(checkbox.value);
                        }
                    });
                    
                    if (selectedIds.length > 0) {
                        const confirmDelete = confirm(`Apakah Anda yakin ingin menghapus ${selectedIds.length} siswa yang dipilih?\n\nData yang dihapus tidak dapat dikembalikan!`);
                        if (confirmDelete) {
                            window.location.href = `siswa.php?hapus_massal=1&siswa_ids=${selectedIds.join(',')}`;
                        }
                    }
                });
            }

            const searchInput = document.getElementById('searchInput');
            const siswaTableBody = document.getElementById('siswaTableBody');
            const loadingIndicator = document.getElementById('loadingIndicator');
            
            if (searchInput) {
                let searchTimeout;
                
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const searchTerm = this.value.trim();
                    
                    if (searchTerm.length === 0) {
                        resetSearch();
                        return;
                    }
                    
                    siswaTableBody.style.display = 'none';
                    loadingIndicator.style.display = 'block';
                    
                    searchTimeout = setTimeout(() => {
                        performSearch(searchTerm);
                    }, 500);
                });
                
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        resetSearch();
                    }
                });
            }
            
            function performSearch(searchTerm) {
                const rows = siswaTableBody.querySelectorAll('tr');
                let foundResults = false;
                
                rows.forEach(row => {
                    const cells = row.querySelectorAll('td');
                    let rowText = '';
                    
                    cells.forEach(cell => {
                        rowText += cell.textContent.toLowerCase() + ' ';
                    });
                    
                    if (rowText.includes(searchTerm.toLowerCase())) {
                        row.style.display = '';
                        foundResults = true;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                loadingIndicator.style.display = 'none';
                siswaTableBody.style.display = '';
                
                if (!foundResults) {
                    const noResultsRow = document.createElement('tr');
                    noResultsRow.innerHTML = `
                        <td colspan="7" class="empty-state">
                            <i class="fas fa-search text-muted"></i>
                            <h5 class="text-muted">Tidak ada hasil ditemukan</h5>
                            <p class="text-muted mb-0">Tidak ada siswa yang cocok dengan pencarian "${searchTerm}"</p>
                        </td>
                    `;
                    siswaTableBody.appendChild(noResultsRow);
                }
            }
            
            function resetSearch() {
                const rows = siswaTableBody.querySelectorAll('tr');
                rows.forEach(row => {
                    row.style.display = '';
                });
                
                const noResultsRow = siswaTableBody.querySelector('.empty-state');
                if (noResultsRow && noResultsRow.closest('tr')) {
                    noResultsRow.closest('tr').remove();
                }
            }
            
            const editButtons = document.querySelectorAll('.edit-siswa');
            const editSiswaModal = new bootstrap.Modal(document.getElementById('editSiswaModal'));
            
            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const nis = this.getAttribute('data-nis');
                    const nama = this.getAttribute('data-nama');
                    const kelas = this.getAttribute('data-kelas');
                    const jurusan = this.getAttribute('data-jurusan');
                    const wali = this.getAttribute('data-wali');
                    
                    document.getElementById('edit_id').value = id;
                    document.getElementById('edit_nis').value = nis;
                    document.getElementById('edit_nama_siswa').value = nama;
                    document.getElementById('edit_kelas').value = kelas;
                    document.getElementById('edit_jurusan').value = jurusan;
                    document.getElementById('edit_nama_wali').value = wali;
                    
                    editSiswaModal.show();
                });
            });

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
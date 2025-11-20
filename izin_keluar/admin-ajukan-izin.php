<?php
include 'config.php';

// Tentukan halaman aktif berdasarkan nama file
 $current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk menambahkan class active
function isActive($page_name) {
    global $current_page;
    return ($current_page == $page_name) ? 'active' : '';
}

// Redirect jika bukan admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}

// Debug: Cek session dan role
error_log("Ajukan Izin Page - User: " . $_SESSION['username'] . ", Role: " . $_SESSION['peran']);

// Ambil jenis izin default dari database
 $default_jenis_izin = null;
try {
    $default_query = $koneksi->query("SELECT id FROM jenis_izin WHERE status = 'aktif' ORDER BY id LIMIT 1");
    if ($default_query && $default_query->num_rows > 0) {
        $default_jenis_izin = $default_query->fetch_assoc()['id'];
    } else {
        // Jika tidak ada jenis izin aktif, gunakan ID 1 sebagai default
        $default_jenis_izin = 1;
    }
} catch (Exception $e) {
    error_log("Error getting default jenis izin: " . $e->getMessage());
    $default_jenis_izin = 1; // Fallback ke ID 1
}

// Proses pengajuan izin
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siswa_id = (int)$_POST['siswa_id'];
    $tanggal_izin = $koneksi->real_escape_string($_POST['tanggal_izin']);
    $jam_keluar = $koneksi->real_escape_string($_POST['jam_keluar']);
    $jam_kembali = $koneksi->real_escape_string($_POST['jam_kembali']);
    $alasan = $koneksi->real_escape_string($_POST['alasan']);

    $admin_id = $_SESSION['user_id'];
    
    error_log("Processing izin submission for siswa_id: $siswa_id by admin: $admin_id");
    
    try {
        // Validasi data
        if (empty($siswa_id) || empty($tanggal_izin) || empty($jam_keluar) || empty($jam_kembali) || empty($alasan)) {
            throw new Exception("Semua field wajib diisi!");
        }
        
        // Validasi tanggal tidak boleh kurang dari hari ini
        $today = date('Y-m-d');
        if ($tanggal_izin < $today) {
            throw new Exception("Tanggal izin tidak boleh kurang dari hari ini!");
        }
        
        // Validasi jam kembali harus lebih besar dari jam keluar
        if (strtotime($jam_kembali) <= strtotime($jam_keluar)) {
            throw new Exception("Jam kembali harus lebih besar dari jam keluar!");
        }
        
        // Cek apakah siswa sudah memiliki izin di tanggal yang sama
        $check_existing = $koneksi->query("
            SELECT id FROM izin_keluar 
            WHERE siswa_id = $siswa_id 
            AND tanggal_izin = '$tanggal_izin' 
            AND status IN ('menunggu', 'disetujui')
        ");
        
        if ($check_existing->num_rows > 0) {
            throw new Exception("Siswa sudah memiliki izin yang aktif pada tanggal tersebut!");
        }
        
        // PERBAIKAN: Status menjadi 'menunggu' bukan 'disetujui'
        $kode_izin = 'IZIN_' . date('Ymd') . '_' . $siswa_id . '_' . time();
        
        // Insert data izin dengan status 'menunggu' dan jenis_izin_id default
        $query = "INSERT INTO izin_keluar 
                  (kode_izin, siswa_id, jenis_izin_id, tanggal_izin, jam_keluar, jam_kembali, alasan, status) 
                  VALUES ('$kode_izin', $siswa_id, $default_jenis_izin, '$tanggal_izin', '$jam_keluar', '$jam_kembali', '$alasan', 'menunggu')";
        
        $result = $koneksi->query($query);
        
        if ($result) {
            $izin_id = $koneksi->insert_id;
            
            // PERBAIKAN: Riwayat status dari 'baru' ke 'menunggu'
            $koneksi->query("INSERT INTO riwayat_izin (izin_id, status_sebelum, status_sesudah, dibuat_oleh, catatan) 
                           VALUES ($izin_id, 'baru', 'menunggu', $admin_id, 'Izin diajukan oleh admin - menunggu persetujuan')");
            
            // Catat aktivitas
            $koneksi->query("INSERT INTO aktivitas (pengguna_id, aksi, deskripsi) VALUES ($admin_id, 'BUAT_IZIN', 'Mengajukan izin untuk siswa ID: $siswa_id dengan kode: $kode_izin')");
            
            $_SESSION['success'] = "Izin berhasil diajukan! Menunggu persetujuan. Kode Izin: $kode_izin";
            redirect('daftar-izin.php');
            
        } else {
            throw new Exception("Gagal menyimpan data: " . $koneksi->error);
        }
        
    } catch (Exception $e) {
        error_log("Izin Submission Error: " . $e->getMessage());
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
}

// Filter jurusan dari URL
 $filter_jurusan = isset($_GET['jurusan']) ? $koneksi->real_escape_string($_GET['jurusan']) : '';

// Query data siswa untuk dropdown dengan filter jurusan
try {
    $siswa_sql = "
        SELECT id, nis, nama_siswa, kelas, jurusan 
        FROM siswa 
        WHERE status = 'aktif' 
    ";
    
    if (!empty($filter_jurusan)) {
        $siswa_sql .= " AND jurusan = '$filter_jurusan' ";
    }
    
    $siswa_sql .= " ORDER BY kelas, nama_siswa";
    
    $siswa_query = $koneksi->query($siswa_sql);
    
    if (!$siswa_query) {
        throw new Exception("Query siswa error: " . $koneksi->error);
    }
    
} catch (Exception $e) {
    error_log("Siswa Query Error: " . $e->getMessage());
    $error_siswa = "Error mengambil data siswa: " . $e->getMessage();
}

// Hitung notifikasi untuk sidebar
try {
    $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
    $approval_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
    $sanksi_count = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran WHERE status_sanksi = 'aktif'")->fetch_assoc()['total'];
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
    <title>Ajukan Izin - Sistem Izin Keluar SMK Mamba'ul Ihsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>

         img {
            width:100px;
            height:100px
        }

        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --light: #ecf0f1;
            --dark: #34495e;
            --rpl: #3498db;
            --kuliner: #e74c3c;
            --atph: #2ecc71;
            --dpb: #9b59b6;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        
        .badge-notif {
            font-size: 0.7em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Form styling */
        .form-container {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
            padding: 2.5rem;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
        }
        
        .required-field::after {
            content: " *";
            color: #dc3545;
        }
        
        /* Filter Jurusan */
        .jurusan-filter {
            background: rgba(255,255,255,0.95);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            border-left: 5px solid var(--primary);
            backdrop-filter: blur(10px);
        }
        
        .jurusan-badge {
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            margin: 5px;
            display: inline-block;
            text-align: center;
            min-width: 120px;
        }
        
        .jurusan-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .jurusan-badge.active {
            border-color: currentColor;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .badge-rpl { 
            background: linear-gradient(135deg, rgba(52, 152, 219, 0.15) 0%, rgba(52, 152, 219, 0.05) 100%); 
            color: var(--rpl); 
            border: 2px solid var(--rpl);
        }
        
        .badge-kuliner { 
            background: linear-gradient(135deg, rgba(231, 76, 60, 0.15) 0%, rgba(231, 76, 60, 0.05) 100%); 
            color: var(--kuliner); 
            border: 2px solid var(--kuliner);
        }
        
        .badge-atph { 
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.15) 0%, rgba(46, 204, 113, 0.05) 100%); 
            color: var(--atph); 
            border: 2px solid var(--atph);
        }
        
        .badge-dpb { 
            background: linear-gradient(135deg, rgba(155, 89, 182, 0.15) 0%, rgba(155, 89, 182, 0.05) 100%); 
            color: var(--dpb); 
            border: 2px solid var(--dpb);
        }
        
        .badge-all { 
            background: linear-gradient(135deg, rgba(149, 165, 166, 0.15) 0%, rgba(149, 165, 166, 0.05) 100%); 
            color: #7f8c8d; 
            border: 2px solid #7f8c8d;
        }
        
        /* Form sections */
        .form-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .form-section h5 {
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 600;
        }
        
        .form-section i {
            font-size: 1.3rem;
        }
        
        /* Form inputs */
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            transform: translateY(-2px);
        }
        
        /* Autocomplete styling */
        .autocomplete-container {
            position: relative;
        }
        
        .autocomplete-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: 250px;
            overflow-y: auto;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            z-index: 1000;
            display: none;
        }
        
        .autocomplete-suggestion {
            padding: 12px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.2s ease;
        }
        
        .autocomplete-suggestion:hover {
            background-color: #f8f9fa;
            padding-left: 20px;
        }
        
        .autocomplete-suggestion:last-child {
            border-bottom: none;
        }
        
        .autocomplete-suggestion .nama {
            font-weight: 600;
            color: #333;
        }
        
        .autocomplete-suggestion .info {
            font-size: 0.85rem;
            color: #666;
            margin-top: 2px;
        }
        
        .autocomplete-suggestion .jurusan-badge {
            font-size: 0.75rem;
            padding: 2px 8px;
            margin-left: 5px;
            vertical-align: middle;
        }
        
        .no-results {
            padding: 12px 15px;
            color: #6c757d;
            font-style: italic;
            text-align: center;
        }
        
        /* Buttons */
        .btn {
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        }
        
        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
        }
        
        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Alert styling */
        .alert {
            border-radius: 15px;
            border: none;
            padding: 1rem 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .alert-success {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }
        
        /* Info Box */
        .info-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .info-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .info-box i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .info-box h3 {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .info-box p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Loading animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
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
            
            .form-container {
                padding: 2rem 1.5rem;
            }
            
            .info-box {
                padding: 2rem 1.5rem;
            }
        }
        
        /* Responsif untuk mobile */
        @media (max-width: 767.98px) {
            .main-content {
                padding: 15px 10px;
            }
            
            .form-container {
                padding: 1.5rem 1rem;
                border-radius: 15px;
            }
            
            .info-box {
                padding: 1.5rem 1rem;
                border-radius: 15px;
            }
            
            .info-box h3 {
                font-size: 1.5rem;
            }
            
            .jurusan-badge {
                padding: 10px 20px;
                min-width: 100px;
                font-size: 0.9rem;
                margin: 3px;
            }
            
            .form-section {
                padding: 1.25rem 1.5rem;
            }
            
            .btn {
                padding: 10px 20px;
                font-size: 0.9rem;
            }
        }
        
        /* Responsif untuk mobile kecil */
        @media (max-width: 575.98px) {
            .main-content {
                padding: 10px 5px;
            }
            
            h2 {
                font-size: 1.5rem;
            }
            
            .form-container {
                padding: 1.25rem 0.75rem;
            }
            
            .jurusan-badge {
                padding: 8px 16px;
                min-width: 90px;
                font-size: 0.85rem;
                margin: 2px;
            }
            
            .info-box i {
                font-size: 2.5rem;
            }
            
            .info-box h3 {
                font-size: 1.3rem;
            }
            
            .form-section {
                padding: 1rem 1.25rem;
            }
            
            .form-section h5 {
                font-size: 1rem;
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
        
        /* Time input styling */
        .time-input-group {
            position: relative;
        }
        
        .time-input-group .form-control {
            padding-left: 40px;
        }
        
        .time-input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        /* Durasi izin indicator */
        .durasi-indicator {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .durasi-indicator i {
            color: var(--primary);
        }
        
        /* Auto-filled field styling */
        .auto-field {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }
        
        .auto-field:focus {
            background-color: #f8f9fa;
            border-color: var(--primary);
        }
        
        .field-info {
            font-size: 0.8rem;
            color: #6c757d;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .field-info i {
            color: var(--success);
        }
        
        /* Timezone info */
        .timezone-info {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }
        
        .sync-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            background: #2ecc71;
            border-radius: 50%;
            margin-right: 5px;
            animation: blink 2s infinite;
        }
        
        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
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
            <div class="row justify-content-center">
                <div class="col-xxl-10 col-xl-12 col-lg-12">
                    <!-- Info Box -->
                    <div class="info-box">
                        <i class="fas fa-file-alt"></i>
                        <h3>Form Pengajuan Izin Keluar</h3>
                        <p class="mb-0">Isi form berikut untuk mengajukan izin keluar atas nama siswa</p>
                    </div>
                    
                    <!-- Filter Jurusan -->
                    <div class="jurusan-filter">
                        <h6 class="mb-3"><i class="fas fa-filter me-2"></i>Filter Berdasarkan Konsentrasi:</h6>
                        <div class="text-center">
                            <span class="jurusan-badge badge-all <?php echo empty($filter_jurusan) ? 'active' : ''; ?>" 
                                  data-jurusan="">
                                <i class="fas fa-layer-group me-1"></i> Semua
                            </span>
                            <span class="jurusan-badge badge-rpl <?php echo $filter_jurusan === 'RPL' ? 'active' : ''; ?>" 
                                  data-jurusan="RPL">
                                <i class="fas fa-laptop-code me-1"></i> RPL
                            </span>
                            <span class="jurusan-badge badge-kuliner <?php echo $filter_jurusan === 'KULINER' ? 'active' : ''; ?>" 
                                  data-jurusan="KULINER">
                                <i class="fas fa-utensils me-1"></i> KULINER
                            </span>
                            <span class="jurusan-badge badge-atph <?php echo $filter_jurusan === 'ATPH' ? 'active' : ''; ?>" 
                                  data-jurusan="ATPH">
                                <i class="fas fa-seedling me-1"></i> ATPH
                            </span>
                            <span class="jurusan-badge badge-dpb <?php echo $filter_jurusan === 'DPB' ? 'active' : ''; ?>" 
                                  data-jurusan="DPB">
                                <i class="fas fa-industry me-1"></i> DPB
                            </span>
                        </div>
                    </div>
                    
                    <div class="form-container">
                        <!-- Notifikasi -->
                        <?php if (isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $_SESSION['success']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>
                        
                        <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo $_SESSION['error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <form method="POST" id="formAjukanIzin">
                            <!-- Data Siswa -->
                            <div class="form-section">
                                <h5><i class="fas fa-user-graduate"></i> Data Siswa</h5>
                            </div>
                            
                            <div class="row">
                                <!-- Data Siswa -->
                                <div class="col-md-12">
                                    <div class="mb-4">
                                        <label for="siswa_search" class="form-label required-field">Pilih Siswa</label>
                                        
                                        <!-- Input pencarian dengan autocomplete -->
                                        <div class="autocomplete-container">
                                            <input type="text" class="form-control" id="siswa_search" 
                                                   placeholder="Ketik nama siswa, NIS, atau kelas..." required>
                                            <input type="hidden" id="siswa_id" name="siswa_id" required>
                                            <div class="autocomplete-suggestions" id="siswa_suggestions"></div>
                                        </div>
                                        
                                        <?php if (isset($error_siswa)): ?>
                                            <div class="text-danger small mt-2"><?php echo $error_siswa; ?></div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Waktu Izin -->
                            <div class="form-section">
                                <h5><i class="fas fa-clock"></i> Waktu Izin</h5>
                            </div>
                            
                            <div class="row">
                                <!-- Tanggal Izin (Otomatis) -->
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <label for="tanggal_izin" class="form-label">Tanggal Izin</label>
                                        <input type="date" class="form-control auto-field" id="tanggal_izin" name="tanggal_izin" 
                                               readonly>
                                        <div class="field-info">
                                            <i class="fas fa-info-circle"></i>
                                            <span>Otomatis hari ini</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Jam Keluar (Otomatis) -->
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <label for="jam_keluar" class="form-label">Jam Keluar</label>
                                        <div class="time-input-group">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <input type="time" class="form-control auto-field" id="jam_keluar" name="jam_keluar" 
                                                   readonly>
                                        </div>
                                        <div class="field-info">
                                            <i class="fas fa-info-circle"></i>
                                            <span>Otomatis jam sekarang (WIB)</span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Jam Kembali (Manual) -->
                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <label for="jam_kembali" class="form-label required-field">Jam Kembali</label>
                                        <div class="time-input-group">
                                            <i class="fas fa-sign-in-alt"></i>
                                            <input type="time" class="form-control" id="jam_kembali" name="jam_kembali" required>
                                        </div>
                                        <div class="durasi-indicator" id="durasi_izin">
                                            <i class="fas fa-hourglass-half"></i>
                                            <span>Durasi izin akan dihitung otomatis</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Detail Izin -->
                            <div class="form-section">
                                <h5><i class="fas fa-info-circle"></i> Detail Izin</h5>
                            </div>

                            <!-- Alasan -->
                            <div class="mb-4">
                                <label for="alasan" class="form-label required-field">Alasan Izin</label>
                                <textarea class="form-control" id="alasan" name="alasan" rows="3" 
                                          placeholder="Tuliskan alasan lengkap mengapa siswa perlu izin keluar..." required></textarea>
                            </div>

                           

                            <!-- Tombol Aksi -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="daftar-izin.php" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-paper-plane me-1"></i> Ajukan Izin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timezone Info -->
    <div class="timezone-info">
        <span class="sync-indicator"></span>
        <span id="client-time">--:--</span> WIB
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
            
            // Filter jurusan
            const jurusanBadges = document.querySelectorAll('.jurusan-badge');
            jurusanBadges.forEach(badge => {
                badge.addEventListener('click', function() {
                    const jurusan = this.getAttribute('data-jurusan');
                    window.location.href = `admin-ajukan-izin.php${jurusan ? '?jurusan=' + jurusan : ''}`;
                });
            });
            
            // Fungsi untuk mengupdate waktu secara real-time
            function updateDateTime() {
                const now = new Date();
                
                // Format tanggal untuk Indonesia (YYYY-MM-DD)
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day = String(now.getDate()).padStart(2, '0');
                const currentDate = `${year}-${month}-${day}`;
                
                // Format waktu untuk Indonesia (HH:MM)
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const currentTime = `${hours}:${minutes}`;
                
                // Update input fields
                const tanggalInput = document.getElementById('tanggal_izin');
                const jamKeluarInput = document.getElementById('jam_keluar');
                const clientTimeDisplay = document.getElementById('client-time');
                
                if (tanggalInput && tanggalInput.value !== currentDate) {
                    tanggalInput.value = currentDate;
                }
                
                if (jamKeluarInput && jamKeluarInput.value !== currentTime) {
                    jamKeluarInput.value = currentTime;
                    calculateDuration(); // Update durasi jika jam berubah
                }
                
                if (clientTimeDisplay) {
                    clientTimeDisplay.textContent = currentTime;
                }
            }
            
            // Update waktu setiap detik untuk akurasi maksimal
            setInterval(updateDateTime, 1000);
            
            // Panggil sekali saat halaman dimuat
            updateDateTime();
            
            // Hitung durasi izin otomatis
            function calculateDuration() {
                const jamKeluar = document.getElementById('jam_keluar').value;
                const jamKembali = document.getElementById('jam_kembali').value;
                const durasiElement = document.getElementById('durasi_izin');
                
                if (jamKeluar && jamKembali) {
                    const [hoursOut, minutesOut] = jamKeluar.split(':').map(Number);
                    const [hoursIn, minutesIn] = jamKembali.split(':').map(Number);
                    
                    const totalMinutesOut = hoursOut * 60 + minutesOut;
                    const totalMinutesIn = hoursIn * 60 + minutesIn;
                    
                    if (totalMinutesIn > totalMinutesOut) {
                        const diffMinutes = totalMinutesIn - totalMinutesOut;
                        const hours = Math.floor(diffMinutes / 60);
                        const minutes = diffMinutes % 60;
                        
                        let durasiText = 'Durasi izin: ';
                        if (hours > 0) {
                            durasiText += `${hours} jam`;
                        }
                        if (minutes > 0) {
                            if (hours > 0) durasiText += ' ';
                            durasiText += `${minutes} menit`;
                        }
                        
                        durasiElement.innerHTML = `<i class="fas fa-hourglass-half"></i><span>${durasiText}</span>`;
                    } else {
                        durasiElement.innerHTML = '<i class="fas fa-exclamation-triangle text-danger"></i><span class="text-danger">Jam kembali harus lebih besar dari jam keluar</span>';
                    }
                } else {
                    durasiElement.innerHTML = '<i class="fas fa-hourglass-half"></i><span>Durasi izin akan dihitung otomatis</span>';
                }
            }
            
            // Event listener untuk perubahan jam kembali
            document.getElementById('jam_kembali').addEventListener('change', calculateDuration);
            
            // Data siswa untuk autocomplete
            const siswaData = [
                <?php 
                // Reset pointer query
                if ($siswa_query && $siswa_query->num_rows > 0) {
                    $siswa_query->data_seek(0);
                    while ($siswa = $siswa_query->fetch_assoc()): 
                ?>
                    {
                        id: <?php echo $siswa['id']; ?>,
                        nis: "<?php echo addslashes($siswa['nis']); ?>",
                        nama: "<?php echo addslashes($siswa['nama_siswa']); ?>",
                        kelas: "<?php echo addslashes($siswa['kelas']); ?>",
                        jurusan: "<?php echo addslashes($siswa['jurusan']); ?>"
                    },
                <?php 
                    endwhile;
                }
                ?>
            ];
            
            // Debug: Cek apakah data siswa dimuat
            console.log("Jumlah data siswa:", siswaData.length);
            console.log("Contoh data siswa:", siswaData[0]);
            
            // Autocomplete functionality
            const siswaSearch = document.getElementById('siswa_search');
            const siswaId = document.getElementById('siswa_id');
            const suggestionsContainer = document.getElementById('siswa_suggestions');
            
            siswaSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                
                // Reset hidden input jika search berubah
                if (searchTerm === '') {
                    siswaId.value = '';
                }
                
                // Clear previous suggestions
                suggestionsContainer.innerHTML = '';
                
                if (searchTerm.length < 2) {
                    suggestionsContainer.style.display = 'none';
                    return;
                }
                
                // Filter siswa based on search term
                const filteredSiswa = siswaData.filter(siswa => {
                    return siswa.nama.toLowerCase().includes(searchTerm) || 
                           siswa.nis.toLowerCase().includes(searchTerm) || 
                           siswa.kelas.toLowerCase().includes(searchTerm);
                });
                
                if (filteredSiswa.length === 0) {
                    suggestionsContainer.innerHTML = '<div class="no-results">Tidak ada siswa yang cocok</div>';
                    suggestionsContainer.style.display = 'block';
                    return;
                }
                
                // Create suggestion items
                filteredSiswa.forEach(siswa => {
                    const suggestionItem = document.createElement('div');
                    suggestionItem.className = 'autocomplete-suggestion';
                    
                    // Determine jurusan badge class
                    let jurusanClass = '';
                    switch(siswa.jurusan) {
                        case 'RPL': jurusanClass = 'badge-rpl'; break;
                        case 'KULINER': jurusanClass = 'badge-kuliner'; break;
                        case 'ATPH': jurusanClass = 'badge-atph'; break;
                        case 'DPB': jurusanClass = 'badge-dpb'; break;
                    }
                    
                    suggestionItem.innerHTML = `
                        <div class="nama">${siswa.nama} <span class="jurusan-badge ${jurusanClass}">${siswa.jurusan}</span></div>
                        <div class="info">NIS: ${siswa.nis} | Kelas: ${siswa.kelas}</div>
                    `;
                    
                    suggestionItem.addEventListener('click', function() {
                        siswaSearch.value = siswa.nama;
                        siswaId.value = siswa.id;
                        suggestionsContainer.style.display = 'none';
                    });
                    
                    suggestionsContainer.appendChild(suggestionItem);
                });
                
                suggestionsContainer.style.display = 'block';
            });
            
            // Hide suggestions when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.autocomplete-container')) {
                    suggestionsContainer.style.display = 'none';
                }
            });
            
            // Validasi form
            document.getElementById('formAjukanIzin').addEventListener('submit', function(e) {
                const submitBtn = document.getElementById('submitBtn');
                const jamKeluar = document.getElementById('jam_keluar').value;
                const jamKembali = document.getElementById('jam_kembali').value;
                
                // Validasi siswa harus dipilih
                if (siswaId.value === '') {
                    e.preventDefault();
                    showAlert('Silakan pilih siswa terlebih dahulu!', 'danger');
                    siswaSearch.focus();
                    return false;
                }
                
                // Validasi jam kembali harus lebih besar dari jam keluar
                if (jamKeluar && jamKembali && strtotime(jamKembali) <= strtotime(jamKeluar)) {
                    e.preventDefault();
                    showAlert('Jam kembali harus lebih besar dari jam keluar!', 'danger');
                    return false;
                }
                
                // Tampilkan loading
                submitBtn.innerHTML = '<div class="loading me-2"></div> Mengajukan...';
                submitBtn.disabled = true;
                
                return true;
            });
            
            // Fungsi untuk menampilkan alert
            function showAlert(message, type) {
                const alertDiv = document.createElement('div');
                alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
                alertDiv.innerHTML = `
                    <i class="fas fa-${type === 'danger' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                
                const formContainer = document.querySelector('.form-container');
                formContainer.insertBefore(alertDiv, formContainer.firstChild);
                
                // Auto remove setelah 5 detik
                setTimeout(() => {
                    if (alertDiv.parentElement) {
                        alertDiv.remove();
                    }
                }, 5000);
            }
            
            // Helper function untuk strtotime di JavaScript
            function strtotime(timeStr) {
                const [hours, minutes] = timeStr.split(':').map(Number);
                return hours * 60 + minutes;
            }
        });
    </script>
</body>
</html>
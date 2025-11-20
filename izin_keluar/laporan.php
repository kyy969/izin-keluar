<?php
include 'config.php';

// Redirect jika belum login
if (!isLoggedIn()) {
    redirect('login.php');
}

 $peran = $_SESSION['peran'];
 $siswa_id = isset($_SESSION['siswa_id']) ? $_SESSION['siswa_id'] : null;

// Tentukan halaman aktif berdasarkan nama file
 $current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk menambahkan class active
function isActive($page_name) {
    global $current_page;
    return ($current_page == $page_name) ? 'active' : '';
}

// Parameter pencarian
 $search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Simpan pengaturan cetak jika ada
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_settings'])) {
    // Simpan header kop surat
    $_SESSION['print_nama_sekolah'] = $_POST['nama_sekolah'];
    $_SESSION['print_alamat_sekolah'] = $_POST['alamat_sekolah'];
    $_SESSION['print_telepon'] = $_POST['telepon'];
    $_SESSION['print_email'] = $_POST['email'];
    
    // Simpan nama-nama ke session
    $_SESSION['print_nama_admin1'] = $_POST['nama_admin1'];
    $_SESSION['print_nama_admin2'] = $_POST['nama_admin2'];
    $_SESSION['print_nama_kepsek'] = $_POST['nama_kepsek'];
    
    // Pastikan session tersimpan
    session_write_close();
    
    // Redirect untuk menghilangkan parameter POST dari URL
    header("Location: laporan.php?" . $_SERVER['QUERY_STRING'] . "&success=1");
    exit;
}

// Ambil pengaturan cetak - dengan prioritas session
 $print_nama_sekolah = isset($_SESSION['print_nama_sekolah']) ? $_SESSION['print_nama_sekolah'] : getPengaturan('nama_sekolah');
 $print_alamat_sekolah = isset($_SESSION['print_alamat_sekolah']) ? $_SESSION['print_alamat_sekolah'] : getPengaturan('alamat_sekolah');
 $print_telepon = isset($_SESSION['print_telepon']) ? $_SESSION['print_telepon'] : getPengaturan('telepon');
 $print_email = isset($_SESSION['print_email']) ? $_SESSION['print_email'] : getPengaturan('email');
 $print_nama_admin1 = isset($_SESSION['print_nama_admin1']) ? $_SESSION['print_nama_admin1'] : ($peran == 'admin' ? htmlspecialchars($_SESSION['nama_lengkap']) : 'Guru Piket 1');
 $print_nama_admin2 = isset($_SESSION['print_nama_admin2']) ? $_SESSION['print_nama_admin2'] : 'Guru Piket 2';
 $print_nama_kepsek = isset($_SESSION['print_nama_kepsek']) ? $_SESSION['print_nama_kepsek'] : getPengaturan('nama_kepsek');

// --- Query untuk Diagram Batang (Perizinan per Bulan) ---
// Menggunakan Prepared Statement untuk keamanan
 $monthly_data_sql = "SELECT DATE_FORMAT(tanggal_izin, '%Y-%m') as month, COUNT(*) as count FROM izin_keluar";
 $params = [];
 $types = "";

if ($peran == 'siswa') {
    $monthly_data_sql .= " WHERE siswa_id = ?";
    $params[] = $siswa_id;
    $types .= "i";
}
 $monthly_data_sql .= " GROUP BY month ORDER BY month ASC LIMIT 12";

 $stmt_monthly = $koneksi->prepare($monthly_data_sql);
if (!empty($params)) {
    $stmt_monthly->bind_param($types, ...$params);
}
 $stmt_monthly->execute();
 $monthly_result = $stmt_monthly->get_result();

 $monthly_labels = [];
 $monthly_counts = [];
while ($row = $monthly_result->fetch_assoc()) {
    $dateObj = DateTime::createFromFormat('Y-m', $row['month']);
    $monthly_labels[] = $dateObj->format('M Y');
    $monthly_counts[] = $row['count'];
}

// --- Query untuk Tabel Cetak ---
// Build query berdasarkan peran dengan Prepared Statement
 $sql = "
    SELECT ik.*, s.nis, s.nama_siswa, s.kelas, s.jurusan, ji.nama_izin,
           p.id as sanksi_id, p.sanksi as nama_sanksi, p.status_sanksi
    FROM izin_keluar ik 
    JOIN siswa s ON ik.siswa_id = s.id 
    JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id 
    LEFT JOIN pelanggaran p ON ik.id = p.izin_id
    WHERE 1=1
";

 $params = [];
 $types = "";

// Filter berdasarkan peran
if ($peran != 'admin') {
    $sql .= " AND ik.siswa_id = ?";
    $params[] = $siswa_id;
    $types .= "i";
}

// Apply search filter
if (!empty($search)) {
    $search_param = "%$search%";
    if ($peran == 'admin') {
        $sql .= " AND (s.nama_siswa LIKE ? OR s.nis LIKE ? OR ik.alasan LIKE ? OR p.sanksi LIKE ?)";
        $params = array_merge($params, [$search_param, $search_param, $search_param, $search_param]);
        $types .= "ssss";
    } else {
        $sql .= " AND (ik.alasan LIKE ? OR p.sanksi LIKE ?)";
        $params = array_merge($params, [$search_param, $search_param]);
        $types .= "ss";
    }
}

 $sql .= " ORDER BY ik.tanggal_izin DESC, ik.created_at DESC";

// Execute query dengan Prepared Statement
try {
    $stmt = $koneksi->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $query = $stmt->get_result();
} catch (Exception $e) {
    error_log("Main query error: " . $e->getMessage());
    $query = false;
}

// Hitung total untuk ringkasan dengan cara yang lebih efisien
 $total_menunggu = $total_disetujui = $total_ditolak = $total_selesai = $total_dibatalkan = 0;
if ($query && $query->num_rows > 0) {
    // Fetch all results into an array to avoid re-running the query
    $all_rows = $query->fetch_all(MYSQLI_ASSOC);
    
    // Count statuses from the array
    foreach ($all_rows as $row) {
        switch ($row['status']) {
            case 'menunggu': $total_menunggu++; break;
            case 'disetujui': $total_disetujui++; break;
            case 'ditolak': $total_ditolak++; break;
            case 'selesai': $total_selesai++; break;
            case 'dibatalkan': $total_dibatalkan++; break;
        }
    }
}

// Hitung notifikasi untuk sidebar dengan Prepared Statement
try {
    $stmt_pending = $koneksi->prepare("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'");
    $stmt_pending->execute();
    $result_pending = $stmt_pending->get_result();
    $pending_count = $result_pending->fetch_assoc()['total'];
} catch (Exception $e) {
    error_log("Error counting notifications: " . $e->getMessage());
    $pending_count = 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan - SMK Mamba'ul Ihsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --secondary-color: #858796;
            --light-color: #f8f9fc;
            --dark-color: #5a5c69;
        }
        
        body {
            background-color: var(--light-color);
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
            background-color: #f8f9fa;
            transition: margin-left 0.3s ease-in-out;
        }
        
        .navbar {
            margin-left: 250px;
            transition: margin-left 0.3s ease-in-out;
        }
        
        .card {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: none;
            margin-bottom: 20px;
            border-radius: 0.35rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 700;
            color: var(--primary-color);
            padding: 0.75rem 1.25rem;
        }
        
        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
        }
        
        .no-print {
            display: block;
        }
        
        .printable-area {
            display: none;
        }
        
        @media print {
            body {
                font-size: 11px;
                background-color: #fff;
                color: #000;
                padding: 5mm;
                margin: 0;
                line-height: 1.2;
            }

            .sidebar-logo {
                display: none !important;
            }
            
            .main-content {
                padding: 0;
                margin-left: 0;
            }
            
            .no-print {
                display: none !important;
            }
            
            .printable-area {
                display: block;
            }
            
            .card {
                box-shadow: none;
                border: none;
                margin-bottom: 15px;
                page-break-inside: avoid;
            }
            
            .card-body {
                padding: 0;
            }
            
            .table {
                font-size: 10px;
                width: 100%;
                margin-bottom: 0;
                border-collapse: collapse;
            }
            
            .table th, .table td {
                padding: 4px;
                vertical-align: middle;
                border: 1px solid #ddd;
                word-break: break-word;
            }
            
            .table th {
                background-color: #f2f2f2;
                font-weight: bold;
                text-align: center;
                font-size: 9px;
            }
            
            .table tr {
                line-height: 1.2;
            }
            
            .page-break {
                page-break-before: always;
            }
            
            .kop-surat {
                text-align: center;
                margin-bottom: 15px;
                border-bottom: 2px solid #000;
                padding-bottom: 8px;
            }
            
            .kop-surat .logo-container {
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 8px;
            }
            
            .kop-surat .logo {
                width: 60px;
                height: 60px;
                margin-right: 15px;
                object-fit: contain;
            }
            
            .kop-surat .logo-text {
                text-align: left;
            }
            
            .kop-surat .nama-sekolah {
                font-size: 16px;
                font-weight: bold;
                margin: 3px 0;
            }
            
            .kop-surat .alamat-sekolah {
                font-size: 10px;
                margin: 2px 0;
            }
            
            .kop-surat .kontak-sekolah {
                font-size: 9px;
                margin: 1px 0;
            }
            
            .kop-surat .judul-laporan {
                font-size: 14px;
                font-weight: bold;
                margin: 10px 0 8px 0;
                text-transform: uppercase;
            }
            
            .print-info {
                margin-bottom: 8px;
                font-size: 10px;
            }
            
            .print-info-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 3px;
            }
            
            .print-signature {
                margin-top: 15px;
                display: block;
            }
            
            .signature-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 25px;
            }
            
            .signature-col {
                width: 45%;
                text-align: center;
            }
            
            .signature-row-center {
                display: flex;
                justify-content: center;
                margin-top: 15px;
            }
            
            .signature-col-center {
                width: 45%;
                text-align: center;
            }
            
            .print-signature-box {
                width: 150px;
                height: 80px;
                border-bottom: 1px solid #000;
                margin: 8px auto 3px;
            }
            
            .print-signature-label {
                font-size: 10px;
                margin-bottom: 3px;
                line-height: 1.2;
            }
            
            .print-signature-name {
                font-weight: bold;
                margin-top: 3px;
                font-size: 10px;
            }
            
            .print-school-info {
                text-align: center;
                margin-top: 15px;
                font-size: 10px;
            }
            
            .print-school-info .school-name {
                font-weight: bold;
                margin-bottom: 2px;
            }
            
            .card-header {
                display: none;
            }
            
            .page-title {
                display: none;
            }
            
            .status-badge {
                font-size: 8px;
                padding: 1px 3px;
                border-radius: 2px;
                display: inline-block;
                text-align: center;
                min-width: 50px;
                white-space: nowrap;
            }
            
            .sanksi-badge {
                font-size: 8px;
                padding: 1px 3px;
                border-radius: 2px;
                background-color: #f8d7da;
                color: #721c24;
                display: inline-block;
                text-align: left;
                max-width: 100%;
                word-wrap: break-word;
                line-height: 1.1;
            }
            
            .container-fluid {
                padding: 0;
            }
            
            .card {
                margin-bottom: 10px;
            }
            
            .table th:nth-child(1), .table td:nth-child(1) { width: 30px; }
            .table th:nth-child(2), .table td:nth-child(2) { width: 120px; }
            .table th:nth-child(3), .table td:nth-child(3) { width: 60px; }
            .table th:nth-child(4), .table td:nth-child(4) { width: 60px; }
            .table th:nth-child(5), .table td:nth-child(5) { width: 50px; }
            .table th:nth-child(6), .table td:nth-child(6) { width: 50px; }
            .table th:nth-child(7), .table td:nth-child(7) { width: 80px; }
            .table th:nth-child(8), .table td:nth-child(8) { width: 60px; }
            .table th:nth-child(9), .table td:nth-child(9) { width: 120px; word-wrap: break-word; }
        }
        
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            min-width: 80px;
            white-space: nowrap;
        }
        
        .status-menunggu { background-color: var(--warning-color); color: white; }
        .status-disetujui { background-color: var(--success-color); color: white; }
        .status-ditolak { background-color: var(--danger-color); color: white; }
        .status-selesai { background-color: var(--info-color); color: white; }
        .status-dibatalkan { background-color: var(--secondary-color); color: white; }
        
        .sanksi-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-weight: 600;
            background-color: #f8d7da;
            color: #721c24;
            display: inline-block;
            text-align: left;
            max-width: 150px;
            word-wrap: break-word;
            line-height: 1.2;
        }
        
        .filter-section {
            background-color: white;
            border-radius: 0.35rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .btn-action {
            border-radius: 0.35rem;
            font-weight: 600;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.03);
        }
        
        .table th {
            border-top: none;
            font-weight: 700;
            color: var(--dark-color);
            background-color: #f8f9fc;
        }
        
        .page-title {
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1.5rem;
        }
        
        .chart-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1rem;
            text-align: center;
        }
        
        .footer-signature {
            margin-top: 1rem;
        }
        
        .signature-box {
            height: 100px;
            margin-bottom: 0.5rem;
        }
        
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
        
        .navbar {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
        }
        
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
        
        .badge-notif {
            font-size: 0.7em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content, .navbar { margin-left: 0; }
            .sidebar-toggle { display: block; }
            .sidebar-overlay.show { display: block; }
            .table-responsive { font-size: 0.85rem; }
        }
        
        @media (max-width: 575.98px) {
            .main-content { padding: 15px 10px; }
            h2 { font-size: 1.5rem; }
            .card-body { padding: 1rem; }
            .chart-container { height: 300px; }
            .filter-section .row > div { margin-bottom: 0.75rem; }
        }
        
        img { width:100px; height:100px }
        
        .modal-header {
            background-color: var(--primary-color);
            color: white;
        }
        
        .modal-title {
            font-weight: bold;
        }
        
        .btn-edit-cetak {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 100;
            border-radius: 50px;
            padding: 10px 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-success {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1050;
            min-width: 300px;
        }
        
        .section-title {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e3e6f0;
        }
        
        .sanksi-col {
            min-width: 150px;
            max-width: 200px;
            word-wrap: break-word;
        }
        
        .btn-cetak-mobile {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            z-index: 99;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            font-size: 1.5rem;
            padding: 0;
            line-height: 60px;
            text-align: center;
        }
        
        @media (max-width: 767.98px) {
            .btn-cetak-mobile {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            /* Sembunyikan tombol cetak asli di mobile */
            .filter-section .col-md-4 {
                display: none;
            }
            
            /* Atur ulang tata letak filter di mobile */
            .filter-section .col-md-8 {
                flex: 0 0 100%;
                max-width: 100%;
            }
            
            .btn-edit-cetak {
                bottom: 90px; /* Atur posisi di atas tombol cetak mobile */
                right: 20px;
                padding: 8px 16px;
                font-size: 0.875rem;
            }
        }
        
        /* Animasi untuk tombol cetak mobile */
        .btn-cetak-mobile {
            animation: pulse 2s infinite;
            transition: all 0.3s ease;
        }
        
        .btn-cetak-mobile:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
        }
    </style>
</head>
<body>
    <!-- Tombol Toggle Sidebar untuk Mobile -->
    <button class="sidebar-toggle no-print" id="sidebarToggle">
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
        
        <hr class="bg-secondary mx-2">
        
        <ul class="nav nav-pills flex-column p-2">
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
            
            <?php if ($peran == 'admin'): ?>
            <li class="nav-item">
                <a href="admin-ajukan-izin.php" class="nav-link <?php echo isActive('admin-ajukan-izin.php'); ?>">
                    <i class="fas fa-plus-circle me-2"></i> Ajukan Izin
                </a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a href="ajukan-izin.php" class="nav-link <?php echo isActive('ajukan-izin.php'); ?>">
                    <i class="fas fa-plus-circle me-2"></i> Ajukan Izin
                </a>
            </li>
            <?php endif; ?>
            
            <li class="nav-item">
                <a href="daftar-izin.php" class="nav-link <?php echo isActive('daftar-izin.php'); ?>">
                    <i class="fas fa-list me-2"></i> Daftar Izin
                    <?php 
                    if ($peran == 'admin') {
                        if ($pending_count > 0) {
                            echo '<span class="badge bg-warning badge-notif float-end">'.$pending_count.'</span>';
                        }
                    } else {
                        $siswa_id = $_SESSION['siswa_id'];
                        try {
                            $stmt_pending_siswa = $koneksi->prepare("SELECT COUNT(*) as total FROM izin_keluar WHERE siswa_id = ? AND status = 'menunggu'");
                            $stmt_pending_siswa->bind_param("i", $siswa_id);
                            $stmt_pending_siswa->execute();
                            $result_pending_siswa = $stmt_pending_siswa->get_result();
                            $pending_count_siswa = $result_pending_siswa->fetch_assoc()['total'];
                            if ($pending_count_siswa > 0) {
                                echo '<span class="badge bg-warning badge-notif float-end">'.$pending_count_siswa.'</span>';
                            }
                        } catch (Exception $e) {
                            error_log("Error counting pending izin for student: " . $e->getMessage());
                        }
                    }
                    ?>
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

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="fas fa-user-shield me-2"></i> 
                <?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>
                <small class="badge bg-light text-dark ms-2">
                    <?php echo $peran == 'admin' ? 'Administrator' : 'Siswa'; ?>
                </small>
            </span>
            <div class="navbar-text">
                <i class="fas fa-calendar me-1"></i>
                <?php echo date('d F Y'); ?>
            </div>
        </div>
    </nav>

    <!-- Alert Success (jika ada) -->
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
        <i class="fas fa-check-circle me-2"></i> Pengaturan cetak berhasil diperbarui!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <h2 class="page-title">
                <i class="fas fa-chart-bar me-2"></i> Laporan Izin Keluar
            </h2>

            <!-- Filter Section (Tidak Akan Dicetak) -->
            <div class="no-print filter-section">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label for="search" class="form-label">Cari Data</label>
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="<?php echo $peran == 'admin' ? 'Cari berdasarkan Nama Siswa atau Alasan' : 'Cari berdasarkan Alasan'; ?>">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            <a href="laporan.php" class="btn btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-success btn-action w-100" onclick="window.print()">
                            <i class="fas fa-print me-1"></i> Cetak Laporan
                        </button>
                    </div>
                </form>
            </div>

          
            
            <!-- Printable Area -->
            <div class="printable-area">
                <!-- Kop Surat -->
                <div class="kop-surat">
                    <div class="logo-container">
                        <img src="logo.png" alt="Logo Sekolah" class="logo">
                        <div class="logo-text">
                            <div class="nama-sekolah"><?php echo htmlspecialchars($print_nama_sekolah); ?></div>
                            <div class="alamat-sekolah"><?php echo htmlspecialchars($print_alamat_sekolah); ?></div>
                            <div class="kontak-sekolah">Telp: <?php echo htmlspecialchars($print_telepon); ?> | Email: <?php echo htmlspecialchars($print_email); ?></div>
                        </div>
                    </div>
                    <div class="judul-laporan">Laporan Data Izin Keluar</div>
                </div>
                
                <!-- Informasi Cetak yang minimalis -->
                <div class="print-info">
                    <div class="print-info-row">
                        <span><strong>Tahun Ajaran:</strong> <?php echo htmlspecialchars(getPengaturan('tahun_ajaran')); ?></span>
                        <span><strong>Tanggal Cetak:</strong> <?php echo date('d/m/Y'); ?></span>
                    </div>
                    <div class="print-info-row">
                        <span><strong>Pencarian:</strong> 
                            <?php 
                            if (!empty($search)) {
                                echo htmlspecialchars($search);
                            } else {
                                echo 'Semua Data';
                            }
                            ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="card-header no-print">Data Detail Izin</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <?php if ($peran == 'admin'): ?>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <?php endif; ?>
                                    <th>Tanggal Izin</th>
                                    <th>Jam Keluar</th>
                                    <th>Jam Kembali</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                    <th class="sanksi-col">Sanksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($query && $query->num_rows > 0): ?>
                                    <?php 
                                    // Use the $all_rows array if it exists, otherwise use the original result object
                                    $result_source = isset($all_rows) ? $all_rows : $query;
                                    $no = 1; 
                                    foreach ($result_source as $row): 
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <?php if ($peran == 'admin'): ?>
                                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['kelas'] . ' ' . $row['jurusan']); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_izin'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['jam_keluar']); ?></td>
                                        <td><?php echo htmlspecialchars($row['jam_kembali'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['alasan']); ?></td>
                                        <td><span class="status-badge status-<?php echo htmlspecialchars($row['status']); ?>"><?php echo ucfirst(htmlspecialchars($row['status'])); ?></span></td>
                                        <td class="sanksi-col">
                                            <?php if (!empty($row['sanksi_id'])): ?>
                                                <span class="sanksi-badge"><?php echo htmlspecialchars($row['nama_sanksi']); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="<?php echo ($peran == 'admin') ? '9' : '7'; ?>" class="text-center">Tidak ada data.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Signature Section (Akan Dicetak) -->
            <div class="footer-signature printable-area">
                <div class="print-signature">
                    <div class="signature-row">
                        <div class="signature-col">
                            <div class="print-signature-label">Guru piket 1,</div>
                            <div class="print-signature-box"><br></div>
                            <div class="print-signature-name"><?php echo htmlspecialchars($print_nama_admin1); ?></div>
                        </div>
                        <div class="signature-col">
                            <div class="print-signature-label">Guru piket 2,</div>
                            <div class="print-signature-box"><br></div>
                            <div class="print-signature-name"><?php echo htmlspecialchars($print_nama_admin2); ?></div>
                        </div>
                    </div>
                    
                    <div class="signature-row-center">
                        <div class="signature-col-center">
                            <div class="print-signature-label">Kepala sekolah</div>
                            <div class="print-signature-box"></div>
                            <div class="print-signature-name"><?php echo htmlspecialchars($print_nama_kepsek); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tombol Cetak Mobile (Fixed Position) -->
    <button class="no-print btn btn-success btn-cetak-mobile" onclick="window.print()">
        <i class="fas fa-print"></i>
    </button>

    <!-- Tombol Edit Pengaturan Cetak -->
    <button class="no-print btn btn-primary btn-edit-cetak" data-bs-toggle="modal" data-bs-target="#settingsModal">
        <i class="fas fa-cog"></i> Edit Pengaturan Cetak
    </button>

    <!-- Modal Edit Pengaturan -->
    <div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="settingsModalLabel">
                        <i class="fas fa-cog me-2"></i>Edit Pengaturan Cetak
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="section-title">
                                    <i class="fas fa-building me-2"></i>Header Kop Surat
                                </h6>
                                
                                <div class="mb-3">
                                    <label for="nama_sekolah" class="form-label">Nama Sekolah</label>
                                    <input type="text" class="form-control" id="nama_sekolah" name="nama_sekolah" value="<?php echo htmlspecialchars($print_nama_sekolah); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="alamat_sekolah" class="form-label">Alamat Sekolah</label>
                                    <textarea class="form-control" id="alamat_sekolah" name="alamat_sekolah" rows="2" required><?php echo htmlspecialchars($print_alamat_sekolah); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="telepon" class="form-label">Telepon</label>
                                    <input type="text" class="form-control" id="telepon" name="telepon" value="<?php echo htmlspecialchars($print_telepon); ?>" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($print_email); ?>" placeholder="contoh: email@sekolah.sch.id" required>
                                    <small class="text-muted">Format email bebas (tidak harus @gmail.com)</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <h6 class="section-title">
                                    <i class="fas fa-signature me-2"></i>Penandatangan
                                </h6>
                                
                               <!-- Bagian yang diubah di dalam modal Edit Pengaturan -->
<div class="mb-3">
    <label for="nama_admin1" class="form-label">
        <i class="fas fa-user-tie me-1"></i>Guru Piket 1
    </label>
    <input type="text" class="form-control" id="nama_admin1" name="nama_admin1" value="<?php echo htmlspecialchars($print_nama_admin1); ?>" required>
</div>

<div class="mb-3">
    <label for="nama_admin2" class="form-label">
        <i class="fas fa-user-tie me-1"></i>Guru Piket 2
    </label>
    <input type="text" class="form-control" id="nama_admin2" name="nama_admin2" value="<?php echo htmlspecialchars($print_nama_admin2); ?>" required>
</div>
                                
                                <div class="mb-3">
                                    <label for="nama_kepsek" class="form-label">
                                        <i class="fas fa-user-graduate me-1"></i>Nama Kepala Sekolah
                                    </label>
                                    <input type="text" class="form-control" id="nama_kepsek" name="nama_kepsek" value="<?php echo htmlspecialchars($print_nama_kepsek); ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" name="save_settings" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Periksa apakah elemen chart ada sebelum membuat chart
            const monthlyChartElement = document.getElementById('monthlyChart');
            if (monthlyChartElement) {
                const monthlyCtx = monthlyChartElement.getContext('2d');
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($monthly_labels); ?>,
                        datasets: [{
                            label: 'Jumlah Izin',
                            data: <?php echo json_encode($monthly_counts); ?>,
                            backgroundColor: [
                                'rgba(54, 162, 235, 0.7)', 'rgba(75, 192, 192, 0.7)', 'rgba(255, 206, 86, 0.7)', 
                                'rgba(153, 102, 255, 0.7)', 'rgba(255, 99, 132, 0.7)', 'rgba(255, 159, 64, 0.7)', 
                                'rgba(199, 199, 199, 0.7)', 'rgba(83, 102, 255, 0.7)', 'rgba(40, 159, 64, 0.7)', 
                                'rgba(210, 99, 132, 0.7)', 'rgba(80, 159, 64, 0.7)', 'rgba(120, 99, 132, 0.7)'
                            ],
                            borderColor: [
                                'rgba(54, 162, 235, 1)', 'rgba(75, 192, 192, 1)', 'rgba(255, 206, 86, 1)', 
                                'rgba(153, 102, 255, 1)', 'rgba(255, 99, 132, 1)', 'rgba(255, 159, 64, 1)', 
                                'rgba(199, 199, 199, 1)', 'rgba(83, 102, 255, 1)', 'rgba(40, 159, 64, 1)', 
                                'rgba(210, 99, 132, 1)', 'rgba(80, 159, 64, 1)', 'rgba(120, 99, 132, 1)'
                            ],
                            borderWidth: 1,
                            borderRadius: 5,
                            barThickness: 'flex',
                            maxBarThickness: 60,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleFont: { size: 14, weight: 'bold' },
                                bodyFont: { size: 13 },
                                padding: 12,
                                displayColors: false,
                                callbacks: {
                                    label: function(context) {
                                        return `Jumlah Izin: ${context.parsed.y}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { stepSize: 1, font: { size: 12, weight: 'bold' }, color: '#666' },
                                grid: { color: 'rgba(0, 0, 0, 0.05)', drawBorder: false }
                            },
                            x: {
                                ticks: { font: { size: 12, weight: 'bold' }, color: '#666' },
                                grid: { display: false, drawBorder: false }
                            }
                        },
                        animation: { duration: 2000, easing: 'easeOutQuart' },
                        interaction: { intersect: false, mode: 'index' }
                    }
                });
            }
            
            // Toggle sidebar untuk mobile
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
                // Prevent body scroll when sidebar is open
                if (sidebar.classList.contains('show')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
            
            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', toggleSidebar);
            
            // Close sidebar when clicking on a link
            const sidebarLinks = document.querySelectorAll('.sidebar .nav-link');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        toggleSidebar();
                    }
                });
            });
            
            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth >= 992) {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                    document.body.style.overflow = '';
                }
            });
            
            // Close sidebar when pressing Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    toggleSidebar();
                }
            });
        });
    </script>
</body>
</html>
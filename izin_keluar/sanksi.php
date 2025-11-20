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

// Cek dan buat tabel jenis_sanksi jika belum ada
try {
    $koneksi->query("CREATE TABLE IF NOT EXISTS `jenis_sanksi` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nama_sanksi` varchar(100) NOT NULL,
        `deskripsi` text DEFAULT NULL,
        `waktu_min` int(11) DEFAULT NULL COMMENT 'Batas waktu minimum dalam menit',
        `waktu_max` int(11) DEFAULT NULL COMMENT 'Batas waktu maksimum dalam menit',
        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
        `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
} catch (Exception $e) {
    // Abaikan error jika tabel sudah ada
}

// Cek dan tambahkan kolom yang diperlukan
try {
    // Cek kolom sanksi_id di pelanggaran
    $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'sanksi_id'");
    if ($check_columns->num_rows == 0) {
        $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `sanksi_id` int(11) DEFAULT NULL AFTER `jenis_pelanggaran`");
    }
    
    // Cek kolom auto_generated di pelanggaran
    $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'auto_generated'");
    if ($check_columns->num_rows == 0) {
        $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `auto_generated` tinyint(1) DEFAULT 0 COMMENT '0=Manual, 1=Otomatis' AFTER `durasi_terlambat`");
    }
} catch (Exception $e) {
    // Abaikan error
}

// Fungsi untuk membersihkan data jenis_sanksi
function cleanJenisSanksiData($koneksi) {
    try {
        // Hapus data yang tidak memiliki rentang waktu valid
        $delete_invalid_sql = "DELETE FROM jenis_sanksi WHERE 
            waktu_min IS NULL OR 
            waktu_max IS NULL OR 
            waktu_min = 0 OR 
            waktu_max = 0 OR 
            waktu_min >= waktu_max";
        $koneksi->query($delete_invalid_sql);
        
        return true;
    } catch (Exception $e) {
        error_log("Error cleaning jenis_sanksi data: " . $e->getMessage());
        return false;
    }
}

// Panggil fungsi pembersihan data
cleanJenisSanksiData($koneksi);

// Fungsi untuk mengecek izin yang terlambat dan memberikan sanksi otomatis
function cekDanBerikanSanksiOtomatis($koneksi) {
    // Cek apakah sedang dalam proses cleanup
    if (isset($_SESSION['cleanup_in_progress']) && $_SESSION['cleanup_in_progress']) {
        return; // Jangan jalankan sanksi otomatis selama cleanup
    }
    
    // Ambil semua izin yang sudah disetujui dan memiliki jam_keluar, tetapi belum memiliki jam_kembali
    $sql = "SELECT ik.*, s.id as siswa_id
            FROM izin_keluar ik
            JOIN siswa s ON ik.siswa_id = s.id
            WHERE ik.status = 'disetujui' 
            AND ik.jam_keluar IS NOT NULL 
            AND ik.jam_kembali IS NULL
            AND NOT EXISTS (
                SELECT 1 FROM pelanggaran p WHERE p.izin_id = ik.id AND p.auto_generated = 1
            )";
    
    $query = $koneksi->query($sql);
    
    if ($query && $query->num_rows > 0) {
        while ($row = $query->fetch_assoc()) {
            $jam_keluar = new DateTime($row['jam_keluar']);
            $now = new DateTime();
            
            // Hitung keterlambatan dalam menit
            $interval = $now->diff($jam_keluar);
            $terlambat_menit = ($interval->h * 60) + $interval->i;
            
            // Hanya berikan sanksi jika terlambat lebih dari 1 menit
            if ($terlambat_menit > 1) {
                // Cari jenis sanksi yang sesuai berdasarkan rentang waktu
                $sanksi_sql = "SELECT * FROM jenis_sanksi WHERE ? BETWEEN waktu_min AND waktu_max ORDER BY waktu_min DESC LIMIT 1";
                $stmt = $koneksi->prepare($sanksi_sql);
                $stmt->bind_param("i", $terlambat_menit);
                $stmt->execute();
                $sanksi_result = $stmt->get_result();
                
                if ($sanksi_result && $sanksi_result->num_rows > 0) {
                    $sanksi = $sanksi_result->fetch_assoc();
                    
                    // Gabungkan nama_sanksi dan deskripsi
                    $sanksi_text = $sanksi['nama_sanksi'];
                    if (!empty($sanksi['deskripsi'])) {
                        $sanksi_text .= " - " . $sanksi['deskripsi'];
                    }
                    
                    // Insert ke tabel pelanggaran
                    $insert_sql = "INSERT INTO pelanggaran (izin_id, siswa_id, sanksi_id, jenis_pelanggaran, sanksi, status_sanksi, durasi_terlambat, auto_generated, created_at) 
                                  VALUES (?, ?, ?, ?, ?, 'aktif', ?, 1, NOW())";
                    $insert_stmt = $koneksi->prepare($insert_sql);
                    $jenis_pelanggaran = "Terlambat kembali (" . $terlambat_menit . " menit)";
                    $insert_stmt->bind_param("iisssi", $row['id'], $row['siswa_id'], $sanksi['id'], $jenis_pelanggaran, $sanksi_text, $terlambat_menit);
                    $insert_stmt->execute();
                }
            }
        }
    }
}

// Panggil fungsi untuk cek dan berikan sanksi otomatis HANYA jika tidak sedang cleanup
if (!isset($_SESSION['cleanup_in_progress']) || !$_SESSION['cleanup_in_progress']) {
    cekDanBerikanSanksiOtomatis($koneksi);
}

// Proses tandai sanksi selesai
if (isset($_GET['action']) && $_GET['action'] == 'selesai' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        // Update status sanksi menjadi selesai
        $koneksi->query("UPDATE pelanggaran SET status_sanksi = 'selesai' WHERE id = $id");
        $_SESSION['success'] = "Sanksi telah ditandai sebagai selesai!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('sanksi.php');
}

// Proses hapus sanksi
if (isset($_POST['action']) && $_POST['action'] == 'hapus' && isset($_POST['selected_ids'])) {
    $selected_ids = $_POST['selected_ids'];
    
    try {
        // Hapus sanksi yang dipilih
        foreach ($selected_ids as $id) {
            $id = (int)$id;
            $koneksi->query("DELETE FROM pelanggaran WHERE id = $id");
        }
        $_SESSION['success'] = "Sanksi berhasil dihapus!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('sanksi.php');
}

// Proses tambah jenis sanksi
if (isset($_POST['action']) && $_POST['action'] == 'tambah_sanksi') {
    $sanksi = isset($_POST['sanksi']) ? $_POST['sanksi'] : '';
    $waktu_min = !empty($_POST['waktu_min']) ? (int)$_POST['waktu_min'] : 0;
    $waktu_max = !empty($_POST['waktu_max']) ? (int)$_POST['waktu_max'] : 0;
    
    // Validasi: sanksi harus diisi
    if (empty($sanksi)) {
        $_SESSION['error'] = "Sanksi harus diisi!";
        redirect('sanksi.php');
    }
    
    // Validasi: waktu_min dan waktu_max harus diisi
    if ($waktu_min == 0 || $waktu_max == 0) {
        $_SESSION['error'] = "Rentang waktu (minimum dan maksimum) harus diisi!";
        redirect('sanksi.php');
    }
    
    // Validasi: waktu_max harus lebih besar dari waktu_min
    if ($waktu_max <= $waktu_min) {
        $_SESSION['error'] = "Waktu maksimum harus lebih besar dari waktu minimum!";
        redirect('sanksi.php');
    }
    
    try {
        $stmt = $koneksi->prepare("INSERT INTO jenis_sanksi (nama_sanksi, deskripsi, waktu_min, waktu_max) VALUES (?, ?, ?, ?)");
        
        // Pisahkan sanksi menjadi nama_sanksi dan deskripsi
        $nama_sanksi = $sanksi;
        $deskripsi = '';
        
        // Cek apakah ada pemisah "-" untuk memisahkan nama dan deskripsi
        if (strpos($sanksi, ' - ') !== false) {
            $parts = explode(' - ', $sanksi, 2);
            $nama_sanksi = $parts[0];
            $deskripsi = $parts[1];
        }
        
        $stmt->bind_param("ssii", $nama_sanksi, $deskripsi, $waktu_min, $waktu_max);
        $stmt->execute();
        $_SESSION['success'] = "Jenis sanksi berhasil ditambahkan!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('sanksi.php');
}

// Proses edit jenis sanksi
if (isset($_POST['action']) && $_POST['action'] == 'edit_sanksi') {
    $id = (int)$_POST['id'];
    $sanksi = isset($_POST['sanksi']) ? $_POST['sanksi'] : '';
    $waktu_min = !empty($_POST['waktu_min']) ? (int)$_POST['waktu_min'] : 0;
    $waktu_max = !empty($_POST['waktu_max']) ? (int)$_POST['waktu_max'] : 0;
    
    // Validasi: sanksi harus diisi
    if (empty($sanksi)) {
        $_SESSION['error'] = "Sanksi harus diisi!";
        redirect('sanksi.php');
    }
    
    // Validasi: waktu_min dan waktu_max harus diisi
    if ($waktu_min == 0 || $waktu_max == 0) {
        $_SESSION['error'] = "Rentang waktu (minimum dan maksimum) harus diisi!";
        redirect('sanksi.php');
    }
    
    // Validasi: waktu_max harus lebih besar dari waktu_min
    if ($waktu_max <= $waktu_min) {
        $_SESSION['error'] = "Waktu maksimum harus lebih besar dari waktu minimum!";
        redirect('sanksi.php');
    }
    
    try {
        $stmt = $koneksi->prepare("UPDATE jenis_sanksi SET nama_sanksi = ?, deskripsi = ?, waktu_min = ?, waktu_max = ? WHERE id = ?");
        
        // Pisahkan sanksi menjadi nama_sanksi dan deskripsi
        $nama_sanksi = $sanksi;
        $deskripsi = '';
        
        // Cek apakah ada pemisah "-" untuk memisahkan nama dan deskripsi
        if (strpos($sanksi, ' - ') !== false) {
            $parts = explode(' - ', $sanksi, 2);
            $nama_sanksi = $parts[0];
            $deskripsi = $parts[1];
        }
        
        $stmt->bind_param("ssiii", $nama_sanksi, $deskripsi, $waktu_min, $waktu_max, $id);
        $stmt->execute();
        $_SESSION['success'] = "Jenis sanksi berhasil diperbarui!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('sanksi.php');
}

// Proses hapus jenis sanksi
if (isset($_GET['action']) && $_GET['action'] == 'hapus_sanksi' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        // Hapus sanksi tanpa memeriksa penggunaan
        $koneksi->query("DELETE FROM jenis_sanksi WHERE id = $id");
        $_SESSION['success'] = "Jenis sanksi berhasil dihapus!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    
    redirect('sanksi.php');
}

// Parameter pencarian dan filter
 $search = isset($_GET['search']) ? $koneksi->real_escape_string($_GET['search']) : '';
 $status_filter = isset($_GET['status']) ? $koneksi->real_escape_string($_GET['status']) : '';
 $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
 $limit = 10;
 $offset = ($page - 1) * $limit;

// Build query dengan join ke jenis_sanksi
 $sql = "
   SELECT p.*, ik.kode_izin, s.nis, s.nama_siswa, s.kelas, s.jurusan, 
          ik.tanggal_izin, ik.jam_keluar, js.nama_sanksi as jenis_sanksi_nama, js.deskripsi as jenis_sanksi_deskripsi,
          js.waktu_min, js.waktu_max
   FROM pelanggaran p
   JOIN izin_keluar ik ON p.izin_id = ik.id
   JOIN siswa s ON p.siswa_id = s.id
   LEFT JOIN jenis_sanksi js ON p.sanksi_id = js.id
   WHERE 1=1
";

 $count_sql = "
   SELECT COUNT(*) as total 
   FROM pelanggaran p
   JOIN izin_keluar ik ON p.izin_id = ik.id
   JOIN siswa s ON p.siswa_id = s.id
   LEFT JOIN jenis_sanksi js ON p.sanksi_id = js.id
   WHERE 1=1
";

// Apply filters
if (!empty($search)) {
    $search_like = "%$search%";
    $sql .= " AND (s.nama_siswa LIKE '$search_like' OR s.nis LIKE '$search_like' OR p.sanksi LIKE '$search_like')";
    $count_sql .= " AND (s.nama_siswa LIKE '$search_like' OR s.nis LIKE '$search_like' OR p.sanksi LIKE '$search_like')";
}

if (!empty($status_filter)) {
    $sql .= " AND p.status_sanksi = '$status_filter'";
    $count_sql .= " AND p.status_sanksi = '$status_filter'";
}

// Default sorting
 $sql .= " ORDER BY p.created_at DESC";

// Get total data count
try {
    $count_result = $koneksi->query($count_sql);
    if ($count_result) {
        $total_data = $count_result->fetch_assoc()['total'];
        $total_pages = ceil($total_data / $limit);
    } else {
        $total_data = 0;
        $total_pages = 1;
    }
} catch (Exception $e) {
    error_log("Count query error: " . $e->getMessage());
    $total_data = 0;
    $total_pages = 1;
}

// Apply pagination
 $sql .= " LIMIT $limit OFFSET $offset";

// Execute main query
try {
    $query = $koneksi->query($sql);
    if (!$query) {
        throw new Exception("Query error: " . $koneksi->error);
    }
} catch (Exception $e) {
    error_log("Main query error: " . $e->getMessage());
    $error = "Error mengambil data: " . $e->getMessage();
    $query = false;
}

// Ambil data jenis sanksi untuk modal dengan pengecekan error
 $jenis_sanksi = [];
try {
    // Hanya ambil data yang memiliki rentang waktu valid
    $jenis_sanksi_query = $koneksi->query("SELECT * FROM jenis_sanksi WHERE waktu_min IS NOT NULL AND waktu_max IS NOT NULL AND waktu_min > 0 AND waktu_max > 0 AND waktu_min < waktu_max ORDER BY nama_sanksi ASC");
    if ($jenis_sanksi_query) {
        while ($row = $jenis_sanksi_query->fetch_assoc()) {
            $jenis_sanksi[] = $row;
        }
    }
} catch (Exception $e) {
    error_log("Error fetching jenis sanksi: " . $e->getMessage());
    $jenis_sanksi = [];
}

// Hitung notifikasi untuk sidebar (hanya untuk izin pending)
try {
    $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
} catch (Exception $e) {
    error_log("Error counting notifications: " . $e->getMessage());
    $pending_count = 0;
}

// Fungsi untuk membangun link pagination
function buildPaginationLink($page) {
    $params = $_GET;
    $params['page'] = $page;
    return 'sanksi.php?' . http_build_query($params);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Sanksi - Sistem Izin Keluar</title>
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

        /* Perbaikan untuk masalah aksesibilitas modal */
        .modal[aria-hidden="true"] {
            display: none !important;
        }

        .modal[aria-hidden="false"] {
            display: block !important;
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
        
        /* CSS khusus untuk halaman sanksi */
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
        
        .alert-warning {
            border-left-color: var(--warning);
            background: linear-gradient(135deg, #fef9e7, #fef3c7);
            color: #856404;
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
        
        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            box-shadow: 0 2px 8px rgba(243, 156, 18, 0.3);
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.4);
            background: linear-gradient(135deg, #e67e22, #f39c12);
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
        
        /* Search box */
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
        
        /* Status badge */
        .status-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-weight: 500;
        }
        
        .status-aktif {
            background-color: #f8d7da;
            color: #721c24;
            position: relative;
        }
        
        .status-aktif::before {
            content: '\f06a';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            margin-right: 5px;
            color: #dc3545;
        }
        
        .status-selesai {
            background-color: #d4edda;
            color: #155724;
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
        
        .sanksi-card .sanksi-penalty {
            margin-top: 0.5rem;
            padding: 0.5rem;
            background: #f8f9fa;
            border-radius: 6px;
            border-left: 3px solid var(--warning);
        }
        
        /* Filter buttons */
        .filter-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 8px 20px;
            border-radius: 20px;
            border: none;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-decoration: none;
            font-size: 0.9em;
        }
        
        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            color: white;
        }
        
        .filter-btn.active {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .filter-btn.all {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .filter-btn.aktif {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .filter-btn.selesai {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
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
        
        /* Checkbox styling */
        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            margin-top: 0.3rem;
            cursor: pointer;
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        /* Bulk action buttons */
        .bulk-actions {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .bulk-actions.show {
            opacity: 1;
        }
        
        /* Modal styling */
        .modal-header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .modal-lg {
            max-width: 800px;
        }
        
        /* Table in modal */
        .modal-table {
            max-height: 400px;
            overflow-y: auto;
        }
        
        /* Rentang waktu styling */
        .rentang-waktu-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background-color: #e9ecef;
            color: #495057;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .auto-generated-badge {
            display: inline-block;
            padding: 0.2rem 0.4rem;
            background-color: #d1ecf1;
            color: #0c5460;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 500;
            margin-left: 5px;
        }
        
        /* Form group styling */
        .form-group-waktu {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .form-group-waktu .form-control {
            flex: 1;
        }
        
        .form-group-waktu .form-label {
            margin-bottom: 0;
            font-weight: 500;
        }
        
        /* Empty state styling untuk pengaturan sanksi */
        .empty-sanksi {
            text-align: center;
            padding: 2rem;
            color: #6c757d;
        }
        
        .empty-sanksi i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }
        
        /* Required field indicator */
        .required:after {
            content: " *";
            color: #dc3545;
        }
        
        /* Sanksi action buttons - lebih fleksibel */
        .sanksi-actions {
            display: flex;
            gap: 5px;
        }
        
        .sanksi-actions .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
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
            
            /* Perbaikan untuk filter buttons pada mobile */
            .filter-buttons {
                justify-content: center;
            }
            
            .filter-btn {
                padding: 6px 15px;
                font-size: 0.85em;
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
            
            /* Perbaikan untuk form group waktu pada mobile */
            .form-group-waktu {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .form-group-waktu .form-label {
                margin-bottom: 0.25rem;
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
                            <i class="fas fa-gavel me-2 text-danger"></i>Data Sanksi
                        </h2>
                        <p class="text-muted mb-0">Kelola sanksi yang diberikan kepada siswa</p>
                    </div>
                    <div class="header-actions">
                        <div class="btn-group">
                            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#pengaturanSanksiModal">
                                <i class="fas fa-cog me-2"></i> Pengaturan Sanksi
                            </button>
                        </div>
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
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-list me-2 text-danger"></i>Daftar Sanksi Siswa
                            <small class="text-muted ms-2">Total: <?php echo $total_data; ?> sanksi</small>
                        </h5>
                        <div class="header-actions">
                            <div class="search-box">
                                <i class="fas fa-search search-icon"></i>
                                <input type="text" id="searchInput" class="form-control" placeholder="Cari data sanksi...">
                            </div>
                        </div>
                    </div>
                    
                    <!-- Filter Status -->
                    <div class="filter-buttons mt-3">
                        <a href="sanksi.php" class="filter-btn all <?php echo empty($status_filter) ? 'active' : ''; ?>">
                            <i class="fas fa-list"></i> Semua
                        </a>
                        <a href="sanksi.php?status=aktif" class="filter-btn aktif <?php echo $status_filter == 'aktif' ? 'active' : ''; ?>">
                            <i class="fas fa-exclamation-circle"></i> Aktif
                        </a>
                        <a href="sanksi.php?status=selesai" class="filter-btn selesai <?php echo $status_filter == 'selesai' ? 'active' : ''; ?>">
                            <i class="fas fa-check-circle"></i> Selesai
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <!-- Form untuk bulk actions -->
                    <form id="bulkActionsForm" method="post" action="sanksi.php">
                        <input type="hidden" name="action" value="hapus">
                        
                        <!-- Bulk action buttons -->
                        <div class="bulk-actions" id="bulkActions">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash-alt me-2"></i> Hapus yang Dipilih
                            </button>
                            <button type="button" class="btn btn-secondary" id="cancelSelection">
                                <i class="fas fa-times me-2"></i> Batal Pilih
                            </button>
                        </div>
                        
                        <div class="table-container">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="40">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                                </div>
                                            </th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th>Jenis Pelanggaran</th>
                                            <th>Sanksi</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th class="table-actions text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody id="sanksiTableBody">
                                        <?php if ($query && $query->num_rows > 0): ?>
                                            <?php while ($row = $query->fetch_assoc()): ?>
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input row-checkbox" type="checkbox" name="selected_ids[]" value="<?php echo $row['id']; ?>">
                                                    </div>
                                                </td>
                                                <td>
                                                    <strong><?php echo $row['nama_siswa']; ?></strong>
                                                    <div class="small text-muted">NIS: <?php echo $row['nis']; ?></div>
                                                </td>
                                                <td>
                                                    <?php echo $row['kelas'] . ' ' . $row['jurusan']; ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo ucfirst($row['jenis_pelanggaran']); ?></span>
                                                    <?php if (isset($row['durasi_terlambat'])): ?>
                                                    <div class="small text-muted mt-1">
                                                        <i class="fas fa-clock"></i> <?php echo $row['durasi_terlambat']; ?> menit
                                                    </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="sanksi-penalty">
                                                        <i class="fas fa-exclamation-circle text-warning me-2"></i>
                                                        <strong><?php echo $row['sanksi']; ?></strong>
                                                        <?php if (!empty($row['waktu_min']) && !empty($row['waktu_max'])): ?>
                                                            <div class="rentang-waktu-badge mt-1">
                                                                <i class="fas fa-clock me-1"></i> <?php echo $row['waktu_min']; ?> - <?php echo $row['waktu_max']; ?> menit
                                                            </div>
                                                        <?php endif; ?>
                                                        <?php if (isset($row['auto_generated']) && $row['auto_generated']): ?>
                                                        <span class="auto-generated-badge">Otomatis</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small">
                                                        <div><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></div>
                                                        <div class="text-muted"><?php echo date('H:i', strtotime($row['created_at'])); ?></div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="status-badge status-<?php echo $row['status_sanksi']; ?>">
                                                        <?php echo ucfirst($row['status_sanksi']); ?>
                                                    </span>
                                                </td>
                                                <td class="table-actions text-center">
                                                    <?php if ($row['status_sanksi'] == 'aktif'): ?>
                                                    <a href="sanksi.php?action=selesai&id=<?php echo $row['id']; ?>" 
                                                       class="btn btn-success btn-action btn-sm"
                                                       onclick="return confirm('Tandai sanksi ini sebagai selesai?')"
                                                       title="Tandai Selesai">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <button type="button" class="btn btn-primary btn-action btn-sm" 
                                                            data-bs-toggle="modal" data-bs-target="#detailModal"
                                                            data-id="<?php echo $row['id']; ?>"
                                                            title="Detail Sanksi">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="empty-state">
                                                    <i class="fas fa-gavel text-muted"></i>
                                                    <h5 class="text-muted">Belum ada data sanksi</h5>
                                                    <p class="text-muted mb-0">Sanksi akan muncul setelah admin memberikan sanksi melalui penolakan izin atau sistem secara otomatis mendeteksi keterlambatan</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                <div class="card-footer bg-white">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center mb-0">
                            <!-- Previous Page -->
                            <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo buildPaginationLink($page - 1); ?>" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            
                            <!-- Page Numbers -->
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="<?php echo buildPaginationLink($i); ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <!-- Next Page -->
                            <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                <a class="page-link" href="<?php echo buildPaginationLink($page + 1); ?>" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal Detail Sanksi -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>Detail Sanksi
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modalDetailContent">
                    <!-- Content akan diisi oleh JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pengaturan Sanksi -->
    <div class="modal fade" id="pengaturanSanksiModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-cog me-2"></i> Pengaturan Jenis Sanksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Form Sanksi (Terintegrasi) -->
                    <div id="sanksiFormContainer" style="display: none;">
                        <form id="sanksiForm" method="post" action="sanksi.php">
                            <input type="hidden" name="action" id="formAction" value="tambah_sanksi">
                            <input type="hidden" name="id" id="sanksiId">
                            
                            <div class="mb-3">
                                <label for="sanksi" class="form-label required">Sanksi</label>
                                <textarea class="form-control" id="sanksi" name="sanksi" rows="3" required placeholder="Masukkan sanksi (contoh: Membersihkan halaman sekolah - Selama 1 minggu)"></textarea>
                                <div class="form-text">Anda dapat menggunakan format "Nama Sanksi - Deskripsi" untuk memisahkan nama dan deskripsi</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label required">Rentang Waktu (menit)</label>
                                <div class="form-group-waktu">
                                    <input type="number" class="form-control" id="waktu_min" name="waktu_min" min="1" placeholder="Minimum" required>
                                    <span class="mx-2">sampai</span>
                                    <input type="number" class="form-control" id="waktu_max" name="waktu_max" min="1" placeholder="Maksimum" required>
                                </div>
                                <div class="form-text">Waktu maksimum harus lebih besar dari waktu minimum</div>
                            </div>
                            
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" id="cancelFormBtn">Batal</button>
                                <button type="submit" class="btn btn-primary" id="submitFormBtn">Simpan</button>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                    </div>
                    
                    <!-- Daftar Jenis Sanksi -->
                    <div id="sanksiListContainer">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Daftar Jenis Sanksi</h6>
                            <button type="button" class="btn btn-primary btn-sm" id="tambahSanksiBtn">
                                <i class="fas fa-plus me-1"></i> Tambah Baru
                            </button>
                        </div>
                        
                        <div class="modal-table">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Sanksi</th>
                                            <th>Rentang Waktu</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($jenis_sanksi) > 0): ?>
                                            <?php $no = 1; foreach ($jenis_sanksi as $sanksi): ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td>
                                                    <strong><?php echo $sanksi['nama_sanksi']; ?></strong>
                                                    <?php if (!empty($sanksi['deskripsi'])): ?>
                                                        <div class="small text-muted"><?php echo $sanksi['deskripsi']; ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($sanksi['waktu_min'] && $sanksi['waktu_max']): ?>
                                                        <span class="rentang-waktu-badge">
                                                            <i class="fas fa-clock me-1"></i> <?php echo $sanksi['waktu_min']; ?> - <?php echo $sanksi['waktu_max']; ?> menit
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="text-muted">Tidak ada batas</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <div class="sanksi-actions">
                                                        <button type="button" class="btn btn-primary btn-sm edit-sanksi-btn" 
                                                                data-id="<?php echo $sanksi['id']; ?>"
                                                                data-sanksi="<?php echo htmlspecialchars($sanksi['nama_sanksi'] . (!empty($sanksi['deskripsi']) ? ' - ' . $sanksi['deskripsi'] : '')); ?>"
                                                                data-waktu_min="<?php echo $sanksi['waktu_min']; ?>"
                                                                data-waktu_max="<?php echo $sanksi['waktu_max']; ?>"
                                                                title="Edit Sanksi">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        
                                                        <a href="sanksi.php?action=hapus_sanksi&id=<?php echo $sanksi['id']; ?>" 
                                                           class="btn btn-danger btn-sm"
                                                           onclick="return confirm('Apakah Anda yakin ingin menghapus jenis sanksi ini?')"
                                                           title="Hapus Sanksi">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="empty-sanksi">
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    <h6>Belum ada data jenis sanksi</h6>
                                                    <p class="mb-0">Silakan tambahkan jenis sanksi terlebih dahulu melalui tombol "Tambah Baru"</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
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

            // Fitur Pencarian
            const searchInput = document.getElementById('searchInput');
            const sanksiTableBody = document.getElementById('sanksiTableBody');
            
            if (searchInput) {
                let searchTimeout;
                
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const searchTerm = this.value.trim();
                    
                    if (searchTerm.length === 0) {
                        // Reset pencarian, tampilkan semua data
                        resetSearch();
                        return;
                    }
                    
                    searchTimeout = setTimeout(() => {
                        performSearch(searchTerm);
                    }, 500);
                });
                
                // Reset pencarian saat tombol escape ditekan
                searchInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        this.value = '';
                        resetSearch();
                    }
                });
            }
            
            function performSearch(searchTerm) {
                const rows = sanksiTableBody.querySelectorAll('tr');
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
                
                // Tampilkan pesan jika tidak ada hasil
                if (!foundResults) {
                    const noResultsRow = document.createElement('tr');
                    noResultsRow.innerHTML = `
                        <td colspan="8" class="empty-state">
                            <i class="fas fa-search text-muted"></i>
                            <h5 class="text-muted">Tidak ada hasil ditemukan</h5>
                            <p class="text-muted mb-0">Tidak ada data sanksi yang cocok dengan pencarian "${searchTerm}"</p>
                        </td>
                    `;
                    sanksiTableBody.appendChild(noResultsRow);
                }
            }
            
            function resetSearch() {
                const rows = sanksiTableBody.querySelectorAll('tr');
                rows.forEach(row => {
                    row.style.display = '';
                });
                
                // Hapus pesan tidak ada hasil jika ada
                const noResultsRow = sanksiTableBody.querySelector('.empty-state');
                if (noResultsRow && noResultsRow.closest('tr')) {
                    noResultsRow.closest('tr').remove();
                }
            }
            
            // Handler untuk modal detail
            var detailModal = document.getElementById('detailModal');
            
            detailModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                
                // Fetch detail data menggunakan AJAX
                fetch(`get_sanksi_detail.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        var content = `
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama Siswa:</strong> ${data.nama_siswa}<br>
                                    <strong>NIS:</strong> ${data.nis}<br>
                                    <strong>Kelas:</strong> ${data.kelas} ${data.jurusan}<br>
                                    <strong>Kode Izin:</strong> ${data.kode_izin}<br>
                                </div>
                                <div class="col-md-6">
                                    <strong>Jenis Pelanggaran:</strong> ${data.jenis_pelanggaran}<br>
                                    <strong>Durasi Terlambat:</strong> ${data.durasi_terlambat ? data.durasi_terlambat + ' menit' : '-'}<br>
                                    <strong>Status:</strong> <span class="status-badge status-${data.status_sanksi}">${data.status_sanksi}</span><br>
                                    <strong>Tanggal:</strong> ${new Date(data.created_at).toLocaleString('id-ID')}<br>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <strong>Sanksi:</strong><br>
                                    <div class="sanksi-penalty">
                                        <i class="fas fa-exclamation-circle text-warning me-2"></i>
                                        <strong>${data.sanksi}</strong>
                                        ${data.waktu_min && data.waktu_max ? '<div class="rentang-waktu-badge mt-1"><i class="fas fa-clock me-1"></i> '+data.waktu_min+' - '+data.waktu_max+' menit</div>' : ''}
                                        ${data.auto_generated ? '<span class="auto-generated-badge">Otomatis</span>' : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        document.getElementById('modalDetailContent').innerHTML = content;
                    })
                    .catch(error => {
                        console.error('Error fetching detail:', error);
                        document.getElementById('modalDetailContent').innerHTML = '<div class="alert alert-danger">Gagal memuat data detail</div>';
                    });
            });

            // Form Sanksi Terpadu
            const tambahSanksiBtn = document.getElementById('tambahSanksiBtn');
            const cancelFormBtn = document.getElementById('cancelFormBtn');
            const sanksiFormContainer = document.getElementById('sanksiFormContainer');
            const sanksiListContainer = document.getElementById('sanksiListContainer');
            const sanksiForm = document.getElementById('sanksiForm');
            const formAction = document.getElementById('formAction');
            const submitFormBtn = document.getElementById('submitFormBtn');
            
            // Tombol Tambah Sanksi
            if (tambahSanksiBtn) {
                tambahSanksiBtn.addEventListener('click', function() {
                    // Reset form
                    sanksiForm.reset();
                    formAction.value = 'tambah_sanksi';
                    document.getElementById('sanksiId').value = '';
                    document.getElementById('waktu_min').value = '';
                    document.getElementById('waktu_max').value = '';
                    submitFormBtn.textContent = 'Simpan';
                    
                    // Tampilkan form dan sembunyikan daftar
                    sanksiFormContainer.style.display = 'block';
                    sanksiListContainer.style.display = 'none';
                });
            }
            
            // Tombol Batal Form
            if (cancelFormBtn) {
                cancelFormBtn.addEventListener('click', function() {
                    // Reset form
                    sanksiForm.reset();
                    
                    // Sembunyikan form dan tampilkan daftar
                    sanksiFormContainer.style.display = 'none';
                    sanksiListContainer.style.display = 'block';
                });
            }
            
            // Tombol Edit Sanksi
            const editSanksiBtns = document.querySelectorAll('.edit-sanksi-btn');
            editSanksiBtns.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const sanksi = this.getAttribute('data-sanksi');
                    const waktuMin = this.getAttribute('data-waktu_min');
                    const waktuMax = this.getAttribute('data-waktu_max');
                    
                    // Isi form dengan data yang ada
                    document.getElementById('sanksiId').value = id;
                    document.getElementById('sanksi').value = sanksi;
                    document.getElementById('waktu_min').value = waktuMin;
                    document.getElementById('waktu_max').value = waktuMax;
                    
                    // Set form action untuk edit
                    formAction.value = 'edit_sanksi';
                    submitFormBtn.textContent = 'Simpan Perubahan';
                    
                    // Tampilkan form dan sembunyikan daftar
                    sanksiFormContainer.style.display = 'block';
                    sanksiListContainer.style.display = 'none';
                });
            });
            
            // Validasi form sebelum submit
            if (sanksiForm) {
                sanksiForm.addEventListener('submit', function(e) {
                    const sanksi = document.getElementById('sanksi').value.trim();
                    const waktuMin = parseInt(document.getElementById('waktu_min').value);
                    const waktuMax = parseInt(document.getElementById('waktu_max').value);
                    
                    if (sanksi === '') {
                        e.preventDefault();
                        alert('Sanksi tidak boleh kosong!');
                        return;
                    }
                    
                    if (isNaN(waktuMin) || isNaN(waktuMax) || waktuMin <= 0 || waktuMax <= 0) {
                        e.preventDefault();
                        alert('Rentang waktu harus diisi dengan angka yang valid!');
                        return;
                    }
                    
                    if (waktuMax <= waktuMin) {
                        e.preventDefault();
                        alert('Waktu maksimum harus lebih besar dari waktu minimum!');
                        return;
                    }
                });
            }

            // Select All functionality
            const selectAllCheckbox = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkActions = document.getElementById('bulkActions');
            const cancelSelectionBtn = document.getElementById('cancelSelection');
            
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    rowCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateBulkActionsVisibility();
                });
            }
            
            if (rowCheckboxes.length > 0) {
                rowCheckboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        updateSelectAllCheckbox();
                        updateBulkActionsVisibility();
                    });
                });
            }
            
            function updateSelectAllCheckbox() {
                const allChecked = Array.from(rowCheckboxes).every(checkbox => checkbox.checked);
                const someChecked = Array.from(rowCheckboxes).some(checkbox => checkbox.checked);
                
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                    selectAllCheckbox.indeterminate = someChecked && !allChecked;
                }
            }
            
            function updateBulkActionsVisibility() {
                const anyChecked = Array.from(rowCheckboxes).some(checkbox => checkbox.checked);
                
                if (anyChecked) {
                    bulkActions.classList.add('show');
                } else {
                    bulkActions.classList.remove('show');
                }
            }
            
            if (cancelSelectionBtn) {
                cancelSelectionBtn.addEventListener('click', function() {
                    rowCheckboxes.forEach(checkbox => {
                        checkbox.checked = false;
                    });
                    
                    if (selectAllCheckbox) {
                        selectAllCheckbox.checked = false;
                        selectAllCheckbox.indeterminate = false;
                    }
                    
                    bulkActions.classList.remove('show');
                });
            }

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
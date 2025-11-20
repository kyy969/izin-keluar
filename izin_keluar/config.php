<?php
// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_siswa_keluar');

// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Koneksi Database
try {
    $koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($koneksi->connect_error) {
        throw new Exception("Koneksi database gagal: " . $koneksi->connect_error);
    }
    
    // Set charset
    $koneksi->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Database Error: " . $e->getMessage());
}

// Fungsi helper
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['peran']) && $_SESSION['peran'] === 'admin';
}

function isSiswa() {
    return isset($_SESSION['peran']) && $_SESSION['peran'] === 'siswa';
}

function isGuru() {
    return isset($_SESSION['peran']) && $_SESSION['peran'] === 'guru';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function getStatusBadge($status) {
    $badges = [
        'menunggu' => '<span class="badge bg-warning">Menunggu</span>',
        'disetujui' => '<span class="badge bg-success">Disetujui</span>',
        'ditolak' => '<span class="badge bg-danger">Ditolak</span>',
        'selesai' => '<span class="badge bg-info">Selesai</span>',
        'dibatalkan' => '<span class="badge bg-secondary">Dibatalkan</span>'
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">' . $status . '</span>';
}

// Fungsi untuk mendapatkan pengaturan
function getPengaturan($kode) {
    global $koneksi;
    
    $stmt = $koneksi->prepare("SELECT nilai_pengaturan FROM pengaturan WHERE nama_pengaturan = ?");
    if ($stmt) {
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stmt->close();
            return $row['nilai_pengaturan'];
        }
        $stmt->close();
    }
    return 'Sekolah Default';
}

// =============================================
// QR CODE SCAN & PROCESSING FUNCTIONS
// =============================================

// Fungsi untuk memproses scan QR Code - FIXED VERSION
function processQRScan($qrData) {
    global $koneksi;
    
    $qrData = trim($qrData);
    error_log("Processing QR Data: " . $qrData);
    
    $izin_id = null;
    $timestamp = null;
    
    // Format 1: IZIN:ID:TIMESTAMP
    if (preg_match('/^IZIN:(\d+):(.+)$/', $qrData, $matches)) {
        $izin_id = $matches[1];
        $timestamp = $matches[2];
        error_log("Format 1 detected: IZIN:$izin_id:$timestamp");
    }
    // Format 2: ID:TIMESTAMP (format yang sedang bermasalah)
    else if (preg_match('/^(\d+):(.+)$/', $qrData, $matches)) {
        $izin_id = $matches[1];
        $timestamp = $matches[2];
        error_log("Format 2 detected: $izin_id:$timestamp");
    }
    // Format 3: JSON
    else if ($data = json_decode($qrData, true)) {
        if (isset($data['id'])) {
            $izin_id = $data['id'];
            $timestamp = $data['timestamp'] ?? date('Y-m-d H:i:s');
            error_log("Format 3 detected: JSON ID=$izin_id");
        }
    }
    // Format 4: Hanya angka (ID saja)
    else if (is_numeric($qrData)) {
        $izin_id = $qrData;
        $timestamp = date('Y-m-d H:i:s');
        error_log("Format 4 detected: Numeric ID=$izin_id");
    }
    
    // Jika berhasil extract ID izin
    if ($izin_id !== null) {
        return processIzinQR($izin_id, $timestamp);
    }
    
    error_log("Invalid QR Format: " . $qrData);
    return [
        'success' => false,
        'message' => "Format QR Code tidak valid! Data: " . htmlspecialchars($qrData) . 
                    " - Format yang diterima: IZIN:ID:TIMESTAMP atau ID:TIMESTAMP atau ID saja"
    ];
}
    
function processIzinQR($id_izin, $timestamp) {
    global $koneksi;
    
    // Validasi izin
    $query = $koneksi->query("SELECT ik.*, s.nama_siswa 
                             FROM izin_keluar ik 
                             JOIN siswa s ON ik.siswa_id = s.id 
                             WHERE ik.id = $id_izin");
    
    if ($query->num_rows == 0) {
        return [
            'success' => false,
            'message' => "Data izin tidak ditemukan!"
        ];
    }
    
    $izin = $query->fetch_assoc();
    
    // Cek status izin
    if ($izin['status'] != 'disetujui') {
        return [
            'success' => false,
            'message' => "Izin belum disetujui! Status: " . $izin['status']
        ];
    }
    
    // Update status menjadi selesai/digunakan
    $koneksi->query("UPDATE izin_keluar SET 
                    status = 'selesai', 
                    waktu_keluar = NOW(),
                    updated_at = NOW() 
                    WHERE id = $id_izin");
    
    // Catat di scan log
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    
    $koneksi->query("INSERT INTO scan_log (izin_id, scanned_at, user_agent, ip_address) 
                    VALUES ($id_izin, NOW(), '$user_agent', '$ip_address')");
    
    return [
        'success' => true,
        'message' => "QR Code izin berhasil di-scan! Siswa: " . $izin['nama_siswa'],
        'data' => $izin
    ];
}

function processAutoDetectQR($id, $timestamp) {
    global $koneksi;
    
    // Cek apakah ID ada di tabel izin
    $query = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $id");
    if ($query->num_rows > 0) {
        return processIzinQR($id, $timestamp);
    }
    
    return [
        'success' => false,
        'message' => "Data tidak ditemukan di sistem!"
    ];
}

// =============================================
// QR CODE GENERATION FUNCTIONS - SIMPLIFIED
// =============================================

// =============================================
// SIMPLE QR CODE GENERATION - FIXED VERSION
// =============================================

// Fungsi utama untuk generate dan menyimpan QR Code
function generateAndSaveQRCode($izin_id) {
    global $koneksi;
    
    // Cek apakah izin exists
    $query = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id");
    if ($query->num_rows == 0) {
        error_log("Izin tidak ditemukan: $izin_id");
        return false;
    }
    
    $izin = $query->fetch_assoc();
    
    // Generate data untuk QR Code
    $timestamp = date('Y-m-d H:i:s');
    $qrData = "IZIN:" . $izin_id . ":" . $timestamp;
    
    // Simpan data QR ke database
    $stmt = $koneksi->prepare("UPDATE izin_keluar SET qr_code_data = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("si", $qrData, $izin_id);
        $result = $stmt->execute();
        $stmt->close();
        
        if ($result) {
            error_log("QR Code data saved to database for izin: $izin_id");
            return $qrData;
        }
    }
    
    error_log("Failed to save QR Code data for izin: $izin_id");
    return false;
}

// Fungsi untuk mendapatkan QR Code data
function getQRCodeData($izin_id) {
    global $koneksi;
    
    $query = $koneksi->query("SELECT qr_code_data FROM izin_keluar WHERE id = $izin_id");
    if ($query->num_rows > 0) {
        $row = $query->fetch_assoc();
        return $row['qr_code_data'];
    }
    
    // Jika belum ada, generate baru
    return generateAndSaveQRCode($izin_id);
}

// Fungsi untuk generate QR Code image URL (Google Charts API)
function getQRCodeImage($izin_id, $size = 200) {
    $qrData = getQRCodeData($izin_id);
    if (!$qrData) return false;
    
    $encodedData = urlencode($qrData);
    return "https://chart.googleapis.com/chart?chs={$size}x{$size}&cht=qr&chl={$encodedData}&choe=UTF-8";
}

// Fungsi untuk menampilkan QR Code
function displayQRCode($izin_id, $size = 200) {
    $qrImageUrl = getQRCodeImage($izin_id, $size);
    
    if ($qrImageUrl) {
        return '<img src="' . $qrImageUrl . '" alt="QR Code Izin" class="qr-code">';
    }
    
    return '<div class="text-danger"><i class="fas fa-exclamation-triangle"></i> QR Code tidak tersedia</div>';
}

// =============================================
// NEW SCAN-RELATED FUNCTIONS
// =============================================

// Fungsi untuk mendapatkan riwayat scan
function getScanHistory($limit = 10) {
    global $koneksi;
    
    $query = $koneksi->query("
        SELECT sl.*, ik.siswa_id, s.nama_siswa, s.kelas 
        FROM scan_log sl 
        JOIN izin_keluar ik ON sl.izin_id = ik.id 
        JOIN siswa s ON ik.siswa_id = s.id 
        ORDER BY sl.scanned_at DESC 
        LIMIT $limit
    ");
    
    $results = [];
    while ($row = $query->fetch_assoc()) {
        $results[] = $row;
    }
    
    return $results;
}

// Fungsi untuk mengecek status izin berdasarkan ID
function checkIzinStatus($izin_id) {
    global $koneksi;
    
    $query = $koneksi->query("
        SELECT ik.*, s.nama_siswa, s.kelas, s.jurusan 
        FROM izin_keluar ik 
        JOIN siswa s ON ik.siswa_id = s.id 
        WHERE ik.id = $izin_id
    ");
    
    if ($query->num_rows > 0) {
        return $query->fetch_assoc();
    }
    
    return false;
}

// =============================================
// HELPER FUNCTIONS FOR SCAN INTERFACE
// =============================================

// Fungsi untuk mendapatkan statistik scan
function getScanStats() {
    global $koneksi;
    
    $stats = [];
    
    // Total scan hari ini
    $query = $koneksi->query("SELECT COUNT(*) as total FROM scan_log WHERE DATE(scanned_at) = CURDATE()");
    $stats['today'] = $query->fetch_assoc()['total'];
    
    // Total scan minggu ini
    $query = $koneksi->query("SELECT COUNT(*) as total FROM scan_log WHERE YEARWEEK(scanned_at) = YEARWEEK(NOW())");
    $stats['week'] = $query->fetch_assoc()['total'];
    
    // Total scan bulan ini
    $query = $koneksi->query("SELECT COUNT(*) as total FROM scan_log WHERE MONTH(scanned_at) = MONTH(NOW()) AND YEAR(scanned_at) = YEAR(NOW())");
    $stats['month'] = $query->fetch_assoc()['total'];
    
    return $stats;
}

// Fungsi untuk log aktivitas
function logAktivitas($pengguna_id, $aksi, $deskripsi) {
    global $koneksi;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $stmt = $koneksi->prepare("INSERT INTO aktivitas (pengguna_id, aksi, deskripsi, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("issss", $pengguna_id, $aksi, $deskripsi, $ip_address, $user_agent);
        $stmt->execute();
        $stmt->close();
    }
}

// =============================================
// TABLE CHECK AND CREATION
// =============================================

// Fungsi untuk memeriksa dan membuat tabel jika belum ada
function checkAndCreateTables() {
    global $koneksi;
    
    // Cek apakah kolom qr_code_data sudah ada di tabel izin_keluar
    $check_column = $koneksi->query("SHOW COLUMNS FROM izin_keluar LIKE 'qr_code_data'");
    if ($check_column->num_rows == 0) {
        $koneksi->query("ALTER TABLE izin_keluar ADD COLUMN qr_code_data TEXT NULL");
        error_log("Added qr_code_data column to izin_keluar table");
    }
    
    // Cek apakah tabel scan_log sudah ada
    $check_table = $koneksi->query("SHOW TABLES LIKE 'scan_log'");
    if ($check_table->num_rows == 0) {
        // Buat tabel scan_log
        $koneksi->query("
            CREATE TABLE scan_log (
                id INT PRIMARY KEY AUTO_INCREMENT,
                izin_id INT,
                scanned_at DATETIME,
                user_agent TEXT,
                ip_address VARCHAR(45),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (izin_id) REFERENCES izin_keluar(id) ON DELETE CASCADE
            )
        ");
        error_log("Created scan_log table");
    }
    
    // Cek apakah tabel aktivitas sudah ada
    $check_table = $koneksi->query("SHOW TABLES LIKE 'aktivitas'");
    if ($check_table->num_rows == 0) {
        // Buat tabel aktivitas
        $koneksi->query("
            CREATE TABLE aktivitas (
                id INT PRIMARY KEY AUTO_INCREMENT,
                pengguna_id INT,
                aksi VARCHAR(100),
                deskripsi TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        error_log("Created aktivitas table");
    }
}

// Panggil fungsi untuk memeriksa tabel
checkAndCreateTables();

// =============================================
// SECURITY FUNCTIONS
// =============================================

// Fungsi untuk sanitize input
function sanitizeInput($data) {
    global $koneksi;
    return $koneksi->real_escape_string(trim($data));
}

// Fungsi untuk validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Fungsi untuk generate random string
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

// =============================================
// NOTIFICATION FUNCTIONS
// =============================================

// Fungsi untuk mendapatkan jumlah notifikasi
function getNotificationCounts() {
    global $koneksi;
    
    $counts = [
        'pending_izin' => 0,
        'pending_approval' => 0,
        'active_sanksi' => 0
    ];
    
    try {
        // Hitung izin pending
        $query = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'");
        if ($query) {
            $counts['pending_izin'] = $query->fetch_assoc()['total'];
        }
        
        // Hitung approval pending (sama dengan izin pending)
        $counts['pending_approval'] = $counts['pending_izin'];
        
        // Hitung sanksi aktif
        $query = $koneksi->query("SELECT COUNT(*) as total FROM pelanggaran WHERE status_sanksi = 'aktif'");
        if ($query) {
            $counts['active_sanksi'] = $query->fetch_assoc()['total'];
        }
        
    } catch (Exception $e) {
        error_log("Error counting notifications: " . $e->getMessage());
    }
    
    return $counts;
}

// =============================================
// TIME AND DATE FUNCTIONS
// =============================================

// Fungsi untuk format tanggal Indonesia
function formatTanggalIndonesia($date) {
    $hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $bulan = array(
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($date);
    $day = $hari[date('w', $timestamp)];
    $date_num = date('j', $timestamp);
    $month = $bulan[date('n', $timestamp) - 1];
    $year = date('Y', $timestamp);
    
    return "$day, $date_num $month $year";
}

// Fungsi untuk menghitung selisih waktu
function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'baru saja';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        return "$minutes menit yang lalu";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "$hours jam yang lalu";
    } elseif ($diff < 2592000) {
        $days = floor($diff / 86400);
        return "$days hari yang lalu";
    } else {
        return date('d M Y', $time);
    }
}

// =============================================
// INITIALIZATION
// =============================================

// Auto-clean old session files
function cleanOldSessions() {
    $sessionPath = session_save_path();
    if (empty($sessionPath)) {
        $sessionPath = sys_get_temp_dir();
    }
    
    $files = glob("$sessionPath/sess_*");
    $now = time();
    
    foreach ($files as $file) {
        if ($now - filemtime($file) > 86400) { // 1 day
            @unlink($file);
        }
    }
}

// Jalankan cleanup session (jarang-jarang)
if (mt_rand(1, 100) === 1) {
    cleanOldSessions();
}
?>
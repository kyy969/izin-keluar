<?php
include 'config.php';

// Tentukan halaman aktif berdasarkan nama file
 $current_page = basename($_SERVER['PHP_SELF']);

// Fungsi untuk menambahkan class active
function isActive($page_name) {
    global $current_page;
    return ($current_page == $page_name) ? 'active' : '';
}

// Redirect jika belum login
if (!isLoggedIn()) {
    redirect('login.php');
}

 $peran = $_SESSION['peran'];
 $siswa_id = isset($_SESSION['siswa_id']) ? $_SESSION['siswa_id'] : null;

// Cek dan tambahkan kolom catatan_penolakan jika belum ada
try {
    $check_columns = $koneksi->query("SHOW COLUMNS FROM `izin_keluar` LIKE 'catatan_penolakan'");
    if ($check_columns->num_rows == 0) {
        $koneksi->query("ALTER TABLE `izin_keluar` ADD COLUMN `catatan_penolakan` text DEFAULT NULL AFTER `status`");
    }
} catch (Exception $e) {
    // Abaikan error
}

// Cek struktur tabel riwayat_izin dan sesuaikan
try {
    // Cek apakah tabel riwayat_izin ada
    $check_table = $koneksi->query("SHOW TABLES LIKE 'riwayat_izin'");
    if ($check_table->num_rows == 0) {
        // Buat tabel riwayat_izin jika belum ada
        $koneksi->query("CREATE TABLE `riwayat_izin` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `izin_id` int(11) NOT NULL,
            `status` varchar(50) DEFAULT NULL,
            `catatan` text DEFAULT NULL,
            `dibuat_oleh` int(11) DEFAULT NULL,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `izin_id` (`izin_id`),
            KEY `dibuat_oleh` (`dibuat_oleh`),
            CONSTRAINT `riwayat_izin_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `izin_keluar` (`id`) ON DELETE CASCADE,
            CONSTRAINT `riwayat_izin_ibfk_2` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } else {
        // Cek kolom yang ada di tabel riwayat_izin
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `riwayat_izin` LIKE 'status'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `riwayat_izin` ADD COLUMN `status` varchar(50) DEFAULT NULL AFTER `izin_id`");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `riwayat_izin` LIKE 'catatan'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `riwayat_izin` ADD COLUMN `catatan` text DEFAULT NULL AFTER `status`");
        }
        
        // Cek apakah ada kolom user_id atau dibuat_oleh
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `riwayat_izin` LIKE 'dibuat_oleh'");
        if ($check_columns->num_rows > 0) {
            // Kolom dibuat_oleh sudah ada, tidak perlu menambahkan user_id
        } else {
            $check_columns = $koneksi->query("SHOW COLUMNS FROM `riwayat_izin` LIKE 'user_id'");
            if ($check_columns->num_rows == 0) {
                $koneksi->query("ALTER TABLE `riwayat_izin` ADD COLUMN `dibuat_oleh` int(11) DEFAULT NULL AFTER `catatan`");
            }
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `riwayat_izin` LIKE 'created_at'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `riwayat_izin` ADD COLUMN `created_at` timestamp DEFAULT CURRENT_TIMESTAMP");
        }
    }
} catch (Exception $e) {
    // Abaikan error
}

// Cek dan tambahkan kolom untuk tabel pelanggaran
try {
    // Cek apakah tabel pelanggaran ada
    $check_table = $koneksi->query("SHOW TABLES LIKE 'pelanggaran'");
    if ($check_table->num_rows == 0) {
        // Buat tabel pelanggaran jika belum ada
        $koneksi->query("CREATE TABLE `pelanggaran` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `izin_id` int(11) DEFAULT NULL,
            `siswa_id` int(11) DEFAULT NULL,
            `sanksi_id` int(11) DEFAULT NULL,
            `jenis_pelanggaran` varchar(255) DEFAULT NULL,
            `sanksi` text DEFAULT NULL,
            `status_sanksi` varchar(20) DEFAULT 'aktif',
            `durasi_terlambat` int(11) DEFAULT 0,
            `auto_generated` tinyint(1) DEFAULT 0,
            `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `izin_id` (`izin_id`),
            KEY `siswa_id` (`siswa_id`),
            KEY `sanksi_id` (`sanksi_id`),
            CONSTRAINT `pelanggaran_ibfk_1` FOREIGN KEY (`izin_id`) REFERENCES `izin_keluar` (`id`) ON DELETE CASCADE,
            CONSTRAINT `pelanggaran_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE,
            CONSTRAINT `pelanggaran_ibfk_3` FOREIGN KEY (`sanksi_id`) REFERENCES `jenis_sanksi` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    } else {
        // Tabel sudah ada, cek kolom yang diperlukan
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'izin_id'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `izin_id` int(11) DEFAULT NULL");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'siswa_id'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `siswa_id` int(11) DEFAULT NULL");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'sanksi_id'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `sanksi_id` int(11) DEFAULT NULL");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'jenis_pelanggaran'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `jenis_pelanggaran` varchar(255) DEFAULT NULL");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'sanksi'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `sanksi` text DEFAULT NULL");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'status_sanksi'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `status_sanksi` varchar(20) DEFAULT 'aktif'");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'durasi_terlambat'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `durasi_terlambat` int(11) DEFAULT 0");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'auto_generated'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `auto_generated` tinyint(1) DEFAULT 0");
        }
        
        $check_columns = $koneksi->query("SHOW COLUMNS FROM `pelanggaran` LIKE 'created_at'");
        if ($check_columns->num_rows == 0) {
            $koneksi->query("ALTER TABLE `pelanggaran` ADD COLUMN `created_at` timestamp DEFAULT CURRENT_TIMESTAMP");
        }
    }
} catch (Exception $e) {
    // Abaikan error
}

// PROSES SETUJUI IZIN (hanya untuk admin) - PERBAIKAN: Langsung setujui tanpa form
if ($peran == 'admin' && isset($_GET['action']) && $_GET['action'] == 'setujui' && isset($_GET['id'])) {
    $izin_id = (int)$_GET['id'];
    $admin_id = $_SESSION['user_id'];
    
    try {
        // Cek apakah izin ada dan statusnya menunggu
        $check_izin = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id AND status = 'menunggu'");
        if ($check_izin->num_rows == 0) {
            $_SESSION['error'] = "Izin tidak ditemukan atau sudah diproses!";
            redirect('daftar-izin.php');
        }
        
        $izin_data = $check_izin->fetch_assoc();
        
        // Update status izin tanpa mengubah jam kembali
        $result = $koneksi->query("UPDATE izin_keluar SET status = 'disetujui' WHERE id = $izin_id");
        
        if ($result) {
            // Tambah riwayat izin
            $koneksi->query("INSERT INTO riwayat_izin (izin_id, status, catatan, dibuat_oleh) VALUES ($izin_id, 'disetujui', 'Izin disetujui oleh admin', $admin_id)");
            
            $_SESSION['success'] = "Izin berhasil disetujui!";
            
            // Catat aktivitas
            logAktivitas($admin_id, 'SETUJUI_IZIN', 'Menyetujui izin ID: ' . $izin_id . ' (' . $izin_data['kode_izin'] . ')');
        } else {
            throw new Exception("Gagal menyetujui izin: " . $koneksi->error);
        }
        
    } catch (Exception $e) {
        error_log("Approve Izin Error: " . $e->getMessage());
        $_SESSION['error'] = "Error sistem: " . $e->getMessage();
    }
    
    redirect('daftar-izin.php');
}

// PROSES TOLAK IZIN (hanya untuk admin) - PERBAIKAN
if ($peran == 'admin' && isset($_POST['action']) && $_POST['action'] == 'tolak' && isset($_POST['id'])) {
    $izin_id = (int)$_POST['id'];
    $admin_id = $_SESSION['user_id'];
    $catatan = isset($_POST['catatan']) ? $koneksi->real_escape_string($_POST['catatan']) : '';
    $durasi_terlambat = isset($_POST['durasi_terlambat']) ? (int)$_POST['durasi_terlambat'] : 0;
    
    try {
        // Cek apakah izin ada dan statusnya menunggu
        $check_izin = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id AND status = 'menunggu'");
        if ($check_izin->num_rows == 0) {
            $_SESSION['error'] = "Izin tidak ditemukan atau sudah diproses!";
            redirect('daftar-izin.php');
        }
        
        $izin_data = $check_izin->fetch_assoc();
        $siswa_id = $izin_data['siswa_id'];
        
        // Cari jenis sanksi yang sesuai berdasarkan durasi keterlambatan
        $sanksi_id = null;
        $sanksi_text = "Izin ditolak";
        
        if ($durasi_terlambat > 0) {
            $sanksi_sql = "SELECT * FROM jenis_sanksi WHERE ? BETWEEN waktu_min AND waktu_max ORDER BY waktu_min DESC LIMIT 1";
            $stmt = $koneksi->prepare($sanksi_sql);
            $stmt->bind_param("i", $durasi_terlambat);
            $stmt->execute();
            $sanksi_result = $stmt->get_result();
            
            if ($sanksi_result && $sanksi_result->num_rows > 0) {
                $sanksi = $sanksi_result->fetch_assoc();
                $sanksi_id = $sanksi['id'];
                
                // Gabungkan nama_sanksi dan deskripsi
                $sanksi_text = $sanksi['nama_sanksi'];
                if (!empty($sanksi['deskripsi'])) {
                    $sanksi_text .= " - " . $sanksi['deskripsi'];
                }
            }
        }
        
        // Update status izin
        $result = $koneksi->query("UPDATE izin_keluar SET status = 'ditolak', catatan_penolakan = '$catatan' WHERE id = $izin_id");
        
        if ($result) {
            // Tambah riwayat izin
            $koneksi->query("INSERT INTO riwayat_izin (izin_id, status, catatan, dibuat_oleh) VALUES ($izin_id, 'ditolak', 'Izin ditolak oleh admin. Catatan: $catatan', $admin_id)");
            
            // Tambah sanksi ke tabel pelanggaran jika ada keterlambatan
            if ($durasi_terlambat > 0 && $sanksi_id) {
                $jenis_pelanggaran = "Izin ditolak (" . $durasi_terlambat . " menit)";
                $insert_sanksi_sql = "INSERT INTO pelanggaran (izin_id, siswa_id, sanksi_id, jenis_pelanggaran, sanksi, status_sanksi, durasi_terlambat, auto_generated, created_at) 
                                    VALUES (?, ?, ?, ?, ?, 'aktif', ?, 1, NOW())";
                $insert_stmt = $koneksi->prepare($insert_sanksi_sql);
                $insert_stmt->bind_param("iisssi", $izin_id, $siswa_id, $sanksi_id, $jenis_pelanggaran, $sanksi_text, $durasi_terlambat);
                $insert_stmt->execute();
            }
            
            $_SESSION['success'] = "Izin berhasil ditolak!" . ($sanksi_id ? " Sanksi otomatis telah diberikan." : "");
            
            // Catat aktivitas
            logAktivitas($admin_id, 'TOLAK_IZIN', 'Menolak izin ID: ' . $izin_id . ' (' . $izin_data['kode_izin'] . ') dengan catatan: ' . $catatan);
        } else {
            throw new Exception("Gagal menolak izin: " . $koneksi->error);
        }
        
    } catch (Exception $e) {
        error_log("Reject Izin Error: " . $e->getMessage());
        $_SESSION['error'] = "Error sistem: " . $e->getMessage();
    }
    
    redirect('daftar-izin.php');
}

// PROSES HAPUS IZIN (hanya untuk admin)
if ($peran == 'admin' && isset($_POST['action']) && $_POST['action'] == 'hapus_multiple') {
    $selected_ids = isset($_POST['selected_ids']) ? $_POST['selected_ids'] : [];
    $admin_id = $_SESSION['user_id'];
    
    if (empty($selected_ids)) {
        $_SESSION['error'] = "Pilih minimal satu data untuk dihapus!";
        redirect('daftar-izin.php');
    }
    
    try {
        $deleted_count = 0;
        $failed_count = 0;
        
        foreach ($selected_ids as $izin_id) {
            $izin_id = (int)$izin_id;
            
            // Cek apakah izin ada
            $check_izin = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id");
            if ($check_izin->num_rows == 0) {
                $failed_count++;
                continue;
            }
            
            $izin_data = $check_izin->fetch_assoc();
            
            // Hapus data izin
            $result = $koneksi->query("DELETE FROM izin_keluar WHERE id = $izin_id");
            
            if ($result) {
                // Hapus juga riwayat izin terkait
                $koneksi->query("DELETE FROM riwayat_izin WHERE izin_id = $izin_id");
                
                $deleted_count++;
                
                // Catat aktivitas
                logAktivitas($admin_id, 'HAPUS_IZIN', 'Menghapus izin ID: ' . $izin_id . ' (' . $izin_data['kode_izin'] . ')');
            } else {
                $failed_count++;
            }
        }
        
        if ($deleted_count > 0) {
            $_SESSION['success'] = "Berhasil menghapus $deleted_count data izin!";
            if ($failed_count > 0) {
                $_SESSION['warning'] = "$failed_count data gagal dihapus.";
            }
        } else {
            $_SESSION['error'] = "Gagal menghapus data izin!";
        }
        
    } catch (Exception $e) {
        error_log("Delete Multiple Izin Error: " . $e->getMessage());
        $_SESSION['error'] = "Error sistem: " . $e->getMessage();
    }
    
    redirect('daftar-izin.php');
}

// PROSES HAPUS IZIN TUNGGAL (hanya untuk admin)
if ($peran == 'admin' && isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $izin_id = (int)$_GET['id'];
    $admin_id = $_SESSION['user_id'];
    
    try {
        // Cek apakah izin ada
        $check_izin = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id");
        if ($check_izin->num_rows == 0) {
            $_SESSION['error'] = "Izin tidak ditemukan!";
            redirect('daftar-izin.php');
        }
        
        $izin_data = $check_izin->fetch_assoc();
        
        // Hapus data izin
        $result = $koneksi->query("DELETE FROM izin_keluar WHERE id = $izin_id");
        
        if ($result) {
            // Hapus juga riwayat izin terkait
            $koneksi->query("DELETE FROM riwayat_izin WHERE izin_id = $izin_id");
            
            $_SESSION['success'] = "Izin berhasil dihapus!";
            
            // Catat aktivitas
            logAktivitas($admin_id, 'HAPUS_IZIN', 'Menghapus izin ID: ' . $izin_id . ' (' . $izin_data['kode_izin'] . ')');
        } else {
            throw new Exception("Gagal menghapus data: " . $koneksi->error);
        }
        
    } catch (Exception $e) {
        error_log("Delete Izin Error: " . $e->getMessage());
        $_SESSION['error'] = "Error sistem: " . $e->getMessage();
    }
    
    redirect('daftar-izin.php');
}

// PROSES ISI JAM KEMBALI (hanya untuk siswa)
if ($peran == 'siswa' && isset($_GET['action']) && $_GET['action'] == 'kembali' && isset($_GET['id'])) {
    $izin_id = (int)$_GET['id'];
    
    try {
        // Cek apakah izin ada, milik siswa ini, status disetujui, dan jam_kembali belum diisi
        $check_izin = $koneksi->query("SELECT * FROM izin_keluar WHERE id = $izin_id AND siswa_id = $siswa_id AND status = 'disetujui' AND (jam_kembali IS NULL OR jam_kembali = '')");
        if ($check_izin->num_rows == 0) {
            $_SESSION['error'] = "Izin tidak ditemukan atau tidak dapat diisi jam kembali!";
            redirect('daftar-izin.php');
        }
        
        $izin_data = $check_izin->fetch_assoc();
        
        // Ambil jam saat ini
        $jam_kembali = date('H:i');
        
        // Update jam kembali
        $result = $koneksi->query("UPDATE izin_keluar SET jam_kembali = '$jam_kembali' WHERE id = $izin_id");
        
        if ($result) {
            // Tambah riwayat izin
            $koneksi->query("INSERT INTO riwayat_izin (izin_id, status, catatan, dibuat_oleh) VALUES ($izin_id, 'kembali', 'Siswa telah kembali', $siswa_id)");
            
            $_SESSION['success'] = "Jam kembali berhasil diisi: $jam_kembali";
            
            // Catat aktivitas
            logAktivitas($siswa_id, 'ISI_JAM_KEMBALI', 'Mengisi jam kembali izin ID: ' . $izin_id . ' (' . $izin_data['kode_izin'] . ')');
        } else {
            throw new Exception("Gagal mengisi jam kembali: " . $koneksi->error);
        }
        
    } catch (Exception $e) {
        error_log("Isi Jam Kembali Error: " . $e->getMessage());
        $_SESSION['error'] = "Error sistem: " . $e->getMessage();
    }
    
    redirect('daftar-izin.php');
}

// Parameter pencarian dan filter
 $search = isset($_GET['search']) ? $koneksi->real_escape_string($_GET['search']) : '';
 $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
 $limit = 10;
 $offset = ($page - 1) * $limit;

// Jurusan filter untuk quick buttons
 $jurusan_filter = isset($_GET['jurusan']) ? $koneksi->real_escape_string($_GET['jurusan']) : '';

// Build query berdasarkan peran
if ($peran == 'admin') {
    $sql = "
        SELECT ik.*, s.nis, s.nama_siswa, s.kelas, s.jurusan, ji.nama_izin 
        FROM izin_keluar ik 
        JOIN siswa s ON ik.siswa_id = s.id 
        JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id 
        WHERE 1=1
    ";
    
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM izin_keluar ik 
        JOIN siswa s ON ik.siswa_id = s.id 
        JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id 
        WHERE 1=1
    ";
} else {
    $sql = "
        SELECT ik.*, s.nis, s.nama_siswa, s.kelas, s.jurusan, ji.nama_izin 
        FROM izin_keluar ik 
        JOIN siswa s ON ik.siswa_id = s.id 
        JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id 
        WHERE ik.siswa_id = $siswa_id
    ";
    
    $count_sql = "
        SELECT COUNT(*) as total 
        FROM izin_keluar ik 
        JOIN siswa s ON ik.siswa_id = s.id 
        JOIN jenis_izin ji ON ik.jenis_izin_id = ji.id 
        WHERE ik.siswa_id = $siswa_id
    ";
}

// Apply filters
if (!empty($search)) {
    $search_like = "%$search%";
    if ($peran == 'admin') {
        $sql .= " AND (s.nama_siswa LIKE '$search_like' OR s.nis LIKE '$search_like' OR ik.alasan LIKE '$search_like')";
        $count_sql .= " AND (s.nama_siswa LIKE '$search_like' OR s.nis LIKE '$search_like' OR ik.alasan LIKE '$search_like')";
    } else {
        $sql .= " AND (ik.alasan LIKE '$search_like')";
        $count_sql .= " AND (ik.alasan LIKE '$search_like')";
    }
}

// Filter jurusan (hanya untuk admin)
if ($peran == 'admin' && !empty($jurusan_filter)) {
    $sql .= " AND s.jurusan = '$jurusan_filter'";
    $count_sql .= " AND s.jurusan = '$jurusan_filter'";
}

// Default sorting
 $sql .= " ORDER BY ik.created_at DESC";

// Get total data count
try {
    $count_result = $koneksi->query($count_sql);
    $total_data = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total_data / $limit);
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

// Hitung notifikasi untuk sidebar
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
    return 'daftar-izin.php?' . http_build_query($params);
}

// Fungsi untuk membangun link laporan
function buildReportLink() {
    $params = $_GET;
    // Hapus parameter pagination karena laporan menampilkan semua data
    unset($params['page']);
    return 'laporan.php?' . http_build_query($params);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Izin - SMK Mamba'ul Ihsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Form Pencarian dan Filter */
        .search-filter-card {
            background: #f8f9fa;
            border-left: 4px solid #3498db;
        }
        
        .pagination .page-link {
            color: #3498db;
        }
        
        .pagination .page-item.active .page-link {
            background-color: #3498db;
            border-color: #3498db;
        }

        /* Checkbox Styles */
        .form-check-input:checked {
            background-color: #3498db;
            border-color: #3498db;
        }
        
        .bulk-actions {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 15px;
            display: none;
        }
        
        .bulk-actions.show {
            display: block;
        }
        
        /* Search and Filter Row */
        .search-filter-row {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .search-box {
            flex: 1;
            min-width: 300px;
        }
        
        /* Jurusan Quick Filter Buttons */
        .jurusan-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .jurusan-btn {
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
        
        .jurusan-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            color: white;
        }
        
        .jurusan-btn.active {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }
        
        .jurusan-btn.rpl {
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .jurusan-btn.kuliner {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        
        .jurusan-btn.atph {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        
        .jurusan-btn.dpb {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }
        
        .jurusan-btn i {
            font-size: 1em;
        }
        
        /* Responsif untuk form filter */
        @media (max-width: 768px) {
            .search-filter-row {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-box {
                min-width: auto;
            }
            
            .jurusan-buttons {
                justify-content: center;
            }
            
            .jurusan-btn {
                padding: 6px 15px;
                font-size: 0.85em;
            }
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
        
        /* Table Styles */
        .table th {
            background-color: #3498db;
            color: white;
            border: none;
        }
        
        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: 500;
        }
        
        .status-menunggu { background-color: #fff3cd; color: #856404; }
        .status-disetujui { background-color: #d1edff; color: #0c5460; }
        .status-ditolak { background-color: #f8d7da; color: #721c24; }
        .status-selesai { background-color: #d4edda; color: #155724; }
        .status-dibatalkan { background-color: #e2e3e5; color: #383d41; }
        
        .badge-notif {
            font-size: 0.7em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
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
            
            .table-responsive {
                font-size: 0.85rem;
            }
            
            .btn-group-sm .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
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
            
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                align-items: flex-start !important;
            }
            
            .d-flex.justify-content-between.align-items-center .btn {
                margin-top: 10px;
                align-self: flex-end;
            }
            
            .modal-dialog {
                margin: 10px;
            }
            
            .table-responsive {
                font-size: 0.8rem;
            }
            
            .status-badge {
                font-size: 0.7rem;
                padding: 3px 8px;
            }
            
            .btn {
                font-size: 0.8rem;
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

        img {
            width:100px;
            height:100px
        }
        
        /* Modal Styles */
        .modal-header {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }
        
        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }
        
        .keterlambatan-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: #dc3545;
            color: white;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .sanksi-container {
            background-color: #f8f9fa;
            border-left: 4px solid #dc3545;
            padding: 1rem;
            border-radius: 0.5rem;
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
        
        <hr class="bg-secondary mx-2">
        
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
            
            <!-- Menu Daftar Izin (aktif) -->
            <li class="nav-item">
                <a href="daftar-izin.php" class="nav-link <?php echo isActive('daftar-izin.php'); ?>">
                    <i class="fas fa-list me-2"></i> Daftar Izin
                    <?php 
                    // Hitung izin pending untuk notifikasi
                    if ($peran == 'admin') {
                        try {
                            $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE status = 'menunggu'")->fetch_assoc()['total'];
                            if ($pending_count > 0) {
                                echo '<span class="badge bg-warning badge-notif float-end">'.$pending_count.'</span>';
                            }
                        } catch (Exception $e) {
                            error_log("Error counting pending izin: " . $e->getMessage());
                        }
                    } else {
                        // Untuk siswa, hitung izin menunggu milik sendiri
                        $siswa_id = $_SESSION['siswa_id'];
                        try {
                            $pending_count = $koneksi->query("SELECT COUNT(*) as total FROM izin_keluar WHERE siswa_id = $siswa_id AND status = 'menunggu'")->fetch_assoc()['total'];
                            if ($pending_count > 0) {
                                echo '<span class="badge bg-warning badge-notif float-end">'.$pending_count.'</span>';
                            }
                        } catch (Exception $e) {
                            error_log("Error counting pending izin: " . $e->getMessage());
                        }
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

    <!-- Main Content -->
    <div class="main-content fade-in">
        <div class="container-fluid py-4">
           <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-primary">
        <i class="fas fa-list me-2"></i>Daftar Izin Keluar
    </h2>
    <?php if ($peran == 'siswa'): ?>
    <a href="ajukan-izin.php" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i> Ajukan Izin Baru
    </a>
    <?php endif; ?>
</div>

            <!-- Notifikasi -->
            <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['warning'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $_SESSION['warning']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['warning']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $_SESSION['error']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Card Pencarian dan Filter -->
            <div class="card search-filter-card mb-4">
                <div class="card-body">
                    <div class="search-filter-row">
                        <!-- Search Box -->
                        <div class="search-box">
                            <form method="GET" action="" class="d-flex">
                                <input type="text" class="form-control" name="search" placeholder="Cari data..." value="<?php echo htmlspecialchars($search); ?>">
                                <button class="btn btn-outline-secondary ms-2" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                <?php if (!empty($search) || !empty($jurusan_filter)): ?>
                                <a href="daftar-izin.php" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-refresh"></i>
                                </a>
                                <?php endif; ?>
                            </form>
                        </div>
                        
                        <!-- Jurusan Filter Buttons (Hanya untuk admin) -->
                        <?php if ($peran == 'admin'): ?>
                        <div class="jurusan-buttons">
                            <a href="daftar-izin.php?<?php echo http_build_query(array_merge($_GET, ['jurusan' => 'RPL'])); ?>" 
                               class="jurusan-btn rpl <?php echo $jurusan_filter == 'RPL' ? 'active' : ''; ?>">
                                <i class="fas fa-home"></i> RPL
                            </a>
                            <a href="daftar-izin.php?<?php echo http_build_query(array_merge($_GET, ['jurusan' => 'KULINER'])); ?>" 
                               class="jurusan-btn kuliner <?php echo $jurusan_filter == 'KULINER' ? 'active' : ''; ?>">
                                <i class="fas fa-utensils"></i> KULINER
                            </a>
                            <a href="daftar-izin.php?<?php echo http_build_query(array_merge($_GET, ['jurusan' => 'ATPH'])); ?>" 
                               class="jurusan-btn atph <?php echo $jurusan_filter == 'ATPH' ? 'active' : ''; ?>">
                                <i class="fas fa-leaf"></i> ATPH
                            </a>
                            <a href="daftar-izin.php?<?php echo http_build_query(array_merge($_GET, ['jurusan' => 'DPB'])); ?>" 
                               class="jurusan-btn dpb <?php echo $jurusan_filter == 'DPB' ? 'active' : ''; ?>">
                                <i class="fas fa-mountain"></i> DPB
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-dark">
                        <i class="fas fa-history me-2"></i>
                        <?php echo ($peran == 'admin') ? 'Semua Izin Keluar' : 'Riwayat Izin Saya'; ?>
                        <span class="badge bg-primary ms-2"><?php echo $total_data; ?> Data</span>
                    </h5>
                    
                    <!-- Info Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <div class="text-muted small">
                        Menampilkan <?php echo ($offset + 1); ?> - <?php echo min($offset + $limit, $total_data); ?> dari <?php echo $total_data; ?> data
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <!-- Bulk Actions (Hanya untuk admin) -->
                    <?php if ($peran == 'admin'): ?>
                    <div class="bulk-actions" id="bulkActions">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span id="selectedCount">0</span> data dipilih
                            </div>
                            <div>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleSelectAll()">
                                    <i class="fas fa-check-square me-1"></i> Pilih Semua
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSelected()">
                                    <i class="fas fa-trash me-1"></i> Hapus Terpilih
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <form id="deleteForm" method="POST" action="">
                        <input type="hidden" name="action" value="hapus_multiple">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <?php if ($peran == 'admin'): ?>
                                        <th width="40">
                                            <input type="checkbox" class="form-check-input" id="selectAll" onchange="toggleSelectAll()">
                                        </th>
                                        <?php endif; ?>
                                        <?php if ($peran == 'admin'): ?>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <?php endif; ?>
                                        <th>Tanggal</th>
                                        <th>Jam</th>
                                        <th>Alasan</th>
                                        <th>Status</th>
                                        <th>Diajukan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($query && $query->num_rows > 0): ?>
                                        <?php while ($row = $query->fetch_assoc()): ?>
                                        <tr>
                                            <?php if ($peran == 'admin'): ?>
                                            <td>
                                                <input type="checkbox" class="form-check-input row-checkbox" name="selected_ids[]" value="<?php echo $row['id']; ?>" onchange="updateSelectedCount()">
                                            </td>
                                            <?php endif; ?>
                                            <?php if ($peran == 'admin'): ?>
                                            <td><?php echo $row['nama_siswa']; ?></td>
                                            <td><?php echo $row['kelas'] . ' ' . $row['jurusan']; ?></td>
                                            <?php endif; ?>
                                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_izin'])); ?></td>
                                            <td>
                                                <small class="d-block">Keluar: <?php echo $row['jam_keluar']; ?></small>
                                                <small class="d-block">Kembali: <?php echo $row['jam_kembali'] ? $row['jam_kembali'] : '-'; ?></small>
                                            </td>
                                            <td>
                                                <span title="<?php echo htmlspecialchars($row['alasan']); ?>">
                                                    <?php echo substr($row['alasan'], 0, 50) . (strlen($row['alasan']) > 50 ? '...' : ''); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php 
                                                $status_class = 'status-' . $row['status'];
                                                echo '<span class="status-badge ' . $status_class . '">' . ucfirst($row['status']) . '</span>';
                                                ?>
                                            </td>
                                            <td><?php echo $row['jam_keluar']; ?></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal" 
                                                            data-id="<?php echo $row['id']; ?>" title="Lihat Detail">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    
                                                    <!-- Tombol Aksi untuk Admin -->
                                                    <?php if ($peran == 'admin'): ?>
                                                        <?php if ($row['status'] == 'menunggu'): ?>
                                                        <!-- PERBAIKAN: Tombol setujui langsung tanpa modal -->
                                                        <a href="daftar-izin.php?action=setujui&id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-outline-success"
                                                           onclick="return confirm('Apakah Anda yakin ingin menyetujui izin ini?')" 
                                                           title="Setujui Izin">
                                                            <i class="fas fa-check"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#tolakModal" 
                                                                data-id="<?php echo $row['id']; ?>" 
                                                                data-nama="<?php echo htmlspecialchars($row['nama_siswa']); ?>"
                                                                data-kelas="<?php echo $row['kelas'] . ' ' . $row['jurusan']; ?>"
                                                                data-tanggal="<?php echo date('d/m/Y', strtotime($row['tanggal_izin'])); ?>"
                                                                data-jam-keluar="<?php echo $row['jam_keluar']; ?>"
                                                                data-alasan="<?php echo htmlspecialchars($row['alasan']); ?>"
                                                                title="Tolak Izin">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                        <?php endif; ?>
                                                        
                                                        <a href="daftar-izin.php?action=hapus&id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-outline-danger"
                                                           onclick="return confirm('Apakah Anda yakin ingin menghapus izin ini? Data yang dihapus tidak dapat dikembalikan.')" 
                                                           title="Hapus Izin">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                    
                                                    <!-- Tombol untuk Siswa -->
                                                    <?php if ($peran == 'siswa'): ?>
                                                        <?php if ($row['status'] == 'menunggu'): ?>
                                                        <a href="proses.php?action=batal&id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-outline-warning"
                                                           onclick="return confirm('Batalkan izin ini?')" title="Batalkan Izin">
                                                            <i class="fas fa-times"></i>
                                                        </a>
                                                        <?php elseif ($row['status'] == 'disetujui' && empty($row['jam_kembali'])): ?>
                                                        <a href="daftar-izin.php?action=kembali&id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-outline-primary"
                                                           onclick="return confirm('Apakah Anda sudah kembali? Jam kembali akan diisi dengan jam saat ini.')" title="Isi Jam Kembali">
                                                            <i class="fas fa-sign-in-alt"></i> Kembali
                                                        </a>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="<?php echo ($peran == 'admin') ? '10' : '8'; ?>" class="text-center py-5">
                                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">Tidak ada data izin</h5>
                                                <p class="text-muted">
                                                    <?php if (!empty($search) || !empty($jurusan_filter)): ?>
                                                    Coba ubah kata kunci pencarian atau filter jurusan
                                                    <?php else: ?>
                                                    Belum ada pengajuan izin
                                                    <?php endif; ?>
                                                </p>
                                                <?php if ($peran == 'siswa' && empty($search)): ?>
                                                <a href="ajukan-izin.php" class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-1"></i> Ajukan Izin Pertama
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </form>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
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
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-info-circle me-2"></i>Detail Izin Keluar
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

    <!-- Modal Tolak Izin dengan Sanksi Otomatis - PERBAIKAN -->
    <div class="modal fade" id="tolakModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Tolak Izin & Berikan Sanksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="daftar-izin.php">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="tolak">
                        <input type="hidden" name="id" id="tolakIzinId">
                        <input type="hidden" name="durasi_terlambat" id="durasiTerlambat">
                        
                        <!-- Informasi Izin -->
                        <div class="alert alert-info mb-3">
                            <h6><i class="fas fa-info-circle me-2"></i>Informasi Izin</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Nama Siswa:</strong> <span id="infoNamaSiswa">-</span><br>
                                    <strong>Kelas:</strong> <span id="infoKelas">-</span><br>
                                    <strong>Tanggal Izin:</strong> <span id="infoTanggal">-</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Jam Keluar:</strong> <span id="infoJamKeluar">-</span><br>
                                    <strong>Alasan:</strong> <span id="infoAlasan">-</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Informasi Keterlambatan Otomatis -->
                        <div class="alert alert-warning mb-3">
                            <h6><i class="fas fa-clock me-2"></i>Informasi Keterlambatan</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Jam Keluar:</strong> <span id="infoJamKeluar2">-</span><br>
                                    <strong>Waktu Sekarang:</strong> <span id="infoWaktuSekarang">-</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Durasi Keterlambatan:</strong> <span id="infoDurasiTerlambat" class="keterlambatan-badge">0 menit</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" placeholder="Berikan alasan penolakan..." required></textarea>
                        </div>
                        
                        <!-- Sanksi Otomatis dari Database -->
                        <div class="alert alert-danger" id="sanksiContainer" style="display: none;">
                            <h6><i class="fas fa-gavel me-2"></i>Sanksi Otomatis</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p id="sanksiDisplay" class="mb-1">Sistem sedang menghitung sanksi...</p>
                                    <small class="text-muted" id="sanksiInfo">Berdasarkan pengaturan sanksi di database</small>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted" id="sanksiIdInfo"></small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Konfirmasi:</strong> Izin akan ditolak dan sanksi otomatis akan diberikan kepada siswa jika terdeteksi keterlambatan.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-times me-1"></i> Tolak Izin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi untuk toggle select all
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.row-checkbox');
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            
            updateSelectedCount();
        }
        
        // Fungsi untuk update jumlah data yang dipilih
        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('.row-checkbox:checked');
            const count = checkboxes.length;
            
            document.getElementById('selectedCount').textContent = count;
            
            // Tampilkan atau sembunyikan bulk actions
            const bulkActions = document.getElementById('bulkActions');
            if (count > 0) {
                bulkActions.classList.add('show');
            } else {
                bulkActions.classList.remove('show');
            }
            
            // Update select all checkbox
            const selectAll = document.getElementById('selectAll');
            const totalCheckboxes = document.querySelectorAll('.row-checkbox').length;
            selectAll.checked = count === totalCheckboxes && count > 0;
            selectAll.indeterminate = count > 0 && count < totalCheckboxes;
        }
        
        // Fungsi untuk konfirmasi hapus multiple
        function confirmDeleteSelected() {
            const checkboxes = document.querySelectorAll('.row-checkbox:checked');
            const count = checkboxes.length;
            
            if (count === 0) {
                alert('Pilih minimal satu data untuk dihapus!');
                return;
            }
            
            if (confirm(`Apakah Anda yakin ingin menghapus ${count} data izin? Data yang dihapus tidak dapat dikembalikan.`)) {
                document.getElementById('deleteForm').submit();
            }
        }
        
        // Handler untuk modal detail
        document.addEventListener('DOMContentLoaded', function() {
            var detailModal = document.getElementById('detailModal');
            
            detailModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                
                // Fetch detail data menggunakan AJAX
                fetch(`get_izin_detail.php?id=${id}`)
                    .then(response => response.json())
                    .then(data => {
                        var content = `
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Tanggal Izin:</strong> ${new Date(data.tanggal_izin).toLocaleDateString('id-ID')}<br>
                                    <strong>Jam Keluar:</strong> ${data.jam_keluar}<br>
                                    <strong>Jam Kembali:</strong> ${data.jam_kembali || '-'}<br>
                                </div>
                                <div class="col-md-6">
                                    <strong>Status:</strong> <span class="status-badge status-${data.status}">${data.status}</span><br>
                                    <strong>Diajukan:</strong> ${data.jam_keluar}<br>
                                    ${data.tanggal_disetujui ? `<strong>Disetujui Pada:</strong> ${new Date(data.tanggal_disetujui).toLocaleString('id-ID')}<br>` : ''}
                                    ${data.catatan_penolakan ? `<strong>Catatan:</strong> ${data.catatan_penolakan}` : ''}
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <strong>Alasan:</strong><br>
                                    <p class="p-2 bg-light rounded">${data.alasan}</p>
                                </div>
                            </div>
                            ${data.nama_siswa ? `
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <strong>Data Siswa:</strong><br>
                                    ${data.nama_siswa} - ${data.kelas} ${data.jurusan}
                                </div>
                            </div>
                            ` : ''}
                        `;
                        
                        document.getElementById('modalDetailContent').innerHTML = content;
                    })
                    .catch(error => {
                        console.error('Error fetching detail:', error);
                        document.getElementById('modalDetailContent').innerHTML = '<div class="alert alert-danger">Gagal memuat data detail</div>';
                    });
            });
            
            // Handler untuk modal tolak dengan sanksi - PERBAIKAN
            var tolakModal = document.getElementById('tolakModal');
            
            if (tolakModal) {
                tolakModal.addEventListener('show.bs.modal', function (event) {
                    var button = event.relatedTarget;
                    var id = button.getAttribute('data-id');
                    var nama = button.getAttribute('data-nama');
                    var kelas = button.getAttribute('data-kelas');
                    var tanggal = button.getAttribute('data-tanggal');
                    var jamKeluar = button.getAttribute('data-jam-keluar');
                    var alasan = button.getAttribute('data-alasan');
                    
                    // Set informasi izin
                    document.getElementById('tolakIzinId').value = id;
                    document.getElementById('infoNamaSiswa').textContent = nama;
                    document.getElementById('infoKelas').textContent = kelas;
                    document.getElementById('infoTanggal').textContent = tanggal;
                    document.getElementById('infoJamKeluar').textContent = jamKeluar;
                    document.getElementById('infoJamKeluar2').textContent = jamKeluar;
                    document.getElementById('infoAlasan').textContent = alasan;
                    
                    // Set waktu sekarang
                    var now = new Date();
                    document.getElementById('infoWaktuSekarang').textContent = now.toLocaleTimeString('id-ID');
                    
                    // Hitung durasi keterlambatan
                    var durasiTerlambat = 0;
                    if (jamKeluar) {
                        var [hours, minutes] = jamKeluar.split(':');
                        var jamKeluarDate = new Date();
                        jamKeluarDate.setHours(parseInt(hours), parseInt(minutes), 0, 0);
                        
                        // Hitung selisih waktu dalam menit
                        var diffMs = now - jamKeluarDate;
                        durasiTerlambat = Math.floor(diffMs / 60000); // Konversi ke menit
                        
                        // Simpan durasi keterlambat ke hidden field
                        document.getElementById('durasiTerlambat').value = durasiTerlambat;
                    }
                    
                    // Update tampilan durasi keterlambatan
                    document.getElementById('infoDurasiTerlambat').textContent = durasiTerlambat + ' menit';
                    
                    // Ambil sanksi otomatis berdasarkan durasi keterlambatan
                    if (durasiTerlambat > 0) {
                        fetch(`get_sanksi_otomatis.php?durasi=${durasiTerlambat}`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.success && data.sanksi) {
                                    document.getElementById('sanksiDisplay').textContent = data.sanksi.nama_sanksi;
                                    if (data.sanksi.deskripsi) {
                                        document.getElementById('sanksiDisplay').textContent += " - " + data.sanksi.deskripsi;
                                    }
                                    document.getElementById('sanksiInfo').textContent = `Rentang waktu: ${data.sanksi.waktu_min} - ${data.sanksi.waktu_max} menit`;
                                    document.getElementById('sanksiIdInfo').textContent = `ID: ${data.sanksi.id}`;
                                    document.getElementById('sanksiContainer').style.display = 'block';
                                } else {
                                    document.getElementById('sanksiContainer').style.display = 'none';
                                }
                            })
                            .catch(error => {
                                console.error('Error fetching sanksi:', error);
                                document.getElementById('sanksiContainer').style.display = 'none';
                            });
                    } else {
                        document.getElementById('sanksiContainer').style.display = 'none';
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
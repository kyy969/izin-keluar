<?php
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
?>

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
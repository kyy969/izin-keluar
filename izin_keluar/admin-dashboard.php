<?php
include 'config.php';

// Redirect jika belum login atau bukan admin
if (!isLoggedIn() || !isAdmin()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SMK Mamba'ul Ihsan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand">
                <i class="fas fa-user-shield me-2"></i>Admin Panel
            </span>
            <div class="navbar-nav ms-auto">
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <!-- Sidebar Menu -->
            <div class="col-md-3">
                <div class="list-group">
                    <a href="admin-dashboard.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="admin-ajukan-izin.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan Izin untuk Siswa
                    </a>
                    <a href="admin-kelola-izin.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-list me-2"></i>Kelola Izin
                    </a>
                    <a href="admin-kelola-siswa.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-users me-2"></i>Kelola Siswa
                    </a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h4>
                    </div>
                    <div class="card-body">
                        <p>Selamat datang, <strong><?php echo $_SESSION['nama_lengkap']; ?></strong>!</p>
                        
                        <!-- Quick Actions -->
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="card text-white bg-primary">
                                    <div class="card-body">
                                        <h5><i class="fas fa-paper-plane"></i></h5>
                                        <h6>Ajukan Izin</h6>
                                        <a href="admin-ajukan-izin.php" class="btn btn-light btn-sm mt-2">
                                            Akses Form
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-white bg-success">
                                    <div class="card-body">
                                        <h5><i class="fas fa-list"></i></h5>
                                        <h6>Kelola Izin</h6>
                                        <a href="admin-kelola-izin.php" class="btn btn-light btn-sm mt-2">
                                            Lihat Data
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-white bg-warning">
                                    <div class="card-body">
                                        <h5><i class="fas fa-users"></i></h5>
                                        <h6>Kelola Siswa</h6>
                                        <a href="admin-kelola-siswa.php" class="btn btn-light btn-sm mt-2">
                                            Kelola
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
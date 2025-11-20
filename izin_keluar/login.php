<?php
include 'config.php';

// Redirect jika sudah login
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Hanya cek admin saja
        $query = $koneksi->prepare("
            SELECT * FROM pengguna 
            WHERE username = ? AND peran = 'admin' AND status = 'aktif'
        ");
        
        if ($query) {
            $query->bind_param("s", $username);
            $query->execute();
            $result = $query->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['peran'] = $user['peran'];
                    $_SESSION['nama_lengkap'] = $user['username']; // atau field nama jika ada
                    
                    // Update last login
                    $koneksi->query("UPDATE pengguna SET last_login = NOW() WHERE id = {$user['id']}");
                    
                    // Catat aktivitas
                    $koneksi->query("INSERT INTO aktivitas (pengguna_id, aksi, deskripsi) VALUES ({$user['id']}, 'LOGIN', 'Admin login ke sistem')");
                    
                    redirect('index.php');
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Username admin tidak ditemukan!";
            }
        } else {
            $error = "Error sistem!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Sistem Izin Keluar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        img {
            width: 100px;
            height: 100px;
        }

        body {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-container {
            max-width: 400px;
            width: 100%;
            position: relative;
            z-index: 2;
        }
        
        .login-card {
            border-radius: 15px;
            box-shadow: 7px 5px 5px black;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            transition: all 0.3s ease;
        }

        .login-card:hover {
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3), 
                        0 15px 25px rgba(0, 0, 0, 0.2),
                        0 0 0 1px rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .admin-badge {
            background: linear-gradient(45deg, #27ae60, #2ecc71);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }
        
        .btn-primary {
            background: #27ae60;
            border: none;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #219653;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(39, 174, 96, 0.3);
        }
        
        .bg-primary {
            background-color: #27ae60 !important;
        }

        .form-control {
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(39, 174, 96, 0.25), 
                        inset 0 2px 4px rgba(0, 0, 0, 0.05);
            border-color: #27ae60;
        }

        .alert {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
        }

        .badge {
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        /* Dekorasi Background */
        .decorations {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .decoration {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }

        .decoration-1 {
            width: 200px;
            height: 200px;
            top: -50px;
            left: -50px;
            animation-delay: 0s;
        }

        .decoration-2 {
            width: 150px;
            height: 150px;
            bottom: -30px;
            right: -30px;
            animation-delay: 2s;
        }

        .decoration-3 {
            width: 100px;
            height: 100px;
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }

        .decoration-4 {
            width: 80px;
            height: 80px;
            bottom: 20%;
            left: 5%;
            animation-delay: 1s;
        }

        .decoration-5 {
            width: 120px;
            height: 120px;
            top: 20%;
            right: 20%;
            animation-delay: 3s;
        }

        /* Pola geometris */
        .pattern {
            position: absolute;
            opacity: 0.05;
        }

        .pattern-1 {
            width: 300px;
            height: 300px;
            background: conic-gradient(from 0deg, #27ae60, #2ecc71, #27ae60);
            border-radius: 50%;
            top: 10%;
            right: 10%;
            animation: rotate 20s linear infinite;
        }

        .pattern-2 {
            width: 400px;
            height: 400px;
            background: linear-gradient(45deg, transparent 40%, #27ae60 50%, transparent 60%);
            bottom: -100px;
            left: -100px;
            animation: rotate 25s linear infinite reverse;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        /* Efek kilau */
        .sparkle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: white;
            border-radius: 50%;
            animation: sparkle 3s ease-in-out infinite;
            opacity: 0;
        }

        .sparkle-1 { top: 30%; left: 15%; animation-delay: 0s; }
        .sparkle-2 { top: 60%; right: 20%; animation-delay: 1s; }
        .sparkle-3 { bottom: 40%; left: 25%; animation-delay: 2s; }
        .sparkle-4 { top: 20%; right: 30%; animation-delay: 0.5s; }
        .sparkle-5 { bottom: 20%; right: 10%; animation-delay: 1.5s; }

        @keyframes sparkle {
            0%, 100% {
                opacity: 0;
                transform: scale(0);
            }
            50% {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>
<body>
    
    <!-- Dekorasi Background -->
    <div class="decorations">
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        <div class="decoration decoration-3"></div>
        <div class="decoration decoration-4"></div>
        <div class="decoration decoration-5"></div>
        
        <div class="pattern pattern-1"></div>
        <div class="pattern pattern-2"></div>
        
        <div class="sparkle sparkle-1"></div>
        <div class="sparkle sparkle-2"></div>
        <div class="sparkle sparkle-3"></div>
        <div class="sparkle sparkle-4"></div>
        <div class="sparkle sparkle-5"></div>
    </div>

    <div class="container">
        <div class="login-container mx-auto">
            <div class="card login-card">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <img src="logo.png" alt="">
                        <h3 class="text-dark">SMK Mamba'ul Ihsan</h3>
                        <p class="text-muted mb-2">Sistem Izin Keluar</p>
                        <span class="admin-badge">
                            <i class="fas fa-lock me-1"></i>Admin Only
                        </span>
                    </div>
                    
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Username Admin</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Username admin" required 
                                       value="admin">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Password" required 
                                       value="password">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i> Login sebagai Admin
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            <strong>Default Admin Account:</strong><br>
                            <span class="badge bg-primary">Username: admin</span><br>
                            <span class="badge bg-secondary">Password: password</span>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
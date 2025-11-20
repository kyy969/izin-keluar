<?php
include 'config/database.php';
if(!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Handle approval
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $action = $_GET['action'];
    
    if($action == 'approve'){
        $koneksi->query("UPDATE ajukan_izin SET status='Disetujui', disetujui_oleh='{$_SESSION['nama_admin']}', tanggal_disetujui=NOW() WHERE id=$id");
        
        // Copy to daftar_izin
        $izin = $koneksi->query("SELECT * FROM ajukan_izin WHERE id=$id")->fetch_assoc();
        $koneksi->query("INSERT INTO daftar_izin (id_ajukan_izin, nis, nama_siswa, kelas, tanggal_izin, jam_keluar, jam_kembali, jenis_izin, alasan, status, disetujui_oleh) 
                         VALUES ($id, '{$izin['nis']}', '{$izin['nama_siswa']}', '{$izin['kelas']}', '{$izin['tanggal_izin']}', '{$izin['jam_keluar']}', '{$izin['jam_kembali']}', '{$izin['jenis_izin']}', '{$izin['alasan']}', 'Disetujui', '{$_SESSION['nama_admin']}')");
    } else if($action == 'reject'){
        $koneksi->query("UPDATE ajukan_izin SET status='Ditolak', disetujui_oleh='{$_SESSION['nama_admin']}', tanggal_disetujui=NOW() WHERE id=$id");
    }
    
    header("Location: admin.php");
    exit();
}

$query = $koneksi->query("SELECT * FROM ajukan_izin WHERE status='Menunggu' ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Admin Approval</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Permohonan Menunggu Approval</h3>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Tanggal Izin</th>
                                <th>Alasan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $query->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['nis']; ?></td>
                                <td><?php echo $row['nama_siswa']; ?></td>
                                <td><?php echo $row['kelas']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_izin'])); ?></td>
                                <td><?php echo $row['alasan']; ?></td>
                                <td>
                                    <a href="admin.php?action=approve&id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Setujui</a>
                                    <a href="admin.php?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Tolak</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
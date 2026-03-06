<?php
/**
 * Single Entry Point Router
 * Menangani routing antar halaman
 */
session_start();
require_once 'config/Database.php';
require_once 'models/Models.php';

use App\Config\Database;
use App\Models\Pengaduan;
use App\Models\Admin;

// Inisialisasi Database & Model
$dbClass = new Database();
$db = $dbClass->getConnection();
$m_pengaduan = new Pengaduan($db);
$m_admin = new Admin($db);

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// Handle Actions
if ($action == 'submit_pengaduan') {
    $bukti = "";
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $target_dir = "public/uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $bukti = time() . "_" . basename($_FILES["bukti"]["name"]);
        move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_dir . $bukti);
    }

    $data = [
        'id_kategori' => $_POST['id_kategori'],
        'isi_pengaduan' => htmlspecialchars($_POST['isi_pengaduan'])
    ];
    
    if ($m_pengaduan->create($data, $bukti)) {
        $_SESSION['msg'] = "Berhasil! Pengaduan Anda telah dikirim secara anonim ke sistem STIKOM.";
        header("Location: index.php?page=home");
        exit;
    }
}

if ($action == 'login') {
    $user = $m_admin->login($_POST['username'], $_POST['password']);
    if ($user) {
        $_SESSION['admin_id'] = $user['id_admin'];
        $_SESSION['admin_user'] = $user['username'];
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        $error = "Login Gagal. Username/Password salah.";
    }
}

if ($action == 'update_status') {
    $m_pengaduan->update($_POST['id'], $_POST['status']);
    header("Location: index.php?page=dashboard");
    exit;
}

if ($action == 'delete') {
    $m_pengaduan->delete($_GET['id']);
    header("Location: index.php?page=dashboard");
    exit;
}

if ($action == 'logout') {
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

// Logo STIKOM dari URL
$logoUrl = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfZY4Qs_G8N-hM9PA2WZeRft77TAHkl2r7YPodiSIRiQ&s";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Anonim - STIKOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .navbar { background-color: #001f3f; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-navy { background-color: #001f3f; color: white; border-radius: 8px; }
        .btn-navy:hover { background-color: #003366; color: white; }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .status-badge { font-size: 0.8rem; padding: 5px 12px; border-radius: 20px; }
        .bg-navy { background-color: #001f3f; color: white; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="<?php echo $logoUrl; ?>" alt="Logo STIKOM" height="50" class="me-2 rounded bg-white p-1">
            <span class="fw-bold text-uppercase">Pengaduan ITB STIKOM</span>
        </a>
        <div class="ms-auto">
            <?php if(isset($_SESSION['admin_id'])): ?>
                <a href="index.php?page=dashboard" class="text-white me-3 text-decoration-none small">Dashboard</a>
                <a href="index.php?action=logout" class="btn btn-outline-light btn-sm">Logout</a>
            <?php else: ?>
                <a href="index.php?page=login" class="btn btn-outline-light btn-sm">Admin Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-5">

    <?php if($page == 'home'): ?>
        <div class="text-center mb-5">
            <h2 class="fw-bold">Layanan Aspirasi ITB STIKOM</h2>
            <p class="text-muted">Kritik dan saran Anda sangat berarti bagi pengembangan kampus kami.</p>
        </div>

        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show card p-3 mb-4 border-start border-success border-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <form action="index.php?action=submit_pengaduan" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="id_kategori" class="form-select shadow-none" required>
                                <option value="">-- Pilih Kategori Pengaduan --</option>
                                <?php foreach($m_pengaduan->getKategori() as $k): ?>
                                    <option value="<?php echo $k['id_kategori']; ?>"><?php echo $k['nama_kategori']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pesan Kritik / Saran</label>
                            <textarea name="isi_pengaduan" class="form-control shadow-none" rows="6" placeholder="Ceritakan detail keluhan atau saran Anda" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Lampiran Bukti <small class="text-muted fw-normal">(Opsional)</small></label>
                            <input type="file" name="bukti" class="form-control shadow-none" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-navy w-100 py-3 fw-bold text-uppercase shadow-sm">Kirim Aspirasi</button>
                    </form>
                </div>
                <div class="text-center mt-4">
                    <small class="text-muted"><i class="fas fa-user-secret me-1"></i> Identitas Anda tidak akan terekam oleh sistem kami.</small>
                </div>
            </div>
        </div>

    <?php elseif($page == 'login'): ?>
        <div class="row justify-content-center pt-5">
            <div class="col-md-4">
                <div class="card p-4 shadow-sm">
                    <div class="text-center mb-4">
                        <img src="<?php echo $logoUrl; ?>" alt="Logo" height="60" class="mb-3">
                        <h4 class="fw-bold">Login Admin</h4>
                    </div>
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form action="index.php?page=login&action=login" method="POST">
                        <div class="mb-3">
                            <label class="small fw-bold">Username</label>
                            <input type="text" name="username" class="form-control shadow-none" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">Password</label>
                            <input type="password" name="password" class="form-control shadow-none" required>
                        </div>
                        <button type="submit" class="btn btn-navy w-100 mt-2 py-2">Sign In</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="index.php" class="text-decoration-none small text-muted"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif($page == 'dashboard' && isset($_SESSION['admin_id'])): ?>
        <div class="row mb-4">
            <div class="col-md-8">
                <h3 class="fw-bold mb-0">Manajemen Pengaduan</h3>
                <p class="text-muted small"><?php echo $m_admin->getInfo(); ?></p>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="bg-white p-2 rounded shadow-sm d-inline-block">
                    <small class="text-muted px-2 border-end">Admin: <strong><?php echo $_SESSION['admin_user']; ?></strong></small>
                    <small class="px-2">Status: <span class="text-success fw-bold">Online</span></small>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-navy">
                        <tr>
                            <th class="ps-4 border-0">Waktu</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Isi Pesan</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $data_p = $m_pengaduan->read();
                        if (empty($data_p)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada pengaduan masuk.</td></tr>
                        <?php endif;
                        foreach($data_p as $p): 
                        ?>
                        <tr>
                            <td class="ps-4">
                                <small class="d-block fw-bold"><?php echo date('d M Y', strtotime($p['tanggal'])); ?></small>
                                <small class="text-muted"><?php echo date('H:i', strtotime($p['tanggal'])); ?> WIB</small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo $p['nama_kategori']; ?></span></td>
                            <td>
                                <div class="text-truncate" style="max-width: 250px;" title="<?php echo $p['isi_pengaduan']; ?>">
                                    <?php echo $p['isi_pengaduan']; ?>
                                </div>
                            </td>
                            <td>
                                <?php 
                                    $badge = ($p['status'] == 'Baru') ? 'bg-primary' : (($p['status'] == 'Diproses') ? 'bg-warning text-dark' : 'bg-success');
                                ?>
                                <span class="badge <?php echo $badge; ?> status-badge"><?php echo $p['status']; ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id_pengaduan']; ?>" title="Ubah Status">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <?php if($p['bukti'] && $p['bukti'] != 'default.png'): ?>
                                        <a href="public/uploads/<?php echo $p['bukti']; ?>" target="_blank" class="btn btn-sm btn-outline-info" title="Lihat Bukti">
                                            <i class="fas fa-image"></i>
                                        </a>
                                    <?php endif; ?>
                                    <a href="index.php?action=delete&id=<?php echo $p['id_pengaduan']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengaduan ini secara permanen?')" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Update Status -->
                        <div class="modal fade" id="editModal<?php echo $p['id_pengaduan']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="index.php?action=update_status" method="POST">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold">Update Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?php echo $p['id_pengaduan']; ?>">
                                            <div class="p-3 bg-light rounded mb-3 small">
                                                <strong>Pesan Anonim:</strong><br>
                                                "<?php echo $p['isi_pengaduan']; ?>"
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Pilih Status Baru</label>
                                                <select name="status" class="form-select shadow-none">
                                                    <option value="Baru" <?php echo ($p['status']=='Baru')?'selected':''; ?>>Baru (Pending)</option>
                                                    <option value="Diproses" <?php echo ($p['status']=='Diproses')?'selected':''; ?>>Sedang Diproses</option>
                                                    <option value="Selesai" <?php echo ($p['status']=='Selesai')?'selected':''; ?>>Selesai Ditangani</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-navy">Perbarui Status</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

</div>

<footer class="mt-5 py-4 text-center text-muted">
    <div class="container">
        <hr>
        <p class="small">&copy; <?php echo date('Y'); ?> Sistem Pengaduan Anonim STIKOM. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
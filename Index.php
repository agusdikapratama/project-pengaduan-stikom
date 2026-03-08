<?php
/**
 * BUKTI POIN L: Dokumentasi Standar (PHPDoc)
 * Single Entry Point Router - Menangani routing antar halaman dan logika aksi.
 */
session_start();

// BUKTI POIN B & I: Memasukkan konfigurasi dan model menggunakan Namespace
require_once 'config/Database.php';
require_once 'models/Models.php';

use App\Config\Database;
use App\Models\Pengaduan;
use App\Models\Admin;

// --- INISIALISASI OBJEK (OOP) ---
$dbClass = new Database();
$db = $dbClass->getConnection(); // Mendapatkan koneksi PDO
$m_pengaduan = new Pengaduan($db); // Instansiasi objek Pengaduan
$m_admin = new Admin($db); // Instansiasi objek Admin

// BUKTI POIN D: Percabangan untuk sistem Routing (Menentukan halaman & aksi)
// Menggunakan tipe data String dari parameter URL (GET)
$page = isset($_GET['page']) ? $_GET['page'] : 'home'; 
$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- LOGIKA AKSI (ACTION HANDLER) ---

// 1. Aksi Kirim Pengaduan (Mahasiswa - Anonim)
if ($action == 'submit_pengaduan') {
    $bukti = "";
    // BUKTI POIN G: Fasilitas menyimpan file fisik ke server
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] == 0) {
        $target_dir = "public/uploads/";
        // Membuat direktori jika belum ada
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        // Membuat nama file unik menggunakan timestamp (tipe data String)
        $bukti = time() . "_" . basename($_FILES["bukti"]["name"]);
        move_uploaded_file($_FILES["bukti"]["tmp_name"], $target_dir . $bukti);
    }

    // BUKTI POIN F: Mengelola input dalam tipe data Array Asosiatif
    $data = [
        'id_kategori' => $_POST['id_kategori'],
        // Menggunakan htmlspecialchars untuk keamanan (Security Best Practice)
        'isi_pengaduan' => htmlspecialchars($_POST['isi_pengaduan'])
    ];
    
    // BUKTI POIN E & G: Memanggil method create() untuk menyimpan data ke MySQL
    if ($m_pengaduan->create($data, $bukti)) {
        $_SESSION['msg'] = "Berhasil! Pengaduan Anda telah dikirim secara anonim ke sistem STIKOM.";
        header("Location: index.php?page=home");
        exit;
    }
}

// 2. Aksi Login Admin
if ($action == 'login') {
    // Memanggil method login dari class Admin
    $user = $m_admin->login($_POST['username'], $_POST['password']);
    
    // BUKTI POIN D: Percabangan IF..ELSE untuk validasi kredensial
    if ($user) {
        // Menyimpan data login ke dalam Session (Tipe data Array)
        $_SESSION['admin_id'] = $user['id_admin'];
        $_SESSION['admin_user'] = $user['username'];
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        $error = "Login Gagal. Username/Password salah.";
    }
}

// 3. Aksi Update Status (Khusus Admin)
if ($action == 'update_status') {
    // Memanggil method update dari model Pengaduan
    $m_pengaduan->update($_POST['id'], $_POST['status']);
    header("Location: index.php?page=dashboard");
    exit;
}

// 4. Aksi Hapus Pengaduan
if ($action == 'delete') {
    $m_pengaduan->delete($_GET['id']);
    header("Location: index.php?page=dashboard");
    exit;
}

// 5. Aksi Logout
if ($action == 'logout') {
    session_destroy(); // Menghapus seluruh data session
    header("Location: index.php?page=login");
    exit;
}

// URL Logo institusi
$logoUrl = "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSfZY4Qs_G8N-hM9PA2WZeRft77TAHkl2r7YPodiSIRiQ&s";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Anonim - STIKOM</title>
    <!-- BUKTI POIN J: Penggunaan External Library (Bootstrap, Fonts, FontAwesome) -->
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
    </style>
</head>
<body>

<!-- BUKTI POIN C: Interface Output (Navbar) -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="<?php echo $logoUrl; ?>" alt="Logo STIKOM" height="50" class="me-2 rounded bg-white p-1">
            <span class="fw-bold text-uppercase">Pengaduan ITB STIKOM</span>
        </a>
        <div class="ms-auto">
            <!-- Percabangan untuk mengubah menu navigasi berdasarkan status login -->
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

    <!-- HALAMAN BERANDA (MAHASISWA) -->
    <?php if($page == 'home'): ?>
        <div class="text-center mb-5">
            <h2 class="fw-bold">Layanan Aspirasi ITB STIKOM</h2>
            <p class="text-muted">Kritik dan saran Anda sangat berarti bagi pengembangan kampus kami.</p>
        </div>

        <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show card p-3 mb-4 border-start border-success border-4">
                <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm">
                    <!-- BUKTI POIN C: Interface Input (Form Pengaduan) -->
                    <form action="index.php?action=submit_pengaduan" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="id_kategori" class="form-select shadow-none" required>
                                <option value="">-- Pilih Kategori Pengaduan --</option>
                                <!-- BUKTI POIN D & K: Pengulangan (Foreach) untuk membaca data kategori dari Database -->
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
            </div>
        </div>

    <!-- HALAMAN LOGIN ADMIN -->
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
                </div>
            </div>
        </div>

    <!-- HALAMAN DASHBOARD (ADMIN) -->
    <?php elseif($page == 'dashboard' && isset($_SESSION['admin_id'])): ?>
        <div class="row mb-4">
            <div class="col-md-8">
                <h3 class="fw-bold mb-0">Manajemen Pengaduan</h3>
                <!-- BUKTI POIN H: Penerapan Polymorphism (Memanggil getInfo dari objek Admin) -->
                <p class="text-muted small"><?php echo $m_admin->getInfo(); ?></p>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <!-- BUKTI POIN C: Interface Output (Tabel Data) -->
                <table class="table table-hover align-middle mb-0">
                    <thead class="text-white" style="background-color: #001f3f;">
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
                        // BUKTI POIN K: Membaca data pengaduan dari Database MySQL
                        $data_p = $m_pengaduan->read(); 
                        
                        if (empty($data_p)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada pengaduan masuk.</td></tr>
                        <?php endif;

                        // BUKTI POIN D: Pengulangan (Foreach) untuk menampilkan data Array ke tabel
                        foreach($data_p as $p): 
                        ?>
                        <tr>
                            <td class="ps-4">
                                <small class="d-block fw-bold"><?php echo date('d M Y', strtotime($p['tanggal'])); ?></small>
                                <small class="text-muted"><?php echo date('H:i', strtotime($p['tanggal'])); ?> WIB</small>
                            </td>
                            <td><span class="badge bg-light text-dark border"><?php echo $p['nama_kategori']; ?></span></td>
                            <td>
                                <div class="text-truncate" style="max-width: 250px;">
                                    <?php echo $p['isi_pengaduan']; ?>
                                </div>
                            </td>
                            <td>
                                <!-- BUKTI POIN D: Percabangan Ternary untuk menentukan warna status -->
                                <?php 
                                    $badge = ($p['status'] == 'Baru') ? 'bg-primary' : (($p['status'] == 'Diproses') ? 'bg-warning text-dark' : 'bg-success');
                                ?>
                                <span class="badge <?php echo $badge; ?> status-badge"><?php echo $p['status']; ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <!-- Tombol Modal Update -->
                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $p['id_pengaduan']; ?>">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <!-- Link Hapus Data -->
                                    <a href="index.php?action=delete&id=<?php echo $p['id_pengaduan']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengaduan ini?')">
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
                                        <div class="modal-header">
                                            <h5 class="fw-bold">Update Status</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?php echo $p['id_pengaduan']; ?>">
                                            <label class="form-label small fw-bold">Pilih Status Baru</label>
                                            <select name="status" class="form-select">
                                                <option value="Baru" <?php echo ($p['status']=='Baru')?'selected':''; ?>>Baru</option>
                                                <option value="Diproses" <?php echo ($p['status']=='Diproses')?'selected':''; ?>>Diproses</option>
                                                <option value="Selesai" <?php echo ($p['status']=='Selesai')?'selected':''; ?>>Selesai</option>
                                            </select>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="submit" class="btn btn-navy">Perbarui</button>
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

<footer class="mt-5 py-4 text-center text-muted border-top">
    <small>&copy; <?php echo date('Y'); ?> Sistem Pengaduan Anonim STIKOM. All Rights Reserved.</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

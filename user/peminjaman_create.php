<?php
require_once '../config/database.php';

// Cek apakah anggota sudah login
if (!isset($_SESSION['anggota_id'])) {
    header('Location: ../login.php');
    exit();
}

$anggota_id = $_SESSION['anggota_id'];

// Cek apakah ada parameter buku_id
if (!isset($_GET['buku_id'])) {
    header('Location: peminjaman.php');
    exit();
}

$buku_id = intval($_GET['buku_id']);

// Ambil data buku
$result = $db->conn->query("SELECT * FROM buku WHERE id_buku = $buku_id AND stok > 0");
if ($result->num_rows === 0) {
    header('Location: peminjaman.php');
    exit();
}

$buku = $result->fetch_assoc();

// Ambil data anggota
$result = $db->conn->query("SELECT * FROM anggota WHERE id_anggota = $anggota_id");
$anggota = $result->fetch_assoc();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+14 days')); // Default 14 hari
    
    // Cek apakah anggota sudah meminjam buku yang sama
    $check_query = "SELECT id_transaksi FROM transaksi WHERE id_anggota = $anggota_id AND id_buku = $buku_id AND status = 'Dipinjam'";
    $check_result = $db->conn->query($check_query);
    
    if ($check_result->num_rows > 0) {
        $error = 'Anda sudah meminjam buku ini!';
    } else {
        // Buat transaksi
        $query = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                 VALUES ($anggota_id, $buku_id, '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
        
        if ($db->conn->query($query)) {
            // Kurangi stok buku
            $db->conn->query("UPDATE buku SET stok = stok - 1 WHERE id_buku = $buku_id");
            $success = 'Peminjaman berhasil! Silakan ambil buku di perpustakaan.';
        } else {
            $error = 'Terjadi kesalahan: ' . $db->conn->error;
        }
    }
}

$page_title = 'Pinjam Buku';
require_once '../includes/header.php';
?>

<div class="content-card">
    <div class="card-header">
        <h3><i class="fas fa-hand-pointer me-2"></i>Pinjam Buku</h3>
        <a href="peminjaman.php" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <div class="mt-3">
                    <a href="peminjaman.php" class="btn btn-primary me-2">Pinjam Buku Lain</a>
                    <a href="../dashboard_user.php" class="btn btn-outline-primary">Kembali ke Dashboard</a>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!$success): ?>
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Detail Buku</h5>
                        </div>
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($buku['judul']); ?></h5>
                            <p class="mb-1"><strong>Penulis:</strong> <?php echo htmlspecialchars($buku['penulis']); ?></p>
                            <p class="mb-1"><strong>Penerbit:</strong> <?php echo htmlspecialchars($buku['penerbit']); ?></p>
                            <p class="mb-1"><strong>Tahun:</strong> <?php echo $buku['tahun_terbit']; ?></p>
                            <p class="mb-1"><strong>Kategori:</strong> <?php echo $buku['kategori']; ?></p>
                            <p class="mb-1"><strong>ISBN:</strong> <?php echo $buku['isbn']; ?></p>
                            <p class="mb-1"><strong>Lokasi:</strong> Rak <?php echo $buku['rak_lokasi']; ?></p>
                            <p class="mb-0"><strong>Stok Tersedia:</strong> <?php echo $buku['stok']; ?> buku</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Detail Peminjam</h5>
                        </div>
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($anggota['nama_lengkap']); ?></h5>
                            <p class="mb-1"><strong>NIS:</strong> <?php echo $anggota['nis']; ?></p>
                            <p class="mb-1"><strong>Kelas:</strong> <?php echo $anggota['kelas']; ?></p>
                            <p class="mb-1"><strong>Status:</strong> 
                                <span class="badge <?php echo $anggota['status'] == 'Aktif' ? 'badge-success' : 'badge-danger'; ?>">
                                    <?php echo $anggota['status']; ?>
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header bg-light">
                            <h5 class="mb-0">Detail Peminjaman</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Pinjam</label>
                                    <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" readonly>
                                    <small class="text-muted">Tanggal hari ini</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Tanggal Pengembalian</label>
                                    <input type="date" class="form-control" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" readonly>
                                    <small class="text-muted">Batas peminjaman adalah 14 hari</small>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Peraturan Peminjaman</h6>
                                    <ul class="mb-0 small">
                                        <li>Buku harus dikembalikan maksimal 14 hari sejak peminjaman</li>
                                        <li>Denda keterlambatan Rp 5.000 per hari</li>
                                        <li>Buku yang hilang harus diganti dengan buku yang sama atau membayar 2x harga buku</li>
                                    </ul>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Peminjaman
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
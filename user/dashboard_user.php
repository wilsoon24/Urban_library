<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data peminjaman aktif user
$peminjaman_aktif = $conn->query("
    SELECT t.*, b.judul, b.penulis 
    FROM transaksi t 
    JOIN buku b ON t.id_buku = b.id_buku 
    WHERE t.id_anggota = $user_id AND t.status = 'Dipinjam'
    ORDER BY t.tanggal_kembali ASC
");

// Ambil riwayat peminjaman
$riwayat = $conn->query("
    SELECT t.*, b.judul 
    FROM transaksi t 
    JOIN buku b ON t.id_buku = b.id_buku 
    WHERE t.id_anggota = $user_id AND t.status != 'Dipinjam'
    ORDER BY t.tanggal_pinjam DESC 
    LIMIT 5
");

// Hitung statistik
$total_pinjam = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id")->fetch_assoc()['total'];
$sedang_dipinjam = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id AND status = 'Dipinjam'")->fetch_assoc()['total'];
$dikembalikan = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id AND status = 'Dikembalikan'")->fetch_assoc()['total'];
$terlambat = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id AND status = 'Terlambat'")->fetch_assoc()['total'];

// Ambil data profil user
$user_data = $conn->query("SELECT * FROM anggota WHERE id_anggota = $user_id")->fetch_assoc();
?>
<?php 
$page_title = 'Dashboard Member';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Dashboard Member</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-secondary-custom">
                <i class="fas fa-calendar-alt me-1"></i> <?php echo date('d F Y'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Welcome Message -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 class="card-title">Selamat Datang, <?php echo $_SESSION['user_name']; ?>!</h4>
                        <p class="card-text">Selamat datang di Urban Library. Nikmati pengalaman membaca yang tak terlupakan dengan koleksi buku terlengkap kami.</p>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <p><i class="fas fa-envelope me-2 text-primary"></i> <?php echo $user_data['email']; ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><i class="fas fa-phone me-2 text-primary"></i> <?php echo $user_data['no_telepon'] ? $user_data['no_telepon'] : '-'; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="avatar-placeholder mb-3">
                            <i class="fas fa-user-circle fa-6x" style="color: var(--primary-color);"></i>
                        </div>
                        <p class="mb-0"><strong>Status:</strong> 
                            <span class="badge <?php echo $user_data['status'] == 'Aktif' ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $user_data['status']; ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $total_pinjam; ?></div>
                    <div class="stat-label">Total Peminjaman</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $sedang_dipinjam; ?></div>
                    <div class="stat-label">Sedang Dipinjam</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $dikembalikan; ?></div>
                    <div class="stat-label">Telah Dikembalikan</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $terlambat; ?></div>
                    <div class="stat-label">Keterlambatan</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-book-open me-2"></i>Buku yang Sedang Dipinjam</h5>
            </div>
            <div class="card-body">
                <?php if(isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                
                <?php if(isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>
                
                <?php if($peminjaman_aktif->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Sisa Hari</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while($row = $peminjaman_aktif->fetch_assoc()): ?>
                                <?php
                                $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                $tgl_sekarang = new DateTime();
                                $selisih = $tgl_sekarang->diff($tgl_kembali);
                                $sisa_hari = $selisih->days;
                                $sisa_hari = $tgl_sekarang < $tgl_kembali ? $sisa_hari : -$sisa_hari;
                                
                                // Tentukan warna badge berdasarkan sisa hari
                                $badge_class = 'bg-success';
                                if($sisa_hari <= 2 && $sisa_hari > 0) $badge_class = 'bg-warning';
                                if($sisa_hari <= 0) $badge_class = 'bg-danger';
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo $row['judul']; ?></strong><br>
                                        <small class="text-muted"><?php echo $row['penulis']; ?></small>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                    <td>
                                        <?php if($sisa_hari > 0): ?>
                                            <span class="badge <?php echo $badge_class; ?>"><?php echo $sisa_hari; ?> hari lagi</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Terlambat <?php echo abs($sisa_hari); ?> hari</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="pengembalian.php?kembalikan=<?php echo $row['id_transaksi']; ?>" class="btn btn-sm btn-success" onclick="return confirm('Kembalikan buku ini?')">
                                            <i class="fas fa-check me-1"></i> Kembalikan
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="alert alert-info alert-custom mt-3">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Informasi:</strong> Denda keterlambatan Rp 5.000 per hari. Pastikan mengembalikan buku tepat waktu!
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i><br>
                        <h5 class="text-muted">Tidak ada buku yang sedang dipinjam</h5>
                        <p>Silakan kunjungi halaman peminjaman untuk meminjam buku.</p>
                        <a href="peminjaman.php" class="btn btn-primary-custom">Pinjam Buku</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Riwayat Terakhir</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php if($riwayat->num_rows > 0): ?>
                        <?php while($row = $riwayat->fetch_assoc()): ?>
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo $row['judul']; ?></h6>
                                <small class="text-muted"><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></small>
                            </div>
                            <p class="mb-1">
                                Status: 
                                <?php if($row['status'] == 'Dikembalikan'): ?>
                                    <span class="badge bg-success">Dikembalikan</span>
                                <?php elseif($row['status'] == 'Terlambat'): ?>
                                    <span class="badge bg-danger">Terlambat</span>
                                <?php endif; ?>
                            </p>
                            <?php if($row['denda'] > 0): ?>
                                <small class="text-danger">Denda: Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></small>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-history fa-3x text-muted mb-3"></i><br>
                            <h5 class="text-muted">Belum ada riwayat</h5>
                            <p>Riwayat peminjaman Anda akan muncul di sini.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="text-end mt-3">
                    <a href="peminjaman.php" class="btn btn-primary-custom">Pinjam Buku Baru</a>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card card-elegant mt-4">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="peminjaman.php" class="btn btn-primary-custom">
                        <i class="fas fa-book-reader me-2"></i>Pinjam Buku Baru
                    </a>
                    <a href="pengembalian.php" class="btn btn-secondary-custom">
                        <i class="fas fa-book me-2"></i>Pengembalian Buku
                    </a>
                    <a href="../logout.php" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
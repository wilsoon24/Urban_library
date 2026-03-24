<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Ambil data statistik
$total_buku = $conn->query("SELECT COUNT(*) as total FROM buku")->fetch_assoc()['total'];
$total_anggota = $conn->query("SELECT COUNT(*) as total FROM anggota WHERE status = 'Aktif'")->fetch_assoc()['total'];
$total_peminjaman = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE status = 'Dipinjam'")->fetch_assoc()['total'];
$total_transaksi = $conn->query("SELECT COUNT(*) as total FROM transaksi")->fetch_assoc()['total'];

// Ambil data transaksi terbaru
$transaksi_terbaru = $conn->query("
    SELECT t.*, a.nama_lengkap, b.judul 
    FROM transaksi t 
    JOIN anggota a ON t.id_anggota = a.id_anggota 
    JOIN buku b ON t.id_buku = b.id_buku 
    ORDER BY t.tanggal_pinjam DESC 
    LIMIT 5
");

// Ambil data buku dengan stok sedikit
$buku_stok_sedikit = $conn->query("SELECT * FROM buku WHERE stok < 5 ORDER BY stok ASC LIMIT 5");
?>
<?php 
$page_title = 'Dashboard Admin';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Dashboard Admin</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <button type="button" class="btn btn-secondary-custom">
                <i class="fas fa-calendar-alt me-1"></i> <?php echo date('d F Y'); ?>
            </button>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $total_buku; ?></div>
                    <div class="stat-label">Total Buku</div>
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
                    <div class="stat-number"><?php echo $total_anggota; ?></div>
                    <div class="stat-label">Anggota Aktif</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-number"><?php echo $total_peminjaman; ?></div>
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
                    <div class="stat-number"><?php echo $total_transaksi; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-exchange-alt me-2"></i>Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Anggota</th>
                                <th>Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while($row = $transaksi_terbaru->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $row['nama_lengkap']; ?></td>
                                <td><?php echo $row['judul']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                <td>
                                    <?php 
                                    $status_class = '';
                                    if($row['status'] == 'Dipinjam') $status_class = 'bg-warning';
                                    if($row['status'] == 'Dikembalikan') $status_class = 'bg-success';
                                    if($row['status'] == 'Terlambat') $status_class = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $status_class; ?>"><?php echo $row['status']; ?></span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <a href="transaksi.php" class="btn btn-primary-custom">Lihat Semua Transaksi</a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mb-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Buku Stok Sedikit</h5>
            </div>
            <div class="card-body">
                <div class="list-group">
                    <?php while($row = $buku_stok_sedikit->fetch_assoc()): ?>
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1"><?php echo $row['judul']; ?></h6>
                            <small class="text-danger"><?php echo $row['stok']; ?> tersisa</small>
                        </div>
                        <p class="mb-1 small text-muted"><?php echo $row['penulis']; ?></p>
                    </div>
                    <?php endwhile; ?>
                </div>
                <div class="text-end mt-3">
                    <a href="buku.php" class="btn btn-primary-custom">Kelola Stok Buku</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
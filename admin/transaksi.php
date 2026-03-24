<?php
ob_start();
session_start();
require_once '../config/database.php';

// Cek login admin
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// --- STATISTIK ---
// Total transaksi
$total_transaksi = $conn->query("SELECT COUNT(*) as total FROM transaksi")->fetch_assoc()['total'];
// Sedang dipinjam
$sedang_dipinjam = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE status = 'Dipinjam'")->fetch_assoc()['total'];
// Dikembalikan
$dikembalikan = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE status = 'Dikembalikan' OR status = 'Terlambat'")->fetch_assoc()['total'];
// Terlambat
$terlambat = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE status = 'Terlambat'")->fetch_assoc()['total'];

// --- FILTER & SEARCH ---
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : 'semua';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'aktif'; // aktif / riwayat

// --- QUERY PEMINJAMAN AKTIF (status Dipinjam) ---
$query_aktif = "SELECT 
                    t.*, 
                    a.nama_lengkap as anggota_nama, 
                    a.email as anggota_email, 
                    a.no_telepon as anggota_telepon,
                    b.judul as buku_judul, 
                    b.penulis as buku_penulis,
                    b.isbn as buku_isbn
                FROM transaksi t
                JOIN anggota a ON t.id_anggota = a.id_anggota
                JOIN buku b ON t.id_buku = b.id_buku
                WHERE t.status = 'Dipinjam'";
if (!empty($search)) {
    $query_aktif .= " AND (a.nama_lengkap LIKE '%$search%' OR a.email LIKE '%$search%' OR b.judul LIKE '%$search%' OR b.penulis LIKE '%$search%')";
}
$query_aktif .= " ORDER BY t.tanggal_kembali ASC";
$peminjaman_aktif = $conn->query($query_aktif);

// --- QUERY RIWAYAT TRANSAKSI (Dikembalikan / Terlambat) ---
$query_riwayat = "SELECT 
                    t.*, 
                    a.nama_lengkap as anggota_nama, 
                    a.email as anggota_email,
                    b.judul as buku_judul, 
                    b.penulis as buku_penulis
                FROM transaksi t
                JOIN anggota a ON t.id_anggota = a.id_anggota
                JOIN buku b ON t.id_buku = b.id_buku
                WHERE t.status IN ('Dikembalikan', 'Terlambat')";

// Filter status
if ($filter_status != 'semua' && in_array($filter_status, ['Dikembalikan', 'Terlambat'])) {
    $query_riwayat .= " AND t.status = '$filter_status'";
}
// Pencarian
if (!empty($search)) {
    $query_riwayat .= " AND (a.nama_lengkap LIKE '%$search%' OR a.email LIKE '%$search%' OR b.judul LIKE '%$search%' OR b.penulis LIKE '%$search%')";
}
$query_riwayat .= " ORDER BY t.tanggal_dikembalikan DESC, t.tanggal_pinjam DESC";
$riwayat_transaksi = $conn->query($query_riwayat);

// --- HITUNG TOTAL DENDA (untuk statistik) ---
$total_denda = $conn->query("SELECT SUM(denda) as total FROM transaksi WHERE status IN ('Dikembalikan', 'Terlambat')")->fetch_assoc()['total'];
if ($total_denda === null) $total_denda = 0;

$page_title = 'Manajemen Transaksi';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">
        <i class="fas fa-exchange-alt me-2"></i>Manajemen Transaksi
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="transaksi_create.php" class="btn btn-primary-custom me-2">
            <i class="fas fa-plus me-1"></i> Transaksi Baru
        </a>
        <a href="transaksi.php" class="btn btn-secondary-custom">
            <i class="fas fa-sync-alt me-1"></i> Refresh
        </a>
    </div>
</div>

<!-- ========== STATISTIK CARD ========== -->
<div class="row mb-5">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number"><?php echo $total_transaksi; ?></div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number"><?php echo $sedang_dipinjam; ?></div>
                    <div class="stat-label">Sedang Dipinjam</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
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
            <div class="d-flex justify-content-between align-items-center">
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

<!-- ========== FILTER & SEARCH ========== -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="search" class="form-label fw-semibold small text-uppercase">Pencarian</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control form-control-custom" id="search" name="search" 
                                   placeholder="Cari nama anggota, email, judul buku..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label fw-semibold small text-uppercase">Filter Status</label>
                        <select class="form-control form-control-custom" id="status" name="status">
                            <option value="semua" <?php echo $filter_status == 'semua' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="Dikembalikan" <?php echo $filter_status == 'Dikembalikan' ? 'selected' : ''; ?>>Dikembalikan</option>
                            <option value="Terlambat" <?php echo $filter_status == 'Terlambat' ? 'selected' : ''; ?>>Terlambat</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="tab" class="form-label fw-semibold small text-uppercase">Tampilkan</label>
                        <select class="form-control form-control-custom" id="tab" name="tab">
                            <option value="aktif" <?php echo $tab == 'aktif' ? 'selected' : ''; ?>>Peminjaman Aktif</option>
                            <option value="riwayat" <?php echo $tab == 'riwayat' ? 'selected' : ''; ?>>Riwayat</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="fas fa-filter me-1"></i> Terapkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ========== ALERT MESSAGES ========== -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<!-- ========== KONTEN UTAMA ========== -->
<?php if ($tab == 'aktif'): ?>
    <!-- ===== PEMINJAMAN AKTIF ===== -->
    <div class="row">
        <div class="col-12">
            <div class="card card-elegant">
                <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-book-open me-2 fa-lg"></i>
                        <h5 class="card-title mb-0">Peminjaman Aktif</h5>
                        <span class="badge bg-light text-dark ms-3"><?php echo $peminjaman_aktif->num_rows; ?> buku</span>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($peminjaman_aktif && $peminjaman_aktif->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Anggota</th>
                                        <th>Buku</th>
                                        <th>Pinjam</th>
                                        <th>Tenggat</th>
                                        <th>Sisa Hari</th>
                                        <th>Denda</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; while ($row = $peminjaman_aktif->fetch_assoc()): 
                                        $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                        $today = new DateTime();
                                        $sisa = $today->diff($tgl_kembali);
                                        $sisa_hari = $today < $tgl_kembali ? $sisa->days : -$sisa->days;
                                        
                                        $badge_class = 'bg-success';
                                        if ($sisa_hari <= 2 && $sisa_hari > 0) $badge_class = 'bg-warning';
                                        if ($sisa_hari <= 0) $badge_class = 'bg-danger';
                                        
                                        $denda_potensial = $sisa_hari < 0 ? abs($sisa_hari) * 5000 : 0;
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['anggota_nama']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['anggota_email']); ?></small>
                                            <?php if (!empty($row['anggota_telepon'])): ?>
                                                <br><small class="text-muted"><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($row['anggota_telepon']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['buku_judul']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['buku_penulis']); ?></small>
                                            <?php if (!empty($row['buku_isbn'])): ?>
                                                <br><small class="text-muted">ISBN: <?php echo htmlspecialchars($row['buku_isbn']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php 
                                                    if ($sisa_hari > 0) echo $sisa_hari . ' hari';
                                                    elseif ($sisa_hari == 0) echo 'Hari ini';
                                                    else echo 'Terlambat ' . abs($sisa_hari) . ' hari';
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($denda_potensial > 0): ?>
                                                <span class="badge bg-danger">Rp <?php echo number_format($denda_potensial, 0, ',', '.'); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="transaksi_kembalikan.php?id=<?php echo $row['id_transaksi']; ?>" 
                                                   class="btn btn-xs btn-success" 
                                                   title="Kembalikan"
                                                   onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                                    <i class="fas fa-check fa-xs"></i>
                                                </a>
                                                <a href="transaksi_edit.php?id=<?php echo $row['id_transaksi']; ?>" 
                                                   class="btn btn-xs btn-secondary-custom" 
                                                   title="Edit">
                                                    <i class="fas fa-edit fa-xs"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada peminjaman aktif</h5>
                            <p class="text-muted">Semua buku telah dikembalikan atau belum ada transaksi.</p>
                            <a href="transaksi_create.php" class="btn btn-primary-custom mt-2">
                                <i class="fas fa-plus me-1"></i> Buat Transaksi Baru
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- ===== RIWAYAT TRANSAKSI ===== -->
    <div class="row">
        <div class="col-12">
            <div class="card card-elegant">
                <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-history me-2 fa-lg"></i>
                        <h5 class="card-title mb-0">Riwayat Transaksi</h5>
                        <span class="badge bg-light text-dark ms-3"><?php echo $riwayat_transaksi->num_rows; ?> transaksi</span>
                        <span class="ms-auto text-white-50">
                            <i class="fas fa-money-bill-wave me-1"></i> Total Denda: Rp <?php echo number_format($total_denda, 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <?php if ($riwayat_transaksi && $riwayat_transaksi->num_rows > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Anggota</th>
                                        <th>Buku</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Dikembalikan</th>
                                        <th>Status</th>
                                        <th>Denda</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; while ($row = $riwayat_transaksi->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['anggota_nama']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['anggota_email']); ?></small>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['buku_judul']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($row['buku_penulis']); ?></small>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                        <td>
                                            <?php 
                                                if ($row['tanggal_dikembalikan']) {
                                                    echo date('d/m/Y', strtotime($row['tanggal_dikembalikan']));
                                                    // Hitung keterlambatan
                                                    $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                                    $tgl_dikembalikan = new DateTime($row['tanggal_dikembalikan']);
                                                    if ($tgl_dikembalikan > $tgl_kembali) {
                                                        $telat = $tgl_kembali->diff($tgl_dikembalikan)->days;
                                                        echo '<br><small class="text-danger">Terlambat ' . $telat . ' hari</small>';
                                                    }
                                                } else {
                                                    echo '-';
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row['status'] == 'Dikembalikan'): ?>
                                                <span class="badge bg-success">Dikembalikan</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Terlambat</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['denda'] > 0): ?>
                                                <span class="badge bg-danger">Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="transaksi_edit.php?id=<?php echo $row['id_transaksi']; ?>" 
                                                   class="btn btn-xs btn-secondary-custom" 
                                                   title="Edit">
                                                    <i class="fas fa-edit fa-xs"></i>
                                                </a>
                                                <!-- Tombol detail bisa ditambahkan jika diperlukan -->
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-history fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada riwayat transaksi</h5>
                            <p class="text-muted">Riwayat peminjaman yang telah selesai akan muncul di sini.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- ========== INFORMASI TAMBAHAN ========== -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card card-elegant">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Penting</h6>
                <ul class="mb-0 small">
                    <li>Denda keterlambatan: <strong>Rp 5.000 per hari</strong>.</li>
                    <li>Status "Terlambat" akan otomatis diberikan jika pengembalian melebihi tanggal kembali.</li>
                    <li>Pengembalian buku akan mengembalikan stok secara otomatis.</li>
                    <li>Transaksi yang sudah dihapus tidak dapat dikembalikan.</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-elegant">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-chart-pie me-2 text-primary"></i>Ringkasan Denda</h6>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Denda Terkumpul:</span>
                    <strong class="text-danger">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Transaksi Selesai:</span>
                    <strong><?php echo $dikembalikan; ?> transaksi</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer.php';
ob_end_flush();
?>
<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil buku yang sedang dipinjam oleh user
$peminjaman_aktif = $conn->query("
    SELECT t.*, b.judul, b.penulis, b.isbn 
    FROM transaksi t 
    JOIN buku b ON t.id_buku = b.id_buku 
    WHERE t.id_anggota = $user_id AND t.status = 'Dipinjam'
    ORDER BY t.tanggal_kembali ASC
");

// Hitung total denda jika ada
$total_denda = 0;

// Proses pengembalian
if(isset($_GET['kembalikan'])) {
    $id_transaksi = intval($_GET['kembalikan']);
    
    // Ambil data transaksi
    $transaksi = $conn->query("SELECT * FROM transaksi WHERE id_transaksi = $id_transaksi AND id_anggota = $user_id")->fetch_assoc();
    
    if($transaksi) {
        // Hitung denda jika terlambat
        $denda = 0;
        $tgl_kembali = new DateTime($transaksi['tanggal_kembali']);
        $tgl_sekarang = new DateTime();
        
        if($tgl_sekarang > $tgl_kembali) {
            $selisih = $tgl_sekarang->diff($tgl_kembali)->days;
            $denda = $selisih * 5000; // Denda Rp 5.000 per hari
        }
        
        // Update transaksi
        $conn->query("UPDATE transaksi SET 
                      tanggal_dikembalikan = CURDATE(),
                      status = 'Dikembalikan',
                      denda = $denda
                      WHERE id_transaksi = $id_transaksi");
        
        // Kembalikan stok buku
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$transaksi['id_buku']}");
        
        $_SESSION['success'] = 'Buku berhasil dikembalikan!' . ($denda > 0 ? " Denda: Rp " . number_format($denda, 0, ',', '.') : '');
        header('Location: dashboard_user.php');
        exit();
    } else {
        $_SESSION['error'] = 'Transaksi tidak ditemukan atau tidak dapat diakses';
        header('Location: pengembalian.php');
        exit();
    }
}

// Hitung total denda potensial
$result_temp = $conn->query("
    SELECT * FROM transaksi 
    WHERE id_anggota = $user_id AND status = 'Dipinjam'
");
while($row = $result_temp->fetch_assoc()) {
    $tgl_kembali = new DateTime($row['tanggal_kembali']);
    $tgl_sekarang = new DateTime();
    if($tgl_sekarang > $tgl_kembali) {
        $selisih = $tgl_sekarang->diff($tgl_kembali)->days;
        $total_denda += $selisih * 5000;
    }
}
?>
<?php 
$page_title = 'Pengembalian Buku';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Pengembalian Buku</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="dashboard_user.php" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-book me-2"></i>Daftar Buku yang Dipinjam</h5>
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
                                    <th>Status</th>
                                    <th>Denda</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while($row = $peminjaman_aktif->fetch_assoc()): ?>
                                <?php
                                $tgl_kembali = new DateTime($row['tanggal_kembali']);
                                $tgl_sekarang = new DateTime();
                                
                                // Hitung keterlambatan dan denda
                                $terlambat = false;
                                $jumlah_hari_terlambat = 0;
                                $denda = 0;
                                
                                if($tgl_sekarang > $tgl_kembali) {
                                    $terlambat = true;
                                    $jumlah_hari_terlambat = $tgl_sekarang->diff($tgl_kembali)->days;
                                    $denda = $jumlah_hari_terlambat * 5000;
                                }
                                
                                // Hitung sisa hari
                                $selisih = $tgl_sekarang->diff($tgl_kembali);
                                $sisa_hari = $selisih->days;
                                $sisa_hari = $tgl_sekarang < $tgl_kembali ? $sisa_hari : -$sisa_hari;
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo $row['judul']; ?></strong><br>
                                        <small class="text-muted"><?php echo $row['penulis']; ?></small>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td>
                                        <?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?>
                                        <br>
                                        <?php if($sisa_hari > 0): ?>
                                            <small class="text-success"><?php echo $sisa_hari; ?> hari lagi</small>
                                        <?php else: ?>
                                            <small class="text-danger">Terlambat <?php echo abs($sisa_hari); ?> hari</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    </td>
                                    <td>
                                        <?php if($terlambat): ?>
                                            <span class="badge bg-danger">Rp <?php echo number_format($denda, 0, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Tidak ada</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?kembalikan=<?php echo $row['id_transaksi']; ?>" class="btn btn-sm btn-success" onclick="return confirmKembalikan(<?php echo $denda; ?>)">
                                            <i class="fas fa-check me-1"></i> Kembalikan
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Summary -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card card-elegant">
                                <div class="card-body">
                                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Penting</h6>
                                    <ul class="mb-0">
                                        <li>Denda keterlambatan Rp 5.000 per hari</li>
                                        <li>Pengembalian tepat waktu tidak dikenakan denda</li>
                                        <li>Denda dibayarkan saat pengembalian buku</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card card-elegant">
                                <div class="card-body">
                                    <h6><i class="fas fa-calculator me-2"></i>Ringkasan Denda</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Total Denda Potensial:</span>
                                        <strong class="text-danger">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span>Jumlah Buku Dipinjam:</span>
                                        <strong><?php echo $peminjaman_aktif->num_rows; ?> buku</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-book fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted mb-3">Tidak ada buku yang perlu dikembalikan</h4>
                        <p class="text-muted mb-4">Semua buku yang Anda pinjam sudah dikembalikan.</p>
                        <a href="dashboard_user.php" class="btn btn-primary-custom me-2">
                            <i class="fas fa-tachometer-alt me-1"></i> Kembali ke Dashboard
                        </a>
                        <a href="peminjaman.php" class="btn btn-secondary-custom">
                            <i class="fas fa-book-reader me-1"></i> Pinjam Buku Baru
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-calendar-alt me-2"></i>Kalender Pengembalian</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <h3 style="color: var(--primary-color);"><?php echo date('F Y'); ?></h3>
                </div>
                
                <?php
                // Ambil data peminjaman untuk kalender
                $peminjaman_kalender = $conn->query("
                    SELECT t.tanggal_kembali, b.judul 
                    FROM transaksi t 
                    JOIN buku b ON t.id_buku = b.id_buku 
                    WHERE t.id_anggota = $user_id AND t.status = 'Dipinjam'
                    ORDER BY t.tanggal_kembali ASC
                ");
                
                if($peminjaman_kalender->num_rows > 0):
                ?>
                    <div class="list-group">
                        <?php while($row = $peminjaman_kalender->fetch_assoc()): ?>
                        <?php
                        $tgl_kembali = new DateTime($row['tanggal_kembali']);
                        $tgl_sekarang = new DateTime();
                        $terlambat = $tgl_sekarang > $tgl_kembali;
                        ?>
                        <div class="list-group-item list-group-item-action <?php echo $terlambat ? 'list-group-item-danger' : ''; ?>">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo $row['judul']; ?></h6>
                                <small><?php echo date('d M', strtotime($row['tanggal_kembali'])); ?></small>
                            </div>
                            <p class="mb-1 small">
                                <i class="fas fa-calendar-day me-1"></i>
                                Tenggat: <?php echo date('d F Y', strtotime($row['tanggal_kembali'])); ?>
                            </p>
                            <?php if($terlambat): ?>
                                <small class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i> Sudah lewat tenggat</small>
                            <?php endif; ?>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-calendar fa-3x text-muted mb-3"></i><br>
                        <h6 class="text-muted">Tidak ada jadwal pengembalian</h6>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card card-elegant mt-4">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-question-circle me-2"></i>Cara Pengembalian</h5>
            </div>
            <div class="card-body">
                <ol class="mb-0">
                    <li class="mb-2">Pilih buku yang akan dikembalikan</li>
                    <li class="mb-2">Klik tombol "Kembalikan"</li>
                    <li class="mb-2">Konfirmasi pengembalian</li>
                    <li class="mb-2">Jika ada denda, bayar di perpustakaan</li>
                    <li>Buku berhasil dikembalikan</li>
                </ol>
                
                <div class="alert alert-info alert-custom mt-3">
                    <i class="fas fa-clock me-2"></i>
                    <strong>Jam Operasional:</strong><br>
                    Senin - Jumat: 08:00 - 17:00<br>
                    Sabtu: 09:00 - 15:00
                </div>
                
                <div class="alert alert-warning alert-custom mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong> Pengembalian setelah jam operasional dihitung untuk hari berikutnya.
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card card-elegant mt-4">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik Pengembalian</h5>
            </div>
            <div class="card-body">
                <?php
                // Hitung statistik pengembalian
                $total_pinjaman = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id")->fetch_assoc()['total'];
                $tepat_waktu = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id AND status = 'Dikembalikan' AND denda = 0")->fetch_assoc()['total'];
                $terlambat = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id AND (status = 'Terlambat' OR denda > 0)")->fetch_assoc()['total'];
                ?>
                
                <div class="text-center">
                    <div class="d-flex justify-content-around mb-4">
                        <div>
                            <h4 style="color: var(--primary-color);"><?php echo $total_pinjaman; ?></h4>
                            <small>Total Pinjaman</small>
                        </div>
                        <div>
                            <h4 style="color: #28a745;"><?php echo $tepat_waktu; ?></h4>
                            <small>Tepat Waktu</small>
                        </div>
                        <div>
                            <h4 style="color: #dc3545;"><?php echo $terlambat; ?></h4>
                            <small>Terlambat</small>
                        </div>
                    </div>
                    
                    <?php if($total_pinjaman > 0): ?>
                        <?php 
                        $persen_tepat_waktu = ($tepat_waktu / $total_pinjaman) * 100;
                        $persen_terlambat = ($terlambat / $total_pinjaman) * 100;
                        ?>
                        <div class="progress mb-3" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: <?php echo $persen_tepat_waktu; ?>%">
                                <?php echo round($persen_tepat_waktu); ?>%
                            </div>
                            <div class="progress-bar bg-danger" style="width: <?php echo $persen_terlambat; ?>%">
                                <?php echo round($persen_terlambat); ?>%
                            </div>
                        </div>
                        <small class="text-muted">Statistik ketepatan waktu pengembalian</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmKembalikan(denda) {
        if(denda > 0) {
            return confirm('Buku ini terlambat! Denda: Rp ' + denda.toLocaleString('id-ID') + '\n\nApakah Anda yakin ingin mengembalikan buku ini?');
        } else {
            return confirm('Apakah Anda yakin ingin mengembalikan buku ini?');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Highlight baris yang terlambat
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            const statusCell = row.querySelector('.badge.bg-danger');
            if(statusCell) {
                row.style.backgroundColor = 'rgba(255, 0, 0, 0.05)';
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
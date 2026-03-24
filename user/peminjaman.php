<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil buku yang tersedia
$buku_tersedia = $conn->query("SELECT * FROM buku WHERE stok > 0 ORDER BY judul");

// Cek apakah user sedang meminjam buku yang sama
$query = "SELECT id_buku FROM transaksi WHERE id_anggota = $user_id AND status = 'Dipinjam'";
$result = $conn->query($query);
$buku_dipinjam = [];
while($row = $result->fetch_assoc()) {
    $buku_dipinjam[] = $row['id_buku'];
}

// Cek jumlah buku yang sedang dipinjam
$jumlah_dipinjam = count($buku_dipinjam);

$error = '';
$success = '';

// Proses peminjaman
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_buku = intval($_POST['id_buku']);
    $tanggal_kembali = sanitize($_POST['tanggal_kembali']);
    $tanggal_pinjam = date('Y-m-d');
    
    // Validasi
    if(empty($id_buku) || empty($tanggal_kembali)) {
        $error = 'Semua field harus diisi';
    } else if($jumlah_dipinjam >= 2) {
        $error = 'Anda sudah meminjam maksimal 2 buku. Kembalikan dulu buku yang sedang dipinjam.';
    } else {
        // Cek apakah user sudah meminjam buku yang sama yang belum dikembalikan
        $check = $conn->query("SELECT * FROM transaksi WHERE id_anggota = $user_id AND id_buku = $id_buku AND status = 'Dipinjam'");
        
        if($check->num_rows == 0) {
            // Cek stok buku
            $check_stok = $conn->query("SELECT stok FROM buku WHERE id_buku = $id_buku");
            if($check_stok->num_rows > 0) {
                $stok = $check_stok->fetch_assoc()['stok'];
                if($stok < 1) {
                    $error = 'Stok buku tidak tersedia';
                } else {
                    // Mulai transaksi
                    $conn->begin_transaction();
                    
                    try {
                        // Insert transaksi
                        $query_transaksi = "INSERT INTO transaksi (id_anggota, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                                           VALUES ($user_id, $id_buku, '$tanggal_pinjam', '$tanggal_kembali', 'Dipinjam')";
                        
                        if($conn->query($query_transaksi)) {
                            // Update stok buku (kurangi 1)
                            $query_update_stok = "UPDATE buku SET stok = stok - 1 WHERE id_buku = $id_buku";
                            $conn->query($query_update_stok);
                            
                            // Commit transaksi
                            $conn->commit();
                            
                            $_SESSION['success'] = 'Buku berhasil dipinjam!';
                            header('Location: dashboard_user.php');
                            exit();
                        } else {
                            $conn->rollback();
                            $error = 'Terjadi kesalahan saat meminjam buku';
                        }
                        
                    } catch (Exception $e) {
                        // Rollback jika ada error
                        $conn->rollback();
                        $error = 'Terjadi kesalahan: ' . $e->getMessage();
                    }
                }
            } else {
                $error = 'Buku tidak ditemukan';
            }
        } else {
            $error = 'Anda sudah meminjam buku ini yang belum dikembalikan';
        }
    }
}
?>
<?php 
$page_title = 'Peminjaman Buku';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Peminjaman Buku</h1>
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
                <h5 class="card-title mb-0"><i class="fas fa-book-reader me-2"></i>Form Peminjaman Buku</h5>
            </div>
            <div class="card-body">
                <?php if($error): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($jumlah_dipinjam >= 2): ?>
                    <div class="alert alert-warning alert-custom">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Perhatian:</strong> Anda sudah meminjam maksimal 2 buku. Silakan kembalikan salah satu buku terlebih dahulu sebelum meminjam yang baru.
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" <?php echo $jumlah_dipinjam >= 2 ? 'onsubmit="return false;"' : ''; ?>>
                    <div class="mb-4">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-elegant">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-user me-2"></i>Informasi Peminjam</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
                                            </div>
                                           
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <p><strong>Buku Sedang Dipinjam:</strong> <?php echo $jumlah_dipinjam; ?> dari 2</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="id_buku" class="form-label">Pilih Buku <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="id_buku" name="id_buku" required <?php echo $jumlah_dipinjam >= 2 ? 'disabled' : ''; ?>>
                                <option value="">-- Pilih Buku --</option>
                                <?php while($buku = $buku_tersedia->fetch_assoc()): ?>
                                <?php 
                                $is_dipinjam = in_array($buku['id_buku'], $buku_dipinjam);
                                ?>
                                <option value="<?php echo $buku['id_buku']; ?>" <?php echo $is_dipinjam ? 'disabled' : ''; ?>>
                                    <?php echo htmlspecialchars($buku['judul']); ?> - <?php echo htmlspecialchars($buku['penulis']); ?> 
                                    (Stok: <?php echo $buku['stok']; ?>) 
                                    <?php echo $is_dipinjam ? ' - Sudah Dipinjam' : ''; ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                            <small class="text-muted">Buku yang sudah Anda pinjam tidak akan muncul atau ditandai</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam</label>
                            <input type="date" class="form-control form-control-custom" id="tanggal_pinjam" value="<?php echo date('Y-m-d'); ?>" readonly>
                            <small class="text-muted">Tanggal pinjam otomatis diisi hari ini</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kembali" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                            <?php
                            $default_kembali = date('Y-m-d', strtotime('+7 days'));
                            ?>
                            <input type="date" class="form-control form-control-custom" id="tanggal_kembali" name="tanggal_kembali" value="<?php echo $default_kembali; ?>" required <?php echo $jumlah_dipinjam >= 2 ? 'disabled' : ''; ?>>
                            <small class="text-muted">Maksimal peminjaman 14 hari</small>
                        </div>
                    </div>
                    
                    <div class="alert alert-info alert-custom mt-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Ketentuan Peminjaman:</h6>
                        <ul class="mb-0">
                            <li>Maksimal peminjaman 2 buku sekaligus</li>
                            <li>Masa peminjaman maksimal 14 hari</li>
                            <li>Denda keterlambatan Rp 5.000 per hari</li>
                            <li>Buku yang sama tidak dapat dipinjam ulang sebelum dikembalikan</li>
                        </ul>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard_user.php" class="btn btn-secondary-custom">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom" <?php echo $jumlah_dipinjam >= 2 ? 'disabled' : ''; ?>>
                            <i class="fas fa-bookmark me-1"></i> Pinjam Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-book me-2"></i>Buku Terpopuler</h5>
            </div>
            <div class="card-body">
                <?php
                $buku_populer = $conn->query("
                    SELECT b.*, COUNT(t.id_buku) as jumlah_pinjam 
                    FROM buku b 
                    LEFT JOIN transaksi t ON b.id_buku = t.id_buku 
                    GROUP BY b.id_buku 
                    ORDER BY jumlah_pinjam DESC, b.judul ASC 
                    LIMIT 5
                ");
                
                if($buku_populer->num_rows > 0):
                ?>
                    <div class="list-group">
                        <?php while($buku = $buku_populer->fetch_assoc()): ?>
                        <div class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo htmlspecialchars($buku['judul']); ?></h6>
                                <small><?php echo $buku['stok']; ?> tersedia</small>
                            </div>
                            <p class="mb-1 small text-muted"><?php echo htmlspecialchars($buku['penulis']); ?></p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted"><?php echo htmlspecialchars($buku['kategori']); ?></small>
                                <small><i class="fas fa-book-reader me-1"></i> <?php echo $buku['jumlah_pinjam']; ?>x</small>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i><br>
                        <h6 class="text-muted">Belum ada data peminjaman</h6>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card card-elegant mt-4">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-chart-bar me-2"></i>Statistik Anda</h5>
            </div>
            <div class="card-body">
                <?php
                $total_pinjaman_user = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $user_id")->fetch_assoc()['total'];
                ?>
                <div class="text-center">
                    <div class="mb-4">
                        <h3 class="display-4" style="color: var(--primary-color);"><?php echo $total_pinjaman_user; ?></h3>
                        <p class="text-muted">Total Peminjaman</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="display-4" style="color: var(--accent-color);"><?php echo $jumlah_dipinjam; ?> / 2</h3>
                        <p class="text-muted">Buku Sedang Dipinjam</p>
                    </div>
                    <?php if($jumlah_dipinjam >= 2): ?>
                        <div class="alert alert-warning alert-custom">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Anda sudah meminjam maksimal 2 buku
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Validasi form dan tanggal
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date().toISOString().split('T')[0];
        const maxDate = new Date();
        maxDate.setDate(maxDate.getDate() + 14); // Maksimal 14 hari
        
        const tanggalKembaliInput = document.getElementById('tanggal_kembali');
        tanggalKembaliInput.min = new Date().toISOString().split('T')[0];
        tanggalKembaliInput.max = maxDate.toISOString().split('T')[0];
        
        // Validasi saat submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const bukuSelect = document.getElementById('id_buku');
            const tanggalKembali = document.getElementById('tanggal_kembali');
            
            if(bukuSelect.value === '') {
                e.preventDefault();
                alert('Silakan pilih buku terlebih dahulu');
                bukuSelect.focus();
                return false;
            }
            
            if(tanggalKembali.value === '') {
                e.preventDefault();
                alert('Silakan tentukan tanggal kembali');
                tanggalKembali.focus();
                return false;
            }
            
            // Tampilkan konfirmasi
            if(!confirm('Apakah Anda yakin ingin meminjam buku ini?')) {
                e.preventDefault();
                return false;
            }
        });
        
        <?php if($jumlah_dipinjam >= 2): ?>
        // Jika sudah meminjam 2 buku, tampilkan pesan
        const formElement = document.querySelector('form');
        formElement.addEventListener('submit', function(e) {
            alert('Anda sudah meminjam maksimal 2 buku. Silakan kembalikan salah satu buku terlebih dahulu.');
            e.preventDefault();
            return false;
        });
        <?php endif; ?>
    });
</script>

<?php include '../includes/footer.php'; ?>
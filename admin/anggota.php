<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Ambil data anggota
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$query = "SELECT * FROM anggota WHERE 1=1";
if($search) $query .= " AND (nama_lengkap LIKE '%$search%' OR email LIKE '%$search%' OR username LIKE '%$search%')";
if($filter_status && $filter_status != 'all') $query .= " AND status = '$filter_status'";
$query .= " ORDER BY id_anggota DESC";

$result = $conn->query($query);
?>
<?php 
$page_title = 'Kelola Anggota';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Kelola Data Anggota</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="anggota_create.php" class="btn btn-primary-custom">
            <i class="fas fa-plus me-1"></i> Tambah Anggota Baru
        </a>
    </div>
</div>

<!-- Filter dan Search -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-elegant">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control form-control-custom" name="search" placeholder="Cari berdasarkan nama, email, atau username..." value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control form-control-custom" name="status">
                            <option value="all" <?php echo $filter_status == 'all' || $filter_status == '' ? 'selected' : ''; ?>>Semua Status</option>
                            <option value="Aktif" <?php echo $filter_status == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Nonaktif" <?php echo $filter_status == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Anggota -->
<div class="row">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-users me-2"></i>Daftar Anggota</h5>
            </div>
            <div class="card-body">
                <!-- Alert Messages -->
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
                
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>No. Telepon</th>
                                <th>Jenis Kelamin</th>
                                <th>Username</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result->num_rows > 0): ?>
                                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['no_telepon']); ?></td>
                                    <td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                    <td>
                                        <?php if($row['status'] == 'Aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <!-- Tombol Edit -->
                                            <a href="anggota_edit.php?id=<?php echo $row['id_anggota']; ?>" class="btn btn-xs btn-secondary-custom" title="Edit">
                                                <i class="fas fa-edit fa-xs"></i>
                                            </a>
                                            <!-- Tombol Hapus -->
                                            <a href="anggota_delete.php?id=<?php echo $row['id_anggota']; ?>" class="btn btn-xs btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                                                <i class="fas fa-trash fa-xs"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i><br>
                                        <h5 class="text-muted">Tidak ada data anggota</h5>
                                        <p>Silakan tambah anggota baru dengan menekan tombol "Tambah Anggota Baru" di atas.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Ambil data buku
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$query = "SELECT * FROM buku";
if($search) {
    $query .= " WHERE judul LIKE '%$search%' OR penulis LIKE '%$search%' OR kategori LIKE '%$search%'";
}
$query .= " ORDER BY id_buku DESC";
$result = $conn->query($query);
?>
<?php 
$page_title = 'Kelola Buku';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Kelola Data Buku</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="buku_create.php" class="btn btn-primary-custom">
            <i class="fas fa-plus me-1"></i> Tambah Buku Baru
        </a>
    </div>
</div>

<!-- Search Bar -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card card-elegant">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-10">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control form-control-custom" name="search" placeholder="Cari buku berdasarkan judul, penulis, atau kategori..." value="<?php echo $search; ?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary-custom w-100">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Buku -->
<div class="row">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-book me-2"></i>Daftar Buku</h5>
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
                
                <div class="table-responsive">
                    <table class="table table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Rak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($result->num_rows > 0): ?>
                                <?php $no = 1; while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td>
                                        <strong><?php echo $row['judul']; ?></strong><br>
                                        <small class="text-muted">ISBN: <?php echo $row['isbn']; ?></small>
                                    </td>
                                    <td><?php echo $row['penulis']; ?></td>
                                    <td><?php echo $row['penerbit']; ?></td>
                                    <td><?php echo $row['tahun_terbit']; ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo $row['kategori']; ?></span>
                                    </td>
                                    <td>
                                        <?php if($row['stok'] > 10): ?>
                                            <span class="badge bg-success"><?php echo $row['stok']; ?></span>
                                        <?php elseif($row['stok'] > 5): ?>
                                            <span class="badge bg-warning"><?php echo $row['stok']; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger"><?php echo $row['stok']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['rak_lokasi']; ?></td>
                                    <td>
                                         <div class="d-flex gap-1">
        <a href="buku_edit.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-xs btn-secondary-custom" title="Edit">
            <i class="fas fa-edit fa-xs"></i>
        </a>
        <a href="buku_delete.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-xs btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">
            <i class="fas fa-trash fa-xs"></i>
        </a>
    </div>
                                        
                                        <!-- Modal Delete -->
                                        <div class="modal fade" id="deleteModal<?php echo $row['id_buku']; ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Apakah Anda yakin ingin menghapus buku <strong>"<?php echo $row['judul']; ?>"</strong>?</p>
                                                        <p class="text-danger">Tindakan ini tidak dapat dibatalkan!</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <a href="buku_delete.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-danger">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-book fa-3x text-muted mb-3"></i><br>
                                        <h5 class="text-muted">Tidak ada data buku</h5>
                                        <p>Silakan tambah buku baru dengan menekan tombol "Tambah Buku Baru" di atas.</p>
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
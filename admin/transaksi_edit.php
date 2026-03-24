<?php
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: buku.php');
    exit();
}

$id = intval($_GET['id']);
$error = '';
$success = '';

// Ambil data buku
$query = "SELECT * FROM buku WHERE id_buku = $id";
$result = $db->conn->query($query);
$buku = $result->fetch_assoc();

if (!$buku) {
    header('Location: buku.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $db->escape_string($_POST['judul']);
    $penulis = $db->escape_string($_POST['penulis']);
    $penerbit = $db->escape_string($_POST['penerbit']);
    $tahun_terbit = $db->escape_string($_POST['tahun_terbit']);
    $isbn = $db->escape_string($_POST['isbn']);
    $kategori = $db->escape_string($_POST['kategori']);
    $stok = intval($_POST['stok']);
    $rak_lokasi = $db->escape_string($_POST['rak_lokasi']);
    
    if (empty($judul) || empty($penulis) || empty($penerbit)) {
        $error = 'Judul, penulis, dan penerbit wajib diisi!';
    } else {
        // Cek ISBN unik (kecuali untuk buku ini)
        if ($isbn) {
            $check = $db->conn->query("SELECT id_buku FROM buku WHERE isbn = '$isbn' AND id_buku != $id");
            if ($check->num_rows > 0) {
                $error = 'ISBN sudah digunakan oleh buku lain!';
            }
        }
        
        if (!$error) {
            $query = "UPDATE buku SET 
                     judul = '$judul',
                     penulis = '$penulis',
                     penerbit = '$penerbit',
                     tahun_terbit = '$tahun_terbit',
                     isbn = '$isbn',
                     kategori = '$kategori',
                     stok = $stok,
                     rak_lokasi = '$rak_lokasi'
                     WHERE id_buku = $id";
            
            if ($db->conn->query($query)) {
                $success = 'Buku berhasil diperbarui!';
                // Refresh data
                $result = $db->conn->query("SELECT * FROM buku WHERE id_buku = $id");
                $buku = $result->fetch_assoc();
            } else {
                $error = 'Gagal memperbarui buku: ' . $db->conn->error;
            }
        }
    }
}

$page_title = 'Edit Buku';
require_once '../includes/header.php';
?>

<div class="content-card">
    <div class="card-header">
        <h3><i class="fas fa-edit me-2"></i>Edit Buku</h3>
        <a href="buku.php" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
    
    <div class="card-body">
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" class="form-control" name="judul" required 
                           value="<?php echo htmlspecialchars($buku['judul']); ?>">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penulis *</label>
                    <input type="text" class="form-control" name="penulis" required
                           value="<?php echo htmlspecialchars($buku['penulis']); ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit *</label>
                    <input type="text" class="form-control" name="penerbit" required
                           value="<?php echo htmlspecialchars($buku['penerbit']); ?>">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" class="form-control" name="tahun_terbit" min="1900" max="2099"
                           value="<?php echo $buku['tahun_terbit']; ?>">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" class="form-control" name="isbn"
                           value="<?php echo $buku['isbn']; ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori *</label>
                    <select class="form-select" name="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Teknologi" <?php echo $buku['kategori'] == 'Teknologi' ? 'selected' : ''; ?>>Teknologi</option>
                        <option value="Sejarah" <?php echo $buku['kategori'] == 'Sejarah' ? 'selected' : ''; ?>>Sejarah</option>
                        <option value="Matematika" <?php echo $buku['kategori'] == 'Matematika' ? 'selected' : ''; ?>>Matematika</option>
                        <option value="Sains" <?php echo $buku['kategori'] == 'Sains' ? 'selected' : ''; ?>>Sains</option>
                        <option value="Sastra" <?php echo $buku['kategori'] == 'Sastra' ? 'selected' : ''; ?>>Sastra</option>
                        <option value="Bahasa" <?php echo $buku['kategori'] == 'Bahasa' ? 'selected' : ''; ?>>Bahasa</option>
                    </select>
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Stok *</label>
                    <input type="number" class="form-control" name="stok" min="0" required
                           value="<?php echo $buku['stok']; ?>">
                </div>
                
                <div class="col-md-4 mb-3">
                    <label class="form-label">Rak/Lokasi *</label>
                    <input type="text" class="form-control" name="rak_lokasi" required
                           value="<?php echo $buku['rak_lokasi']; ?>">
                </div>
            </div>
            
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
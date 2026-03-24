<?php
session_start();
require_once '../config/database.php';

// Cek login admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0) {
    $_SESSION['error'] = 'ID buku tidak valid!';
    header('Location: buku.php');
    exit();
}

// Ambil data buku
$query = "SELECT * FROM buku WHERE id_buku = $id";
$result = $conn->query($query);
if($result->num_rows == 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan!';
    header('Location: buku.php');
    exit();
}
$buku = $result->fetch_assoc();

$errors = [];

// Proses update
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = sanitize($_POST['judul']);
    $penulis = sanitize($_POST['penulis']);
    $penerbit = sanitize($_POST['penerbit']);
    $tahun_terbit = sanitize($_POST['tahun_terbit']);
    $isbn = sanitize($_POST['isbn']);
    $kategori = sanitize($_POST['kategori']);
    $stok = intval($_POST['stok']);
    $rak_lokasi = sanitize($_POST['rak_lokasi']);
    
    // Validasi
    if(empty($judul)) $errors[] = 'Judul harus diisi';
    if(empty($penulis)) $errors[] = 'Penulis harus diisi';
    if(empty($tahun_terbit) || !is_numeric($tahun_terbit) || strlen($tahun_terbit) != 4) {
        $errors[] = 'Tahun terbit harus 4 digit';
    }
    if($stok < 0) $errors[] = 'Stok tidak boleh negatif';
    
    // Cek ISBN unik jika diisi dan berbeda dari sebelumnya
    if(!empty($isbn)) {
        $check = $conn->query("SELECT id_buku FROM buku WHERE isbn = '$isbn' AND id_buku != $id");
        if($check->num_rows > 0) {
            $errors[] = 'ISBN sudah terdaftar';
        }
    }
    
    if(empty($errors)) {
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
        
        if($conn->query($query)) {
            $_SESSION['success'] = 'Data buku berhasil diperbarui!';
            header('Location: buku.php');
            exit();
        } else {
            $errors[] = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>
<?php 
$page_title = 'Edit Buku';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Edit Data Buku</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="buku.php" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-edit me-2"></i>Form Edit Buku</h5>
            </div>
            <div class="card-body">
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            <?php foreach($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="judul" name="judul" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="penulis" name="penulis" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="penerbit" class="form-label">Penerbit</label>
                            <input type="text" class="form-control form-control-custom" id="penerbit" name="penerbit" value="<?php echo htmlspecialchars($buku['penerbit']); ?>">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-custom" id="tahun_terbit" name="tahun_terbit" value="<?php echo $buku['tahun_terbit']; ?>" min="1900" max="<?php echo date('Y'); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control form-control-custom" id="isbn" name="isbn" value="<?php echo htmlspecialchars($buku['isbn']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategori_list = ['Teknologi', 'Sastra', 'Sejarah', 'Matematika', 'Sains', 'Filsafat', 'Seni', 'Agama', 'Bisnis', 'Kesehatan'];
                                foreach($kategori_list as $kat) {
                                    $selected = ($buku['kategori'] == $kat) ? 'selected' : '';
                                    echo "<option value=\"$kat\" $selected>$kat</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-custom" id="stok" name="stok" value="<?php echo $buku['stok']; ?>" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="rak_lokasi" class="form-label">Rak Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="rak_lokasi" name="rak_lokasi" value="<?php echo htmlspecialchars($buku['rak_lokasi']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="buku.php" class="btn btn-secondary-custom">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
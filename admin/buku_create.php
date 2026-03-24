<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

$errors = [];
$success = '';

// Proses form tambah buku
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
    if(empty($judul)) $errors[] = 'Judul buku harus diisi';
    if(empty($penulis)) $errors[] = 'Penulis harus diisi';
    if(empty($tahun_terbit) || !is_numeric($tahun_terbit) || strlen($tahun_terbit) != 4) {
        $errors[] = 'Tahun terbit harus berupa angka 4 digit';
    }
    if($stok < 0) $errors[] = 'Stok tidak boleh negatif';
    
    // Cek ISBN unik jika diisi
    if(!empty($isbn)) {
        $check_isbn = $conn->query("SELECT id_buku FROM buku WHERE isbn = '$isbn'");
        if($check_isbn->num_rows > 0) {
            $errors[] = 'ISBN sudah terdaftar';
        }
    }
    
    // Jika tidak ada error, simpan ke database
    if(empty($errors)) {
        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, isbn, kategori, stok, rak_lokasi) 
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahun_terbit', '$isbn', '$kategori', $stok, '$rak_lokasi')";
        
        if($conn->query($query)) {
            $_SESSION['success'] = 'Buku berhasil ditambahkan!';
            header('Location: buku.php');
            exit();
        } else {
            $errors[] = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>
<?php 
$page_title = 'Tambah Buku Baru';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Tambah Buku Baru</h1>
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
                <h5 class="card-title mb-0"><i class="fas fa-book-medical me-2"></i>Form Tambah Buku</h5>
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
                            <input type="text" class="form-control form-control-custom" id="judul" name="judul" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="penulis" name="penulis" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="penerbit" class="form-label">Penerbit</label>
                            <input type="text" class="form-control form-control-custom" id="penerbit" name="penerbit">
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-custom" id="tahun_terbit" name="tahun_terbit" min="1900" max="<?php echo date('Y'); ?>" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control form-control-custom" id="isbn" name="isbn" placeholder="Contoh: 978-623-456-789-0">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="kategori" name="kategori" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Teknologi">Teknologi</option>
                                <option value="Sastra">Sastra</option>
                                <option value="Sejarah">Sejarah</option>
                                <option value="Matematika">Matematika</option>
                                <option value="Sains">Sains</option>
                                <option value="Filsafat">Filsafat</option>
                                <option value="Seni">Seni</option>
                                <option value="Agama">Agama</option>
                                <option value="Bisnis">Bisnis</option>
                                <option value="Kesehatan">Kesehatan</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control form-control-custom" id="stok" name="stok" min="0" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="rak_lokasi" class="form-label">Rak Lokasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="rak_lokasi" name="rak_lokasi" required placeholder="Contoh: A1, B2">
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="buku.php" class="btn btn-secondary-custom">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-1"></i> Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
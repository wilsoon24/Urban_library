<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$user_data = $conn->query("SELECT * FROM anggota WHERE id_anggota = $user_id")->fetch_assoc();

$errors = [];
$success = '';

// Proses form edit profil
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $telepon = sanitize($_POST['telepon']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $alamat = sanitize($_POST['alamat']);
    $password = sanitize($_POST['password']);
    $confirm_password = sanitize($_POST['confirm_password']);
    
    // Validasi
    if(empty($nama_lengkap)) $errors[] = 'Nama lengkap harus diisi';
    
    if(!empty($password)) {
        if($password !== $confirm_password) {
            $errors[] = 'Konfirmasi password tidak cocok';
        }
    }
    
    // Jika tidak ada error, update ke database
    if(empty($errors)) {
        $query = "UPDATE anggota SET 
                  nama_lengkap = '$nama_lengkap',
                  telepon = '$telepon',
                  jenis_kelamin = '$jenis_kelamin',
                  alamat = '$alamat'";
        
        // Update password jika diisi
        if(!empty($password)) {
            $query .= ", password = '$password'";
        }
        
        $query .= " WHERE id_anggota = $user_id";
        
        if($conn->query($query)) {
            // Update session
            $_SESSION['user_name'] = $nama_lengkap;
            $_SESSION['user_telepon'] = $telepon;
            
            $success = 'Profil berhasil diperbarui!';
            $user_data = $conn->query("SELECT * FROM anggota WHERE id_anggota = $user_id")->fetch_assoc();
        } else {
            $errors[] = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>
<?php 
$page_title = 'Edit Profil';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Edit Profil</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="dashboard_user.php" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-user-edit me-2"></i>Edit Profil Saya</h5>
            </div>
            <div class="card-body">
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            <?php foreach($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <?php if($success): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="row mb-4">
                        <div class="col-12 text-center">
                            <div class="avatar-placeholder mb-3">
                                <i class="fas fa-user-circle fa-6x" style="color: var(--primary-color);"></i>
                            </div>
                            <h5><?php echo htmlspecialchars($user_data['nama_lengkap']); ?></h5>
                            <p class="text-muted"><?php echo htmlspecialchars($user_data['email']); ?></p>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user_data['nama_lengkap']); ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control form-control-custom" id="telepon" name="telepon" value="<?php echo htmlspecialchars($user_data['telepon']); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki" <?php echo $user_data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo $user_data['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control form-control-custom" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($user_data['alamat']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Masukkan password baru">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control form-control-custom" id="confirm_password" name="confirm_password" placeholder="Konfirmasi password baru">
                        </div>
                    </div>
                    
                    <div class="alert alert-info alert-custom mt-4">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Akun:</h6>
                        <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?> (tidak dapat diubah)</p>
                        <p class="mb-1"><strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?> (tidak dapat diubah)</p>
                        <p class="mb-0"><strong>Status:</strong> <span class="badge <?php echo $user_data['status'] == 'Aktif' ? 'bg-success' : 'bg-danger'; ?>"><?php echo htmlspecialchars($user_data['status']); ?></span></p>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="dashboard_user.php" class="btn btn-secondary-custom">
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

<script>
    // Validasi form
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if(password !== '' && password !== confirmPassword) {
                e.preventDefault();
                alert('Konfirmasi password tidak cocok!');
                document.getElementById('confirm_password').focus();
                return false;
            }
            
            if(!confirm('Apakah Anda yakin ingin menyimpan perubahan?')) {
                e.preventDefault();
                return false;
            }
        });
    });
</script>

<?php include '../includes/footer.php'; ?>
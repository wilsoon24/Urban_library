<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = "SELECT * FROM anggota WHERE id_anggota = $id";
$result = $conn->query($query);
$anggota = $result->fetch_assoc();

if(!$anggota) {
    header('Location: anggota.php');
    exit();
}

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $no_telepon = sanitize($_POST['no_telepon']);
    $jenis_kelamin = sanitize($_POST['jenis_kelamin']);
    $alamat = sanitize($_POST['alamat']);
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);
    $status = sanitize($_POST['status']);
    
    if(empty($nama_lengkap)) $errors[] = 'Nama lengkap harus diisi';
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid';
    if(empty($username)) $errors[] = 'Username harus diisi';
    
    $check_username = $conn->query("SELECT id_anggota FROM anggota WHERE username = '$username' AND id_anggota != $id");
    if($check_username->num_rows > 0) $errors[] = 'Username sudah terdaftar';
    
    $check_email = $conn->query("SELECT id_anggota FROM anggota WHERE email = '$email' AND id_anggota != $id");
    if($check_email->num_rows > 0) $errors[] = 'Email sudah terdaftar';
    
    if(empty($errors)) {
        $query = "UPDATE anggota SET 
                  nama_lengkap = '$nama_lengkap',
                  email = '$email',
                  no_telepon = '$no_telepon',
                  jenis_kelamin = '$jenis_kelamin',
                  alamat = '$alamat',
                  username = '$username',
                  status = '$status'";
        
        if(!empty($password)) {
            $query .= ", password = '$password'";
        }
        
        $query .= " WHERE id_anggota = $id";
        
        if($conn->query($query)) {
            $_SESSION['success'] = 'Data anggota berhasil diperbarui!';
            header('Location: anggota.php');
            exit();
        } else {
            $errors[] = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>
<?php 
$page_title = 'Edit Anggota';
include '../includes/header.php'; 
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="page-title">Edit Data Anggota</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="anggota.php" class="btn btn-secondary-custom">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-elegant">
            <div class="card-header" style="background: linear-gradient(45deg, var(--primary-color), var(--accent-color)); color: white;">
                <h5 class="card-title mb-0"><i class="fas fa-user-edit me-2"></i>Form Edit Anggota</h5>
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
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($anggota['nama_lengkap']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-custom" id="email" name="email" value="<?php echo htmlspecialchars($anggota['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control form-control-custom" id="no_telepon" name="no_telepon" value="<?php echo htmlspecialchars($anggota['no_telepon']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="Laki-laki" <?php echo $anggota['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo $anggota['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-custom" id="username" name="username" value="<?php echo htmlspecialchars($anggota['username']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password (Kosongkan jika tidak diubah)</label>
                            <input type="password" class="form-control form-control-custom" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-control form-control-custom" id="status" name="status" required>
                                <option value="Aktif" <?php echo $anggota['status'] == 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Nonaktif" <?php echo $anggota['status'] == 'Nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control form-control-custom" id="alamat" name="alamat" rows="3"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="anggota.php" class="btn btn-secondary-custom">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary-custom">
                            <i class="fas fa-save me-1"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>  
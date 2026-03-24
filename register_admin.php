<?php
session_start();
require_once 'config/database.php';

// Redirect jika sudah login
if(isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard_admin.php');
    exit();
}

$errors = [];
$success = '';

// Proses pendaftaran
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);
    $confirm_password = sanitize($_POST['confirm_password']);
    
    // Validasi
    if(empty($nama_lengkap)) $errors[] = 'Nama lengkap harus diisi';
    if(empty($username)) $errors[] = 'Username harus diisi';
    if(empty($password)) $errors[] = 'Password harus diisi';
    if($password !== $confirm_password) $errors[] = 'Konfirmasi password tidak cocok';
    
    // Cek username unik di tabel admin
    $check_username = $conn->query("SELECT id_admin FROM admin WHERE username = '$username'");
    if($check_username->num_rows > 0) $errors[] = 'Username sudah terdaftar';
    
    // Jika tidak ada error, simpan ke database
    if(empty($errors)) {
        // Gunakan password plain text sesuai permintaan
        $query = "INSERT INTO admin (username, password, nama_lengkap) 
                  VALUES ('$username', '$password', '$nama_lengkap')";
        
        if($conn->query($query)) {
            $success = 'Pendaftaran admin berhasil! Silakan login.';
        } else {
            $errors[] = 'Terjadi kesalahan: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Admin - Urban Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8B7355;
            --secondary-color: #D4B996;
            --accent-color: #C19A6B;
            --dark-color: #2C1810;
            --light-color: #F5F1E8;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(44, 24, 16, 0.8), rgba(44, 24, 16, 0.8)), 
                        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background-color: rgba(245, 241, 232, 0.95);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(44, 24, 16, 0.2);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            animation: slideUp 0.8s ease-out;
        }
        
        .register-title {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 30px;
            font-size: 2rem;
        }
        
        .form-control-custom {
            border: 2px solid rgba(139, 115, 85, 0.3);
            border-radius: 10px;
            padding: 12px 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.2);
        }
        
        .btn-register {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 12px 30px;
            width: 100%;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 115, 85, 0.3);
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h1 class="register-title">Daftar Admin Baru</h1>
        
        <?php if(!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mb-0">
                    <?php foreach($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <p class="mt-2">Silakan <a href="login.php?type=admin">login sebagai admin</a>.</p>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            
            <div class="mb-3">
                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom" id="username" name="username" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control form-control-custom" id="password" name="password" required>
            </div>
            
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control form-control-custom" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn btn-register">
                <i class="fas fa-user-shield me-2"></i> Daftar sebagai Admin
            </button>
            
            <div class="login-link">
                <p>Sudah punya akun admin? <a href="login.php?type=admin">Login di sini</a></p>
                <p><a href="index.php"><i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Utama</a></p>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



<?php
session_start();
require_once 'config/database.php';

// Redirect jika sudah login
if(isset($_SESSION['user_id'])) {
    header('Location: user/dashboard_user.php');
    exit();
} elseif(isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard_admin.php');
    exit();
}

$error = '';
$login_type = isset($_GET['type']) ? $_GET['type'] : 'user';

// Proses login
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = sanitize($_POST['password']);
    $login_type = sanitize($_POST['login_type']);
    
    if($login_type == 'admin') {
        // Login admin
        $query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
        $result = $conn->query($query);
        
        if($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            $_SESSION['admin_id'] = $admin['id_admin'];
            $_SESSION['admin_name'] = $admin['nama_lengkap'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: admin/dashboard_admin.php');
            exit();
        } else {
            $error = 'Username atau password admin salah!';
        }
    } else {
        // Login user (anggota)
        // Perbaikan: gunakan email, bukan user_email, dan hapus kelas
        $query = "SELECT * FROM anggota WHERE username = '$username' AND password = '$password' AND status = 'Aktif'";
        $result = $conn->query($query);
        
        if($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id_anggota'];
            $_SESSION['user_name'] = $user['nama_lengkap'];
            $_SESSION['user_email'] = $user['email']; // perbaikan
            $_SESSION['user_telepon'] = $user['no_telepon']; // tambah jika perlu
            header('Location: user/dashboard_user.php');
            exit();
        } else {
            $error = 'Username atau password salah, atau akun tidak aktif!';
        }
    }
}
?>

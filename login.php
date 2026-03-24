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
        $query = "SELECT * FROM anggota WHERE username = '$username' AND password = '$password' AND status = 'Aktif'";
        $result = $conn->query($query);
        
        if($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id_anggota'];
            $_SESSION['user_name'] = $user['nama_lengkap'];
            $_SESSION['user_email'] = $user['email']; // Perbaiki field email
            $_SESSION['user_telepon'] = $user['no_telepon']; // Tambahkan jika ada
            header('Location: user/dashboard_user.php');
            exit();
        } else {
            $error = 'Username atau password salah, atau akun tidak aktif!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Urban Library</title>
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
            --shadow: 0 10px 30px rgba(44, 24, 16, 0.1);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(44, 24, 16, 0.8), rgba(44, 24, 16, 0.8)), 
                        url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background-color: rgba(245, 241, 232, 0.95);
            border-radius: 20px;
            box-shadow: var(--shadow);
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            animation: slideUp 0.8s ease-out;
        }
        
        .login-left {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-right {
            padding: 50px;
        }
        
        .library-logo {
            font-family: 'Cinzel', serif;
            font-size: 3rem;
            color: var(--secondary-color);
            text-align: center;
            margin-bottom: 30px;
        }
        
        .welcome-text {
            text-align: center;
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 30px;
        }
        
        .login-form {
            max-width: 400px;
            margin: 0 auto;
        }
        
        .form-title {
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
        
        .login-type-selector {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
            border-radius: 50px;
            overflow: hidden;
            background-color: rgba(139, 115, 85, 0.1);
            padding: 5px;
            max-width: 300px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .login-type-btn {
            flex: 1;
            text-align: center;
            padding: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 50px;
            font-weight: 500;
        }
        
        .login-type-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-login {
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
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 115, 85, 0.3);
        }
        
        .btn-secondary-custom {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .btn-secondary-custom:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary-custom {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 115, 85, 0.3);
            color: white;
        }
        
        .register-link {
            text-align: center;
            margin-top: 25px;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        
        .feature-list li:before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--secondary-color);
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
        
        .error-message {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        
        .back-to-home {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-to-home a {
            color: var(--primary-color);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-to-home a:hover {
            color: var(--accent-color);
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .login-left {
                padding: 30px;
            }
            
            .login-right {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <div class="col-lg-6 d-none d-lg-block">
                <div class="login-left">
                    <h1 class="library-logo">Urban Library</h1>
                    <p class="welcome-text">Selamat datang di perpustakaan terbaik. Masuk untuk melanjutkan petualangan membaca Anda.</p>
                    
                    <ul class="feature-list">
                        <li>Akses ke ribuan buku</li>
                        <li>Peminjaman buku online</li>
                        <li>Rekomendasi bacaan personal</li>
                        <li>Perpustakaan paling lengkap di BekaSwis</li>
                        <li>Notifikasi pengembalian buku</li>
                    </ul>
                    
                    <div class="mt-4 text-center">
                        <p><i class="fas fa-quote-left me-2"></i>Buku adalah jendela dunia, dan perpustakaan adalah rumah bagi semua jendela itu.<i class="fas fa-quote-right ms-2"></i></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="login-right">
                    <h2 class="form-title">Masuk ke Akun Anda</h2>
                    
                    <?php if($error): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="login-type-selector">
                        <div class="login-type-btn <?php echo $login_type == 'user' ? 'active' : ''; ?>" onclick="setLoginType('user')">
                            <i class="fas fa-user me-2"></i>Anggota
                        </div>
                        <div class="login-type-btn <?php echo $login_type == 'admin' ? 'active' : ''; ?>" onclick="setLoginType('admin')">
                            <i class="fas fa-user-shield me-2"></i>Admin
                        </div>
                    </div>
                    
                    <form method="POST" action="" class="login-form">
                        <input type="hidden" name="login_type" id="login_type" value="<?php echo $login_type; ?>">
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control form-control-custom" id="username" name="username" required placeholder="Masukkan username">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control form-control-custom" id="password" name="password" required placeholder="Masukkan password">
                                <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                                    <i class="fas fa-eye" id="password-icon"></i>
                                </span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </button>
                    </form>
                    
                    <!-- Dua tombol registrasi terpisah -->
                    <div class="register-link">
                        <p class="mb-2">Belum punya akun?</p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="register.php" class="btn btn-secondary-custom btn-sm">
                                <i class="fas fa-user me-1"></i> Daftar Anggota
                            </a>
                            <a href="register_admin.php" class="btn btn-secondary-custom btn-sm">
                                <i class="fas fa-user-shield me-1"></i> Daftar Admin
                            </a>
                        </div>
                        <div class="back-to-home">
                        <a href="index.php"><i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Utama</a>
                    </div>
                    </div>
                    </div>
    </div>
    
    <script>
        function setLoginType(type) {
            document.getElementById('login_type').value = type;
            
            // Update UI
            document.querySelectorAll('.login-type-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.querySelectorAll('.login-type-btn').forEach(btn => {
                if(btn.textContent.includes(type === 'user' ? 'Anggota' : 'Admin')) {
                    btn.classList.add('active');
                }
            });
        }
        
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const passwordIcon = document.getElementById('password-icon');
            
            if(passwordField.type === 'password') {
                passwordField.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordField.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }
        
        // Set login type dari URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const typeParam = urlParams.get('type');
        if(typeParam) {
            setLoginType(typeParam);
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
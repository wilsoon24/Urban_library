<?php
session_start();
if(isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
    if(isset($_SESSION['admin_id'])) {
        header('Location: admin/dashboard_admin.php');
    } else {
        header('Location: user/dashboard_user.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Library - Ayo Mulai Membaca</title>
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
            background-color: var(--light-color);
            color: var(--dark-color);
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        .hero-section {
            background: linear-gradient(rgba(44, 24, 16, 0.7), rgba(44, 24, 16, 0.7)), 
                        url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 3rem;
            background: rgba(245, 241, 232, 0.9);
            border-radius: 20px;
            box-shadow: var(--shadow);
            max-width: 800px;
            margin: 0 auto;
            animation: fadeInUp 1s ease-out;
        }
        
        .logo {
            font-family: 'Cinzel', serif;
            font-size: 4rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .tagline {
            font-size: 1.5rem;
            color: var(--dark-color);
            margin-bottom: 2rem;
            font-weight: 300;
            letter-spacing: 2px;
        }
        
        .btn-start {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            font-weight: 500;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(139, 115, 85, 0.3);
        }
        
        .btn-start:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(139, 115, 85, 0.4);
            color: white;
        }
        
        .features {
            padding: 80px 0;
            background-color: white;
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .feature-card {
            padding: 30px;
            border-radius: 15px;
            background: var(--light-color);
            height: 100%;
            transition: transform 0.3s ease;
            border: 1px solid rgba(139, 115, 85, 0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow);
        }
        
        .floating-books {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        
        .book {
            position: absolute;
            width: 60px;
            height: 80px;
            background: var(--secondary-color);
            border-radius: 5px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
            animation: float 20s infinite linear;
        }
        
        .book:nth-child(1) {
            top: 20%;
            left: 10%;
            background: linear-gradient(45deg, #8B7355, #C19A6B);
            animation-delay: 0s;
        }
        
        .book:nth-child(2) {
            top: 40%;
            right: 15%;
            background: linear-gradient(45deg, #2C1810, #5D4037);
            animation-delay: -5s;
        }
        
        .book:nth-child(3) {
            bottom: 30%;
            left: 20%;
            background: linear-gradient(45deg, #D4B996, #E8D5B5);
            animation-delay: -10s;
        }
        
        .book:nth-child(4) {
            top: 60%;
            right: 25%;
            background: linear-gradient(45deg, #8B7355, #A67C52);
            animation-delay: -15s;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
            100% {
                transform: translateY(0) rotate(360deg);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        footer {
            background-color: var(--dark-color);
            color: var(--light-color);
            padding: 40px 0;
            text-align: center;
        }
        
        .footer-logo {
            font-family: 'Cinzel', serif;
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        
        .copyright {
            border-top: 1px solid rgba(212, 185, 150, 0.3);
            padding-top: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="floating-books">
            <div class="book"></div>
            <div class="book"></div>
            <div class="book"></div>
            <div class="book"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="logo">Urban Library</h1>
                <p class="lead mb-4">
                    Selamat datang di Urban Library, perpustakaan digital dengan koleksi buku terlengkap. 
                    Jelajahi dunia pengetahuan, temukan inspirasi, dan mulai petualangan membaca Anda hari ini.
                </p>
                <a href="login.php" class="btn-start">
                    <i class="fas fa-book-open me-2"></i> Ayo Mulai Membaca
                </a>
            </div>
        </div>
    </div>
    
    <section class="features">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="mb-3" style="color: var(--primary-color); font-family: 'Cinzel', serif;">Kenapa Memilih Urban Library?</h2>
                    <p class="text-muted">Pengalaman membaca yang tak terlupakan menanti Anda</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Koleksi Lengkap</h4>
                        <p>Ribuan judul buku dari berbagai genre tersedia untuk memuaskan dahaga pengetahuan Anda.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Akses 24/7</h4>
                        <p>Perpustakaan digital yang selalu terbuka, kapan pun Anda ingin membaca.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Komunitas Pembaca</h4>
                        <p>Bergabung dengan komunitas pembaca yang aktif berbagi rekomendasi dan insight.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <div class="footer-logo">Urban Library</div>
            <p>Jl. in aja dulu  No. 123, Kota Bekaswis</p>
            <p>Email: info@urbanlibrary.com | Telp: 081525943239 </p>
            <div class="copyright">
                <p>&copy; 2026 Urban Library. Made by Gustav maulana.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animasi untuk buku-buku yang melayang
        document.addEventListener('DOMContentLoaded', function() {
            const books = document.querySelectorAll('.book');
            books.forEach(book => {
                const randomX = Math.random() * 80 + 10;
                const randomY = Math.random() * 80 + 10;
                const randomDuration = Math.random() * 10 + 15;
                book.style.left = `${randomX}%`;
                book.style.top = `${randomY}%`;
                book.style.animationDuration = `${randomDuration}s`;
            });
        });
    </script>
</body>
</html>
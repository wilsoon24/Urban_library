<?php
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] != 'anggota') {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top user-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard_user.php">
            <i class="fas fa-book me-2"></i>Urban Library
            <span class="badge bg-info ms-2">Anggota</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_user.php' ? 'active' : ''; ?>" href="dashboard_user.php">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : ''; ?>" href="peminjaman.php">
                        <i class="fas fa-hand-holding me-1"></i>Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian.php' ? 'active' : ''; ?>" href="pengembalian.php">
                        <i class="fas fa-undo me-1"></i>Pengembalian
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-graduate me-1"></i><?php echo $_SESSION['nama_lengkap']; ?>
                        <small class="d-block d-lg-inline text-light">(<?php echo $_SESSION['nis']; ?>)</small>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i>Riwayat</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .user-navbar {
        background: linear-gradient(135deg, var(--primary-brown), var(--light-brown)) !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        padding: 12px 0;
    }
    
    .user-navbar .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--cream) !important;
    }
    
    .user-navbar .nav-link {
        color: var(--cream) !important;
        font-weight: 500;
        padding: 8px 15px;
        margin: 0 5px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .user-navbar .nav-link:hover,
    .user-navbar .nav-link.active {
        background: rgba(255, 255, 255, 0.15);
        color: var(--wood-light) !important;
    }
    
    .user-navbar .dropdown-menu {
        background: rgba(139, 69, 19, 0.98);
        border: 1px solid var(--wood-light);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }
    
    .user-navbar .dropdown-item {
        color: var(--cream);
        padding: 10px 20px;
        transition: all 0.3s ease;
    }
    
    .user-navbar .dropdown-item:hover {
        background: rgba(222, 184, 135, 0.2);
        color: var(--wood-light);
    }
    
    .user-navbar .dropdown-divider {
        border-color: var(--wood-light);
        opacity: 0.3;
    }
</style>
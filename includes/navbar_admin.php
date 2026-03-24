<?php
if (!isset($_SESSION['logged_in']) || $_SESSION['user_type'] != 'admin') {
    header('Location: ../login.php');
    exit();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top admin-navbar">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard_admin.php">
            <i class="fas fa-book me-2"></i>Urban Library
            <span class="badge bg-warning ms-2">Admin</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : ''; ?>" href="dashboard_admin.php">
                        <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array(basename($_SERVER['PHP_SELF']), ['buku.php', 'buku_create.php', 'buku_edit.php']) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-book me-1"></i>Kelola Buku
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="buku.php">Daftar Buku</a></li>
                        <li><a class="dropdown-item" href="buku_create.php">Tambah Buku</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array(basename($_SERVER['PHP_SELF']), ['transaksi.php', 'transaksi_create.php', 'transaksi_edit.php']) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-exchange-alt me-1"></i>Transaksi
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="transaksi.php">Daftar Transaksi</a></li>
                        <li><a class="dropdown-item" href="transaksi_create.php">Tambah Transaksi</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?php echo in_array(basename($_SERVER['PHP_SELF']), ['anggota.php', 'anggota_create.php', 'anggota_edit.php']) ? 'active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-users me-1"></i>Kelola Anggota
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="anggota.php">Daftar Anggota</a></li>
                        <li><a class="dropdown-item" href="anggota_create.php">Tambah Anggota</a></li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i><?php echo $_SESSION['nama_lengkap']; ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
    .admin-navbar {
        background: linear-gradient(135deg, var(--wood-dark), var(--dark-brown)) !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        padding: 12px 0;
    }
    
    .admin-navbar .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--wood-light) !important;
    }
    
    .admin-navbar .nav-link {
        color: var(--cream) !important;
        font-weight: 500;
        padding: 8px 15px;
        margin: 0 5px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .admin-navbar .nav-link:hover,
    .admin-navbar .nav-link.active {
        background: rgba(222, 184, 135, 0.2);
        color: var(--wood-light) !important;
    }
    
    .admin-navbar .dropdown-menu {
        background: rgba(93, 64, 55, 0.98);
        border: 1px solid var(--wood-light);
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        backdrop-filter: blur(10px);
    }
    
    .admin-navbar .dropdown-item {
        color: var(--cream);
        padding: 10px 20px;
        transition: all 0.3s ease;
    }
    
    .admin-navbar .dropdown-item:hover {
        background: rgba(222, 184, 135, 0.2);
        color: var(--wood-light);
    }
    
    .admin-navbar .dropdown-divider {
        border-color: var(--wood-light);
        opacity: 0.3;
    }
</style>
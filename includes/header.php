<?php
// Hapus session_start() karena sudah dipanggil di file lain
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($page_title)) {
    $page_title = 'Urban Library';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Urban Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Tambahan style untuk header jika diperlukan */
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
            background-color: #f9f7f3;
            color: var(--dark-color);
            min-height: 100vh;
        }
        
        .page-title {
            font-family: 'Cinzel', serif;
            color: var(--primary-color);
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
            margin-bottom: 30px;
        }
        
        .card-elegant {
            border: 1px solid rgba(139, 115, 85, 0.2);
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
            background-color: white;
        }
        
        .card-elegant:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(44, 24, 16, 0.15);
        }
        
        .btn-primary-custom {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            border: none;
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            background: linear-gradient(45deg, var(--accent-color), var(--primary-color));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 115, 85, 0.3);
        }
        
        .btn-secondary-custom {
            background: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 10px 25px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-secondary-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }
        
        .table-custom {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .table-custom thead {
            background: linear-gradient(45deg, var(--primary-color), var(--accent-color));
            color: white;
        }
        
        .table-custom th {
            border: none;
            padding: 15px;
            font-weight: 500;
        }
        
        .table-custom td {
            padding: 15px;
            border-bottom: 1px solid rgba(139, 115, 85, 0.1);
        }
        
        .table-custom tbody tr:hover {
            background-color: rgba(212, 185, 150, 0.1);
        }
        
        .alert-custom {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-control-custom {
            border: 1px solid rgba(139, 115, 85, 0.3);
            border-radius: 8px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control-custom:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(193, 154, 107, 0.2);
        }
        
        .badge-custom {
            padding: 6px 12px;
            border-radius: 50px;
            font-weight: 500;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--dark-color), #3D2B1F);
            color: white;
            min-height: 100vh;
            padding: 0;
            box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        }
        
        .sidebar-brand {
            padding: 25px 20px;
            text-align: center;
            background-color: rgba(44, 24, 16, 0.8);
            border-bottom: 1px solid rgba(212, 185, 150, 0.2);
        }
        
        .sidebar-brand h3 {
            font-family: 'Cinzel', serif;
            color: var(--secondary-color);
            margin: 0;
            font-size: 1.8rem;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-item {
            padding: 0;
        }
        
        .sidebar-link {
            display: block;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .sidebar-link:hover {
            background-color: rgba(212, 185, 150, 0.1);
            color: white;
            border-left: 4px solid var(--accent-color);
        }
        
        .sidebar-link.active {
            background-color: rgba(212, 185, 150, 0.15);
            color: white;
            border-left: 4px solid var(--accent-color);
        }
        
        .sidebar-link i {
            width: 25px;
            margin-right: 10px;
        }
        
        .main-content {
            padding: 30px;
        }
        
        .stat-card {
            border-radius: 15px;
            padding: 25px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card:nth-child(1) {
            background: linear-gradient(45deg, #8B7355, #C19A6B);
        }
        
        .stat-card:nth-child(2) {
            background: linear-gradient(45deg, #2C1810, #5D4037);
        }
        
        .stat-card:nth-child(3) {
            background: linear-gradient(45deg, #D4B996, #A67C52);
        }
        
        .stat-card:nth-child(4) {
            background: linear-gradient(45deg, #5D4037, #8B7355);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        .pagination-custom .page-link {
            color: var(--primary-color);
            border: 1px solid rgba(139, 115, 85, 0.3);
            margin: 0 3px;
            border-radius: 8px;
        }
        
        .pagination-custom .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .pagination-custom .page-link:hover {
            background-color: rgba(139, 115, 85, 0.1);
        }
    </style>
</head>
<body>
    <!-- Hapus baris include navbar karena tidak ada file tersebut -->
    <div class="container-fluid">
        <div class="row">
            <?php if (isset($_SESSION['admin_id']) || isset($_SESSION['user_id'])): ?>
                <div class="col-lg-2 col-md-3 sidebar d-none d-md-block">
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <div class="sidebar-brand">
                            <h3><i class="fas fa-book"></i> Urban Library</h3>
                            <p class="mb-0 small">Admin Panel</p>
                        </div>
                        <div class="sidebar-menu">
                            <div class="sidebar-item">
                                <a href="dashboard_admin.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_admin.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="buku.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'buku.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-book"></i> Kelola Buku
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="transaksi.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'transaksi.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-exchange-alt"></i> Transaksi
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="anggota.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'anggota.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-users"></i> Kelola Anggota
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="../logout.php" class="sidebar-link">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php elseif (isset($_SESSION['user_id'])): ?>
                        <div class="sidebar-brand">
                            <h3><i class="fas fa-book"></i> Urban Library</h3>
                            <p class="mb-0 small">Member Area</p>
                        </div>
                        <div class="sidebar-menu">
                            <div class="sidebar-item">
                                <a href="dashboard_user.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard_user.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-tachometer-alt"></i> Dashboard
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="peminjaman.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'peminjaman.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-book-reader"></i> Peminjaman Buku
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="pengembalian.php" class="sidebar-link <?php echo basename($_SERVER['PHP_SELF']) == 'pengembalian.php' ? 'active' : ''; ?>">
                                    <i class="fas fa-book"></i> Pengembalian Buku
                                </a>
                            </div>
                            <div class="sidebar-item">
                                <a href="../logout.php" class="sidebar-link">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-10 col-md-9 ms-sm-auto main-content">
            <?php else: ?>
                <div class="col-12">
            <?php endif; ?>
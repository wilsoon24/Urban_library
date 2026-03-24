<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Ambil ID anggota dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0) {
    $_SESSION['error'] = 'ID anggota tidak valid!';
    header('Location: anggota.php');
    exit();
}

// Cek apakah anggota ada
$check = $conn->query("SELECT * FROM anggota WHERE id_anggota = $id");
if($check->num_rows == 0) {
    $_SESSION['error'] = 'Anggota tidak ditemukan!';
    header('Location: anggota.php');
    exit();
}

// Ambil data anggota untuk pesan
$anggota = $check->fetch_assoc();

// Cek apakah anggota sedang meminjam buku
$check_peminjaman = $conn->query("SELECT COUNT(*) as total FROM transaksi WHERE id_anggota = $id AND status = 'Dipinjam'");
$jumlah_pinjam = $check_peminjaman->fetch_assoc()['total'];
if($jumlah_pinjam > 0) {
    $_SESSION['error'] = "Anggota tidak dapat dihapus karena masih memiliki $jumlah_pinjam buku yang dipinjam!";
    header('Location: anggota.php');
    exit();
}

// Mulai transaksi
$conn->begin_transaction();

try {
    // Hapus semua transaksi terkait anggota ini (riwayat)
    $conn->query("DELETE FROM transaksi WHERE id_anggota = $id");
    
    // Hapus anggota
    $conn->query("DELETE FROM anggota WHERE id_anggota = $id");
    
    // Commit transaksi
    $conn->commit();
    
    $_SESSION['success'] = 'Anggota "' . htmlspecialchars($anggota['nama_lengkap']) . '" berhasil dihapus!';
    
} catch (Exception $e) {
    // Rollback jika ada error
    $conn->rollback();
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus anggota: ' . $e->getMessage();
}

header('Location: anggota.php');
exit();
?>
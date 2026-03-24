<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login sebagai admin
if(!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

// Ambil ID transaksi dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0) {
    $_SESSION['error'] = 'ID transaksi tidak valid!';
    header('Location: transaksi.php');
    exit();
}

// Cek apakah transaksi ada
$check = $conn->query("SELECT * FROM transaksi WHERE id_transaksi = $id");
if($check->num_rows == 0) {
    $_SESSION['error'] = 'Transaksi tidak ditemukan!';
    header('Location: transaksi.php');
    exit();
}

// Ambil data transaksi
$transaksi = $check->fetch_assoc();

// Mulai transaksi
$conn->begin_transaction();

try {
    // Jika status masih dipinjam, kembalikan stok buku
    if($transaksi['status'] == 'Dipinjam') {
        $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$transaksi['id_buku']}");
    }
    
    // Hapus transaksi
    $conn->query("DELETE FROM transaksi WHERE id_transaksi = $id");
    
    // Commit transaksi
    $conn->commit();
    
    $_SESSION['success'] = 'Transaksi berhasil dihapus!';
    if($transaksi['status'] == 'Dipinjam') {
        $_SESSION['success'] .= ' Stok buku telah dikembalikan.';
    }
    
} catch (Exception $e) {
    // Rollback jika ada error
    $conn->rollback();
    $_SESSION['error'] = 'Terjadi kesalahan saat menghapus transaksi: ' . $e->getMessage();
}

header('Location: transaksi.php');
exit();
?>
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

$transaksi = $check->fetch_assoc();

// Cek apakah buku sudah dikembalikan
if($transaksi['status'] != 'Dipinjam') {
    $_SESSION['error'] = 'Buku sudah dikembalikan!';
    header('Location: transaksi.php');
    exit();
}

// Hitung denda jika terlambat
$denda = 0;
$tgl_kembali = new DateTime($transaksi['tanggal_kembali']);
$tgl_sekarang = new DateTime();

if($tgl_sekarang > $tgl_kembali) {
    $selisih = $tgl_sekarang->diff($tgl_kembali)->days;
    $denda = $selisih * 5000; // Denda Rp 5.000 per hari
}

// Mulai transaksi
$conn->begin_transaction();

try {
    // Update transaksi
    $conn->query("UPDATE transaksi SET 
                  tanggal_dikembalikan = CURDATE(),
                  status = 'Dikembalikan',
                  denda = $denda
                  WHERE id_transaksi = $id");
    
    // Kembalikan stok buku
    $conn->query("UPDATE buku SET stok = stok + 1 WHERE id_buku = {$transaksi['id_buku']}");
    
    // Commit transaksi
    $conn->commit();
    
    $pesan_sukses = 'Buku berhasil dikembalikan!';
    if($denda > 0) {
        $pesan_sukses .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
    }
    $_SESSION['success'] = $pesan_sukses;
    
} catch (Exception $e) {
    // Rollback jika ada error
    $conn->rollback();
    $_SESSION['error'] = 'Terjadi kesalahan saat mengembalikan buku: ' . $e->getMessage();
}

header('Location: transaksi.php');
exit();
?>
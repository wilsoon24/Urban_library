<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../login.php?type=admin');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    $_SESSION['error'] = 'ID buku tidak valid!';
    header('Location: buku.php');
    exit();
}

// Cek apakah buku ada
$stmt = $conn->prepare("SELECT * FROM buku WHERE id_buku = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $_SESSION['error'] = 'Buku tidak ditemukan!';
    header('Location: buku.php');
    exit();
}

$buku = $result->fetch_assoc();
$stmt->close();

// Cek apakah buku sedang dipinjam
$stmt = $conn->prepare("SELECT id_transaksi FROM transaksi WHERE id_buku = ? AND status = 'Dipinjam'");
$stmt->bind_param("i", $id);
$stmt->execute();
$cekPinjam = $stmt->get_result();

if ($cekPinjam->num_rows > 0) {
    $_SESSION['error'] = 'Buku tidak dapat dihapus karena sedang dipinjam!';
    header('Location: buku.php');
    exit();
}
$stmt->close();

$conn->begin_transaction();
try {
    // Hapus transaksi terkait (riwayat)
    $stmt1 = $conn->prepare("DELETE FROM transaksi WHERE id_buku = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Hapus buku
    $stmt2 = $conn->prepare("DELETE FROM buku WHERE id_buku = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();

    $conn->commit();
    $_SESSION['success'] = 'Buku "' . htmlspecialchars($buku['judul']) . '" berhasil dihapus!';
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = 'Terjadi kesalahan: ' . $e->getMessage();
}

header('Location: buku.php');
exit();
?>
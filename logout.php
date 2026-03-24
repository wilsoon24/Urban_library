<?php
session_start();

// Set pesan sukses logout (akan ditampilkan di halaman login)
$_SESSION['success'] = 'Anda berhasil logout. Terima kasih telah mengunjungi Urban Library.';

// Hapus semua session
session_destroy();

// Redirect ke halaman login
header('Location: login.php');
exit();
?>
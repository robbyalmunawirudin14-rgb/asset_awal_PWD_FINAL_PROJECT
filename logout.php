<?php
// logout.php - LOGOUT HANDLER
require_once 'config.php';

// Simpan username untuk pesan
$username = $_SESSION['username'] ?? '';

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke login page dengan pesan
header('Location: login.php?message=Logout+berhasil.+Sampai+Jumpa+' . urlencode($username));
exit();
?>
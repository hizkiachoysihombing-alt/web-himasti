<?php
// admin/cek-login.php
// File ini wajib di-include di setiap halaman admin untuk proteksi

// Mulai session jika belum
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: " . BASE_URL . "admin/login.php");
    exit;
}
?>
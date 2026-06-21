<?php
// reset_password.php
require_once 'config/database.php';

// Generate password hash baru untuk admin
$password_baru = 'admin123';
$hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

// Update password di database
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@himasti.ac.id'");
$stmt->execute([$hash_baru]);

echo "<h1>✅ Password Berhasil Di-reset!</h1>";
echo "<p><strong>Email:</strong> admin@himasti.ac.id</p>";
echo "<p><strong>Password Baru:</strong> admin123</p>";
echo "<p><strong>Hash Baru:</strong> " . $hash_baru . "</p>";
echo "<hr>";
echo "<p>Silakan coba login sekarang dengan password: <strong>admin123</strong></p>";
echo "<p><a href='admin/login.php'>→ Ke Halaman Login</a></p>";
?>
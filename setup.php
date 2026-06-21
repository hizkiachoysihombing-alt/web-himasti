<?php
// setup.php - File untuk setup user dengan password hash yang BENAR
require_once 'config/database.php';

echo "<h1>🔧 Setup User Admin & Editor</h1>";
echo "<hr>";

try {
    // Hapus user lama
    $pdo->exec("DELETE FROM users");
    $pdo->exec("ALTER TABLE users AUTO_INCREMENT = 1");
    echo "✅ User lama dihapus<br>";
    
    // Generate hash yang BENAR menggunakan password_hash()
    $admin_password = 'admin123';
    $editor_password = 'editor123';
    
    $admin_hash = password_hash($admin_password, PASSWORD_DEFAULT);
    $editor_hash = password_hash($editor_password, PASSWORD_DEFAULT);
    
    echo "✅ Hash admin123: " . $admin_hash . "<br>";
    echo "✅ Hash editor123: " . $editor_hash . "<br><hr>";
    
    // Insert user baru dengan hash yang BENAR
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
    
    $stmt->execute(['Admin Himasti', 'admin@himasti.del.ac.id', $admin_hash, 'super_admin']);
    echo "✅ User Admin berhasil dibuat!<br>";
    
    $stmt->execute(['Staff Humas', 'humas@himasti.del.ac.id', $editor_hash, 'editor']);
    echo "✅ User Editor berhasil dibuat!<br>";
    
    echo "<hr>";
    echo "<h2>🎉 SELESAI!</h2>";
    echo "<p><strong>Informasi Login:</strong></p>";
    echo "<ul>";
    echo "<li>👤 <strong>Admin:</strong> admin@himasti.del.ac.id / admin123</li>";
    echo "<li>👤 <strong>Editor:</strong> humas@himasti.del.ac.id / editor123</li>";
    echo "</ul>";
    echo "<p style='color:red;'><strong>⚠️ PENTING: HAPUS file setup.php ini setelah selesai!</strong></p>";
    echo "<p><a href='admin/login.php' style='background:#800000;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;'>→ Ke Halaman Login</a></p>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
<?php
require_once __DIR__ . '/../cek-login.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

$id = $_GET['id'] ?? 0;

try {
    $stmt = $pdo->prepare("SELECT photo FROM lecturers WHERE id = ?");
    $stmt->execute([$id]);
    $dosen = $stmt->fetch();
    
    if ($dosen) {
        // Hapus foto
        if (!empty($dosen['photo']) && file_exists(__DIR__ . '/../../assets/uploads/' . $dosen['photo'])) {
            unlink(__DIR__ . '/../../assets/uploads/' . $dosen['photo']);
        }
        
        // Hapus data
        $pdo->prepare("DELETE FROM lecturers WHERE id = ?")->execute([$id]);
    }
    
    header("Location: index.php?msg=Dosen berhasil dihapus");
    exit;
} catch (PDOException $e) {
    header("Location: index.php?error=" . urlencode($e->getMessage()));
}
?>
<?php
require_once '../cek-login.php';
require_once '../config/database.php';

$page_title = "Edit Program";
$error = '';

$id = $_GET['id'] ?? 0;

// Ambil data program
try {
    $stmt = $pdo->prepare("SELECT * FROM program_unggulan WHERE id = ?");
    $stmt->execute([$id]);
    $program = $stmt->fetch();
    
    if (!$program) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $volume = !empty($_POST['volume']) ? trim($_POST['volume']) : null;
    $tanggal = !empty($_POST['tanggal']) ? $_POST['tanggal'] : null;
    $deskripsi = trim($_POST['deskripsi']);
    $icon = $_POST['icon'] ?? 'bi-star';
    $urutan = $_POST['urutan'] ?? 0;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE program_unggulan 
            SET judul=?, volume=?, tanggal=?, deskripsi=?, icon=?, urutan=?
            WHERE id=?
        ");
        $stmt->execute([$judul, $volume, $tanggal, $deskripsi, $icon, $urutan, $id]);
        
        header("Location: index.php?msg=Program berhasil diupdate");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}

include '../includes/header-admin.php';
include '../includes/sidebar-admin.php';
?>

<div class="top-bar">
    <h4 class="mb-0">Edit Program Unggulan</h4>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" class="card">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label">Judul Program <span class="text-danger">*</span></label>
            <input type="text" name="judul" class="form-control" required 
                   value="<?= htmlspecialchars($program['judul']) ?>">
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Volume/Part</label>
                <input type="text" name="volume" class="form-control" 
                       value="<?= htmlspecialchars($program['volume'] ?? '') ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" 
                       value="<?= $program['tanggal'] ?>">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Icon</label>
                <select name="icon" class="form-select">
                    <option value="bi-star" <?= $program['icon'] == 'bi-star' ? 'selected' : '' ?>>⭐ Star</option>
                    <option value="bi-code-slash" <?= $program['icon'] == 'bi-code-slash' ? 'selected' : '' ?>>💻 Code</option>
                    <option value="bi-trophy" <?= $program['icon'] == 'bi-trophy' ? 'selected' : '' ?>>🏆 Trophy</option>
                    <option value="bi-people" <?= $program['icon'] == 'bi-people' ? 'selected' : '' ?>>👥 People</option>
                    <option value="bi-heart" <?= $program['icon'] == 'bi-heart' ? 'selected' : '' ?>>❤️ Heart</option>
                    <option value="bi-mic" <?= $program['icon'] == 'bi-mic' ? 'selected' : '' ?>>🎤 Mic</option>
                    <option value="bi-bar-chart" <?= $program['icon'] == 'bi-bar-chart' ? 'selected' : '' ?>>📊 Chart</option>
                    <option value="bi-cup-hot" <?= $program['icon'] == 'bi-cup-hot' ? 'selected' : '' ?>>🏀 Cup</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Urutan</label>
            <input type="number" name="urutan" class="form-control" 
                   value="<?= $program['urutan'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
            <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($program['deskripsi']) ?></textarea>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Update
        </button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php include '../includes/footer-admin.php'; ?>
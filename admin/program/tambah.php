<?php
require_once '../cek-login.php';
require_once '../config/database.php';

$page_title = "Tambah Program";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']);
    $volume = !empty($_POST['volume']) ? trim($_POST['volume']) : null;
    $tanggal = !empty($_POST['tanggal']) ? $_POST['tanggal'] : null;
    $deskripsi = trim($_POST['deskripsi']);
    $icon = $_POST['icon'] ?? 'bi-star';
    $urutan = $_POST['urutan'] ?? 0;
    
    if (empty($error)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO program_unggulan (judul, volume, tanggal, deskripsi, icon, urutan)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$judul, $volume, $tanggal, $deskripsi, $icon, $urutan]);
            
            header("Location: index.php?msg=Program berhasil ditambahkan");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan: " . $e->getMessage();
        }
    }
}

include '../includes/header-admin.php';
include '../includes/sidebar-admin.php';
?>

<div class="top-bar">
    <h4 class="mb-0">Tambah Program Unggulan</h4>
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
                   placeholder="Contoh: HIMASTI Datathon">
            <small class="text-muted">Program dengan judul sama akan dikelompokkan</small>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Volume/Part</label>
                <input type="text" name="volume" class="form-control" 
                       placeholder="Contoh: Jilid 1, Part 2">
                <small class="text-muted">Opsional</small>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control">
                <small class="text-muted">Opsional</small>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Icon</label>
                <select name="icon" class="form-select">
                    <option value="bi-star">⭐ Star</option>
                    <option value="bi-code-slash">💻 Code</option>
                    <option value="bi-trophy">🏆 Trophy</option>
                    <option value="bi-people">👥 People</option>
                    <option value="bi-heart">❤️ Heart</option>
                    <option value="bi-mic">🎤 Mic</option>
                    <option value="bi-bar-chart">📊 Chart</option>
                    <option value="bi-cup-hot">🏀 Cup</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Urutan</label>
            <input type="number" name="urutan" class="form-control" value="0">
            <small class="text-muted">Urutan tampilan (0 = paling atas)</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
            <textarea name="deskripsi" class="form-control" rows="4" required 
                      placeholder="Jelaskan tentang program ini..."></textarea>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </div>
</form>

<?php include '../includes/footer-admin.php'; ?>
<?php
require_once __DIR__ . '/../cek-login.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

$page_title = "Edit Dosen";
$error = '';
$id = $_GET['id'] ?? 0;

// Ambil data dosen
try {
    $stmt = $pdo->prepare("SELECT * FROM lecturers WHERE id = ?");
    $stmt->execute([$id]);
    $dosen = $stmt->fetch();
    
    if (!$dosen) {
        header("Location: index.php");
        exit;
    }
} catch (PDOException $e) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $title_front = trim($_POST['title_front']);
    $title_behind = trim($_POST['title_behind']);
    $nidn = trim($_POST['nidn']);
    $position = trim($_POST['position']);
    $education = trim($_POST['education']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $specialization = trim($_POST['specialization']);
    $expertise = trim($_POST['expertise']);
    $google_scholar = trim($_POST['google_scholar']);
    $orcid = trim($_POST['orcid']);
    $website = trim($_POST['website']);
    $description = trim($_POST['description']);
    $sort_order = $_POST['sort_order'] ?? 0;
    
    // Upload foto baru (jika ada)
    $photo_name = $dosen['photo'];
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            // Hapus foto lama
            if ($dosen['photo'] && file_exists(__DIR__ . '/../../assets/uploads/' . $dosen['photo'])) {
                unlink(__DIR__ . '/../../assets/uploads/' . $dosen['photo']);
            }
            
            $photo_name = 'dosen_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['photo']['tmp_name'], __DIR__ . '/../../assets/uploads/' . $photo_name);
        }
    }
    
    try {
        $stmt = $pdo->prepare("
            UPDATE lecturers 
            SET name=?, title_front=?, title_behind=?, nidn=?, position=?, education=?, 
                email=?, phone=?, photo=?, specialization=?, expertise=?, 
                google_scholar=?, orcid=?, website=?, description=?, sort_order=?
            WHERE id=?
        ");
        $stmt->execute([
            $name, $title_front, $title_behind, $nidn, $position, $education, 
            $email, $phone, $photo_name, $specialization, $expertise, 
            $google_scholar, $orcid, $website, $description, $sort_order, $id
        ]);
        
        header("Location: index.php?msg=Dosen berhasil diupdate");
        exit;
    } catch (PDOException $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}

include __DIR__ . '/../includes/header-admin.php';
include __DIR__ . '/../includes/sidebar-admin.php';
?>

<div class="top-bar">
    <h4>✏️ Edit Dosen</h4>
    <a href="index.php" class="btn btn-secondary">← Kembali</a>
</div>

<?php if ($error): ?>
    <div class="alert alert-danger">❌ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">📋 Informasi Dasar</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label class="form-label">Gelar Depan</label>
                    <input type="text" name="title_front" class="form-control" 
                           value="<?= htmlspecialchars($dosen['title_front'] ?? '') ?>" 
                           placeholder="Contoh: Dr., Prof.">
                </div>
                <div class="col-md-8 mb-4">
                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required 
                           value="<?= htmlspecialchars($dosen['name']) ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Gelar Belakang</label>
                    <input type="text" name="title_behind" class="form-control" 
                           value="<?= htmlspecialchars($dosen['title_behind'] ?? '') ?>" 
                           placeholder="Contoh: M.Kom., Ph.D.">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">NIDN</label>
                    <input type="text" name="nidn" class="form-control" 
                           value="<?= htmlspecialchars($dosen['nidn'] ?? '') ?>" 
                           placeholder="Contoh: 0101018501">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Jabatan</label>
                    <input type="text" name="position" class="form-control" 
                           value="<?= htmlspecialchars($dosen['position'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Pendidikan Terakhir</label>
                    <input type="text" name="education" class="form-control" 
                           value="<?= htmlspecialchars($dosen['education'] ?? '') ?>">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= htmlspecialchars($dosen['email'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" 
                           value="<?= htmlspecialchars($dosen['phone'] ?? '') ?>">
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">🎓 Keahlian & Akademik</h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Bidang Keahlian (Spesialisasi)</label>
                    <input type="text" name="specialization" class="form-control" 
                           value="<?= htmlspecialchars($dosen['specialization'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Expertise (Multi, pisahkan dengan koma)</label>
                    <input type="text" name="expertise" class="form-control" 
                           value="<?= htmlspecialchars($dosen['expertise'] ?? '') ?>"
                           placeholder="Contoh: AI, Machine Learning, Data Science">
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <label class="form-label">Google Scholar</label>
                    <input type="url" name="google_scholar" class="form-control" 
                           value="<?= htmlspecialchars($dosen['google_scholar'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-4">
                    <label class="form-label">ORCID</label>
                    <input type="url" name="orcid" class="form-control" 
                           value="<?= htmlspecialchars($dosen['orcid'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-4">
                    <label class="form-label">Website Personal</label>
                    <input type="url" name="website" class="form-control" 
                           value="<?= htmlspecialchars($dosen['website'] ?? '') ?>">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Deskripsi Singkat</label>
                <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($dosen['description'] ?? '') ?></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label">Urutan Tampilan</label>
                    <input type="number" name="sort_order" class="form-control" 
                           value="<?= $dosen['sort_order'] ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Foto Saat Ini</label><br>
                    <?php if (!empty($dosen['photo'])): ?>
                        <img src="../../assets/uploads/<?= htmlspecialchars($dosen['photo']) ?>" 
                             style="max-height: 150px; border-radius: 10px;">
                    <?php else: ?>
                        <p class="text-muted">Tidak ada foto</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label">Ganti Foto (opsional)</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                <small class="form-text">Format: JPG, PNG (Max 2MB). Kosongkan jika tidak ingin mengganti.</small>
            </div>
            
            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary"> Update</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer-admin.php'; ?>
<?php
// admin/profil/index.php
require_once __DIR__ . '/../cek-login.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

cek_editor();

$error = '';
$success = '';

// === AMBIL SEMUA DATA PROFIL DARI DATABASE ===
try {
    $stmt = $pdo->query("SELECT key_name, value FROM profile_settings");
    $profile = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $profile[$row['key_name']] = $row['value'];
    }
} catch (PDOException $e) {
    $profile = [];
    $error = "Gagal mengambil data: " . $e->getMessage();
}

// === PROSES FORM SUBMIT ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Daftar field yang akan disimpan
    $fields = [
        'nama_organisasi', 'tagline', 'visi', 'misi', 'sejarah', 'tentang',
        'email', 'telepon', 'alamat',
        'facebook', 'instagram', 'twitter', 'youtube'
    ];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("
            INSERT INTO profile_settings (key_name, value, updated_at) 
            VALUES (?, ?, NOW())
            ON DUPLICATE KEY UPDATE value = VALUES(value), updated_at = NOW()
        ");
        
        // Simpan semua field text
        foreach ($fields as $field) {
            $value = trim($_POST[$field] ?? '');
            $stmt->execute([$field, $value]);
        }
        
        // === HANDLE UPLOAD LOGO ===
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $max_size = 2 * 1024 * 1024; // 2MB
            
            if (!in_array($ext, $allowed)) {
                throw new Exception("Format logo tidak didukung. Gunakan: JPG, PNG, GIF, SVG, atau WEBP");
            }
            
            if ($_FILES['logo']['size'] > $max_size) {
                throw new Exception("Ukuran logo maksimal 2MB");
            }
            
            $logo_name = 'logo-' . time() . '.' . $ext;
            $upload_dir = __DIR__ . '/../../assets/uploads';
            
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $upload_path = $upload_dir . '/' . $logo_name;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $upload_path)) {
                // Hapus logo lama jika ada
                if (!empty($profile['logo']) && file_exists($upload_dir . '/' . $profile['logo'])) {
                    unlink($upload_dir . '/' . $profile['logo']);
                }
                
                $stmt->execute(['logo', $logo_name]);
            }
        }
        
        // === HANDLE UPLOAD BANNER ===
        if (isset($_FILES['banner']) && $_FILES['banner']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION));
            $max_size = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($ext, $allowed)) {
                throw new Exception("Format banner tidak didukung. Gunakan: JPG, PNG, GIF, atau WEBP");
            }
            
            if ($_FILES['banner']['size'] > $max_size) {
                throw new Exception("Ukuran banner maksimal 5MB");
            }
            
            $banner_name = 'banner-' . time() . '.' . $ext;
            $upload_dir = __DIR__ . '/../../assets/uploads';
            $upload_path = $upload_dir . '/' . $banner_name;
            
            if (move_uploaded_file($_FILES['banner']['tmp_name'], $upload_path)) {
                // Hapus banner lama jika ada
                if (!empty($profile['banner_image']) && file_exists($upload_dir . '/' . $profile['banner_image'])) {
                    unlink($upload_dir . '/' . $profile['banner_image']);
                }
                
                $stmt->execute(['banner_image', $banner_name]);
            }
        }
        
        $pdo->commit();
        $success = "Profil organisasi berhasil diperbarui!";
        
        // Refresh data setelah simpan
        $stmt = $pdo->query("SELECT key_name, value FROM profile_settings");
        $profile = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $profile[$row['key_name']] = $row['value'];
        }
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Gagal menyimpan ke database: " . $e->getMessage();
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $e->getMessage();
    }
}

$page_title = "Edit Profil Organisasi";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> - HIMASTI IT Del</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/web-himasti/admin/assets/css/admin.css">
    <style>
        .preview-container {
            margin-top: 10px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        .preview-container img {
            max-width: 200px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .preview-container .preview-logo {
            max-width: 120px;
        }
        .preview-label {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }
        .form-section {
            margin-bottom: 25px;
        }
        .form-section-title {
            font-size: 16px;
            font-weight: 600;
            color: #1a2a3a;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/sidebar-admin.php'; ?>
    
    <div class="main">
        <div class="top-bar">
            <h4><i class="fas fa-edit"></i> Edit Profil Organisasi</h4>
        </div>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?= htmlspecialchars($success) ?></span>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <!-- Informasi Dasar -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Dasar</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Nama Organisasi <span class="text-danger">*</span></label>
                            <input type="text" name="nama_organisasi" class="form-control" 
                                   value="<?= htmlspecialchars($profile['nama_organisasi'] ?? 'HIMASTI') ?>"
                                   placeholder="Contoh: HIMASTI">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Tagline</label>
                            <input type="text" name="tagline" class="form-control" 
                                   value="<?= htmlspecialchars($profile['tagline'] ?? '') ?>"
                                   placeholder="Contoh: Himpunan Mahasiswa Sarjana Informatika">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Logo Organisasi</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Format: JPG, PNG, GIF, SVG, WEBP. Maksimal 2MB</small>
                            
                            <?php if (!empty($profile['logo'])): ?>
                                <div class="preview-container">
                                    <img src="../../assets/uploads/<?= htmlspecialchars($profile['logo']) ?>" 
                                         alt="Logo" class="preview-logo"
                                         onerror="this.style.display='none'">
                                    <span class="preview-label">
                                        <i class="fas fa-image"></i> Logo saat ini: <?= htmlspecialchars($profile['logo']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Banner Website</label>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Format: JPG, PNG, GIF, WEBP. Maksimal 5MB</small>
                            
                            <?php if (!empty($profile['banner_image'])): ?>
                                <div class="preview-container">
                                    <img src="../../assets/uploads/<?= htmlspecialchars($profile['banner_image']) ?>" 
                                         alt="Banner"
                                         onerror="this.style.display='none'">
                                    <span class="preview-label">
                                        <i class="fas fa-image"></i> Banner saat ini: <?= htmlspecialchars($profile['banner_image']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Visi & Misi -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bullseye"></i> Visi & Misi</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label">Visi <span class="text-danger">*</span></label>
                        <textarea name="visi" class="form-control" rows="4" required placeholder="Tulis visi organisasi..."><?= htmlspecialchars($profile['visi'] ?? '') ?></textarea>
                        <small class="form-text text-muted">Visi organisasi HIMASTI</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Misi <span class="text-danger">*</span></label>
                        <textarea name="misi" class="form-control" rows="6" required placeholder="Tulis misi organisasi..."><?= htmlspecialchars($profile['misi'] ?? '') ?></textarea>
                        <small class="form-text text-muted">Pisahkan setiap poin misi dengan baris baru atau nomor (1., 2., 3., dst)</small>
                    </div>
                </div>
            </div>
            
            <!-- Tentang & Sejarah -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-book"></i> Tentang & Sejarah</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <label class="form-label">Tentang Kami</label>
                        <textarea name="tentang" class="form-control" rows="6" placeholder="Deskripsi singkat tentang HIMASTI..."><?= htmlspecialchars($profile['tentang'] ?? '') ?></textarea>
                        <small class="form-text text-muted">Deskripsi singkat tentang HIMASTI</small>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Sejarah</label>
                        <textarea name="sejarah" class="form-control" rows="6" placeholder="Sejarah berdirinya HIMASTI..."><?= htmlspecialchars($profile['sejarah'] ?? '') ?></textarea>
                        <small class="form-text text-muted">Sejarah berdirinya HIMASTI</small>
                    </div>
                </div>
            </div>
            
            <!-- Kontak -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-address-book"></i> Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= htmlspecialchars($profile['email'] ?? '') ?>"
                                   placeholder="contoh@del.ac.id">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label"><i class="fas fa-phone"></i> Telepon</label>
                            <input type="text" name="telepon" class="form-control" 
                                   value="<?= htmlspecialchars($profile['telepon'] ?? '') ?>"
                                   placeholder="0632-xxxxxx">
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                            <input type="text" name="alamat" class="form-control" 
                                   value="<?= htmlspecialchars($profile['alamat'] ?? '') ?>"
                                   placeholder="Institut Teknologi Del, Laguboti">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sosial Media -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-share-alt"></i> Sosial Media</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <label class="form-label"><i class="fab fa-facebook"></i> Facebook</label>
                            <input type="url" name="facebook" class="form-control" 
                                   value="<?= htmlspecialchars($profile['facebook'] ?? '') ?>"
                                   placeholder="https://facebook.com/himasti">
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label"><i class="fab fa-instagram"></i> Instagram</label>
                            <input type="text" name="instagram" class="form-control" 
                                   value="<?= htmlspecialchars($profile['instagram'] ?? '') ?>"
                                   placeholder="@himasti">
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label"><i class="fab fa-twitter"></i> Twitter</label>
                            <input type="url" name="twitter" class="form-control" 
                                   value="<?= htmlspecialchars($profile['twitter'] ?? '') ?>"
                                   placeholder="https://twitter.com/himasti">
                        </div>
                        <div class="col-md-3 mb-4">
                            <label class="form-label"><i class="fab fa-youtube"></i> YouTube</label>
                            <input type="url" name="youtube" class="form-control" 
                                   value="<?= htmlspecialchars($profile['youtube'] ?? '') ?>"
                                   placeholder="https://youtube.com/@himasti">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Simpan -->
            <div class="card">
                <div class="card-body text-center">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="../../index.php" target="_blank" class="btn btn-info btn-lg ms-2">
                        <i class="fas fa-eye"></i> Lihat Website
                    </a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
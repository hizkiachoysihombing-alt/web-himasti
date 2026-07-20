<?php
// admin/profil/index.php - Tema HIMASTI (Standalone)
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
        
        foreach ($fields as $field) {
            $value = trim($_POST[$field] ?? '');
            $stmt->execute([$field, $value]);
        }
        
        // Handle upload logo
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $max_size = 2 * 1024 * 1024;
            
            if (!in_array($ext, $allowed)) {
                throw new Exception("Format logo tidak didukung");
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
                if (!empty($profile['logo']) && file_exists($upload_dir . '/' . $profile['logo'])) {
                    unlink($upload_dir . '/' . $profile['logo']);
                }
                $stmt->execute(['logo', $logo_name]);
            }
        }
        
        // Handle upload banner
        if (isset($_FILES['banner']) && $_FILES['banner']['error'] === 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            $ext = strtolower(pathinfo($_FILES['banner']['name'], PATHINFO_EXTENSION));
            $max_size = 5 * 1024 * 1024;
            
            if (!in_array($ext, $allowed)) {
                throw new Exception("Format banner tidak didukung");
            }
            
            if ($_FILES['banner']['size'] > $max_size) {
                throw new Exception("Ukuran banner maksimal 5MB");
            }
            
            $banner_name = 'banner-' . time() . '.' . $ext;
            $upload_dir = __DIR__ . '/../../assets/uploads';
            $upload_path = $upload_dir . '/' . $banner_name;
            
            if (move_uploaded_file($_FILES['banner']['tmp_name'], $upload_path)) {
                if (!empty($profile['banner_image']) && file_exists($upload_dir . '/' . $profile['banner_image'])) {
                    unlink($upload_dir . '/' . $profile['banner_image']);
                }
                $stmt->execute(['banner_image', $banner_name]);
            }
        }
        
        $pdo->commit();
        $success = "Profil organisasi berhasil diperbarui!";
        
        // Refresh data
        $stmt = $pdo->query("SELECT key_name, value FROM profile_settings");
        $profile = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $profile[$row['key_name']] = $row['value'];
        }
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        $error = "Gagal menyimpan: " . $e->getMessage();
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Organisasi - HIMASTI IT Del</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f4f6f8; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1a2a3a;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        .sidebar-header h2 { 
            color: #ffffff; 
            font-size: 22px; 
            margin-bottom: 5px; 
            letter-spacing: 1px;
            font-weight: 700;
        }
        .sidebar-header p { color: #b0bec5; font-size: 12px; }
        
        .menu { list-style: none; padding: 20px 0; }
        .menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            font-size: 14px;
        }
        .menu li a i { width: 20px; text-align: center; }
        .menu li a:hover { 
            background: rgba(61, 90, 115, 0.3); 
            border-left-color: #4a90a4;
        }
        .menu li a.active { 
            background: #2c3e50; 
            border-left-color: #4a90a4;
        }
        .menu-divider {
            color: #7f8c8d;
            font-size: 11px;
            padding: 15px 20px 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        /* Main Content */
        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .header {
            background: white;
            padding: 20px 25px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .header h1 { 
            color: #1a2a3a; 
            font-size: 24px; 
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Buttons */
        .btn-primary {
            background: #1a2a3a;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-primary:hover { background: #2c3e50; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(26, 42, 58, 0.3); }
        
        .btn-info {
            background: #17a2b8;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-info:hover { background: #138496; transform: translateY(-2px); }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-danger { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        
        /* Content Card */
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .content-card h3 {
            color: #1a2a3a;
            font-size: 18px;
            margin-bottom: 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f4f6f8;
        }
        
        /* Form Elements */
        .form-group { margin-bottom: 25px; }
        .form-label {
            display: block;
            color: #1a2a3a;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .form-label .required { color: #dc3545; }
        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }
        .form-control:focus {
            outline: none;
            border-color: #4a90a4;
            box-shadow: 0 0 0 3px rgba(74, 144, 164, 0.1);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }
        .form-text {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #95a5a6;
        }
        
        /* Preview Image */
        .preview-container {
            margin-top: 10px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            display: inline-block;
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
        
        /* Grid Layout */
        .row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
        .col-md-3 { flex: 0 0 25%; max-width: 25%; padding: 0 15px; }
        .col-md-4 { flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; }
        .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; }
        
        /* Divider */
        hr {
            margin: 30px 0;
            border: 0;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Text Utilities */
        .text-danger { color: #dc3545 !important; }
        .text-muted { color: #95a5a6 !important; }
        .text-center { text-align: center; }
        .mt-3 { margin-top: 1rem !important; }
        .mb-4 { margin-bottom: 1.5rem !important; }
        .ms-2 { margin-left: 0.5rem !important; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            body { flex-direction: column; }
            .header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .col-md-3, .col-md-4, .col-md-6 { flex: 0 0 100%; max-width: 100%; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>HIMASTI</h2>
            <p>Himpunan Mahasiswa Sarjana Informatika</p>
        </div>
        <ul class="menu">
            <li><a href="../dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            
            <li class="menu-divider">Konten</li>
            <li><a href="../berita/index.php"><i class="fas fa-newspaper"></i> Kelola Berita</a></li>
            <li><a href="../agenda/index.php"><i class="fas fa-calendar-alt"></i> Kelola Agenda</a></li>
            <li><a href="../galeri/index.php"><i class="fas fa-images"></i> Kelola Galeri</a></li>
            
            <li class="menu-divider">Profil Organisasi</li>
            <li><a href="index.php" class="active"><i class="fas fa-edit"></i> Edit Profil</a></li>
            <li><a href="../pengurus/index.php"><i class="fas fa-users"></i> Kelola Pengurus</a></li>
            <li><a href="../program/index.php"><i class="fas fa-star"></i> Program Unggulan</a></li>
            
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin'): ?>
                <li class="menu-divider">Master Data (Admin Only)</li>
                <li><a href="../dosen/index.php"><i class="fas fa-chalkboard-teacher"></i> Kelola Dosen</a></li>
                <li><a href="../alumni/index.php"><i class="fas fa-user-graduate"></i> Kelola Alumni</a></li>
                <li><a href="../users/index.php"><i class="fas fa-user-cog"></i> Kelola User</a></li>
                <li><a href="../settings/index.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <?php endif; ?>
            
            <li class="menu-divider">Website</li>
            <li><a href="../../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>
            <li><a href="../../profil.php" target="_blank"><i class="fas fa-eye"></i> Halaman Profil</a></li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main">
        <div class="header">
            <h1><i class="fas fa-edit"></i> Edit Profil Organisasi</h1>
            <a href="../../profil.php" target="_blank" class="btn-info">
                <i class="fas fa-eye"></i> Lihat Profil Publik
            </a>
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
            <div class="content-card">
                <h3><i class="fas fa-info-circle"></i> Informasi Dasar</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nama Organisasi <span class="required">*</span></label>
                            <input type="text" name="nama_organisasi" class="form-control" 
                                   value="<?= htmlspecialchars($profile['nama_organisasi'] ?? 'HIMASTI') ?>"
                                   placeholder="Contoh: HIMASTI">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tagline</label>
                            <input type="text" name="tagline" class="form-control" 
                                   value="<?= htmlspecialchars($profile['tagline'] ?? '') ?>"
                                   placeholder="Contoh: Himpunan Mahasiswa Sarjana Informatika">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Logo Organisasi</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                            <small class="form-text">Format: JPG, PNG, GIF, SVG, WEBP. Maksimal 2MB</small>
                            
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
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Banner Website</label>
                            <input type="file" name="banner" class="form-control" accept="image/*">
                            <small class="form-text">Format: JPG, PNG, GIF, WEBP. Maksimal 5MB</small>
                            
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
            <div class="content-card">
                <h3><i class="fas fa-bullseye"></i> Visi & Misi</h3>
                
                <div class="form-group">
                    <label class="form-label">Visi <span class="required">*</span></label>
                    <textarea name="visi" class="form-control" rows="4" required 
                              placeholder="Tulis visi organisasi..."><?= htmlspecialchars($profile['visi'] ?? '') ?></textarea>
                    <small class="form-text">Visi organisasi HIMASTI</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Misi <span class="required">*</span></label>
                    <textarea name="misi" class="form-control" rows="6" required 
                              placeholder="Tulis misi organisasi..."><?= htmlspecialchars($profile['misi'] ?? '') ?></textarea>
                    <small class="form-text">Pisahkan setiap poin misi dengan baris baru atau nomor (1., 2., 3., dst)</small>
                </div>
            </div>
            
            <!-- Tentang & Sejarah -->
            <div class="content-card">
                <h3><i class="fas fa-book"></i> Tentang & Sejarah</h3>
                
                <div class="form-group">
                    <label class="form-label">Tentang Kami</label>
                    <textarea name="tentang" class="form-control" rows="6" 
                              placeholder="Deskripsi singkat tentang HIMASTI..."><?= htmlspecialchars($profile['tentang'] ?? '') ?></textarea>
                    <small class="form-text">Deskripsi singkat tentang HIMASTI</small>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Sejarah</label>
                    <textarea name="sejarah" class="form-control" rows="6" 
                              placeholder="Sejarah berdirinya HIMASTI..."><?= htmlspecialchars($profile['sejarah'] ?? '') ?></textarea>
                    <small class="form-text">Sejarah berdirinya HIMASTI</small>
                </div>
            </div>
            
            <!-- Kontak -->
            <div class="content-card">
                <h3><i class="fas fa-address-book"></i> Informasi Kontak</h3>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                            <input type="email" name="email" class="form-control" 
                                   value="<?= htmlspecialchars($profile['email'] ?? '') ?>"
                                   placeholder="contoh@del.ac.id">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-phone"></i> Telepon</label>
                            <input type="text" name="telepon" class="form-control" 
                                   value="<?= htmlspecialchars($profile['telepon'] ?? '') ?>"
                                   placeholder="0632-xxxxxx">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                            <input type="text" name="alamat" class="form-control" 
                                   value="<?= htmlspecialchars($profile['alamat'] ?? '') ?>"
                                   placeholder="Institut Teknologi Del, Laguboti">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sosial Media -->
            <div class="content-card">
                <h3><i class="fas fa-share-alt"></i> Sosial Media</h3>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-facebook"></i> Facebook</label>
                            <input type="url" name="facebook" class="form-control" 
                                   value="<?= htmlspecialchars($profile['facebook'] ?? '') ?>"
                                   placeholder="https://facebook.com/himasti">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-instagram"></i> Instagram</label>
                            <input type="text" name="instagram" class="form-control" 
                                   value="<?= htmlspecialchars($profile['instagram'] ?? '') ?>"
                                   placeholder="@himasti">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-twitter"></i> Twitter</label>
                            <input type="url" name="twitter" class="form-control" 
                                   value="<?= htmlspecialchars($profile['twitter'] ?? '') ?>"
                                   placeholder="https://twitter.com/himasti">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label"><i class="fab fa-youtube"></i> YouTube</label>
                            <input type="url" name="youtube" class="form-control" 
                                   value="<?= htmlspecialchars($profile['youtube'] ?? '') ?>"
                                   placeholder="https://youtube.com/@himasti">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Simpan -->
            <div class="content-card">
                <div class="text-center">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="../../index.php" target="_blank" class="btn-info ms-2">
                        <i class="fas fa-eye"></i> Lihat Website
                    </a>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
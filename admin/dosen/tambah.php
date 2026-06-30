<?php
require_once __DIR__ . '/../cek-login.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';

$page_title = "Tambah Dosen";
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form (gunakan ?? '' untuk hindari error undefined)
    $name = trim($_POST['name'] ?? '');
    $title_front = trim($_POST['title_front'] ?? '');
    $title_behind = trim($_POST['title_behind'] ?? '');
    $nidn = trim($_POST['nidn'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $education = trim($_POST['education'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // Mapping field form ke kolom database yang sesuai
    $research_interest = trim($_POST['specialization'] ?? ''); // Form name="specialization" -> DB column "research_interest"
    $expertise = trim($_POST['expertise'] ?? '');
    $google_scholar = trim($_POST['google_scholar'] ?? '');
    $orcid = trim($_POST['orcid'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $profile = trim($_POST['description'] ?? ''); // Form name="description" -> DB column "profile"
    
    $sort_order = (int)($_POST['sort_order'] ?? 0);
    
    // Validasi nama wajib diisi
    if (empty($name)) {
        $error = "Nama lengkap wajib diisi!";
    }
    
    // Upload foto
    $photo_name = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png'];
        $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $photo_name = 'dosen_' . time() . '.' . $ext;
            $upload_path = __DIR__ . '/../../assets/uploads/' . $photo_name;
            $uploads_dir = __DIR__ . '/../../assets/uploads';
            
            if (!file_exists($uploads_dir)) {
                mkdir($uploads_dir, 0777, true);
            }
            
            if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $error = "Gagal upload foto";
            }
        } else {
            $error = "Format foto tidak didukung (hanya JPG, PNG)";
        }
    }
    
    // Simpan ke database jika tidak ada error
    if (empty($error)) {
        try {
            // Perhatikan urutan kolom disesuaikan dengan database kamu
            $stmt = $pdo->prepare("
                INSERT INTO lecturers 
                (name, title_front, title_behind, nidn, position, education, email, phone, 
                 photo, expertise, research_interest, google_scholar, orcid, website, profile, sort_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([
                $name, $title_front, $title_behind, $nidn, $position, $education, 
                $email, $phone, $photo_name, $expertise, $research_interest, 
                $google_scholar, $orcid, $website, $profile, $sort_order
            ]);
            
            header("Location: index.php?msg=Dosen berhasil ditambahkan");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - HIMASTI IT Del</title>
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
        .header h1 { color: #1a2a3a; font-size: 24px; }
        .btn-secondary {
            background: #95a5a6;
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
        .btn-secondary:hover { background: #7f8c8d; transform: translateY(-2px); }
        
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
        .alert-danger { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }
        .alert-info { background: #d1ecf1; color: #0c5460; border-left: 4px solid #17a2b8; }
        
        /* Form Card */
        .form-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .form-card h3 {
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
        
        /* Buttons */
        .btn-primary {
            background: #1a2a3a;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary:hover { background: #2c3e50; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(26, 42, 58, 0.3); }
        
        /* Grid Layout */
        .row { display: flex; flex-wrap: wrap; margin: 0 -15px; }
        .col-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; }
        .col-md-4 { flex: 0 0 33.333%; max-width: 33.333%; padding: 0 15px; }
        .col-md-6 { flex: 0 0 50%; max-width: 50%; padding: 0 15px; }
        .col-md-8 { flex: 0 0 66.666%; max-width: 66.666%; padding: 0 15px; }
        
        /* Divider */
        hr {
            margin: 30px 0;
            border: 0;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Button Group */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f4f6f8;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            body { flex-direction: column; }
            .header { flex-direction: column; gap: 15px; align-items: flex-start; }
            .col-md-4, .col-md-6, .col-md-8, .col-6 { flex: 0 0 100%; max-width: 100%; }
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
            <li><a href="../profil/index.php"><i class="fas fa-edit"></i> Edit Profil</a></li>
            <li><a href="../pengurus/index.php"><i class="fas fa-users"></i> Kelola Pengurus</a></li>
            <li><a href="../program/index.php"><i class="fas fa-star"></i> Program Unggulan</a></li>
            
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin'): ?>
                <li class="menu-divider">Master Data (Admin Only)</li>
                <li><a href="index.php" class="active"><i class="fas fa-chalkboard-teacher"></i> Kelola Dosen</a></li>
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
            <h1><i class="fas fa-user-plus"></i> Tambah Dosen</h1>
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <div>
                <strong>Tips:</strong> Hanya <strong>Nama Lengkap</strong> yang wajib diisi. Field lainnya opsional.
            </div>
        </div>
        
        <form method="POST" enctype="multipart/form-data">
            <!-- Informasi Dasar -->
            <div class="form-card">
                <h3><i class="fas fa-id-card"></i> Informasi Dasar</h3>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Gelar Depan</label>
                            <input type="text" name="title_front" class="form-control" placeholder="Contoh: Dr., Prof.">
                            <small class="form-text">Opsional</small>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label">
                                Nama Lengkap <span class="required">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" required placeholder="Contoh: John Doe">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Gelar Belakang</label>
                            <input type="text" name="title_behind" class="form-control" placeholder="Contoh: M.Kom., Ph.D.">
                            <small class="form-text">Opsional</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">NIDN</label>
                            <input type="text" name="nidn" class="form-control" placeholder="Contoh: 0101018501">
                            <small class="form-text">Nomor Induk Dosen Nasional</small>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Jabatan</label>
                            <input type="text" name="position" class="form-control" placeholder="Contoh: Ketua Program Studi, Dosen">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Pendidikan Terakhir</label>
                            <input type="text" name="education" class="form-control" placeholder="Contoh: S3 Informatika">
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="contoh@del.ac.id">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="phone" class="form-control" placeholder="081234567890">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Keahlian & Akademik -->
            <div class="form-card">
                <h3><i class="fas fa-graduation-cap"></i> Keahlian & Akademik</h3>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Bidang Keahlian (Spesialisasi)</label>
                            <input type="text" name="specialization" class="form-control" placeholder="Contoh: Artificial Intelligence">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Expertise (Multi, pisahkan dengan koma)</label>
                            <input type="text" name="expertise" class="form-control" placeholder="Contoh: AI, Machine Learning, Data Science">
                            <small class="form-text">Pisahkan dengan koma untuk multiple expertise</small>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Google Scholar</label>
                            <input type="url" name="google_scholar" class="form-control" placeholder="https://scholar.google.com/...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">ORCID</label>
                            <input type="url" name="orcid" class="form-control" placeholder="https://orcid.org/...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Website Personal</label>
                            <input type="url" name="website" class="form-control" placeholder="https://...">
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Deskripsi singkat tentang dosen..."></textarea>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Urutan Tampilan</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                            <small class="form-text">Urutan tampilan (0 = paling atas)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Foto Dosen</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                            <small class="form-text">Format: JPG, PNG (Max 2MB)</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Button Group -->
            <div class="button-group">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Simpan Dosen
                </button>
                <a href="index.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>
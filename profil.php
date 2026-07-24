<?php
// profil.php - Halaman Profil HIMASTI (Sepenuhnya Dinamis dari Database)
require_once 'config/database.php';

// Set judul halaman
$page_title = 'Profil HIMASTI - Himpunan Mahasiswa Sarjana Informatika';

// ========================================
// 1. AMBIL SEMUA DATA SETTINGS
// ========================================
$settings = [];
try {
    $stmt = $pdo->query("SELECT key_name, value FROM profile_settings");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['key_name']] = $row['value'];
    }
} catch (PDOException $e) {
    error_log("Gagal mengambil data profil: " . $e->getMessage());
}

$visi            = $settings['visi'] ?? 'Data visi sedang dalam proses pembaruan.';
$misi_text       = $settings['misi'] ?? 'Data misi sedang dalam proses pembaruan.';
$tentang_himasti = $settings['tentang'] ?? 'Deskripsi HIMASTI sedang dalam proses pembaruan.';
$sejarah_himasti = $settings['sejarah'] ?? 'Sejarah HIMASTI sedang dalam proses dokumentasi ulang.';

// ========================================
// 2. AMBIL DATA PROGRAM UNGGULAN
// ========================================
$program_unggulan = [];
try {
    $stmt = $pdo->query("SELECT * FROM program_unggulan WHERE is_active = 1 ORDER BY urutan ASC");
    $program_unggulan = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Gagal mengambil data program: " . $e->getMessage());
}

// ========================================
// 3. HITUNG STATISTIK
// ========================================
$jumlah_pengurus = 0;
$jumlah_program = 0;
try {
    $jumlah_pengurus = $pdo->query("SELECT COUNT(*) FROM members WHERE is_active = 1")->fetchColumn() ?: 0;
    $jumlah_program = $pdo->query("SELECT COUNT(*) FROM program_unggulan WHERE is_active = 1")->fetchColumn() ?: 0;
} catch (PDOException $e) {
    // Biarkan 0 jika error
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-medium) 100%); padding: 100px 0 60px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-4 fw-bold mb-3">Profil HIMASTI</h1>
                <p class="lead mb-4">Himpunan Mahasiswa Sarjana Informatika - Institut Teknologi Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Profil</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Tentang HIMASTI -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="assets/uploads/logo-himasti.jpeg" 
                     alt="Logo HIMASTI" 
                     class="img-fluid rounded shadow"
                     style="max-width: 400px; padding: 20px; background: white;"
                     onerror="this.style.display='none'">
            </div>
            <div class="col-lg-6">
                <h6 class="text-uppercase fw-bold mb-3" style="color: var(--accent);">Tentang Kami</h6>
                <h2 class="mb-4" style="color: var(--primary-dark);">HIMASTI IT Del</h2>
                <p class="text-muted"><?= nl2br(htmlspecialchars($tentang_himasti)) ?></p>
                <p class="text-muted"><?= nl2br(htmlspecialchars($sejarah_himasti)) ?></p>
                
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: var(--primary-dark);">
                                <i class="bi bi-people-fill text-white"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="color: var(--primary-dark);"><?= $jumlah_pengurus ?></h5>
                                <small class="text-muted">Pengurus Aktif</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; background: var(--accent);">
                                <i class="bi bi-calendar-event text-white"></i>
                            </div>
                            <div>
                                <h5 class="mb-0" style="color: var(--primary-dark);"><?= $jumlah_program ?></h5>
                                <small class="text-muted">Program Unggulan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Arah Kami</h6>
                    <h2 style="color: var(--primary-dark);">Visi HIMASTI</h2>
                </div>
                <div class="card border-0 shadow-lg p-4 p-md-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-left: 5px solid var(--primary-dark);">
                    <div class="card-body">
                        <p class="lead text-dark mb-0" style="text-align: justify; line-height: 1.8;"><?= nl2br(htmlspecialchars($visi)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Misi -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Arah Kami</h6>
                    <h2 style="color: var(--primary-dark);">Misi HIMASTI</h2>
                </div>
                <div class="card border-0 shadow-lg p-4 p-md-5" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-medium) 100%); border-left: 5px solid var(--accent);">
                    <div class="card-body">
                        <p class="lead text-white mb-0" style="text-align: justify; line-height: 1.8;"><?= nl2br(htmlspecialchars($misi_text)) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai-Nilai HIMASTI -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Prinsip Kami</h6>
            <h2 style="color: var(--primary-dark);">Nilai-Nilai HIMASTI</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: var(--primary-dark);">
                        <i class="bi bi-lightbulb text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h5 style="color: var(--primary-dark);">Inovatif</h5>
                    <p class="text-muted small mb-0">Selalu mencari cara baru dan solusi kreatif dalam setiap kegiatan</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: var(--primary-dark);">
                        <i class="bi bi-people-fill text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h5 style="color: var(--primary-dark);">Kolaboratif</h5>
                    <p class="text-muted small mb-0">Bekerja sama dan saling mendukung untuk mencapai tujuan bersama</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: var(--primary-dark);">
                        <i class="bi bi-shield-check text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h5 style="color: var(--primary-dark);">Profesional</h5>
                    <p class="text-muted small mb-0">Menjunjung tinggi integritas dan tanggung jawab dalam setiap tindakan</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card border-0 shadow-sm h-100 text-center p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: var(--primary-dark);">
                        <i class="bi bi-heart-fill text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h5 style="color: var(--primary-dark);">Peduli</h5>
                    <p class="text-muted small mb-0">Berempati dan berkontribusi untuk masyarakat sekitar</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Pengurus (SUDAH DIBERSIHKAN) -->
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Tim Kami</h6>
            <h2 style="color: var(--primary-dark);">Struktur Pengurus HIMASTI</h2>
            <p class="text-muted">Pengurus HIMASTI Periode 2025/2026</p>
        </div>

        <?php
        try {
            $divisions = $pdo->query("
                SELECT d.*, 
                       (SELECT COUNT(*) FROM members WHERE division_id = d.id AND is_active = 1) as member_count
                FROM divisions d
                WHERE d.is_active = 1
                ORDER BY d.sort_order, d.name
            ")->fetchAll();
        } catch (PDOException $e) {
            $divisions = [];
        }
        ?>

        <?php if (empty($divisions)): ?>
        <div class="alert alert-info text-center p-4">
            <i class="bi bi-info-circle me-2"></i> Data pengurus belum tersedia.
        </div>
        <?php else: ?>
            <?php foreach ($divisions as $div): ?>
                <?php
                $stmt = $pdo->prepare("
                    SELECT * FROM members 
                    WHERE division_id = ? AND is_active = 1
                    ORDER BY 
                        CASE role WHEN 'head' THEN 0 ELSE 1 END,
                        sort_order ASC, name ASC
                ");
                $stmt->execute([$div['id']]);
                $members = $stmt->fetchAll();
                ?>
                
                <?php if (!empty($members)): ?>
                <h4 class="text-center mb-4" style="color: var(--primary-dark);">
                    <?= htmlspecialchars($div['name']) ?>
                </h4>
                <?php if (!empty($div['description'])): ?>
                <p class="text-center text-muted mb-4"><?= htmlspecialchars($div['description']) ?></p>
                <?php endif; ?>
                
                <div class="row g-4 justify-content-center mb-5">
                    <?php foreach ($members as $m): ?>
                    <div class="col-lg-3 col-md-6">
                        <div class="card border-0 shadow-sm h-100 text-center">
                            <div class="card-body p-4">
                                <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                                     style="width: 120px; height: 120px; background: var(--light-bg); overflow: hidden; 
                                            border: 3px solid <?= $m['role'] === 'head' ? 'var(--primary)' : 'var(--light-bg)' ?>;">
                                    <?php 
                                    $foto_path = 'assets/uploads/' . $m['photo'];
                                    $has_foto = !empty($m['photo']) && $m['photo'] !== 'avatar-default.jpg' && file_exists($foto_path);
                                    ?>
                                    <?php if ($has_foto): ?>
                                        <img src="<?= htmlspecialchars($foto_path) ?>" 
                                             alt="<?= htmlspecialchars($m['name']) ?>" 
                                             style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <img src="assets/uploads/avatar-default.jpg" 
                                             alt="<?= htmlspecialchars($m['name']) ?>" 
                                             style="width: 100%; height: 100%; object-fit: cover;"
                                             onerror="this.style.display='none'; this.parentElement.innerHTML='<i class=\\'fas fa-user\\' style=\\'font-size: 40px; color: #95a5a6;\\'></i>';">
                                    <?php endif; ?>
                                </div>
                                
                                <h5 class="mb-1" style="color: var(--primary-dark);"><?= htmlspecialchars($m['name']) ?></h5>
                                
                                <!-- PERBAIKAN: Hanya tampilkan Role (Ketua/Anggota), TANPA badge Kepala Divisi -->
                                <?php if (!empty($m['role'])): ?>
                                <p class="mb-2" style="color: var(--accent); font-weight: 600; font-size: 14px;">
                                    <?= $m['role'] === 'head' ? 'Ketua' : 'Anggota' ?>
                                </p>
                                <?php endif; ?>
                                
                                <?php if (!empty($m['angkatan'])): ?>
                                <small class="text-muted">
                                    <i class="fas fa-graduation-cap me-1"></i>Angkatan <?= htmlspecialchars($m['angkatan']) ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Program Unggulan -->
<?php if (!empty($program_unggulan)): ?>
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Kegiatan Kami</h6>
            <h2 style="color: var(--primary-dark);">Program Unggulan HIMASTI</h2>
            <p class="text-muted">Berbagai kegiatan yang kami selenggarakan untuk pengembangan anggota</p>
        </div>
        <div class="row g-4">
            <?php foreach ($program_unggulan as $program): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: var(--primary-dark);">
                        <i class="bi <?= htmlspecialchars($program['icon']) ?> text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h5 style="color: var(--primary-dark);"><?= htmlspecialchars($program['judul']) ?></h5>
                    <p class="text-muted small mb-0"><?= htmlspecialchars($program['deskripsi']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php else: ?>
<section class="py-5">
    <div class="container text-center">
        <div class="alert alert-info d-inline-block">
            <i class="bi bi-info-circle me-2"></i> Program unggulan sedang dalam proses pembaruan.
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-medium) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-white">
                <h3 class="mb-3">Tertarik Bergabung dengan HIMASTI?</h3>
                <p class="mb-0">Jadilah bagian dari keluarga besar HIMASTI dan kembangkan potensimu bersama kami!</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="kontak.php" class="btn btn-daftar btn-lg">
                    <i class="bi bi-envelope me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>     
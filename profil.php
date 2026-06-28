<?php
// profil.php - Halaman Profil HIMASTI (Data Dinamis dari Database)
require_once 'config/database.php';

// Set judul halaman
$page_title = 'Profil HIMASTI - Himpunan Mahasiswa Sarjana Informatika';

// ========================================
// AMBIL DATA DARI DATABASE
// ========================================

// Fungsi helper untuk ambil setting
function getSetting($pdo, $key, $default = '') {
    try {
        $stmt = $pdo->prepare("SELECT value FROM profile_settings WHERE key_name = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetchColumn();
        return $result !== false ? $result : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

// 1. Ambil Visi, Tentang, Sejarah dari tabel profile_settings
$visi = getSetting($pdo, 'visi', 'Menjadi himpunan mahasiswa yang unggul, profesional, dan berkontribusi aktif dalam pengembangan teknologi informasi.');
$tentang_himasti = getSetting($pdo, 'tentang', 'HIMASTI (Himpunan Mahasiswa Sarjana Informatika) adalah organisasi kemahasiswaan resmi yang menaungi seluruh mahasiswa Program Studi Informatika di Institut Teknologi Del.');
$sejarah_himasti = getSetting($pdo, 'sejarah', 'Sejak berdirinya Program Studi Informatika di IT Del, HIMASTI telah menjadi motor penggerak kegiatan kemahasiswaan.');

// 2. Ambil Misi dari tabel misi
try {
    $stmt = $pdo->query("SELECT isi_misi FROM misi WHERE is_active = 1 ORDER BY urutan ASC");
    $misi = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Fallback kalau kosong
    if (empty($misi)) {
        $misi = [
            "Menjadi wadah aspirasi dan pengembangan potensi mahasiswa Informatika IT Del",
            "Meningkatkan kualitas akademik dan soft skill anggota",
            "Menyelenggarakan kegiatan yang mendukung pengembangan teknologi",
            "Mempererat tali silaturahmi antar mahasiswa",
            "Membangun kerjasama dengan berbagai pihak",
            "Berkontribusi kepada masyarakat melalui pengabdian berbasis teknologi"
        ];
    }
} catch (PDOException $e) {
    $misi = ["Data misi belum tersedia."];
}

// 3. Ambil Pengurus dari tabel pengurus
try {
    $stmt = $pdo->query("SELECT * FROM pengurus WHERE is_active = 1 ORDER BY kategori ASC, urutan ASC");
    $pengurus_raw = $stmt->fetchAll();
    
    // Format data pengurus
    $pengurus = [];
    foreach ($pengurus_raw as $p) {
        $pengurus[] = [
            'jabatan' => $p['jabatan'],
            'nama' => $p['nama'],
            'foto' => !empty($p['foto']) ? 'assets/img/pengurus/' . $p['foto'] : '',
            'prodi' => $p['prodi'] ?: 'Informatika',
            'kategori' => $p['kategori']
        ];
    }
    
    // Pisahkan pengurus inti dan koordinator
    $pengurus_inti = array_filter($pengurus, function($p) { return $p['kategori'] === 'inti'; });
    $pengurus_koor = array_filter($pengurus, function($p) { return $p['kategori'] === 'koordinator'; });
    
    // Fallback kalau kosong
    if (empty($pengurus)) {
        $pengurus_inti = [
            ['jabatan' => 'Ketua Umum', 'nama' => 'Nama Ketua', 'foto' => '', 'prodi' => 'Informatika'],
            ['jabatan' => 'Wakil Ketua', 'nama' => 'Nama Wakil', 'foto' => '', 'prodi' => 'Informatika'],
            ['jabatan' => 'Sekretaris', 'nama' => 'Nama Sekretaris', 'foto' => '', 'prodi' => 'Informatika'],
            ['jabatan' => 'Bendahara', 'nama' => 'Nama Bendahara', 'foto' => '', 'prodi' => 'Informatika'],
        ];
        $pengurus_koor = [];
    }
} catch (PDOException $e) {
    $pengurus_inti = [];
    $pengurus_koor = [];
}

// 4. Ambil Program Unggulan dari tabel program_unggulan
try {
    $stmt = $pdo->query("SELECT * FROM program_unggulan WHERE is_active = 1 ORDER BY urutan ASC");
    $program_unggulan = $stmt->fetchAll();
    
    // Fallback kalau kosong
    if (empty($program_unggulan)) {
        $program_unggulan = [
            ['icon' => 'bi-code-slash', 'judul' => 'Workshop Teknologi', 'deskripsi' => 'Pelatihan programming dan teknologi terkini'],
            ['icon' => 'bi-trophy', 'judul' => 'Kompetisi Programming', 'deskripsi' => 'Lomba programming tingkat nasional'],
            ['icon' => 'bi-people', 'judul' => 'Study Group', 'deskripsi' => 'Kelompok belajar rutin'],
            ['icon' => 'bi-heart', 'judul' => 'Bakti Sosial', 'deskripsi' => 'Pengabdian masyarakat'],
            ['icon' => 'bi-mic', 'judul' => 'Seminar & Talkshow', 'deskripsi' => 'Sharing dengan praktisi industri'],
            ['icon' => 'bi-cup-hot', 'judul' => 'Gathering', 'deskripsi' => 'Kegiatan olahraga dan silaturahmi'],
        ];
    }
} catch (PDOException $e) {
    $program_unggulan = [];
}

// 5. Hitung statistik
try {
    $jumlah_pengurus = $pdo->query("SELECT COUNT(*) FROM pengurus WHERE is_active = 1")->fetchColumn();
    $jumlah_program = $pdo->query("SELECT COUNT(*) FROM program_unggulan WHERE is_active = 1")->fetchColumn();
} catch (PDOException $e) {
    $jumlah_pengurus = 0;
    $jumlah_program = 0;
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
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/img/about-himasti.jpg" alt="Tentang HIMASTI" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400/1a2a3a/ffffff?text=HIMASTI+IT+Del'">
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
                                <h5 class="mb-0" style="color: var(--primary-dark);"><?= $jumlah_pengurus ?>+</h5>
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
                                <h5 class="mb-0" style="color: var(--primary-dark);"><?= $jumlah_program ?>+</h5>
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
<section class="py-5" style="background: var(--light-bg);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-body p-5">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-4 mb-md-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 90px; height: 90px; background: var(--primary-dark);">
                                    <i class="bi bi-eye-fill text-white" style="font-size: 2.5rem;"></i>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <h3 class="mb-3" style="color: var(--primary-dark);">Visi HIMASTI</h3>
                                <p class="lead text-muted mb-0"><?= nl2br(htmlspecialchars($visi)) ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Misi -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="text-center mb-5">
                    <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Arah Kami</h6>
                    <h2 style="color: var(--primary-dark);">Misi HIMASTI</h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($misi as $index => $item): ?>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 50px; height: 50px; background: var(--primary-dark); color: white;">
                                    <?= $index + 1 ?>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0 text-muted"><?= htmlspecialchars($item) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nilai-Nilai HIMASTI (Tetap Hardcode - Jarang Berubah) -->
<section class="py-5" style="background: var(--light-bg);">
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

<!-- Struktur Pengurus -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold" style="color: var(--accent);">Tim Kami</h6>
            <h2 style="color: var(--primary-dark);">Struktur Pengurus HIMASTI</h2>
            <p class="text-muted">Pengurus HIMASTI Periode 2025/2026</p>
        </div>

        <!-- Pengurus Inti -->
        <?php if (!empty($pengurus_inti)): ?>
        <div class="row g-4 justify-content-center mb-5">
            <?php foreach ($pengurus_inti as $p): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: var(--light-bg); overflow: hidden;">
                            <?php if (!empty($p['foto'])): ?>
                                <img src="<?= $p['foto'] ?>" alt="<?= htmlspecialchars($p['nama']) ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/120x120/1a2a3a/ffffff?text=Foto'">
                            <?php else: ?>
                                <i class="bi bi-person-fill" style="font-size: 3rem; color: var(--primary-dark);"></i>
                            <?php endif; ?>
                        </div>
                        <h5 class="mb-1" style="color: var(--primary-dark);"><?= htmlspecialchars($p['nama']) ?></h5>
                        <p class="mb-2" style="color: var(--accent); font-weight: 600; font-size: 14px;"><?= htmlspecialchars($p['jabatan']) ?></p>
                        <small class="text-muted"><?= htmlspecialchars($p['prodi']) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="bi bi-info-circle"></i> Data pengurus inti belum tersedia. Silakan tambahkan melalui admin panel.
        </div>
        <?php endif; ?>

        <!-- Koordinator Divisi -->
        <?php if (!empty($pengurus_koor)): ?>
        <h4 class="text-center mb-4" style="color: var(--primary-dark);">Koordinator Divisi</h4>
        <div class="row g-4 justify-content-center">
            <?php foreach ($pengurus_koor as $p): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px; background: var(--light-bg); overflow: hidden;">
                            <?php if (!empty($p['foto'])): ?>
                                <img src="<?= $p['foto'] ?>" alt="<?= htmlspecialchars($p['nama']) ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://via.placeholder.com/100x100/1a2a3a/ffffff?text=Foto'">
                            <?php else: ?>
                                <i class="bi bi-person-fill" style="font-size: 2.5rem; color: var(--primary-dark);"></i>
                            <?php endif; ?>
                        </div>
                        <h6 class="mb-1" style="color: var(--primary-dark);"><?= htmlspecialchars($p['nama']) ?></h6>
                        <small style="color: var(--accent); font-weight: 600;"><?= htmlspecialchars($p['jabatan']) ?></small>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Program Unggulan -->
<?php if (!empty($program_unggulan)): ?>
<section class="py-5" style="background: var(--light-bg);">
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
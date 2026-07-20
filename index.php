<?php
// index.php - Homepage Website Prodi Informatika IT Del

// Load konfigurasi
require_once 'config/database.php';
require_once 'config/auth.php';
require_once 'includes/functions.php';

// Set judul halaman
$page_title = 'Beranda';

// Ambil statistik
try {
    $stats = [
        'mahasiswa' => 250, 
        'dosen' => $pdo->query("SELECT COUNT(*) FROM lecturers WHERE is_active=1")->fetchColumn() ?: 15,
        'alumni' => $pdo->query("SELECT COUNT(*) FROM alumni WHERE is_active=1")->fetchColumn() ?: 100,
        'prestasi' => 45
    ];
} catch (PDOException $e) {
    $stats = ['mahasiswa' => 250, 'dosen' => 15, 'alumni' => 100, 'prestasi' => 45];
}

// Ambil berita terbaru (6 berita)
try {
    $stmt = $pdo->prepare("
        SELECT posts.*, categories.name AS category_name, users.name AS author_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.author_id = users.id
        WHERE posts.status = 'published'
        ORDER BY posts.published_at DESC
        LIMIT 6
    ");
    $stmt->execute();
    $berita_terbaru = $stmt->fetchAll();
} catch (PDOException $e) {
    $berita_terbaru = [];
}

// Ambil agenda terdekat (3 agenda)
try {
    $stmt = $pdo->prepare("
        SELECT * FROM events
        WHERE event_date >= CURDATE() AND status = 'upcoming'
        ORDER BY event_date ASC
        LIMIT 3
    ");
    $stmt->execute();
    $agenda_terdekat = $stmt->fetchAll();
} catch (PDOException $e) {
    $agenda_terdekat = [];
}

// Ambil beberapa dosen
try {
    $stmt = $pdo->query("
        SELECT * FROM lecturers
        WHERE is_active = 1
        ORDER BY sort_order ASC, name ASC
        LIMIT 6
    ");
    $dosen_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $dosen_list = [];
}

// Include header dan navbar
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section dengan Slider -->
<section class="hero-section position-relative" style="min-height: 600px;">
    <!-- Bootstrap Carousel -->
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner" style="height: 600px;">
            
            <!-- Slide 1: Mahasiswa di Lab -->
            <div class="carousel-item active">
                <div class="position-absolute w-100 h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/uploads/lab-komputer.jpg'); background-size: cover; background-position: center;"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 text-white">
                            <h1 class="display-3 fw-bold mb-4">Program Studi Informatika<br>Institut Teknologi Del</h1>
                            <p class="lead mb-4">Membentuk lulusan informatika yang unggul, profesional, inovatif, dan mampu berkontribusi melalui teknologi untuk kemajuan bangsa.</p>
                            <div class="d-flex gap-3">
                                <a href="profil.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-info-circle me-2"></i>Lihat Profil
                                </a>
                                <a href="akademik.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-book me-2"></i>Kurikulum
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Kegiatan Belajar -->
            <div class="carousel-item">
                <div class="position-absolute w-100 h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/uploads/kegiatan-belajar.jpg'); background-size: cover; background-position: center;"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 text-white">
                            <h1 class="display-3 fw-bold mb-4">Pembelajaran Berbasis Teknologi</h1>
                            <p class="lead mb-4">Kurikulum modern yang disesuaikan dengan kebutuhan industri teknologi informasi terkini.</p>
                            <div class="d-flex gap-3">
                                <a href="akademik.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-graduation-cap me-2"></i>Lihat Kurikulum
                                </a>
                                <a href="https://spmbdel.del.ac.id/login" target="_blank" class="btn btn-success btn-lg">
                                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3: Prestasi -->
            <div class="carousel-item">
                <div class="position-absolute w-100 h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/uploads/prestasi.jpg'); background-size: cover; background-position: center;"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 text-white">
                            <h1 class="display-3 fw-bold mb-4">Berprestasi di Berbagai Bidang</h1>
                            <p class="lead mb-4">Mahasiswa kami aktif berkompetisi dan meraih prestasi di tingkat nasional dan internasional.</p>
                            <div class="d-flex gap-3">
                                <a href="berita.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-trophy me-2"></i>Lihat Prestasi
                                </a>
                                <a href="profil.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-users me-2"></i>Tentang Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4: Fasilitas -->
            <div class="carousel-item">
                <div class="position-absolute w-100 h-100" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url('assets/uploads/fasilitas.jpg'); background-size: cover; background-position: center;"></div>
                <div class="container position-relative h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 text-white">
                            <h1 class="display-3 fw-bold mb-4">Fasilitas Modern dan Lengkap</h1>
                            <p class="lead mb-4">Laboratorium komputer dengan perangkat terbaru untuk mendukung pembelajaran praktis.</p>
                            <div class="d-flex gap-3">
                                <a href="profil.php" class="btn btn-primary btn-lg">
                                    <i class="fas fa-laptop me-2"></i>Lihat Fasilitas
                                </a>
                                <a href="kontak.php" class="btn btn-outline-light btn-lg">
                                    <i class="fas fa-envelope me-2"></i>Hubungi Kami
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>

        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <div class="number"><?= $stats['mahasiswa'] ?>+</div>
                    <div class="label">Mahasiswa Aktif</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="number"><?= $stats['dosen'] ?></div>
                    <div class="label">Dosen</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="number"><?= $stats['alumni'] ?>+</div>
                    <div class="label">Alumni</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-trophy"></i></div>
                    <div class="number"><?= $stats['prestasi'] ?>+</div>
                    <div class="label">Prestasi</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Prodi Section -->
<section class="section bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0 text-center">
                <img src="assets/uploads/logo-himasti.jpeg" 
                     alt="Logo HIMASTI" 
                     class="img-fluid rounded shadow" 
                     style="max-width: 400px; background: white; padding: 30px;"
                     onerror="this.style.display='none'">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title text-start">Tentang Prodi Informatika</h2>
                <p class="lead mt-3">Program Studi Informatika IT Del berada di bawah Fakultas Informatika dan Teknik Elektro.</p>
                <p>Kami berkomitmen untuk menghasilkan lulusan yang tidak hanya menguasai teknologi informatika, tetapi juga memiliki karakter yang kuat, disiplin, dan siap berkontribusi bagi masyarakat melalui inovasi teknologi.</p>
                <ul class="list-unstyled mt-4">
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Kurikulum berbasis teknologi terkini</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Dosen berkompeten dan berpengalaman</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Fasilitas laboratorium lengkap</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Kerjasama dengan industri</li>
                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Peluang riset dan inovasi</li>
                </ul>
                <a href="profil.php" class="btn btn-primary mt-3">
                    Selengkapnya <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Keunggulan Kami</h2>
            <p class="section-subtitle">Mengapa memilih Program Studi Informatika IT Del?</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h4 class="mb-3">Kurikulum Modern</h4>
                    <p class="text-muted">Kurikulum yang terus diperbarui sesuai perkembangan teknologi dan kebutuhan industri.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h4 class="mb-3">Dosen Kompeten</h4>
                    <p class="text-muted">Dosen-dosen berpengalaman dengan kualifikasi akademik tinggi dan praktisi industri.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-flask"></i>
                    </div>
                    <h4 class="mb-3">Fasilitas Lengkap</h4>
                    <p class="text-muted">Laboratorium komputer modern dan fasilitas pendukung pembelajaran yang memadai.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4 class="mb-3">Kerjasama Industri</h4>
                    <p class="text-muted">Kemitraan dengan berbagai perusahaan teknologi untuk magang dan penyaluran kerja.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <h4 class="mb-3">Proyek Nyata</h4>
                    <p class="text-muted">Kesempatan mengerjakan proyek nyata dan penelitian yang bermanfaat bagi masyarakat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4 text-center">
                    <div class="icon mb-3" style="font-size: 50px; color: var(--accent);">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h4 class="mb-3">Peluang Global</h4>
                    <p class="text-muted">Kesempatan pertukaran pelajar dan kompetisi tingkat nasional maupun internasional.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Terbaru Section -->
<section class="section bg-light">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Berita Terbaru</h2>
            <p class="section-subtitle">Update terkini dari kegiatan Prodi Informatika IT Del</p>
        </div>
        <div class="row g-4">
            <?php if (empty($berita_terbaru)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada berita yang dipublikasikan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($berita_terbaru as $berita): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 berita-card" 
                             style="transition: all 0.3s ease; cursor: pointer;"
                             onclick="window.location.href='detail/detail-berita.php?slug=<?= htmlspecialchars($berita['slug']) ?>';">
                            
                            <?php 
                            $image_path = 'assets/uploads/' . $berita['image'];
                            $has_image = !empty($berita['image']) && $berita['image'] != 'default.jpg' && file_exists($image_path);
                            ?>
                            
                            <!-- Gambar -->
                            <?php if ($has_image): ?>
                                <img src="<?= htmlspecialchars($image_path) ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($berita['title']) ?>"
                                     style="height: 220px; object-fit: cover;">
                            <?php else: ?>
                                <!-- Placeholder dengan background netral -->
                                <div style="height: 220px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #e2e8f0;">
                                    <i class="fas fa-newspaper" style="font-size: 3rem; color: #cbd5e1;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body p-4">
                                <!-- Kategori & Tanggal -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <?php if (!empty($berita['category_name'])): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            <?= htmlspecialchars($berita['category_name']) ?>
                                        </span>
                                    <?php endif; ?>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?= date('d M Y', strtotime($berita['published_at'])) ?>
                                    </small>
                                </div>
                                
                                <!-- Judul -->
                                <h5 class="card-title mb-3" style="color: var(--primary-dark);">
                                    <?= htmlspecialchars($berita['title']) ?>
                                </h5>
                                
                                <!-- Excerpt -->
                                <p class="card-text text-muted mb-3">
                                    <?= htmlspecialchars(substr(strip_tags($berita['excerpt'] ?? $berita['content']), 0, 100)) ?>...
                                </p>
                                
                                <!-- Author & Action -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-user me-1"></i> <?= htmlspecialchars($berita['author_name'] ?? 'Admin') ?>
                                    </small>
                                    <a href="detail/detail-berita.php?slug=<?= htmlspecialchars($berita['slug']) ?>" 
                                       class="btn btn-sm btn-primary"
                                       onclick="event.stopPropagation();">
                                        Baca <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="berita.php" class="btn btn-outline-primary">
                Lihat Semua Berita <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Custom CSS untuk hover effect -->
<style>
.berita-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

/* Hero Carousel Custom Styles */
.carousel-item {
    height: 600px;
}

.carousel-indicators button {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    margin: 0 5px;
}

.carousel-control-prev,
.carousel-control-next {
    width: 5%;
}
</style>

<!-- Agenda Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Agenda Mendatang</h2>
            <p class="section-subtitle">Kegiatan dan acara yang akan datang</p>
        </div>
        <div class="row g-4">
            <?php if (empty($agenda_terdekat)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada agenda yang dijadwalkan.</p>
                </div>
            <?php else: ?>
                <?php foreach ($agenda_terdekat as $agenda): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 berita-card" style="cursor: pointer;" onclick="window.location.href='detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>';">
                            <div class="bg-primary text-white p-3 text-center">
                                <h3 class="mb-0"><?= date('d', strtotime($agenda['event_date'])) ?></h3>
                                <small><?= date('M Y', strtotime($agenda['event_date'])) ?></small>
                            </div>
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3" style="color: var(--primary-dark);"><?= htmlspecialchars($agenda['title']) ?></h5>
                                <p class="card-text text-muted mb-3"><?= potong_teks(strip_tags($agenda['description'] ?? ''), 80) ?></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($agenda['location'] ?? 'Lokasi TBD') ?>
                                    </small>
                                    <a href="detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>" class="btn btn-sm btn-primary" onclick="event.stopPropagation();">
                                        Detail <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a href="agenda.php" class="btn btn-outline-primary">
                Lihat Semua Agenda <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section py-5" style="background: var(--gradient-primary); color: white;">
    <div class="container text-center">
        <h2 class="mb-4">Siap Menjadi Bagian dari Kami?</h2>
        <p class="lead mb-4" style="opacity: 0.9;">Bergabunglah dengan Program Studi Informatika IT Del dan raih masa depan gemilang di bidang teknologi.</p>
        <div class="mt-4">
            <a href="https://spmbdel.del.ac.id" target="_blank" class="btn btn-success btn-lg me-3">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
            </a>
            <a href="kontak.php" class="btn btn-outline-light btn-lg">
                <i class="fas fa-envelope me-2"></i>Hubungi Kami
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
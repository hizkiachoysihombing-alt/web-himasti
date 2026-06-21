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
        'mahasiswa' => 250, // Bisa diganti query ke database jika ada tabel mahasiswa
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

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1>Program Studi Informatika<br>Institut Teknologi Del</h1>
                <p>Membentuk lulusan informatika yang unggul, profesional, inovatif, dan mampu berkontribusi melalui teknologi untuk kemajuan bangsa.</p>
                <div class="hero-buttons">
                    <a href="profil.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-info-circle me-2"></i>Lihat Profil
                    </a>
                    <a href="akademik.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-book me-2"></i>Kurikulum
                    </a>
                    <a href="https://spmbdel.del.ac.id/login" target="_blank" class="btn btn-success btn-lg">
                        <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                    </a>
                </div>
            </div>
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
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/img/about-informatika.jpg" alt="Tentang Informatika IT Del" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Informatika+IT+Del'">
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
                        <div class="card-custom">
                            <img src="<?= !empty($berita['image']) && $berita['image'] != 'default.jpg' ? BASE_URL . 'assets/uploads/' . $berita['image'] : 'https://via.placeholder.com/400x250?text=Berita' ?>" alt="<?= htmlspecialchars($berita['title']) ?>">
                            <div class="card-body">
                                <?php if (!empty($berita['category_name'])): ?>
                                    <span class="card-category"><?= htmlspecialchars($berita['category_name']) ?></span>
                                <?php endif; ?>
                                <h5 class="card-title"><?= htmlspecialchars($berita['title']) ?></h5>
                                <p class="card-excerpt"><?= potong_teks(strip_tags($berita['excerpt'] ?? $berita['content']), 100) ?></p>
                                <div class="card-meta">
                                    <small><i class="far fa-calendar me-1"></i><?= format_tanggal_indonesia($berita['published_at']) ?></small>
                                    <a href="detail-berita.php?slug=<?= $berita['slug'] ?>" class="text-decoration-none">Baca selengkapnya <i class="fas fa-arrow-right"></i></a>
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
                        <div class="card-custom">
                            <div class="bg-primary text-white p-3 text-center">
                                <h3 class="mb-0"><?= date('d', strtotime($agenda['event_date'])) ?></h3>
                                <small><?= date('M Y', strtotime($agenda['event_date'])) ?></small>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($agenda['title']) ?></h5>
                                <p class="card-excerpt"><?= potong_teks(strip_tags($agenda['description'] ?? ''), 80) ?></p>
                                <div class="card-meta">
                                    <small><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($agenda['location'] ?? 'Lokasi TBD') ?></small>
                                </div>
                                <a href="detail-agenda.php?slug=<?= $agenda['slug'] ?>" class="btn btn-sm btn-outline-primary mt-3 w-100">
                                    Detail Acara
                                </a>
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
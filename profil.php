--- profil.php (原始)


+++ profil.php (修改后)
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Ambil data pengaturan website
$settings = getSettings();
$page_title = "Profil Prodi | " . ($settings['prodi_name'] ?? 'Informatika IT Del');
$current_page = 'profil';

include 'includes/header.php';
include 'includes/navbar.php';

// Ambil data visi misi dari settings atau buat default
$visi = $settings['visi'] ?? "Menjadi Program Studi Informatika yang unggul dalam pengembangan teknologi informatika untuk kesejahteraan masyarakat.";
$misi_raw = $settings['misi'] ?? null;
$misi = $misi_raw ? json_decode($misi_raw, true) : [
    "Menyelenggarakan pendidikan informatika yang bermutu dan berkarakter.",
    "Melakukan penelitian berbasis teknologi untuk potensi lokal.",
    "Mengabdi kepada masyarakat melalui penerapan teknologi informatika.",
    "Mengembangkan kerjasama dengan industri dan institusi lainnya."
];

// Ambil data sejarah
$sejarah = $settings['sejarah'] ?? "Program Studi Informatika Institut Teknologi Del didirikan pada tahun 2002 sebagai bagian dari Fakultas Informatika dan Teknik Elektro. Sejak awal, prodi ini berkomitmen untuk menghasilkan lulusan yang tidak hanya kompeten secara teknis, tetapi juga memiliki karakter yang kuat dan peduli terhadap masyarakat.";

// Ambil data akreditasi
$akreditasi = $settings['akreditasi'] ?? "Unggul";
$no_sk = $settings['no_sk_akreditasi'] ?? "SK No. 123/SK/BAN-PT/Ak-PPJ/CS/I/2024";
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-5 fw-bold mb-3">Profil Program Studi</h1>
                <p class="lead mb-4">Informatika Institut Teknologi Del</p>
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

<!-- Tentang Prodi -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/img/hero/about-informatika.jpg" alt="Tentang Informatika IT Del" class="img-fluid rounded shadow" onerror="this.src='https://via.placeholder.com/600x400?text=Informatika+IT+Del'">
            </div>
            <div class="col-lg-6">
                <h6 class="text-primary fw-bold text-uppercase mb-3">Tentang Kami</h6>
                <h2 class="mb-4">Program Studi Informatika IT Del</h2>
                <p class="text-muted"><?= htmlspecialchars($sejarah) ?></p>
                <p class="text-muted">Kami berkomitmen untuk mencetak lulusan yang siap bersaing di era digital dengan bekal pengetahuan teoritis yang kuat dan keterampilan praktis yang mumpuni.</p>
                <div class="row mt-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon bg-primary bg-gradient text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-award"></i>
                            </div>
                            <div>
                                <h5 class="mb-0"><?= htmlspecialchars($akreditasi) ?></h5>
                                <small class="text-muted">Akreditasi</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <div class="feature-icon bg-success bg-gradient text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>
                                <h5 class="mb-0">FTE</h5>
                                <small class="text-muted">Fakultas Informatika & TE</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="card-body p-5">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-4 mb-md-0">
                                <div class="feature-icon bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 80px; height: 80px;">
                                    <i class="fas fa-eye fa-2x"></i>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <h3 class="mb-3">Visi</h3>
                                <p class="lead text-muted mb-0"><?= htmlspecialchars($visi) ?></p>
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
                    <h6 class="text-primary fw-bold text-uppercase">Arah Kami</h6>
                    <h2>Misi Program Studi</h2>
                </div>
                <div class="row g-4">
                    <?php foreach ($misi as $index => $item): ?>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="feature-icon bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <?= $index + 1 ?>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="mb-0"><?= htmlspecialchars($item) ?></p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Organisasi -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Tim Kami</h6>
            <h2>Struktur Organisasi</h2>
            <p class="text-muted">Kepemimpinan Program Studi Informatika IT Del</p>
        </div>

        <!-- Placeholder untuk struktur organisasi -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <img src="assets/img/struktur-organisasi.jpg" alt="Struktur Organisasi" class="img-fluid rounded" onerror="this.src='https://via.placeholder.com/800x400?text=Struktur+Organisasi+Informatika+IT+Del'">
                        <p class="text-muted mt-3 mb-0 small">Struktur Organisasi Program Studi Informatika IT Del</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="dosen.php" class="btn btn-primary">
                <i class="fas fa-users me-2"></i>Lihat Daftar Dosen
            </a>
        </div>
    </div>
</section>

<!-- Akreditasi -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 text-center">
                        <div class="display-4 text-primary mb-3">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h3>Akreditasi <?= htmlspecialchars($akreditasi) ?></h3>
                        <p class="text-muted mb-2"><?= htmlspecialchars($no_sk) ?></p>
                        <p class="small text-muted">Badan Akreditasi Nasional Perguruan Tinggi (BAN-PT)</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <h3>Komitmen Kualitas</h3>
                <p class="text-muted">Program Studi Informatika IT Del terus berkomitmen untuk menjaga dan meningkatkan kualitas pendidikan melalui berbagai upaya penjaminan mutu internal dan eksternal.</p>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Kurikulum berbasis kompetensi dan standar internasional
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Dosen berkualitas dengan pengalaman industri
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Fasilitas laboratorium modern
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Kerjasama dengan industri dan universitas terkemuka
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-white">
                <h3 class="mb-3">Ingin mengetahui lebih lanjut?</h3>
                <p class="mb-0">Pelajari kurikulum kami dan temukan bagaimana Program Studi Informatika IT Del dapat membantu Anda mencapai tujuan karier.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="akademik.php" class="btn btn-light btn-lg">
                    <i class="fas fa-book me-2"></i>Lihat Kurikulum
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
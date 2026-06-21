--- dosen.php (原始)


+++ dosen.php (修改后)
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Ambil data pengaturan website
$settings = getSettings();
$page_title = "Dosen & Staff | " . ($settings['prodi_name'] ?? 'Informatika IT Del');
$current_page = 'dosen';

include 'includes/header.php';
include 'includes/navbar.php';

// Filter berdasarkan keahlian jika ada parameter
$expertise_filter = $_GET['expertise'] ?? '';
$search_query = $_GET['q'] ?? '';

// Query dosen dengan filter
$query = "SELECT * FROM lecturers WHERE is_active = 1";
$params = [];

if ($expertise_filter) {
    $query .= " AND expertise LIKE ?";
    $params[] = "%$expertise_filter%";
}

if ($search_query) {
    $query .= " AND (name LIKE ? OR expertise LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$query .= " ORDER BY sort_order ASC, name ASC";

$lecturers = query($query, ...$params);

// Ambil daftar keahlian unik untuk filter
$all_lecturers = query("SELECT expertise FROM lecturers WHERE is_active = 1 AND expertise IS NOT NULL");
$expertises = [];
if ($all_lecturers) {
    foreach ($all_lecturers as $lec) {
        $exp_list = explode(',', $lec['expertise']);
        foreach ($exp_list as $exp) {
            $exp = trim($exp);
            if ($exp && !in_array($exp, $expertises)) {
                $expertises[] = $exp;
            }
        }
    }
    sort($expertises);
}
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-5 fw-bold mb-3">Dosen & Staff</h1>
                <p class="lead mb-4">Program Studi Informatika IT Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Dosen</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Search & Filter -->
<section class="py-4 bg-light">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control me-2" placeholder="Cari nama atau keahlian..." value="<?= htmlspecialchars($search_query) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if ($search_query || $expertise_filter): ?>
                    <a href="dosen.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <span class="align-self-center text-muted small">Filter:</span>
                    <a href="dosen.php" class="btn btn-sm <?= !$expertise_filter ? 'btn-primary' : 'btn-outline-primary' ?>">Semua</a>
                    <?php foreach (array_slice($expertises, 0, 5) as $exp): ?>
                    <a href="dosen.php?expertise=<?= urlencode($exp) ?>" class="btn btn-sm <?= $expertise_filter === $exp ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($exp) ?>
                    </a>
                    <?php endforeach; ?>
                    <?php if (count($expertises) > 5): ?>
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#moreFilters">
                        +<?= count($expertises) - 5 ?> lainnya
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (count($expertises) > 5): ?>
        <div class="collapse mt-3" id="moreFilters">
            <div class="d-flex flex-wrap gap-2">
                <?php foreach (array_slice($expertises, 5) as $exp): ?>
                <a href="dosen.php?expertise=<?= urlencode($exp) ?>" class="btn btn-sm <?= $expertise_filter === $exp ? 'btn-primary' : 'btn-outline-primary' ?>">
                    <?= htmlspecialchars($exp) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Daftar Dosen -->
<section class="py-5">
    <div class="container">
        <?php if (empty($lecturers)): ?>
        <div class="text-center py-5">
            <div class="display-4 text-muted mb-3">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <h4>Belum ada data dosen</h4>
            <p class="text-muted">Data dosen akan segera ditambahkan.</p>
        </div>
        <?php else: ?>

        <div class="row g-4">
            <?php foreach ($lecturers as $lecturer): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow">
                    <div class="card-body text-center p-4">
                        <img src="assets/img/lecturers/<?= htmlspecialchars($lecturer['photo']) ?>"
                             alt="<?= htmlspecialchars($lecturer['name']) ?>"
                             class="rounded-circle mb-3 object-fit-cover"
                             style="width: 120px; height: 120px;"
                             onerror="this.src='https://via.placeholder.com/120x120?text=<?= urlencode(substr($lecturer['name'], 0, 1)) ?>'">

                        <h5 class="mb-1">
                            <?php if ($lecturer['title_front']): ?>
                            <small><?= htmlspecialchars($lecturer['title_front']) ?></small>
                            <?php endif; ?>
                            <br><?= htmlspecialchars($lecturer['name']) ?>
                            <?php if ($lecturer['title_behind']): ?>
                            <small>, <?= htmlspecialchars($lecturer['title_behind']) ?></small>
                            <?php endif; ?>
                        </h5>

                        <?php if ($lecturer['nidn']): ?>
                        <p class="text-muted small mb-3">NIDN: <?= htmlspecialchars($lecturer['nidn']) ?></p>
                        <?php endif; ?>

                        <?php if ($lecturer['expertise']): ?>
                        <div class="mb-3">
                            <?php
                            $expertise_list = array_slice(explode(',', $lecturer['expertise']), 0, 3);
                            foreach ($expertise_list as $exp):
                            ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary"><?= htmlspecialchars(trim($exp)) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-center gap-2">
                            <?php if ($lecturer['email']): ?>
                            <a href="mailto:<?= htmlspecialchars($lecturer['email']) ?>" class="btn btn-sm btn-outline-primary" title="Email">
                                <i class="fas fa-envelope"></i>
                            </a>
                            <?php endif; ?>

                            <?php if ($lecturer['google_scholar']): ?>
                            <a href="<?= htmlspecialchars($lecturer['google_scholar']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary" title="Google Scholar">
                                <i class="fas fa-graduation-cap"></i>
                            </a>
                            <?php endif; ?>

                            <?php if ($lecturer['orcid']): ?>
                            <a href="<?= htmlspecialchars($lecturer['orcid']) ?>" target="_blank" class="btn btn-sm btn-outline-info" title="ORCID">
                                <i class="fab fa-orcid"></i>
                            </a>
                            <?php endif; ?>

                            <a href="detail-dosen.php?id=<?= $lecturer['id'] ?>" class="btn btn-sm btn-primary">
                                Lihat Profil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h3 class="mb-3">Ingin berkolaborasi dengan dosen kami?</h3>
        <p class="text-muted mb-4">Hubungi kami untuk kerjasama penelitian, pengabdian masyarakat, atau konsultasi akademik.</p>
        <a href="kontak.php" class="btn btn-primary btn-lg">
            <i class="fas fa-envelope me-2"></i>Hubungi Kami
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
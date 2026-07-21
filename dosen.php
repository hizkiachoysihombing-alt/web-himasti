<?php
require_once 'config/database.php';

$page_title = "Dosen & Staff - HIMASTI IT Del";

// Ambil data dosen dari database
try {
    $stmt = $pdo->query("
        SELECT * FROM lecturers 
        WHERE is_active = 1 
        ORDER BY sort_order ASC, name ASC
    ");
    $dosen_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $dosen_list = [];
}

// Ambil daftar expertise unik untuk filter
$expertises = [];
try {
    $stmt = $pdo->query("SELECT expertise FROM lecturers WHERE is_active = 1 AND expertise IS NOT NULL AND expertise != ''");
    $all_expertise = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($all_expertise as $exp_string) {
        $exp_list = explode(',', $exp_string);
        foreach ($exp_list as $exp) {
            $exp = trim($exp);
            if ($exp && !in_array($exp, $expertises)) {
                $expertises[] = $exp;
            }
        }
    }
    sort($expertises);
} catch (PDOException $e) {
    // Ignore error
}

// Filter
$expertise_filter = $_GET['expertise'] ?? '';
$search_query = $_GET['q'] ?? '';

if ($expertise_filter || $search_query) {
    $filtered_list = [];
    foreach ($dosen_list as $dosen) {
        $match = true;
        
        if ($expertise_filter) {
            $dosen_expertise = explode(',', $dosen['expertise'] ?? '');
            $dosen_expertise = array_map('trim', $dosen_expertise);
            if (!in_array($expertise_filter, $dosen_expertise)) {
                $match = false;
            }
        }
        
        if ($search_query && $match) {
            $search_lower = strtolower($search_query);
            $name_match = stripos($dosen['name'], $search_query) !== false;
            $expertise_match = stripos($dosen['expertise'] ?? '', $search_query) !== false;
            $research_match = stripos($dosen['research_interest'] ?? '', $search_query) !== false;
            
            if (!$name_match && !$expertise_match && !$research_match) {
                $match = false;
            }
        }
        
        if ($match) {
            $filtered_list[] = $dosen;
        }
    }
    $dosen_list = $filtered_list;
}

include 'includes/header.php';
include 'includes/navbar.php';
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
<section class="py-4" style="background: #f8fafc;">
    <div class="container">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <form method="GET" class="d-flex">
                    <input type="text" name="q" class="form-control me-2" 
                           placeholder="Cari nama atau keahlian..." 
                           value="<?= htmlspecialchars($search_query) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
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
                    <a href="dosen.php?expertise=<?= urlencode($exp) ?>" 
                       class="btn btn-sm <?= $expertise_filter === $exp ? 'btn-primary' : 'btn-outline-primary' ?>">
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
                <a href="dosen.php?expertise=<?= urlencode($exp) ?>" 
                   class="btn btn-sm <?= $expertise_filter === $exp ? 'btn-primary' : 'btn-outline-primary' ?>">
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
        <?php if (empty($dosen_list)): ?>
        <div class="text-center py-5">
            <div class="display-4 text-muted mb-3">
                <i class="bi bi-person-x"></i>
            </div>
            <h4>Belum ada data dosen</h4>
            <p class="text-muted">Data dosen akan segera ditambahkan.</p>
        </div>
        <?php else: ?>

        <div class="row g-4">
            <?php foreach ($dosen_list as $dosen): ?>
            <div class="col-md-6 col-lg-4">
                <!-- PERBAIKAN 1: Tambahkan folder 'detail/' pada onclick card -->
                <div class="card border-0 shadow-sm h-100 dosen-card" style="transition: all 0.3s ease; cursor: pointer;" 
                     onclick="window.location.href='detail/detail-dosen.php?id=<?= $dosen['id'] ?>';">
                    <div class="card-body text-center p-4">
                        <!-- Foto -->
                        <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" 
                             style="width: 120px; height: 120px; background: #f4f6f8; overflow: hidden; border: 3px solid var(--primary-dark);">
                            <?php if (!empty($dosen['photo'])): ?>
                                <img src="assets/uploads/<?= htmlspecialchars($dosen['photo']) ?>"
                                     alt="<?= htmlspecialchars($dosen['name']) ?>"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="bi bi-person-fill" style="font-size: 3rem; color: #1a2a3a;"></i>
                            <?php endif; ?>
                        </div>

                        <!-- Nama dengan Gelar -->
                        <h5 class="mb-1" style="color: var(--primary-dark);">
                            <?php if (!empty($dosen['title_front'])): ?>
                            <small><?= htmlspecialchars($dosen['title_front']) ?></small>
                            <?php endif; ?>
                            <br><?= htmlspecialchars($dosen['name']) ?>
                            <?php if (!empty($dosen['title_behind'])): ?>
                            <small>, <?= htmlspecialchars($dosen['title_behind']) ?></small>
                            <?php endif; ?>
                        </h5>

                        <!-- NIDN -->
                        <?php if (!empty($dosen['nidn'])): ?>
                        <p class="text-muted small mb-2">NIDN: <?= htmlspecialchars($dosen['nidn']) ?></p>
                        <?php endif; ?>

                        <!-- Jabatan -->
                        <?php if (!empty($dosen['position'])): ?>
                        <p class="mb-2" style="color: var(--accent); font-size: 14px;">
                            <?= htmlspecialchars($dosen['position']) ?>
                        </p>
                        <?php endif; ?>

                        <!-- Expertise Badge -->
                        <?php if (!empty($dosen['expertise'])): ?>
                        <div class="mb-3">
                            <?php
                            $expertise_list = array_slice(explode(',', $dosen['expertise']), 0, 3);
                            foreach ($expertise_list as $exp):
                            ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary me-1 mb-1">
                                <?= htmlspecialchars(trim($exp)) ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>

                        <!-- Tombol Aksi -->
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <?php if (!empty($dosen['email'])): ?>
                            <a href="mailto:<?= htmlspecialchars($dosen['email']) ?>" 
                               class="btn btn-sm btn-outline-primary" title="Email"
                               onclick="event.stopPropagation();">
                                <i class="bi bi-envelope"></i>
                            </a>
                            <?php endif; ?>

                            <?php if (!empty($dosen['google_scholar'])): ?>
                            <a href="<?= htmlspecialchars($dosen['google_scholar']) ?>" 
                               target="_blank" class="btn btn-sm btn-outline-secondary" title="Google Scholar"
                               onclick="event.stopPropagation();">
                                <i class="bi bi-mortarboard"></i>
                            </a>
                            <?php endif; ?>

                            <?php if (!empty($dosen['orcid'])): ?>
                            <a href="<?= htmlspecialchars($dosen['orcid']) ?>" 
                               target="_blank" class="btn btn-sm btn-outline-info" title="ORCID"
                               onclick="event.stopPropagation();">
                                <i class="bi bi-link-45deg"></i>
                            </a>
                            <?php endif; ?>

                            <?php if (!empty($dosen['website'])): ?>
                            <a href="<?= htmlspecialchars($dosen['website']) ?>" 
                               target="_blank" class="btn btn-sm btn-outline-success" title="Website"
                               onclick="event.stopPropagation();">
                                <i class="bi bi-globe"></i>
                            </a>
                            <?php endif; ?>

                            <!-- PERBAIKAN 2: Tambahkan folder 'detail/' pada href tombol Lihat Profil -->
                            <a href="detail/detail-dosen.php?id=<?= $dosen['id'] ?>" 
                               class="btn btn-sm btn-primary" 
                               onclick="event.stopPropagation();">
                                <i class="bi bi-person-lines-fill"></i> Lihat Profil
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
<section class="py-5" style="background: #f8fafc;">
    <div class="container text-center">
        <h3 class="mb-3">Ingin berkolaborasi dengan dosen kami?</h3>
        <p class="text-muted mb-4">Hubungi kami untuk kerjasama penelitian, pengabdian masyarakat, atau konsultasi akademik.</p>
        <a href="kontak.php" class="btn btn-primary btn-lg">
            <i class="bi bi-envelope me-2"></i>Hubungi Kami
        </a>
    </div>
</section>

<!-- Custom CSS untuk hover effect -->
<style>
.dosen-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}

.dosen-card:hover .card-body {
    background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
}
</style>

<?php include 'includes/footer.php'; ?>
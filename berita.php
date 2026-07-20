<?php
require_once 'config/database.php';

$page_title = "Berita - HIMASTI IT Del";
$current_page = 'berita';

// Ambil berita yang sudah published
try {
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, u.name as author_name 
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN users u ON p.author_id = u.id
        WHERE p.status = 'published' 
          AND p.deleted_at IS NULL
        ORDER BY p.is_featured DESC, p.published_at DESC, p.created_at DESC
    ");
    $stmt->execute();
    $berita_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $berita_list = [];
}

// Ambil kategori untuk filter (hanya yang punya berita)
try {
    $stmt = $pdo->query("
        SELECT c.id, c.name, COUNT(p.id) as post_count 
        FROM categories c
        LEFT JOIN posts p ON c.id = p.category_id 
            AND p.status = 'published' 
            AND p.deleted_at IS NULL
        WHERE c.is_active = 1
        GROUP BY c.id, c.name
        HAVING post_count > 0
        ORDER BY c.name ASC
    ");
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// Filter
$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['q'] ?? '';

if ($category_filter || $search_query) {
    $filtered_list = [];
    foreach ($berita_list as $berita) {
        $match = true;
        
        if ($category_filter) {
            if ($berita['category_name'] != $category_filter) {
                $match = false;
            }
        }
        
        if ($search_query && $match) {
            $title_match = stripos($berita['title'], $search_query) !== false;
            $excerpt_match = stripos($berita['excerpt'] ?? '', $search_query) !== false;
            $content_match = stripos(strip_tags($berita['content']), $search_query) !== false;
            
            if (!$title_match && !$excerpt_match && !$content_match) {
                $match = false;
            }
        }
        
        if ($match) {
            $filtered_list[] = $berita;
        }
    }
    $berita_list = $filtered_list;
}

// Pisahkan featured dan regular
$featured_berita = array_filter($berita_list, fn($b) => $b['is_featured']);
$regular_berita = array_filter($berita_list, fn($b) => !$b['is_featured']);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-5 fw-bold mb-3">Berita & Artikel</h1>
                <p class="lead mb-4">Informasi terkini dari HIMASTI IT Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Berita</li>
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
                    <?php if ($category_filter): ?>
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category_filter) ?>">
                    <?php endif; ?>
                    <input type="text" name="q" class="form-control me-2" 
                           placeholder="Cari berita..." 
                           value="<?= htmlspecialchars($search_query) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i>
                    </button>
                    <?php if ($search_query || $category_filter): ?>
                    <a href="berita.php" class="btn btn-outline-secondary ms-2">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                    <span class="align-self-center text-muted small">Kategori:</span>
                    <a href="berita.php" class="btn btn-sm <?= !$category_filter ? 'btn-primary' : 'btn-outline-primary' ?>">
                        Semua
                    </a>
                    <?php foreach ($categories as $cat): ?>
                    <a href="berita.php?category=<?= urlencode($cat['name']) ?>" 
                       class="btn btn-sm <?= $category_filter === $cat['name'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($cat['name']) ?> (<?= $cat['post_count'] ?>)
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Berita (Jika Ada) -->
<?php if (!empty($featured_berita) && !$category_filter && !$search_query): ?>
<section class="py-5">
    <div class="container">
        <h3 class="mb-4">
            <i class="fas fa-star text-warning me-2"></i>Berita Unggulan
        </h3>
        <div class="row g-4">
            <?php foreach (array_slice($featured_berita, 0, 2) as $berita): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100 berita-card" 
                     style="transition: all 0.3s ease; cursor: pointer;"
                     onclick="window.location.href='detail/detail-berita.php?slug=<?= htmlspecialchars($berita['slug']) ?>';">
                    
                    <?php 
                    $image_path = 'assets/uploads/' . $berita['image'];
                    $has_image = !empty($berita['image']) && $berita['image'] != 'default.jpg' && file_exists($image_path);
                    ?>
                    
                    <?php if ($has_image): ?>
                        <img src="<?= htmlspecialchars($image_path) ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($berita['title']) ?>"
                             style="height: 280px; object-fit: cover;">
                    <?php else: ?>
                        <!-- PERBAIKAN: Background netral & elegan (tanpa gradasi mencolok) -->
                        <div style="height: 280px; background-color: #f1f5f9; display: flex; align-items: center; justify-content: center; border-bottom: 1px solid #e2e8f0;">
                            <i class="fas fa-newspaper" style="font-size: 4rem; color: #cbd5e1;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <?php if (!empty($berita['category_name'])): ?>
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-star me-1"></i><?= htmlspecialchars($berita['category_name']) ?>
                                </span>
                            <?php endif; ?>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M Y', strtotime($berita['published_at'] ?? $berita['created_at'])) ?>
                            </small>
                        </div>
                        
                        <h4 class="card-title mb-3" style="color: var(--primary-dark);">
                            <?= htmlspecialchars($berita['title']) ?>
                        </h4>
                        
                        <?php if (!empty($berita['excerpt'])): ?>
                        <p class="card-text text-muted mb-3">
                            <?= htmlspecialchars($berita['excerpt']) ?>
                        </p>
                        <?php endif; ?>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i> <?= htmlspecialchars($berita['author_name'] ?? 'Admin') ?>
                                <span class="mx-2">•</span>
                                <i class="fas fa-eye me-1"></i> <?= $berita['view_count'] ?? 0 ?>
                            </small>
                            <a href="detail/detail-berita.php?slug=<?= htmlspecialchars($berita['slug']) ?>" 
                               class="btn btn-sm btn-primary"
                               onclick="event.stopPropagation();">
                                Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Daftar Berita -->
<section class="py-5">
    <div class="container">
        <?php if (empty($berita_list)): ?>
        <div class="text-center py-5">
            <div class="display-4 text-muted mb-3">
                <i class="fas fa-newspaper"></i>
            </div>
            <h4>Belum ada berita</h4>
            <p class="text-muted">Berita akan segera ditambahkan.</p>
            <div class="mt-4">
                <a href="admin/berita/tambah.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Berita Pertama
                </a>
            </div>
        </div>
        <?php else: ?>

        <?php if (!$category_filter && !$search_query && !empty($featured_berita)): ?>
            <h3 class="mb-4">Berita Terbaru</h3>
        <?php endif; ?>

        <div class="row g-4">
            <?php foreach ($berita_list as $berita): ?>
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
                        <!-- PERBAIKAN: Background netral & elegan (tanpa gradasi mencolok) -->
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
                                <?= date('d M Y', strtotime($berita['published_at'] ?? $berita['created_at'])) ?>
                            </small>
                        </div>
                        
                        <!-- Judul -->
                        <h5 class="card-title mb-3" style="color: var(--primary-dark);">
                            <?= htmlspecialchars($berita['title']) ?>
                        </h5>
                        
                        <!-- Excerpt -->
                        <?php 
                        $excerpt = !empty($berita['excerpt']) 
                            ? $berita['excerpt'] 
                            : substr(strip_tags($berita['content']), 0, 120);
                        ?>
                        <p class="card-text text-muted mb-3">
                            <?= htmlspecialchars($excerpt) ?>...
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
        </div>

        <?php endif; ?>
    </div>
</section>

<!-- CTA -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container text-center">
        <h3 class="mb-3">Ingin berbagi informasi dengan kami?</h3>
        <p class="text-muted mb-4">Hubungi kami untuk informasi lebih lanjut atau kirimkan berita Anda.</p>
        <a href="kontak.php" class="btn btn-primary btn-lg">
            <i class="fas fa-envelope me-2"></i>Hubungi Kami
        </a>
    </div>
</section>

<!-- Custom CSS -->
<style>
.berita-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'config/database.php';

$page_title = "Agenda - HIMASTI IT Del";
$current_page = 'agenda';

// ==========================================
// AUTO-UPDATE: Ubah status agenda yang sudah lewat menjadi 'done' secara otomatis
// ==========================================
try {
    $pdo->exec("UPDATE events SET status = 'done' WHERE event_date < CURDATE() AND status IN ('upcoming', 'ongoing')");
} catch (PDOException $e) {
    // Abaikan error agar tidak mengganggu tampilan
}

// Ambil agenda yang aktif
try {
    $stmt = $pdo->query("
        SELECT * FROM events 
        WHERE status IN ('upcoming', 'ongoing')
        ORDER BY is_featured DESC, event_date ASC, start_time ASC
    ");
    $agenda_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $agenda_list = [];
}

// Pisahkan featured dan regular
$featured_agenda = array_filter($agenda_list, fn($a) => $a['is_featured']);
$regular_agenda = array_filter($agenda_list, fn($a) => !$a['is_featured']);

// Agenda yang sudah selesai
try {
    $stmt = $pdo->query("
        SELECT * FROM events 
        WHERE status = 'done'
        ORDER BY event_date DESC
        LIMIT 5
    ");
    $agenda_selesai = $stmt->fetchAll();
} catch (PDOException $e) {
    $agenda_selesai = [];
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-5 fw-bold mb-3">Agenda & Kegiatan</h1>
                <p class="lead mb-4">Jadwal acara dan kegiatan HIMASTI IT Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Agenda</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Agenda Unggulan -->
<?php if (!empty($featured_agenda)): ?>
<section class="py-5">
    <div class="container">
        <h3 class="mb-4">
            <i class="fas fa-star text-warning me-2"></i>Agenda Unggulan
        </h3>
        <div class="row g-4">
            <?php foreach ($featured_agenda as $agenda): ?>
            <div class="col-md-6">
                <div class="card border-0 shadow-lg h-100 agenda-card" 
                     style="cursor: pointer; transition: all 0.3s;"
                     onclick="window.location.href='detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>';">
                    
                    <?php 
                    $image_path = 'assets/uploads/' . $agenda['image'];
                    $has_image = !empty($agenda['image']) && $agenda['image'] != 'default-event.jpg' && file_exists($image_path);
                    ?>
                    
                    <?php if ($has_image): ?>
                        <img src="<?= htmlspecialchars($image_path) ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($agenda['title']) ?>"
                             style="height: 300px; object-fit: cover;">
                    <?php else: ?>
                        <div style="height: 300px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-alt" style="font-size: 6rem; color: white; opacity: 0.5;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-star me-1"></i>Unggulan
                            </span>
                            <?php
                            $status_class = $agenda['status'] == 'ongoing' ? 'bg-success' : 'bg-primary';
                            $status_text = $agenda['status'] == 'ongoing' ? 'Sedang Berlangsung' : 'Akan Datang';
                            ?>
                            <span class="badge <?= $status_class ?>">
                                <?= $status_text ?>
                            </span>
                        </div>
                        
                        <h4 class="card-title mb-3" style="color: var(--primary-dark);">
                            <?= htmlspecialchars($agenda['title']) ?>
                        </h4>
                        
                        <?php if (!empty($agenda['description'])): ?>
                        <p class="card-text text-muted mb-3">
                            <?= htmlspecialchars($agenda['description']) ?>
                        </p>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar me-2 text-primary" style="width: 20px;"></i>
                                <small>
                                    <strong><?= date('d F Y', strtotime($agenda['event_date'])) ?></strong>
                                    <?php if (!empty($agenda['start_time'])): ?>
                                        | <?= date('H:i', strtotime($agenda['start_time'])) ?> WIB
                                        <?php if (!empty($agenda['end_time'])): ?>
                                            - <?= date('H:i', strtotime($agenda['end_time'])) ?> WIB
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                            
                            <?php if (!empty($agenda['location'])): ?>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt me-2 text-danger" style="width: 20px;"></i>
                                <small><?= htmlspecialchars($agenda['location']) ?></small>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($agenda['category'])): ?>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-tag me-2 text-info" style="width: 20px;"></i>
                                <small><?= htmlspecialchars($agenda['category']) ?></small>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <a href="detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>" 
                           class="btn btn-primary"
                           onclick="event.stopPropagation();">
                            Detail Acara <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Agenda Akan Datang -->
<section class="py-5" style="background: #f8fafc;">
    <div class="container">
        <?php if (!empty($featured_agenda)): ?>
            <h3 class="mb-4">Agenda Lainnya</h3>
        <?php else: ?>
            <h3 class="mb-4">Agenda Akan Datang</h3>
        <?php endif; ?>

        <?php if (empty($regular_agenda) && empty($featured_agenda)): ?>
        <div class="text-center py-5">
            <div class="display-4 text-muted mb-3">
                <i class="fas fa-calendar"></i>
            </div>
            <h4>Belum ada agenda</h4>
            <p class="text-muted">Agenda akan segera ditambahkan.</p>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <?php foreach ($regular_agenda as $agenda): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 agenda-card" 
                     style="cursor: pointer; transition: all 0.3s;"
                     onclick="window.location.href='detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>';">
                    
                    <?php 
                    $image_path = 'assets/uploads/' . $agenda['image'];
                    $has_image = !empty($agenda['image']) && $agenda['image'] != 'default-event.jpg' && file_exists($image_path);
                    ?>
                    
                    <?php if ($has_image): ?>
                        <img src="<?= htmlspecialchars($image_path) ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($agenda['title']) ?>"
                             style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-calendar-alt" style="font-size: 4rem; color: white; opacity: 0.5;"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <?php if (!empty($agenda['category'])): ?>
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    <?= htmlspecialchars($agenda['category']) ?>
                                </span>
                            <?php endif; ?>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M Y', strtotime($agenda['event_date'])) ?>
                            </small>
                        </div>
                        
                        <h5 class="card-title mb-3" style="color: var(--primary-dark);">
                            <?= htmlspecialchars($agenda['title']) ?>
                        </h5>
                        
                        <?php if (!empty($agenda['description'])): ?>
                        <p class="card-text text-muted mb-3">
                            <?= htmlspecialchars(substr($agenda['description'], 0, 100)) ?>...
                        </p>
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <?php if (!empty($agenda['location'])): ?>
                            <small class="text-muted d-block mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($agenda['location']) ?>
                            </small>
                            <?php endif; ?>
                            
                            <?php if (!empty($agenda['start_time'])): ?>
                            <small class="text-muted d-block">
                                <i class="fas fa-clock me-1"></i> 
                                <?= date('H:i', strtotime($agenda['start_time'])) ?>
                                <?php if (!empty($agenda['end_time'])): ?>
                                    - <?= date('H:i', strtotime($agenda['end_time'])) ?> WIB
                                <?php endif; ?>
                            </small>
                            <?php endif; ?>
                        </div>
                        
                        <a href="detail/detail-agenda.php?slug=<?= htmlspecialchars($agenda['slug']) ?>" 
                           class="btn btn-sm btn-primary"
                           onclick="event.stopPropagation();">
                            Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- Agenda Selesai -->
<?php if (!empty($agenda_selesai)): ?>
<section class="py-5">
    <div class="container">
        <h3 class="mb-4">Agenda yang Sudah Selesai</h3>
        <div class="row g-4">
            <?php foreach ($agenda_selesai as $agenda): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100" style="opacity: 0.7;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-secondary">Selesai</span>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M Y', strtotime($agenda['event_date'])) ?>
                            </small>
                        </div>
                        
                        <h5 class="card-title mb-3">
                            <?= htmlspecialchars($agenda['title']) ?>
                        </h5>
                        
                        <?php if (!empty($agenda['location'])): ?>
                        <small class="text-muted d-block mb-1">
                            <i class="fas fa-map-marker-alt me-1"></i> <?= htmlspecialchars($agenda['location']) ?>
                        </small>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<style>
.agenda-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}
</style>

<?php include 'includes/footer.php'; ?>
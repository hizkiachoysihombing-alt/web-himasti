<?php
// alumni.php - Halaman Alumni Publik (Grouped by Angkatan)
require_once 'config/database.php';

// Ambil statistik alumni
try {
    $stats = [
        'total' => $pdo->query("SELECT COUNT(*) FROM alumni WHERE is_active = 1")->fetchColumn(),
        'companies' => $pdo->query("SELECT COUNT(DISTINCT company) FROM alumni WHERE is_active = 1 AND company IS NOT NULL")->fetchColumn(),
    ];
} catch (PDOException $e) {
    $stats = ['total' => 0, 'companies' => 0];
}

// Ambil semua tahun lulusan
try {
    $years = $pdo->query("
        SELECT DISTINCT graduation_year 
        FROM alumni 
        WHERE is_active = 1 AND graduation_year IS NOT NULL 
        ORDER BY graduation_year DESC
    ")->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $years = [];
}

// Search functionality
$search = trim($_GET['search'] ?? '');
$selected_year = $_GET['year'] ?? '';

// Ambil alumni berdasarkan tahun dan search
$alumni_by_year = [];

try {
    $sql = "SELECT * FROM alumni WHERE is_active = 1";
    
    if (!empty($search)) {
        $sql .= " AND (name LIKE '%" . $pdo->quote($search) . "%' 
                     OR current_position LIKE '%" . $pdo->quote($search) . "%'
                     OR company LIKE '%" . $pdo->quote($search) . "%')";
    }
    
    if (!empty($selected_year)) {
        $sql .= " AND graduation_year = " . (int)$selected_year;
    }
    
    $sql .= " ORDER BY graduation_year DESC, is_featured DESC, name ASC";
    
    $all_alumni = $pdo->query($sql)->fetchAll();
    
    // Group by year
    foreach ($all_alumni as $alumni) {
        $year = $alumni['graduation_year'] ?? 'Lainnya';
        $alumni_by_year[$year][] = $alumni;
    }
    
} catch (PDOException $e) {
    $alumni_by_year = [];
}

// Ambil featured alumni
try {
    $featured = $pdo->query("
        SELECT * FROM alumni 
        WHERE is_active = 1 AND is_featured = 1 
        ORDER BY graduation_year DESC 
        LIMIT 4
    ")->fetchAll();
} catch (PDOException $e) {
    $featured = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni - HIMASTI IT Del</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
        body { background: #f4f6f8; }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        .header h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }
        .header p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Stats */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: -40px auto 40px;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-card .number {
            font-size: 42px;
            font-weight: 700;
            color: #1a2a3a;
            margin-bottom: 10px;
        }
        .stat-card .label {
            color: #64748b;
            font-size: 14px;
        }
        
        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        /* Search & Filter Section */
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            margin-bottom: 40px;
        }
        .search-section h3 {
            color: #1a2a3a;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-form {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1a2a3a;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #4a90a4;
            box-shadow: 0 0 0 3px rgba(74, 144, 164, 0.1);
        }
        .btn {
            padding: 14px 28px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: fit-content;
        }
        .btn-primary {
            background: #1a2a3a;
            color: white;
        }
        .btn-primary:hover {
            background: #2c3e50;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 42, 58, 0.3);
        }
        .btn-secondary {
            background: #e2e8f0;
            color: #1a2a3a;
        }
        .btn-secondary:hover {
            background: #cbd5e1;
        }
        
        /* Section */
        .section {
            margin-bottom: 50px;
        }
        .section-title {
            font-size: 32px;
            color: #1a2a3a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .section-subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }
        
        /* Featured Alumni */
        .featured-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        .alumni-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .alumni-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .alumni-card .photo {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 64px;
        }
        .alumni-card .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .alumni-card .content {
            padding: 20px;
        }
        .alumni-card .name {
            font-size: 20px;
            font-weight: 700;
            color: #1a2a3a;
            margin-bottom: 5px;
        }
        .alumni-card .position {
            color: #4a90a4;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .alumni-card .company {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .alumni-card .meta {
            display: flex;
            gap: 15px;
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 15px;
        }
        .alumni-card .meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .alumni-card .social {
            display: flex;
            gap: 10px;
        }
        .alumni-card .social a {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a2a3a;
            text-decoration: none;
            transition: all 0.3s;
        }
        .alumni-card .social a:hover {
            background: #1a2a3a;
            color: white;
        }
        
        /* Alumni by Year */
        .year-section {
            margin-bottom: 40px;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .year-header {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            color: white;
            padding: 20px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .year-header h3 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .year-header .count {
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
        }
        .year-content {
            padding: 25px 30px;
        }
        .alumni-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .alumni-item {
            display: flex;
            gap: 15px;
            padding: 20px;
            background: #f8fafc;
            border-radius: 8px;
            transition: all 0.3s;
            border: 2px solid transparent;
        }
        .alumni-item:hover {
            background: white;
            border-color: #4a90a4;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        .alumni-item .avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            flex-shrink: 0;
        }
        .alumni-item .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        .alumni-item .info {
            flex: 1;
            min-width: 0;
        }
        .alumni-item .name {
            font-size: 17px;
            font-weight: 700;
            color: #1a2a3a;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .alumni-item .position {
            color: #4a90a4;
            font-size: 14px;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .alumni-item .meta {
            font-size: 13px;
            color: #94a3b8;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .alumni-item .meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }
        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        .empty-state h3 {
            color: #1a2a3a;
            margin-bottom: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header h1 { font-size: 32px; }
            .stats { grid-template-columns: 1fr; }
            .search-form { grid-template-columns: 1fr; }
            .section-title { font-size: 24px; }
            .alumni-list { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1><i class="fas fa-graduation-cap"></i> Alumni Network</h1>
        <p>Terhubung dengan alumni HIMASTI IT Del di seluruh dunia</p>
    </div>
    
    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="number"><?= $stats['total'] ?></div>
            <div class="label">Total Alumni</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= $stats['companies'] ?></div>
            <div class="label">Perusahaan</div>
        </div>
        <div class="stat-card">
            <div class="number"><?= count($years) ?></div>
            <div class="label">Angkatan</div>
        </div>
    </div>
    
    <div class="container">
        <!-- Search & Filter -->
        <div class="search-section">
            <h3><i class="fas fa-search"></i> Cari Alumni</h3>
            <form method="GET" class="search-form">
                <div class="form-group">
                    <label>Kata Kunci</label>
                    <input type="text" name="search" 
                           placeholder="Cari berdasarkan nama, posisi, atau perusahaan..." 
                           value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="form-group">
                    <label>Filter Angkatan</label>
                    <select name="year">
                        <option value="">Semua Angkatan</option>
                        <?php foreach ($years as $y): ?>
                        <option value="<?= $y ?>" <?= $selected_year == $y ? 'selected' : '' ?>>
                            Angkatan <?= $y ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    <?php if (!empty($search) || !empty($selected_year)): ?>
                    <a href="alumni.php" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Featured Alumni -->
        <?php if (!empty($featured) && empty($search) && empty($selected_year)): ?>
        <div class="section">
            <h2 class="section-title">
                <i class="fas fa-star"></i> Featured Alumni
            </h2>
            <p class="section-subtitle">Alumni berprestasi yang menginspirasi</p>
            
            <div class="featured-grid">
                <?php foreach ($featured as $alumni): ?>
                <div class="alumni-card">
                    <?php if (!empty($alumni['photo'])): ?>
                        <div class="photo">
                            <img src="assets/uploads/<?= htmlspecialchars($alumni['photo']) ?>" 
                                 alt="<?= htmlspecialchars($alumni['name']) ?>"
                                 onerror="this.parentElement.innerHTML='<i class=\'fas fa-user\'></i>'">
                        </div>
                    <?php else: ?>
                        <div class="photo">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="content">
                        <div class="name"><?= htmlspecialchars($alumni['name']) ?></div>
                        <div class="position"><?= htmlspecialchars($alumni['current_position'] ?? '-') ?></div>
                        <div class="company"><?= htmlspecialchars($alumni['company'] ?? '-') ?></div>
                        
                        <div class="meta">
                            <?php if (!empty($alumni['graduation_year'])): ?>
                            <span><i class="fas fa-calendar"></i> Angkatan <?= $alumni['graduation_year'] ?></span>
                            <?php endif; ?>
                            <?php if (!empty($alumni['location'])): ?>
                            <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($alumni['location']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="social">
                            <?php if (!empty($alumni['linkedin'])): ?>
                            <a href="<?= htmlspecialchars($alumni['linkedin']) ?>" target="_blank" title="LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <?php endif; ?>
                            <?php if (!empty($alumni['company_website'])): ?>
                            <a href="<?= htmlspecialchars($alumni['company_website']) ?>" target="_blank" title="Website">
                                <i class="fas fa-globe"></i>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Alumni by Year -->
        <div class="section">
            <h2 class="section-title">
                <i class="fas fa-users"></i> Direktori Alumni
            </h2>
            <p class="section-subtitle">
                <?php if (!empty($search)): ?>
                    Hasil pencarian untuk "<?= htmlspecialchars($search) ?>"
                <?php elseif (!empty($selected_year)): ?>
                    Angkatan <?= $selected_year ?>
                <?php else: ?>
                    Semua alumni berdasarkan angkatan
                <?php endif; ?>
            </p>
            
            <?php if (!empty($alumni_by_year)): ?>
                <?php foreach ($alumni_by_year as $year => $alumni_list): ?>
                <div class="year-section">
                    <div class="year-header">
                        <h3>
                            <i class="fas fa-graduation-cap"></i> 
                            Angkatan <?= $year ?>
                        </h3>
                        <span class="count"><?= count($alumni_list) ?> alumni</span>
                    </div>
                    <div class="year-content">
                        <div class="alumni-list">
                            <?php foreach ($alumni_list as $alumni): ?>
                            <div class="alumni-item">
                                <?php if (!empty($alumni['photo'])): ?>
                                <div class="avatar">
                                    <img src="assets/uploads/<?= htmlspecialchars($alumni['photo']) ?>" 
                                         alt="<?= htmlspecialchars($alumni['name']) ?>"
                                         onerror="this.parentElement.innerHTML='<i class=\'fas fa-user\'></i>'">
                                </div>
                                <?php else: ?>
                                <div class="avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <?php endif; ?>
                                
                                <div class="info">
                                    <div class="name"><?= htmlspecialchars($alumni['name']) ?></div>
                                    <div class="position"><?= htmlspecialchars($alumni['current_position'] ?? '-') ?></div>
                                    <div class="meta">
                                        <?php if (!empty($alumni['company'])): ?>
                                        <span><i class="fas fa-building"></i> <?= htmlspecialchars($alumni['company']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($alumni['location'])): ?>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($alumni['location']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-user-slash"></i>
                <h3>Tidak Ada Alumni Ditemukan</h3>
                <p>Coba ubah kata kunci pencarian atau filter Anda</p>
                <a href="alumni.php" class="btn btn-primary" style="margin-top: 20px;">
                    <i class="fas fa-redo"></i> Reset Pencarian
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
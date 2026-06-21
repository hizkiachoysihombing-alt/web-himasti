<?php
// admin/dashboard.php - Tema HIMASTI
require_once 'cek-login.php';
require_once '../config/database.php';
require_once '../config/auth.php';

try {
    $stats = [
        'berita' => $pdo->query("SELECT COUNT(*) FROM posts WHERE status='published'")->fetchColumn(),
        'dosen' => $pdo->query("SELECT COUNT(*) FROM lecturers WHERE is_active=1")->fetchColumn(),
        'agenda' => $pdo->query("SELECT COUNT(*) FROM events WHERE status='upcoming'")->fetchColumn(),
        'alumni' => $pdo->query("SELECT COUNT(*) FROM alumni WHERE is_active=1")->fetchColumn(),
    ];
} catch (PDOException $e) {
    $stats = ['berita' => 0, 'dosen' => 0, 'agenda' => 0, 'alumni' => 0];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - HIMASTI IT Del</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f4f6f8; display: flex; min-height: 100vh; }
        
        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #1a2a3a;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }
        .sidebar-header h2 { 
            color: #ffffff; 
            font-size: 22px; 
            margin-bottom: 5px; 
            letter-spacing: 1px;
            font-weight: 700;
        }
        .sidebar-header p { color: #b0bec5; font-size: 12px; }
        
        .menu { list-style: none; padding: 20px 0; }
        .menu li a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .menu li a:hover { 
            background: rgba(61, 90, 115, 0.3); 
            border-left-color: #4a90a4;
        }
        .menu li a.active { 
            background: #2c3e50; 
            border-left-color: #4a90a4;
        }
        .menu-divider {
            color: #7f8c8d;
            font-size: 11px;
            padding: 15px 20px 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        /* Main Content */
        .main { margin-left: 250px; padding: 30px; width: calc(100% - 250px); }
        .header {
            background: white;
            padding: 20px 25px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .header h1 { color: #1a2a3a; font-size: 24px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-info span { color: #666; font-size: 14px; }
        .user-role { 
            background: #1a2a3a; 
            color: white; 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 600;
        }
        .btn-logout {
            background: #c0392b;
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .btn-logout:hover { background: #a93226; }
        
        /* Welcome Section */
        .welcome {
            background: linear-gradient(135deg, #1a2a3a 0%, #2c3e50 100%);
            color: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .welcome h2 { font-size: 24px; margin-bottom: 10px; }
        .welcome p { opacity: 0.9; }
        
        /* Stats Cards */
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border-left: 4px solid #1a2a3a;
            transition: transform 0.2s;
        }
        .stat-card:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
        }
        .stat-card h3 { 
            color: #7f8c8d; 
            font-size: 14px; 
            margin-bottom: 10px; 
            font-weight: 500; 
        }
        .stat-card .number { 
            font-size: 36px; 
            color: #1a2a3a; 
            font-weight: 700; 
        }
        .stat-card .icon { 
            float: right; 
            font-size: 40px; 
            opacity: 0.2;
            margin-top: -10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; width: 100%; }
            body { flex-direction: column; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>HIMASTI</h2>
            <p>Himpunan Mahasiswa Sarjana Informatika</p>
        </div>
        <ul class="menu">
            <li><a href="dashboard.php" class="active"> Dashboard</a></li>
            
            <li class="menu-divider">Konten</li>
            <li><a href="berita/index.php">📰 Kelola Berita</a></li>
            <li><a href="agenda/index.php">📅 Kelola Agenda</a></li>
            <li><a href="galeri/index.php">🖼️ Kelola Galeri</a></li>
            
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin'): ?>
                <li class="menu-divider">Master Data (Admin Only)</li>
                <li><a href="dosen/index.php">👨‍ Kelola Dosen</a></li>
                <li><a href="alumni/index.php">🎓 Kelola Alumni</a></li>
                <li><a href="users/index.php"> Kelola User</a></li>
                <li><a href="settings/index.php">️ Pengaturan</a></li>
            <?php endif; ?>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="user-info">
                <span>Halo, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></span>
                <span class="user-role"><?= strtoupper($_SESSION['role']) ?></span>
                <a href="login.php?logout=1" class="btn-logout">Logout</a>
            </div>
        </div>
        
        <div class="welcome">
            <h2>Selamat Datang di Panel Admin! 👋</h2>
            <p>Ini adalah dashboard untuk mengelola website HIMASTI IT Del. Silakan pilih menu di samping untuk mulai mengelola konten.</p>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <div class="icon">📰</div>
                <h3>Berita Terpublikasi</h3>
                <div class="number"><?= $stats['berita'] ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">📅</div>
                <h3>Agenda Mendatang</h3>
                <div class="number"><?= $stats['agenda'] ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">👨‍🏫</div>
                <h3>Dosen Aktif</h3>
                <div class="number"><?= $stats['dosen'] ?></div>
            </div>
            <div class="stat-card">
                <div class="icon">🎓</div>
                <h3>Alumni Terdaftar</h3>
                <div class="number"><?= $stats['alumni'] ?></div>
            </div>
        </div>
    </div>
</body>
</html>
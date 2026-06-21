
<?php
// admin/berita/index.php - Daftar Berita (CRUD Read)
require_once '../cek-login.php';
require_once '../../config/database.php';
require_once '../../config/auth.php';

// Cek apakah user memiliki akses editor atau lebih tinggi
cek_editor();

// Handle delete jika ada request
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['success'] = "Berita berhasil dihapus!";
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['error'] = "Gagal menghapus berita: " . $e->getMessage();
    }
}

// Ambil semua berita
try {
    $stmt = $pdo->prepare("
        SELECT posts.*, categories.name AS category_name, users.name AS author_name
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.author_id = users.id
        ORDER BY posts.created_at DESC
    ");
    $stmt->execute();
    $berita_list = $stmt->fetchAll();
} catch (PDOException $e) {
    $berita_list = [];
    $error_msg = "Gagal mengambil data berita: " . $e->getMessage();
}

$page_title = "Kelola Berita";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Admin HIMASTI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f6f8; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 250px;
            background: #1a2a3a;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { color: #ffffff; font-size: 22px; margin-bottom: 5px; font-weight: 700; }
        .sidebar-header p { color: #b0bec5; font-size: 12px; }
        .menu { list-style: none; padding: 20px 0; }
        .menu li a {
            display: block; color: white; text-decoration: none;
            padding: 12px 20px; transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        .menu li a:hover { background: rgba(61, 90, 115, 0.3); border-left-color: #4a90a4; }
        .menu li a.active { background: #2c3e50; border-left-color: #4a90a4; }
        .menu-divider {
            color: #7f8c8d; font-size: 11px; padding: 15px 20px 5px;
            text-transform: uppercase; letter-spacing: 1px; font-weight: 600;
        }
        .main { margin-left: 250px; padding: 30px; }
        .content-card {
            background: white; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05); padding: 25px;
        }
        .table img { width: 60px; height: 40px; object-fit: cover; border-radius: 4px; }
        .badge-status { font-size: 11px; padding: 5px 10px; border-radius: 20px; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>HIMASTI</h2>
            <p>Panel Admin</p>
        </div>
        <ul class="menu">
            <li><a href="../dashboard.php"> Dashboard</a></li>
            <li class="menu-divider">Konten</li>
            <li><a href="index.php" class="active">📰 Kelola Berita</a></li>
            <li><a href="../agenda/index.php">📅 Kelola Agenda</a></li>
            <li><a href="../galeri/index.php">🖼️ Kelola Galeri</a></li>
            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'super_admin'): ?>
                <li class="menu-divider">Master Data</li>
                <li><a href="../dosen/index.php">👨‍🏫 Kelola Dosen</a></li>
                <li><a href="../alumni/index.php">🎓 Kelola Alumni</a></li>
                <li><a href="../users/index.php">👥 Kelola User</a></li>
            <?php endif; ?>
            <li class="menu-divider">Lainnya</li>
            <li><a href="../login.php?logout=1">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-newspaper me-2"></i><?= $page_title ?></h2>
            <a href="tambah.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Berita
            </a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <div class="content-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="80">Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($berita_list)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada berita.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($berita_list as $berita): ?>
                                <tr>
                                    <td>
                                        <img src="<?= !empty($berita['image']) && $berita['image'] != 'default.jpg' ? '../../assets/uploads/' . $berita['image'] : 'https://via.placeholder.com/60x40?text=News' ?>" alt="<?= htmlspecialchars($berita['title']) ?>">
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($berita['title']) ?></strong>
                                    </td>
                                    <td>
                                        <?php if (!empty($berita['category_name'])): ?>
                                            <span class="badge bg-secondary"><?= htmlspecialchars($berita['category_name']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($berita['author_name'] ?? 'Admin') ?></td>
                                    <td>
                                        <?php if ($berita['status'] == 'published'): ?>
                                            <span class="badge bg-success badge-status">Published</span>
                                        <?php elseif ($berita['status'] == 'draft'): ?>
                                            <span class="badge bg-warning badge-status">Draft</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary badge-status">Archived</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($berita['created_at'])) ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $berita['id'] ?>" class="btn btn-sm btn-info text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="../../detail-berita.php?slug=<?= $berita['slug'] ?>" target="_blank" class="btn btn-sm btn-secondary" title="Lihat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="?delete=<?= $berita['id'] ?>" class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus berita ini?')" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
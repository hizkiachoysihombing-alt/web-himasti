<?php
// akademik.php - Halaman Kurikulum Prodi Informatika IT Del
require_once 'config/database.php';
require_once 'config/auth.php';
require_once 'includes/functions.php';

$page_title = 'Kurikulum - HIMASTI IT Del';

// Data kurikulum IT Del Tahun 2024 (RESMI)
$kurikulum_data = [
    1 => [
        ['kode' => 'MAS1101', 'nama' => 'Matematika Dasar I', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => 'KUS1101', 'nama' => 'Bahasa Inggris I', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => 'KUS1102', 'nama' => 'Pembentukan Karakter Del', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => 'KUS1001', 'nama' => 'Bahasa Indonesia', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => '10S1001', 'nama' => 'Matematika Diskrit', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S1111', 'nama' => 'Pemograman Fungsional (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => 'KUS0101', 'nama' => 'Penyelesaian Masalah di Dunia Digital', 'sks' => 2, 'jenis' => 'Wajib'],
    ],
    2 => [
        ['kode' => 'MAS1201', 'nama' => 'Matematika Dasar II', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => 'KUS1202', 'nama' => 'Pengantar Rekayasa dan Desain', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => '11S1221', 'nama' => 'Pemodelan dan Simulasi (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S1231', 'nama' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S1201', 'nama' => 'Pemograman Prosedural (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => 'KUS1201', 'nama' => 'Bahasa Inggris II', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => 'KUS0001', 'nama' => 'Pancasila', 'sks' => 2, 'jenis' => 'Wajib'],
    ],
    3 => [
        ['kode' => 'KUS0202', 'nama' => 'Agama', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => '11S2126', 'nama' => 'Teori Bahasa Formal dan Automata', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S2001', 'nama' => 'Jaringan Komputer (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S2113', 'nama' => 'Pemrograman Berorientasi Objek (+P)', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '10S1003', 'nama' => 'Arsitektur dan Organisasi Komputer (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S1003', 'nama' => 'Basis Data (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => 'KUS0002', 'nama' => 'Agama Kristen', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => 'KUS0003', 'nama' => 'Agama Katolik', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => 'KUS0004', 'nama' => 'Agama Islam', 'sks' => 2, 'jenis' => 'Wajib'],
    ],
    4 => [
        ['kode' => 'MAS2101', 'nama' => 'Probabilitas dan Statistika', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S2201', 'nama' => 'Aljabar Linier', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S2002', 'nama' => 'Sistem Operasi (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S2215', 'nama' => 'Algoritma dan Struktur Data (+P)', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S2223', 'nama' => 'Logika Informatika', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S2224', 'nama' => 'Interaksi Manusia Komputer', 'sks' => 3, 'jenis' => 'Wajib'],
    ],
    5 => [
        ['kode' => '11S3133', 'nama' => 'Pengembangan Aplikasi Berbasis Web (+P)', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S3132', 'nama' => 'Analisis dan Perancangan Perangkat Lunak', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '10S3001', 'nama' => 'Kecerdasan Buatan (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S3126', 'nama' => 'Manajemen Proyek Teknologi Informasi', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S3135', 'nama' => 'Pengujian dan Penjaminan Mutu Perangkat Lunak (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S3143', 'nama' => 'Kriptografi dan Keamanan Informasi', 'sks' => 3, 'jenis' => 'Wajib'],
    ],
    6 => [
        ['kode' => 'KUS0201', 'nama' => 'Bahasa Inggris III', 'sks' => 2, 'jenis' => 'Wajib'],
        ['kode' => '11S3244', 'nama' => 'Keamanan Perangkat Lunak', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S3237', 'nama' => 'Pengembangan Aplikasi Mobile (+P)', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S3242', 'nama' => 'Pembelajaran Mesin (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S3228', 'nama' => 'Proyek Perangkat Lunak (+P)', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S3246', 'nama' => 'Sistem Paralel dan Terdistribusi (+P)', 'sks' => 3, 'jenis' => 'Wajib'],
    ],
    7 => [
        ['kode' => '11S4190', 'nama' => 'Kerja Praktik', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S4093', 'nama' => 'Tugas Akhir 1', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S4051', 'nama' => 'Pemrograman Berbasis Blok', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4053', 'nama' => 'Pengembangan Aplikasi Platform Khusus', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4055', 'nama' => 'Pengujian Otomasi', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4056', 'nama' => 'Ethical Hacking dan Penetration Testing', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4062', 'nama' => 'Pembelajaran Mesin Lanjut', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3061', 'nama' => 'Magang 1', 'sks' => 1, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3062', 'nama' => 'Magang 2', 'sks' => 2, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3063', 'nama' => 'Magang 3', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3064', 'nama' => 'Magang 4', 'sks' => 4, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3065', 'nama' => 'Magang 5', 'sks' => 5, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3066', 'nama' => 'Magang 6', 'sks' => 6, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3071', 'nama' => 'Penelitian 1', 'sks' => 1, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3072', 'nama' => 'Penelitian 2', 'sks' => 2, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3073', 'nama' => 'Penelitian 3', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3074', 'nama' => 'Penelitian 4', 'sks' => 4, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3075', 'nama' => 'Penelitian 5', 'sks' => 5, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3076', 'nama' => 'Penelitian 6', 'sks' => 6, 'jenis' => 'Pilihan'],
    ],
    8 => [
        ['kode' => 'TIS0001', 'nama' => 'Keteknowiraan', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S4094', 'nama' => 'Tugas Akhir 2', 'sks' => 4, 'jenis' => 'Wajib'],
        ['kode' => '11S4195', 'nama' => 'Kapita Selekta', 'sks' => 3, 'jenis' => 'Wajib'],
        ['kode' => '11S4052', 'nama' => 'Pembangunan Aplikasi Berbasis Service', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4054', 'nama' => 'UI/UX Design', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4057', 'nama' => 'Keamanan Jaringan Siber', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4063', 'nama' => 'Kecerdasan Komputasional', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => '11S4064', 'nama' => 'Visi Komputer', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3051', 'nama' => 'Studi/Proyek Independen 1', 'sks' => 1, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3052', 'nama' => 'Studi/Proyek Independen 2', 'sks' => 2, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3053', 'nama' => 'Studi/Proyek Independen 3', 'sks' => 3, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3054', 'nama' => 'Studi/Proyek Independen 4', 'sks' => 4, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3055', 'nama' => 'Studi/Proyek Independen 5', 'sks' => 5, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS3056', 'nama' => 'Studi/Proyek Independen 6', 'sks' => 6, 'jenis' => 'Pilihan'],
        ['kode' => 'KUS0203', 'nama' => 'Kewarganegaraan', 'sks' => 2, 'jenis' => 'Wajib'],
    ],
];

// Hitung total SKS
$total_sks = 0;
foreach ($kurikulum_data as $semester => $mks) {
    foreach ($mks as $mk) {
        $total_sks += $mk['sks'];
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-medium) 100%); padding: 100px 0 80px;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-4 fw-bold mb-3">Kurikulum Prodi Informatika</h1>
                <p class="lead mb-4">Kurikulum Tahun 2024 - Institut Teknologi Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Akademik</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Info Cards -->
<section class="py-5" style="margin-top: -50px;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-lg p-4 text-center">
                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-graduation-cap text-white fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-primary mb-1"><?= $total_sks ?></h3>
                    <p class="text-muted mb-0">Total SKS</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg p-4 text-center">
                    <div class="rounded-circle bg-success d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-clock text-white fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-success mb-1">8</h3>
                    <p class="text-muted mb-0">Semester</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg p-4 text-center">
                    <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-book text-white fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-warning mb-1">100+</h3>
                    <p class="text-muted mb-0">Mata Kuliah</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-lg p-4 text-center">
                    <div class="rounded-circle bg-info d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                        <i class="fas fa-certificate text-white fs-3"></i>
                    </div>
                    <h3 class="fw-bold text-info mb-1">2024</h3>
                    <p class="text-muted mb-0">Tahun Kurikulum</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Capaian Pembelajaran -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold mb-2" style="color: var(--accent);">Learning Outcomes</h6>
            <h2 style="color: var(--primary-dark);">Capaian Pembelajaran Lulusan</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h5 class="mb-0">Sikap</h5>
                    </div>
                    <p class="text-muted mb-0">Bertakwa kepada Tuhan YME, beretika profesional, dan memiliki jiwa kepemimpinan.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h5 class="mb-0">Pengetahuan</h5>
                    </div>
                    <p class="text-muted mb-0">Menguasai konsep teoritis informatika, algoritma, dan teknologi terkini.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-warning text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h5 class="mb-0">Keterampilan Umum</h5>
                    </div>
                    <p class="text-muted mb-0">Mampu berpikir kritis, berkomunikasi efektif, dan bekerja dalam tim.</p>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                            <i class="fas fa-code"></i>
                        </div>
                        <h5 class="mb-0">Keterampilan Khusus</h5>
                    </div>
                    <p class="text-muted mb-0">Mampu merancang, mengembangkan, dan mengimplementasikan sistem informatika.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Struktur Kurikulum dengan Tabs -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-uppercase fw-bold mb-2" style="color: var(--accent);">Struktur Kurikulum 2024</h6>
            <h2 style="color: var(--primary-dark);">Mata Kuliah Per Semester</h2>
        </div>
        <!-- Tabs Navigation dengan Highlight -->
<div class="mb-4">
    <ul class="nav nav-pills justify-content-center flex-wrap gap-2" id="semesterTabs" role="tablist">
        <?php foreach ($kurikulum_data as $semester => $mks): 
            $total_sks_semester = array_sum(array_column($mks, 'sks'));
        ?>
        <li class="nav-item" role="presentation">
            <button class="nav-link semester-tab <?= $semester === 1 ? 'active' : '' ?>" 
                    id="semester-<?= $semester ?>-tab"
                    data-bs-toggle="pill" 
                    data-bs-target="#semester-<?= $semester ?>" 
                    type="button" 
                    role="tab"
                    aria-controls="semester-<?= $semester ?>"
                    aria-selected="<?= $semester === 1 ? 'true' : 'false' ?>">
                Semester <?= $semester ?>
            </button>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

<style>
/* Styling untuk Tabs Semester */
.semester-tab {
    background: #e9ecef !important;
    color: #495057 !important;
    border-radius: 50px !important;
    padding: 10px 25px !important;
    font-weight: 600 !important;
    font-size: 14px !important;
    transition: all 0.3s ease !important;
    border: 2px solid transparent !important;
}

.semester-tab:hover {
    background: #dee2e6 !important;
    color: #0d6efd !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.semester-tab.active {
    background: #0d6efd !important;
    color: #ffffff !important;
    border: 2px solid #0d6efd !important;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.4) !important;
    transform: scale(1.05);
}

/* Card Header */
.card-header.bg-primary {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%) !important;
}

/* Table Styling */
.table thead th {
    border-top: none;
    font-weight: 600;
    background: #f8f9fa;
}

.table tbody tr:hover {
    background: #f8f9fa;
}

/* Badge */
.badge.bg-primary {
    background: #0d6efd !important;
}
</style>

<script>
// JavaScript untuk highlight tab yang aktif
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.semester-tab');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Hapus class active dari semua tab
            tabs.forEach(t => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            
            // Tambah class active ke tab yang diklik
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
        });
    });
});
</script>
        
        <!-- Tabs Content -->
        <div class="tab-content" id="semesterTabsContent">
            <?php foreach ($kurikulum_data as $semester => $mks): 
                $total_sks_semester = array_sum(array_column($mks, 'sks'));
            ?>
            <div class="tab-pane fade <?= $semester === 1 ? 'show active' : '' ?>" 
                 id="semester-<?= $semester ?>" 
                 role="tabpanel">
                
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-primary text-white p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">Semester <?= $semester ?></h4>
                            <span class="badge bg-white text-primary fs-6"><?= $total_sks_semester ?> SKS</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th width="120">Kode MK</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th width="100" class="text-center">SKS</th>
                                        <th width="150" class="text-center">Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mks as $mk): ?>
                                    <tr>
                                        <td><code class="text-primary fw-bold"><?= $mk['kode'] ?></code></td>
                                        <td class="fw-semibold"><?= $mk['nama'] ?></td>
                                        <td class="text-center"><?= $mk['sks'] ?></td>
                                        <td class="text-center">
                                            <?php if ($mk['jenis'] === 'Wajib'): ?>
                                                <span class="badge bg-primary"><?= $mk['jenis'] ?></span>
                                            <?php else: ?>
                                                <span class="badge bg-success"><?= $mk['jenis'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="bg-light">
                                    <tr>
                                        <td colspan="2" class="fw-bold text-end">Total SKS Semester <?= $semester ?>:</td>
                                        <td class="text-center fw-bold text-primary"><?= $total_sks_semester ?></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Download Kurikulum -->
<section class="py-5" style="background: var(--gradient-primary); color: white;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Download Kurikulum Lengkap</h2>
                <p class="lead mb-0" style="opacity: 0.9;">Dapatkan dokumen kurikulum lengkap dalam format PDF untuk referensi dan perencanaan studi Anda.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="#" class="btn btn-light btn-lg rounded-pill px-5">
                    <i class="fas fa-download me-2"></i>Download PDF
                </a>
            </div>
        </div>
    </div>
</section>

<style>
.nav-pills .nav-link {
    color: var(--primary-dark);
    border-radius: 50px;
    padding: 10px 25px;
    margin: 5px;
    font-weight: 600;
}

.nav-pills .nav-link.active {
    background: var(--primary);
    color: white;
}

.table thead th {
    border-top: none;
    font-weight: 600;
}

.accordion-button:not(.collapsed) {
    background: var(--primary);
    color: white;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(0, 102, 204, 0.25);
}
</style>

<?php include 'includes/footer.php'; ?>
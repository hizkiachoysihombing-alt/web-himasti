--- kontak.php (原始)


+++ kontak.php (修改后)
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

// Ambil data pengaturan website
$settings = getSettings();
$page_title = "Kontak | " . ($settings['prodi_name'] ?? 'Informatika IT Del');
$current_page = 'kontak';

include 'includes/header.php';
include 'includes/navbar.php';

// Proses form kontak jika ada submit
$sukses = false;
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');

    // Validasi
    if (empty($name) || empty($email) || empty($message)) {
        $error = "Nama, email, dan pesan wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        // Simpan ke database
        $insert = query("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)",
            $name, $email, $phone, $subject, $message
        );

        if ($insert) {
            $sukses = "Terima kasih! Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.";
        } else {
            $error = "Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.";
        }
    }
}

// Ambil informasi kontak dari settings
$alamat = $settings['alamat'] ?? "Jl. Raya Jakarta - Tarutung, Km. 700, Sait Ni Huta, Laguboti, Toba, Sumatera Utara";
$email_prodi = $settings['email'] ?? "informatika@del.ac.id";
$telepon = $settings['telepon'] ?? "+62 632 331234";
?>

<!-- Hero Section -->
<section class="hero-section hero-sm" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);">
    <div class="container">
        <div class="row align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-5 fw-bold mb-3">Hubungi Kami</h1>
                <p class="lead mb-4">Program Studi Informatika IT Del</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="index.php" class="text-white-50 text-decoration-none">Beranda</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Kontak</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Alert Messages -->
<?php if ($sukses): ?>
<div class="container mt-4">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($sukses) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<?php if ($error): ?>
<div class="container mt-4">
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>

<!-- Contact Info & Form -->
<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Information -->
            <div class="col-lg-5">
                <h6 class="text-primary fw-bold text-uppercase mb-3">Informasi Kontak</h6>
                <h2 class="mb-4">Mari Terhubung</h2>
                <p class="text-muted mb-4">Silakan hubungi kami untuk pertanyaan seputar program studi, pendaftaran, kerjasama, atau informasi lainnya.</p>

                <div class="d-flex mb-4">
                    <div class="feature-icon bg-primary bg-gradient text-white rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-2">Alamat</h6>
                        <p class="text-muted mb-0"><?= htmlspecialchars($alamat) ?></p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="feature-icon bg-primary bg-gradient text-white rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="mb-2">Email</h6>
                        <p class="text-muted mb-0"><?= htmlspecialchars($email_prodi) ?></p>
                    </div>
                </div>

                <div class="d-flex mb-4">
                    <div class="feature-icon bg-primary bg-gradient text-white rounded-circle me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h6 class="mb-2">Telepon</h6>
                        <p class="text-muted mb-0"><?= htmlspecialchars($telepon) ?></p>
                    </div>
                </div>

                <hr class="my-4">

                <h6 class="mb-3">Ikuti Kami</h6>
                <div class="d-flex gap-2">
                    <a href="<?= htmlspecialchars($settings['facebook'] ?? '#') ?>" class="btn btn-outline-primary" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="<?= htmlspecialchars($settings['instagram'] ?? '#') ?>" class="btn btn-outline-danger" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="<?= htmlspecialchars($settings['twitter'] ?? '#') ?>" class="btn btn-outline-info" target="_blank">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="<?= htmlspecialchars($settings['youtube'] ?? '#') ?>" class="btn btn-outline-danger" target="_blank">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="<?= htmlspecialchars($settings['linkedin'] ?? '#') ?>" class="btn btn-outline-primary" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="mb-4">Kirim Pesan</h3>
                        <form method="POST" action="kontak.php">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Telepon/WhatsApp</label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subject" name="subject" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>">
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="message" name="message" rows="5" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Lokasi</h6>
            <h2>Peta Kampus</h2>
        </div>

        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="ratio ratio-21x9">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3982.406326247677!2d99.133131!3d2.372222!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMsKwMjInMjAuMCJOIDk5wrAwNyc1OS4zIkU!5e0!3m2!1sen!2sid!4v1234567890"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h6 class="text-primary fw-bold text-uppercase">Bantuan</h6>
            <h2>Pertanyaan Umum</h2>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="accordion" id="accordionFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Bagaimana cara mendaftar di Prodi Informatika IT Del?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Pendaftaran dapat dilakukan melalui website PMB IT Del (<a href="https://pmb.del.ac.id" target="_blank">pmb.del.ac.id</a>). Informasi lebih lanjut mengenai persyaratan dan jadwal seleksi dapat dilihat di website tersebut atau hubungi kami melalui form kontak ini.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Apakah ada beasiswa untuk mahasiswa Informatika?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Ya, IT Del menyediakan berbagai jenis beasiswa termasuk beasiswa penuh untuk mahasiswa berprestasi dan kurang mampu. Informasi lebih lanjut dapat diperoleh melalui bagian kemahasiswaan.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Bagaimana prospek kerja lulusan Informatika IT Del?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body">
                                Lulusan Informatika IT Del bekerja di berbagai bidang seperti software developer, data analyst, network engineer, IT consultant, entrepreneur, dan melanjutkan studi ke jenjang yang lebih tinggi. Tingkat penyerapan lulusan kami sangat baik dengan kerjasama industri yang luas.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <p class="text-muted">Tidak menemukan jawaban yang Anda cari?</p>
                    <a href="mailto:<?= htmlspecialchars($email_prodi) ?>" class="btn btn-outline-primary">
                        <i class="fas fa-envelope me-2"></i>Kirim Pertanyaan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php
// includes/footer.php
// Footer untuk website publik - Prodi Informatika IT Del
?>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Kolom 1: Tentang Prodi -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <h5 class="footer-title">Prodi Informatika IT Del</h5>
                <p class="footer-text">
                    Program Studi Informatika Institut Teknologi Del berkomitmen menghasilkan lulusan yang unggul, profesional, inovatif, dan mampu berkontribusi melalui teknologi.
                </p>
                <div class="social-links mt-3">
                    <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Kolom 2: Link Cepat -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h5 class="footer-title">Link Cepat</h5>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>index.php">Beranda</a></li>
                    <li><a href="<?= BASE_URL ?>profil.php">Profil</a></li>
                    <li><a href="<?= BASE_URL ?>akademik.php">Akademik</a></li>
                    <li><a href="<?= BASE_URL ?>dosen.php">Dosen</a></li>
                    <li><a href="<?= BASE_URL ?>berita.php">Berita</a></li>
                    <li><a href="<?= BASE_URL ?>kontak.php">Kontak</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Akademik -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="footer-title">Akademik</h5>
                <ul class="footer-links">
                    <li><a href="#">Kurikulum</a></li>
                    <li><a href="#">Kalender Akademik</a></li>
                    <li><a href="#">Panduan Akademik</a></li>
                    <li><a href="#">Tugas Akhir</a></li>
                    <li><a href="#">MBKM</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak -->
            <div class="col-lg-3 col-md-6">
                <h5 class="footer-title">Hubungi Kami</h5>
                <ul class="contact-info list-unstyled">
                    <li class="mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Jl. Sisingamangaraja, Porsea, Sumatera Utara
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-phone me-2"></i>
                        (0632) 331234
                    </li>
                    <li class="mb-3">
                        <i class="fas fa-envelope me-2"></i>
                        informatika@del.ac.id
                    </li>
                    <li>
                        <i class="fas fa-clock me-2"></i>
                        Senin - Jumat: 08:00 - 17:00
                    </li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright mb-0">
                    &copy; <?= date('Y') ?> Program Studi Informatika IT Del. All rights reserved.
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="footer-link me-3">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

</body>
</html>
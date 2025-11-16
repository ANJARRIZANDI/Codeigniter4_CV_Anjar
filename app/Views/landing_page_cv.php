<?php
// PHP: Pastikan M_PI terdefinisi jika belum
if (!defined('M_PI')) { define('M_PI', 3.14159265358979323846); }
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- PHP: Mengambil nama dari array $biodata untuk judul halaman -->
    <title>Curriculum Vitae | <?= $biodata['nama'] ?? 'Nama Anda' ?></title>

    <!-- ====================================================================
    // A. LINK EKSTERNAL (CSS/FONT)
    // ====================================================================-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700|Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Custom CSS (Asumsi path ini benar dalam konteks PHP Anda) -->
    <link href="<?= base_url('css/style.css') ?>" rel="stylesheet" />
</head>

<body data-theme="light">

    <!-- ====================================================================
    // B. HEADER & HERO SECTION (HOME)
    // ====================================================================-->
    <div class="hero_area">
        <!-- B.1. HEADER/NAVBAR (Fixed Top) -->
        <header class="header_section fixed-top" id="main-header">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg custom_nav-container">
                    <a class="navbar-brand" href="#">
                        <span>Anjar Rizandi</span>
                    </a>

                    <!-- Tombol Toggle untuk Mobile -->
                    <button class="navbar-toggler" type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#navbarSupportedContent" 
                        aria-controls="navbarSupportedContent" 
                        aria-expanded="false" 
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <!-- Menu Navigasi -->
                        <ul class="navbar-nav ms-auto">
                            <!-- Hapus span.sr-only dari item aktif home -->
                            <li class="nav-item active"><a class="nav-link" href="#home">Beranda</a></li>
                            <li class="nav-item"><a class="nav-link" href="#about"> Tentang Saya </a></li>
                            <li class="nav-item"><a class="nav-link" href="#skills"> Keahlian </a></li>
                            <li class="nav-item"><a class="nav-link" href="#education-experience">Pendidikan</a></li>
                            <li class="nav-item"><a class="nav-link" href="#portfolio"> Portofolio </a></li>
                        </ul>

                        <!-- Toggle Dark/Light Mode -->
                        <div class="user_option">
                            <button id="theme-toggle" title="Toggle Dark/Light Mode">
                                <i class="fas fa-moon"></i> 
                            </button>
                        </div>
                    </div>
                </nav>
            </div>
        </header>

        <!-- B.2. SLIDER / HERO CONTENT -->
        <section class="slider_section position-relative" id="home">
    
    <div class="hero-background"></div>
    
    <div class="container text-center hero-content">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <div class="detail-box">
                    <div>
                        <h2 class="text-white-50">Halo, saya</h2>
                        <h1 class="text-primary typing-container">
                            <span id="typing-text" data-text="<?= htmlspecialchars($biodata['nama'] ?? 'NAMA LENGKAP ANDA') ?>"
                            ></span>
                            <span class="typing-cursor typing-cursor-name"></span></h1>
                            <p><?= $biodata['profil_singkat'] ?? 'Profesional di bidang X, siap membantu Anda mencapai tujuan bisnis/proyek Anda.' ?></p>

                        <div class="social_box mt-4 mb-5 d-flex">
                        <a href="https://github.com/ANJARRIZANDI" target="_blank" aria-label="GitHub Profile">
                            <i class="fab fa-github"></i>
                        </a>
                        
                        <a href="https://wa.me/<?= preg_replace('/\D/', '', $biodata['telepon'] ?? '6281234567890') ?>" target="_blank" aria-label="WhatsApp Contact">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        
                        <a href="https://www.linkedin.com/in/anjar-rizandi-92b472294/>" target="_blank" aria-label="LinkedIn Profile">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        
                        <a href="mailto:<?= $biodata['email'] ?? 'email@example.com' ?>" aria-label="Send Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- ====================================================================
    // C. TENTANG SAYA (alamat email nama)
    // ====================================================================-->
    </div>
   <section class="who_section layout_padding reveal-element" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5">
                <div class="img-box reveal-element from-right">
                    <img src="<?= base_url('cvcontroller/showPrivateImage/CV_anjar.jpg') ?>" 
                        alt="Foto Profil" 
                        class="img-fluid rounded shadow">
                </div>
            </div>
            <div class="col-md-7">
                <div class="detail-box reveal-element">
                    <div class="heading_container">
                        <h2>Tentang Saya</h2>
                    </div>

                    <p>
                        <?= $biodata['profil_singkat'] ?? 'Lorem ipsum dolor sit amet, consectetur adipiscing elit...' ?>
                    </p>

                    <div class="mb-4">
                        <strong class="text-primary">Email:</strong> <span><?= $biodata['email'] ?? 'email@example.com' ?></span><br>
                        <strong class="text-primary">Telepon:</strong> <span><?= $biodata['telepon'] ?? '+62 xxx xxxx xxxx' ?></span><br>
                        <strong class="text-primary">Alamat:</strong> <span><?= $biodata['alamat'] ?? 'Lokasi Anda saat ini' ?></span>
                    </div>
                    <div>
                        <a href="<?= base_url('detail_riwayat') ?>" class="btn-cv">Lihat Riwayat Lengkap</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
    <!-- ====================================================================
    // D. SKILLS SECTION (KEAHLIAN)
    // ====================================================================-->
    <section class="do_section layout_padding reveal-element" id="skills">
        <div class="container">
            <!-- D.1. JUDUL UTAMA (Meniru format PENDIDIKAN & PENGALAMAN) -->
            <div class="heading_container reveal-element">
                <h2>Keahlian</h2>
                <p>Tingkat penguasaan saya dalam bidang teknis dan keterampilan profesional.</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10 col-xl-8">
                    
                    <?php 
                        // DEFINISI FUNGSI PHP UNTUK MENGKONVERSI LEVEL TEKS KE PERSENTASE
                        if (!function_exists('getSkillPercentage')) {
                            function getSkillPercentage($level) {
                                $level = strtolower($level);
                                // Sesuaikan Persentase berdasarkan Level Teks:
                                if (strpos($level, 'ahli') !== false) return 95;       // Ahli = 95%
                                if (strpos($level, 'mahir') !== false) return 70;      // Mahir = 85% (Lebih rendah dari Ahli)
                                if (strpos($level, 'menengah') !== false) return 50;   // Menengah = 70%
                                if (strpos($level, 'dasar') !== false) return 30;      // Dasar = 50%
                                return 80; // Default
                            }
                        }
                        // Pastikan M_PI terdefinisi
                        if (!defined('M_PI')) { define('M_PI', 3.14159265358979323846); }
                    ?>
                    
                    <!-- D.2. KEAHLIAN TEKNIS (Sub-Judul) -->
                    <h4 class="text-primary text-center mb-5 fw-bold reveal-element">Keahlian Teknis</h4>

                    <?php if (isset($keahlian) && is_array($keahlian)): ?>
                        <?php foreach (array_slice($keahlian, 0, 8) as $skill): ?>
                            <?php 
                            // Mengambil persentase dari level teks (level_teks)
                            $level_key = isset($skill['level_teks']) ? 'level_teks' : 'level';
                            $percentage = getSkillPercentage($skill[$level_key] ?? 'default'); // Fallback ke 'default' jika key tidak ada
                            ?>

                            <div class="skill-bar-item mb-4 reveal-element">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="text-primary mb-0"><?= $skill['nama_keahlian'] ?></h6>
                                    <span class="small text-secondary fw-bold"><?= $percentage ?>%</span>
                                </div>

                                <div class="progress custom-progress-bar">
                                    <div class="progress-bar bg-primary" 
                                        role="progressbar" 
                                        style="width: <?= $percentage ?>%;" 
                                        aria-valuenow="<?= $percentage ?>" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-secondary reveal-element">Data keahlian teknis belum tersedia.</p>
                    <?php endif; ?>
                    <hr class="my-5 border-gray-700 reveal-element"> 
                    
                    <!-- D.3. KEAHLIAN PROFESIONAL (Sub-Judul) -->
                    <h4 class="text-primary text-center mb-5 fw-bold reveal-element">Keahlian Profesional</h4>
                    
                    <?php 
                        // PENTING: Menghapus hardcode sepenuhnya. Menggunakan array kosong sebagai fallback.
                        $professional_skills = $professional_skills ?? []; 
                    ?>
                    
                    <div class="row justify-content-center">
                        <?php if (!empty($professional_skills)): ?>
                            <?php foreach ($professional_skills as $skill): ?>
                                <?php 
                                    // Mengambil persentase langsung dari kolom persentase_angka di DB, atau 'percent' jika Controller memformatnya.
                                    $percent = $skill['persentase_angka'] ?? $skill['percent'] ?? 0;
                                    $radius = 40;
                                    $circumference = 2 * M_PI * $radius; 
                                    $offset = $circumference - ($percent / 100) * $circumference;
                                ?>
                                
                                <div class="col-6 col-md-3 text-center mb-4 reveal-element">
                                    <div class="circle-progress">
                                        <svg class="circle-progress-svg" width="100" height="100" viewBox="0 0 100 100">
                                            <circle class="circle-progress-track"
                                                cx="50" cy="50" r="<?= $radius ?>" stroke-width="10" fill="none"/>
                                            <circle class="progress-bar bg-primary circle-progress-bar"
                                                cx="50" cy="50" r="<?= $radius ?>" stroke-width="10" fill="none"
                                                stroke-dasharray="<?= $circumference ?>" 
                                                stroke-dashoffset="<?= $circumference ?>" 
                                                data-final-offset="<?= $offset ?>">
                                            </circle>
                                        </svg>
                                        <!-- KOREKSI: Menambahkan text-primary pada persentase di tengah lingkaran -->
                                        <span class="percentage-text text-primary" 
                                            data-percentage="<?= $percent ?>">
                                            <?= $percent ?>%
                                        </span>
                                    </div>
                                    <!-- KOREKSI: Mengganti text-white menjadi text-primary dan menambahkan margin atas -->
                                    <p class="text-primary text-sm font-semibold mt-2"><?= $skill['nama_keahlian'] ?? $skill['nama'] ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center text-secondary reveal-element">Data keahlian profesional belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====================================================================
    // E. EDUCATION & EXPERIENCE SECTION (RINGKASAN) - TARGET LINK BARU
    // ====================================================================-->
    <section class="work_section layout_padding bg-light reveal-element" id="education-experience">
        <div class="container">
            <div class="heading_container reveal-element">
                <h2>Pendidikan & Pengalaman</h2>
                <p>Riwayat akademis dan pengalaman profesional yang telah saya jalani.</p>
            </div>
            <div class="row">
                <!-- E.1. RIWAYAT PENDIDIKAN (Kolom Ringkas) -->
                <div class="col-lg-6 mb-4">
                    <h4 class="mb-3 text-primary reveal-element">Riwayat Pendidikan</h4>
                    <div class="list-group">
                        <?php if (isset($pendidikan) && is_array($pendidikan)): ?>
                            <?php foreach ($pendidikan as $p): ?>
                                <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm timeline-item reveal-element">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 text-primary"><?= $p['institusi'] ?></h6>
                                        <small class="text-muted"><?= $p['tahun_mulai'] ?> - <?= $p['tahun_selesai'] ?></small>
                                    </div>
                                    <p class="mb-1 text-secondary small-text"><?= $p['jurusan'] ?></p>
                                    <!-- PERUBAHAN: Menambahkan text-truncate agar teks terpotong dengan elipsis -->
                                    <p class="mb-1 text-truncate text-muted small-text"><?= $p['keterangan'] ?? '' ?></p>


                                </div>
                                <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="reveal-element">Riwayat pendidikan belum dimasukkan.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                <!-- E.2. RIWAYAT PENGALAMAN -->
                <div class="col-lg-6 mb-4">
                    <h4 class="mb-3 text-primary reveal-element">Riwayat Pengalaman</h4>
                    <div class="list-group">
                        <!-- PHP: Memeriksa dan melakukan loop untuk Pengalaman -->
                        <?php if (isset($pengalaman) && is_array($pengalaman)): ?>
                            <?php foreach ($pengalaman as $exp): ?>
                                <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm timeline-item reveal-element">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1 text-primary"><?= $exp['judul'] ?></h6>
                                        <!-- PHP: Menampilkan rentang tahun -->
                                        <small class="text-muted"><?= $exp['tahun_mulai'] ?> - <?= $exp['tahun_selesai'] ?></small>
                                    </div>
                                    <!-- PHP: Menampilkan tipe pengalaman (Pekerjaan/Proyek/Magang) -->
                                    <p class="badge bg-secondary small-text"><?= $exp['tipe'] ?? 'Pekerjaan' ?></p>
                                    <!-- DESKRIPSI PENGALAMAN: Sudah memiliki text-truncate dan small-text -->
                                    <p class="mb-1 text-truncate small-text"><?= $exp['deskripsi'] ?></p>

                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="reveal-element">Riwayat pengalaman belum dimasukkan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ====================================================================
    // F. PORTFOLIO SECTION (KARYA)
    // ====================================================================-->
     <section class="work_section layout_padding reveal-element" id="portfolio">
    <div class="container">
        <div class="heading_container reveal-element">
            <h2>Portofolio/Karya</h2>
            <p>Beberapa proyek kreatif yang telah saya selesaikan.</p>
        </div>
        <div class="work_container layout_padding2">
            <?php if (isset($portofolio) && is_array($portofolio)): ?>
                <?php foreach ($portofolio as $port): ?>
                    <div class="box portfolio-box reveal-element">
                        <div class="p-3 text-center">

                            <!-- Judul (Samakan dengan Pendidikan & Pengalaman) -->
                            <h6 class="mb-1 text-primary"><?= $port['judul_proyek'] ?></h6>

                            <!-- Deskripsi -->
                            <p class="text-muted mb-1 small-text"><?= $port['deskripsi'] ?></p>

                            <!-- Link Proyek -->
                            <a href="<?= $port['link_proyek'] ?? '#' ?>" 
                               target="_blank" 
                               class="text-primary small link-project">
                                Lihat Proyek <i class="fas fa-external-link-alt"></i>
                            </a>

                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center w-100 reveal-element">Portofolio belum tersedia.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

    <!-- ====================================================================
    // G. STATISTICS/COUNTER SECTION
    // ====================================================================-->
    <section class="target_section layout_padding2 bg-light reveal-element">
        <div class="container">
            <div class="row text-center">
                <!-- Stat Item 1: Pengalaman -->
                <div class="col-md-3 col-sm-6 mb-4 reveal-element">
                    <div class="detail-box">
                        <h2 class="text-primary stat-number">2+</h2>
                        <h5>Tahun Pengalaman</h5>
                    </div>
                </div>
                <!-- Stat Item 2: Proyek Selesai -->
                <div class="col-md-3 col-sm-6 mb-4 reveal-element">
                    <div class="detail-box">
                        <h2 class="text-primary stat-number">2+</h2>
                        <h5>Proyek Selesai</h5>
                    </div>
                </div>
                <!-- Stat Item 3: Sertifikasi -->
                <div class="col-md-3 col-sm-6 mb-4 reveal-element">
                    <div class="detail-box">
                        <h2 class="text-primary stat-number">1+</h2>
                        <h5>Sertifikasi</h5>
                    </div>
                </div>
                <!-- Stat Item 4: Kepuasan Klien -->
                <div class="col-md-3 col-sm-6 mb-4 reveal-element">
                    <div class="detail-box">
                        <h2 class="text-primary stat-number">100%</h2>
                        <h5>Kepuasan Klien</h5>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- H. EDUCATION SECTION (PENDIDIKAN DETAIL) - BAGIAN INI DIHAPUS SESUAI PERMINTAAN USER -->

    <!-- ====================================================================
    // I. COPYRIGHT FOOTER (Sederhana)
    // ====================================================================-->
    <section class="container-fluid footer_section" style="background-color: var(--bg-dark); color: white; padding: 20px 0;">
        <p class="text-center mb-0">
            &copy; 2025 Semua Hak Dilindungi Oleh
            <!-- PHP: Menampilkan nama di bagian copyright -->
            <a href="#" class="text-gray-50"><?= $biodata['nama'] ?? 'Nama Anda' ?></a>
        </p>
    </section>
    
    <!-- ====================================================================
    // J. JAVASCRIPT LINKS
    // ====================================================================-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/cv_script.js') ?>"></script>
</body>

</html>
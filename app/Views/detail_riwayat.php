<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Riwayat Lengkap | <?= $biodata['nama'] ?? 'Nama Anda' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700|Poppins:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body data-theme="light">

<header class="header_section fixed-top" id="main-header">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg custom_nav-container">
                    <a class="navbar-brand" href="#">
                        <span>Anjar Rizandi</span>
                    </a>

                    <button class="navbar-toggler" type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#navbarSupportedContent" 
                        aria-controls="navbarSupportedContent" 
                        aria-expanded="false" 
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>#home">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>#about">Tentang Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>#skills">Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link active">Pendididkan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>#portfolio">Portofolio</a></li>
                </ul>

                        <div class="user_option">
                            <button id="theme-toggle" title="Toggle Dark/Light Mode">
                                <i class="fas fa-moon"></i> 
                            </button>
                        </div>
                    </div>
                </nav>
            </div>
        </header>

<section class="slider_section position-relative" id="history-hero">
    
    <div class="hero-background"></div>
    
    <div class="container text-center hero-content">
        <div class="row">
            <div class="col-lg-10 mx-auto text-center">
                <div class="detail-box">
                    <div>
                        <h1 class="text-primary mb-3" style="font-size: 3rem;">
                            Riwayat Lengkap <?= $biodata['nama'] ?? 'Nama Anda' ?>
                        </h1>
                        <p class="text-white-50 mx-auto" style="max-width: 700px; font-size: 1.1rem;">
                            "Setiap langkah adalah investasi: Telusuri garis waktu ini untuk melihat bagaimana
                            keahlian saya diasah melalui pendidikan formal dan praktik lapangan yang transformatif."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="work_section layout_padding bg-light reveal-element">
    <div class="container">

        <div class="heading_container">
            <h2>Riwayat Pendidikan</h2>
        </div>

        <div class="list-group mt-4">
            <?php if (!empty($pendidikan)): ?>
                <?php foreach ($pendidikan as $p): ?>
                    <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm timeline-item reveal-element">
                       <div class="d-flex w-100 justify-content-between">
                                     <h6 class="mb-1 text-primary"><?= $p['institusi'] ?></h6>
                                     <small class="text-muted"><?= $p['tahun_mulai'] ?> - <?= $p['tahun_selesai'] ?></small>
                                 </div>
                        <p class="mb-1 text-secondary"><?= $p['jurusan'] ?></p>
                        <p class="mb-1 timeline-description text-secondary"><?= $p['keterangan'] ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-secondary">Belum ada data pendidikan.</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<section class="work_section layout_padding reveal-element">
    <div class="container">

        <div class="heading_container">
            <h2>Riwayat Pengalaman</h2>
        </div>

        <div class="list-group mt-4">
            <?php if (!empty($pengalaman)): ?>
                <?php foreach ($pengalaman as $e): ?>
                    <div class="list-group-item list-group-item-action mb-3 rounded shadow-sm timeline-item reveal-element">
                        <div class="d-flex justify-content-between">
                            <h6 class="text-primary"><?= $e['judul'] ?></h6>
                            <small class="text-muted"><?= $e['tahun_mulai'] ?> - <?= $e['tahun_selesai'] ?></small>
                        </div>
                        <p class="badge bg-secondary"><?= $e['tipe'] ?></p>
                        <p class="mb-1 timeline-description text-secondary"><?= $e['deskripsi'] ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-secondary">Belum ada data pengalaman.</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<?php
if (!function_exists('getSkillPercentage')) {
    function getSkillPercentage($level) {
        $level = strtolower($level);

        if (strpos($level, 'ahli') !== false) return 95;
        if (strpos($level, 'mahir') !== false) return 85;
        if (strpos($level, 'menengah') !== false) return 70;
        if (strpos($level, 'dasar') !== false) return 50;

        return 80;
    }
}

if (!defined('M_PI')) {
    define('M_PI', 3.14159265358979323846);
}
?>

<section class="do_section layout_padding reveal-element bg-light">
    <div class="container">

        <div class="heading_container">
            <h2>Keahlian Teknis</h2>
        </div>

        <?php if (!empty($keahlian)): ?>
            <?php foreach ($keahlian as $skill): ?>
                <?php 
                    $level_key = isset($skill['level_teks']) ? 'level_teks' : 'level';
                    $percentage = getSkillPercentage($skill[$level_key] ?? 'default');
                ?>
                <div class="skill-bar-item mb-4 reveal-element">
                    <div class="d-flex justify-content-between mb-1">
                        <h6 class="text-primary mb-0"><?= $skill['nama_keahlian'] ?></h6>
                        <span class="small text-secondary fw-bold"><?= $percentage ?>%</span>
                    </div>

                    <div class="progress custom-progress-bar">
                        <div class="progress-bar bg-primary" style="width: <?= $percentage ?>%"></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-secondary">Belum ada data keahlian teknis.</p>
        <?php endif; ?>

        <hr class="my-5 border-gray-700 reveal-element">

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

    </div>
</section>

<section class="work_section layout_padding reveal-element">
    <div class="container">

        <div class="heading_container">
            <h2>Portofolio Lengkap</h2>
        </div>

        <div class="work_container layout_padding2">
            <?php if (!empty($portofolio)): ?>
                <?php foreach ($portofolio as $p): ?>
                    <div class="box portfolio-box reveal-element">
                        <div class="p-3 text-center">
                            <strong class="text-primary"><?= $p['judul_proyek'] ?></strong>
                            <p class="mb-3 timeline-description text-secondary"><?= $p['deskripsi'] ?></p>
                            <a href="<?= $p['link_proyek'] ?>" class="text-primary small" target="_blank">
                                Lihat Proyek <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center text-secondary">Belum ada portofolio.</p>
            <?php endif; ?>
        </div>

    </div>
</section>

<section class="container-fluid footer_section" style="background-color: var(--bg-dark); color: white; padding: 20px 0;">
            <p class="text-center mb-0">
                &copy; 2025 Semua Hak Dilindungi Oleh
                <a href="#" class="text-dark-50"><?= $biodata['nama'] ?? 'Nama Anda' ?></a>
            </p>
        </section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('js/cv_script.js') ?>"></script>

</body>
</html>
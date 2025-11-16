<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Semua Pengalaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body class="bg-light">

<div class="container mt-5 pt-4">

    <a href="<?= base_url('/') ?>#pengalaman" class="btn btn-secondary mb-4">
        &larr; Kembali ke CV
    </a>

    <h2 class="text-primary mb-4">Riwayat Pengalaman Lengkap</h2>

    <?php if (!empty($pengalaman)): ?>
        <?php foreach ($pengalaman as $exp): ?>
            <div class="card shadow-sm mb-4 reveal-element">
                <div class="card-body">

                    <div class="d-flex justify-content-between">
                        <h5 class="text-primary mb-1"><?= $exp['judul'] ?></h5>
                        <small class="text-muted">
                            <?= $exp['tahun_mulai'] ?> - <?= $exp['tahun_selesai'] ?>
                        </small>
                    </div>

                    <span class="badge bg-primary mb-2"><?= $exp['tipe'] ?></span>

                    <p class="mb-2">
                        <?= nl2br($exp['deskripsi']) ?>
                    </p>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted">Belum ada pengalaman.</p>
    <?php endif; ?>

</div>

</body>
</html>

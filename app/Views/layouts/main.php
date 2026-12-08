<?php use App\Core\Auth; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | <?= e(config('name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/app.css') . '?v=' . filemtime(__DIR__ . '/../../../public/assets/css/app.css')) ?>" rel="stylesheet">
</head>
<body class="app-shell<?= Auth::check() ? ' app-authenticated' : ' app-guest' ?>">
<nav class="navbar navbar-expand-lg navbar-dark app-navbar mb-4 no-print">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?= e(url(Auth::check() ? 'dashboard' : '')) ?>">
            <span class="brand-mark" aria-hidden="true">&#127949;</span><span>MotorCare</span>
        </a>
        <?php if (Auth::check()): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('dashboard')) ?>">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('vehicles')) ?>">Kendaraan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('maintenance-types')) ?>">Jenis perawatan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(url('reports')) ?>">Laporan</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a class="btn btn-sm btn-outline-light" href="<?= e(url('profile')) ?>"><?= e(Auth::name()) ?></a>
                    <form method="post" action="<?= e(url('logout')) ?>" class="m-0"><?= csrf_field() ?>
                        <button class="btn btn-sm btn-light">Keluar</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>
<main class="container app-main pb-5">
    <?php foreach (pull_flash() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show no-print" role="alert">
            <?= e($f['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/app.js') . '?v=' . filemtime(__DIR__ . '/../../../public/assets/js/app.js')) ?>"></script>
</body>
</html>

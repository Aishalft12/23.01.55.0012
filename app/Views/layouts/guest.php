<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= \App\Core\Csrf::token() ?>">
    <title><?= $title ?? 'Selamat Datang' ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="guest-body page-transition">
    <main class="guest-container">
        <div class="guest-header">
            <h1 class="guest-logo"><?= APP_NAME ?></h1>
            <p class="guest-tagline">Kelola Usaha Kuliner Tradisionalmu</p>
        </div>

        <?php if (\App\Core\Session::hasFlash('_success')): ?>
            <div class="alert alert-success"><?= \App\Core\View::escape(\App\Core\Session::getFlash('_success')) ?></div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('_error')): ?>
            <div class="alert alert-danger"><?= \App\Core\View::escape(\App\Core\Session::getFlash('_error')) ?></div>
        <?php endif; ?>
        <?php if (\App\Core\Session::hasFlash('_warning')): ?>
            <div class="alert alert-warning"><?= \App\Core\View::escape(\App\Core\Session::getFlash('_warning')) ?></div>
        <?php endif; ?>

        <?= \App\Core\View::getSection('content') ?>
    </main>
</body>
</html>

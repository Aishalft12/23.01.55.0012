<?php
$pesananBaru = 0;
if (\App\Core\Session::has('user_id')) {
    $db = \App\Core\Database::getInstance();
    $r = $db->fetch("SELECT COUNT(*) as total FROM orders WHERE user_id = ? AND status = 'Baru'", [\App\Core\Session::get('user_id')]);
    $pesananBaru = (int) ($r['total'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= \App\Core\Csrf::token() ?>">
    <title><?= $title ?? 'Dashboard' ?> — <?= APP_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="page-transition">
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <span class="sidebar-logo">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a3 3 0 0 0-3 3v1h6V5a3 3 0 0 0-3-3Z"/><path d="M19 22H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h2"/><path d="M5 22v-4h14v4"/><path d="M15 12v6"/><path d="M9 12v6"/><path d="M3 14h18"/></svg>
                </span>
                <span class="sidebar-title"><?= APP_NAME ?></span>
            </div>
            <nav class="sidebar-nav">
                <a href="/dashboard" class="sidebar-item <?= ($_SERVER['REQUEST_URI'] === '/dashboard') ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    <span>Beranda</span>
                </a>
                <a href="/menu" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/menu')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
                    <span>Menu</span>
                </a>
                <a href="/kategori" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/kategori')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2H2v10l9.29 9.29c.94.94 2.48.94 3.42 0l6.58-6.58c.94-.94.94-2.48 0-3.42L12 2Z"/><path d="M7 7h.01"/></svg>
                    <span>Kategori</span>
                </a>
                <a href="/pelanggan" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/pelanggan')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Pelanggan</span>
                </a>
                <a href="/pesanan" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/pesanan')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    <span>Pesanan</span>
                    <?php if ($pesananBaru > 0): ?><span class="badge-nav"><?= $pesananBaru ?></span><?php endif; ?>
                </a>
                <a href="/laporan" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/laporan')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/></svg>
                    <span>Laporan</span>
                </a>
                <a href="/profil" class="sidebar-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/profil')) ? 'active' : '' ?>">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                    <span>Profil</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="sidebar-avatar">
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-user-name"><?= \App\Core\View::escape($user['name'] ?? '') ?></div>
                        <div class="sidebar-user-email"><?= \App\Core\View::escape($user['email'] ?? '') ?></div>
                    </div>
                </div>
                <form action="/logout" method="POST">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-sidebar-logout">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="app-main">
            <nav class="navbar">
                <div class="navbar-inner">
                    <button class="navbar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">☰</button>
                    <a href="/dashboard" class="navbar-brand"><?= APP_NAME ?></a>
                    <div class="navbar-menu">
                        <span class="navbar-user"><?= \App\Core\View::escape($user['name'] ?? '') ?></span>
                        <form action="/logout" method="POST" class="d-inline">
                            <?= \App\Core\Csrf::field() ?>
                            <button type="submit" class="btn btn-link">Keluar</button>
                        </form>
                    </div>
                </div>
            </nav>

            <?php if (!empty($breadcrumbs)): ?>
            <nav class="breadcrumbs">
                <?php $i = 0; $n = count($breadcrumbs); ?>
                <?php foreach ($breadcrumbs as $crumb): ?>
                    <?php if ($i < $n - 1): ?>
                        <a href="<?= \App\Core\View::escape($crumb['url']) ?>" class="breadcrumb-item"><?= \App\Core\View::escape($crumb['label']) ?></a>
                        <span class="breadcrumb-sep">/</span>
                    <?php else: ?>
                        <span class="breadcrumb-item active"><?= \App\Core\View::escape($crumb['label']) ?></span>
                    <?php endif; ?>
                    <?php $i++; ?>
                <?php endforeach; ?>
            </nav>
            <?php endif; ?>

            <main class="main-content">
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
        </div>
    </div>

    <nav class="bottom-nav">
        <a href="/dashboard" class="bottom-nav-item <?= ($_SERVER['REQUEST_URI'] === '/dashboard') ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Beranda</span>
        </a>
        <a href="/menu" class="bottom-nav-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/menu')) ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
            <span>Menu</span>
        </a>
        <a href="/pelanggan" class="bottom-nav-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/pelanggan')) ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span>Pelanggan</span>
        </a>
        <a href="/pesanan" class="bottom-nav-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/pesanan')) ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            <span>Pesanan</span>
            <?php if ($pesananBaru > 0): ?><span class="badge-nav"><?= $pesananBaru ?></span><?php endif; ?>
        </a>
        <a href="/laporan" class="bottom-nav-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/laporan')) ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/><line x1="2" y1="20" x2="22" y2="20"/></svg>
            <span>Laporan</span>
        </a>
        <a href="/profil" class="bottom-nav-item <?= (str_starts_with($_SERVER['REQUEST_URI'], '/profil')) ? 'active' : '' ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            <span>Profil</span>
        </a>
    </nav>

    <?= \App\Core\View::getSection('scripts') ?>
    <script src="/js/app.js"></script>
</body>
</html>

<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Daftar Menu</h2>
        <a href="/menu/tambah" class="btn btn-primary">+ Tambah Menu</a>
    </div>

    <div class="card mb-1">
        <div class="card-body">
            <form action="/menu" method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <input type="text" name="search" class="form-input" placeholder="Cari menu..."
                               value="<?= \App\Core\View::escape($search ?? '') ?>">
                    </div>
                    <div class="filter-group">
                        <select name="kategori" class="form-input">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= \App\Core\View::escape($k) ?>"
                                    <?= ($selectedKategori === $k) ? 'selected' : '' ?>>
                                    <?= \App\Core\View::escape($k) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <?php if ($search || $selectedKategori): ?>
                        <a href="/menu" class="btn btn-outline">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($menus)): ?>
    <div class="card">
        <div class="card-body" style="text-align:center;padding:40px;color:var(--text-muted);">
            <?php if ($search || $selectedKategori): ?>
                Tidak ada menu yang cocok dengan pencarian.
            <?php else: ?>
                Belum ada menu. <a href="/menu/tambah" style="color:var(--sage);">Tambah menu</a> sekarang.
            <?php endif; ?>
        </div>
    </div>
    <?php else: ?>
    <div class="menu-grid">
        <?php foreach ($menus as $menu): ?>
        <div class="menu-card">
            <?php if ($menu['foto']): ?>
                <img src="/storage/menus/<?= \App\Core\View::escape($menu['foto']) ?>"
                     alt="<?= \App\Core\View::escape($menu['nama']) ?>" class="menu-card-image">
            <?php else: ?>
                <div class="menu-card-image-placeholder">🍽</div>
            <?php endif; ?>
            <div class="menu-card-body">
                <div class="menu-card-title"><?= \App\Core\View::escape($menu['nama']) ?></div>
                <div class="menu-card-category">
                    <?php if ($menu['status'] === 'Tersedia'): ?>
                        <span class="badge badge-success">Tersedia</span>
                    <?php else: ?>
                        <span class="badge badge-danger">Habis</span>
                    <?php endif; ?>
                    <span class="badge badge-category"><?= \App\Core\View::escape($menu['kategori']) ?></span>
                </div>
                <div class="menu-card-price">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
                <?php if ($menu['deskripsi']): ?>
                <div class="menu-card-desc"><?= \App\Core\View::escape($menu['deskripsi']) ?></div>
                <?php endif; ?>
                <div class="menu-card-actions">
                    <a href="/menu/<?= $menu['id'] ?>/edit" class="btn btn-sm btn-outline" style="flex:1;">Edit</a>
                    <form action="/menu/<?= $menu['id'] ?>/hapus" method="POST" style="flex:1;"
                          data-confirm="Hapus menu <?= \App\Core\View::escape($menu['nama']) ?>?">
                        <?= \App\Core\Csrf::field() ?>
                        <button type="submit" class="btn btn-sm btn-outline-danger" style="width:100%;">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php \App\Core\View::renderPartial('components/pagination', ['paginator' => $paginator ?? null]) ?>
</div>
<?php \App\Core\View::endSection() ?>

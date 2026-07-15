<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Tambah Menu</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/menu/tambah" method="POST" enctype="multipart/form-data" class="auth-form">
                <?= \App\Core\Csrf::field() ?>

                <div class="form-group">
                    <label for="nama" class="form-label">Nama Menu</label>
                    <input type="text" id="nama" name="nama"
                           class="form-input <?= \App\Core\View::hasError('nama') ? 'is-invalid' : '' ?>"
                           value="<?= \App\Core\View::escape(\App\Core\View::old('nama')) ?>"
                           placeholder="Nama menu" required>
                    <?php if (\App\Core\View::hasError('nama')): ?>
                        <span class="form-error"><?= \App\Core\View::error('nama') ?></span>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select id="kategori" name="kategori"
                                    class="form-input <?= \App\Core\View::hasError('kategori') ? 'is-invalid' : '' ?>" required>
                                <option value="">Pilih kategori</option>
                                <?php foreach ($kategoriList as $k): ?>
                                    <option value="<?= \App\Core\View::escape($k) ?>"
                                        <?= (\App\Core\View::old('kategori') === $k) ? 'selected' : '' ?>>
                                        <?= \App\Core\View::escape($k) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (\App\Core\View::hasError('kategori')): ?>
                                <span class="form-error"><?= \App\Core\View::error('kategori') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" min="0"
                                   class="form-input <?= \App\Core\View::hasError('harga') ? 'is-invalid' : '' ?>"
                                   value="<?= \App\Core\View::escape(\App\Core\View::old('harga')) ?>"
                                   placeholder="25000" required>
                            <?php if (\App\Core\View::hasError('harga')): ?>
                                <span class="form-error"><?= \App\Core\View::error('harga') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                              class="form-input <?= \App\Core\View::hasError('deskripsi') ? 'is-invalid' : '' ?>"
                              placeholder="Deskripsi menu"><?= \App\Core\View::escape(\App\Core\View::old('deskripsi')) ?></textarea>
                    <?php if (\App\Core\View::hasError('deskripsi')): ?>
                        <span class="form-error"><?= \App\Core\View::error('deskripsi') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto Menu</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                           class="form-input <?= \App\Core\View::hasError('foto') ? 'is-invalid' : '' ?>">
                    <span class="text-muted">Maksimal 2MB. Format: JPG, PNG, WebP.</span>
                    <?php if (\App\Core\View::hasError('foto')): ?>
                        <span class="form-error"><?= \App\Core\View::error('foto') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status"
                            class="form-input <?= \App\Core\View::hasError('status') ? 'is-invalid' : '' ?>" required>
                        <option value="Tersedia" <?= (\App\Core\View::old('status') === 'Tersedia') ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Habis" <?= (\App\Core\View::old('status') === 'Habis') ? 'selected' : '' ?>>Habis</option>
                    </select>
                    <?php if (\App\Core\View::hasError('status')): ?>
                        <span class="form-error"><?= \App\Core\View::error('status') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group" style="flex-direction:row; gap:12px; padding-top:8px;">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="/menu" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

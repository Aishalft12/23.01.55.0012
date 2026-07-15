<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Edit Profil UMKM</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/profil/edit" method="POST" enctype="multipart/form-data" class="auth-form">
                <?= \App\Core\Csrf::field() ?>

                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="nama_usaha" class="form-label">Nama Usaha</label>
                            <input type="text" id="nama_usaha" name="nama_usaha"
                                   class="form-input <?= \App\Core\View::hasError('nama_usaha') ? 'is-invalid' : '' ?>"
                                   value="<?= \App\Core\View::escape(\App\Core\View::old('nama_usaha') ?: $profile['nama_usaha']) ?>" required>
                            <?php if (\App\Core\View::hasError('nama_usaha')): ?>
                                <span class="form-error"><?= \App\Core\View::error('nama_usaha') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input type="text" id="no_telepon" name="no_telepon"
                                   class="form-input"
                                   value="<?= \App\Core\View::escape(\App\Core\View::old('no_telepon') ?: $profile['no_telepon']) ?>"
                                   placeholder="0812xxxx">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" class="form-input"
                              placeholder="Alamat usaha"><?= \App\Core\View::escape(\App\Core\View::old('alamat') ?: $profile['alamat']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi Usaha</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" class="form-input"
                              placeholder="Deskripsi singkat tentang usaha Anda"><?= \App\Core\View::escape(\App\Core\View::old('deskripsi') ?: $profile['deskripsi']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto Profil</label>
                    <?php if ($profile['foto']): ?>
                    <div class="preview-foto">
                        <img src="/storage/profil/<?= \App\Core\View::escape($profile['foto']) ?>" alt="" class="preview-img" style="border-radius:50%;">
                        <span class="text-muted">Foto saat ini. Upload baru untuk mengganti.</span>
                    </div>
                    <?php endif; ?>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-input">
                    <span class="text-muted">Maksimal 2MB. Format: JPG, PNG, WebP.</span>
                </div>

                <div class="form-group" style="flex-direction:row; gap:12px; padding-top:8px;">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="/profil" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

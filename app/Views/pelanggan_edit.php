<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Edit Pelanggan</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/pelanggan/<?= $customer['id'] ?>/edit" method="POST">
                <?= \App\Core\Csrf::field() ?>
                <div class="form-group">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama" class="input" value="<?= \App\Core\View::escape($customer['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. WhatsApp</label>
                    <input type="text" name="no_wa" class="input" value="<?= \App\Core\View::escape($customer['no_wa'] ?? '') ?>" placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-actions">
                    <a href="/pelanggan" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Profil UMKM</h2>
        <a href="/profil/edit" class="btn btn-primary">Edit Profil</a>
    </div>

    <div class="row">
        <div class="col-12 col-md-4">
            <div class="card" style="text-align:center;">
                <div class="card-body" style="padding:32px 20px;">
                    <div style="width:120px;height:120px;border-radius:50%;margin:0 auto 16px;overflow:hidden;background:var(--sage-light);display:flex;align-items:center;justify-content:center;">
                        <?php if ($profile['foto']): ?>
                            <img src="/storage/profil/<?= \App\Core\View::escape($profile['foto']) ?>" alt="Foto Profil" style="width:100%;height:100%;object-fit:cover;">
                        <?php else: ?>
                            <span style="font-size:3rem;">🏪</span>
                        <?php endif; ?>
                    </div>
                    <h3 style="margin-bottom:4px;"><?= \App\Core\View::escape($profile['nama_usaha'] ?: 'UMKM') ?></h3>
                    <p style="color:var(--text-secondary);font-size:0.85rem;"><?= \App\Core\View::escape($user['name']) ?></p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header"><h3>Informasi Usaha</h3></div>
                <div class="card-body">
                    <table style="width:100%;font-size:0.9rem;">
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);width:140px;">Nama Usaha</td>
                            <td style="padding:8px 0;" class="fw-600"><?= \App\Core\View::escape($profile['nama_usaha'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);">Pemilik</td>
                            <td style="padding:8px 0;"><?= \App\Core\View::escape($user['name']) ?></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);">Email</td>
                            <td style="padding:8px 0;"><?= \App\Core\View::escape($user['email']) ?></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);">No. Telepon</td>
                            <td style="padding:8px 0;"><?= \App\Core\View::escape($profile['no_telepon'] ?: '-') ?></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);">Alamat</td>
                            <td style="padding:8px 0;"><?= nl2br(\App\Core\View::escape($profile['alamat'] ?: '-')) ?></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 16px 8px 0;color:var(--text-secondary);vertical-align:top;">Deskripsi</td>
                            <td style="padding:8px 0;"><?= nl2br(\App\Core\View::escape($profile['deskripsi'] ?: '-')) ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

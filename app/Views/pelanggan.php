<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Pelanggan</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="GET" action="/pelanggan" class="search-form">
                <input type="text" name="search" class="input" placeholder="Cari nama atau no. WA..." value="<?= \App\Core\View::escape($search ?? '') ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if ($search): ?>
                <a href="/pelanggan" class="btn btn-outline">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="card mt-1">
        <div class="card-header"><h3>Daftar Pelanggan (<?= count($pelanggan) ?>)</h3></div>
        <div class="card-body">
            <?php if (empty($pelanggan)): ?>
                <p style="text-align:center;color:var(--text-muted);padding:32px 0;">Belum ada pelanggan.</p>
            <?php else: ?>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>No. WhatsApp</th>
                                <th style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pelanggan as $p): ?>
                            <tr>
                                <td class="fw-600"><?= \App\Core\View::escape($p['nama']) ?></td>
                                <td>
                                    <?php if ($p['no_wa']): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $p['no_wa']) ?>" target="_blank" style="color:var(--sage);"><?= \App\Core\View::escape($p['no_wa']) ?></a>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/pelanggan/<?= $p['id'] ?>/edit" class="btn btn-sm btn-outline">Edit</a>
                                    <form action="/pelanggan/<?= $p['id'] ?>/hapus" method="POST" style="display:inline;" data-confirm="Yakin hapus pelanggan ini?">
                                        <?= \App\Core\Csrf::field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php \App\Core\View::renderPartial('components/pagination', ['paginator' => $paginator ?? null]) ?>
</div>
<?php \App\Core\View::endSection() ?>

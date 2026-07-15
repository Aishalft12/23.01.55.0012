<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Daftar Pesanan</h2>
        <a href="/pesanan/tambah" class="btn btn-primary">+ Tambah Pesanan</a>
    </div>

    <div class="card mb-1">
        <div class="card-body">
            <form action="/pesanan" method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <input type="text" name="search" class="form-input" placeholder="Cari pelanggan..."
                               value="<?= \App\Core\View::escape($search ?? '') ?>">
                    </div>
                    <div class="filter-group">
                        <select name="status" class="form-input">
                            <option value="">Semua Status</option>
                            <option value="Baru" <?= ($filterStatus === 'Baru') ? 'selected' : '' ?>>Baru</option>
                            <option value="Diproses" <?= ($filterStatus === 'Diproses') ? 'selected' : '' ?>>Diproses</option>
                            <option value="Selesai" <?= ($filterStatus === 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <input type="date" name="dari" class="form-input" value="<?= \App\Core\View::escape($dateFrom ?? '') ?>" placeholder="Dari">
                    </div>
                    <div class="filter-group">
                        <input type="date" name="sampai" class="form-input" value="<?= \App\Core\View::escape($dateTo ?? '') ?>" placeholder="Sampai">
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <?php if ($search || $filterStatus || $dateFrom || $dateTo): ?>
                        <a href="/pesanan" class="btn btn-outline">Reset</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if (empty($pesanan)): ?>
    <div class="card">
        <div class="card-body" style="text-align:center;padding:40px;">
            <p class="text-muted">
                <?php if ($search || $filterStatus || $dateFrom || $dateTo): ?>
                    Tidak ada pesanan yang cocok dengan filter.
                <?php else: ?>
                    Belum ada pesanan. <a href="/pesanan/tambah" style="color:var(--sage);">Tambah pesanan</a> sekarang.
                <?php endif; ?>
            </p>
        </div>
    </div>
    <?php else: ?>
    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pesanan as $p): ?>
                <tr>
                    <td class="fw-600">#<?= $p['id'] ?></td>
                    <td><?= \App\Core\View::escape($p['customer_name']) ?></td>
                    <td>Rp <?= number_format($p['total'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($p['status'] === 'Selesai'): ?>
                            <span class="badge badge-success">Selesai</span>
                        <?php elseif ($p['status'] === 'Diproses'): ?>
                            <span class="badge badge-warning">Diproses</span>
                        <?php else: ?>
                            <span class="badge badge-info">Baru</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['payment_method'] === 'Tunai'): ?>💰 Tunai
                        <?php elseif ($p['payment_method'] === 'QRIS'): ?>📱 QRIS
                        <?php elseif ($p['payment_method'] === 'Transfer'): ?>🏦 Transfer
                        <?php else: ?><span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-muted"><?= date('d/m/Y', strtotime($p['order_date'])) ?></td>
                    <td>
                        <div class="action-group">
                            <a href="/pesanan/<?= $p['id'] ?>" class="btn btn-sm btn-outline">Detail</a>
                            <?php if ($p['status'] === 'Baru'): ?>
                            <form action="/pesanan/<?= $p['id'] ?>/status" method="POST" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" name="status" value="Diproses" class="btn btn-sm btn-primary">Proses</button>
                            </form>
                            <?php elseif ($p['status'] === 'Diproses'): ?>
                            <form action="/pesanan/<?= $p['id'] ?>/status" method="POST" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" name="status" value="Selesai" class="btn btn-sm btn-success" style="background:var(--success);border-color:var(--success);">Selesai</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php \App\Core\View::renderPartial('components/pagination', ['paginator' => $paginator ?? null]) ?>
</div>
<?php \App\Core\View::endSection() ?>

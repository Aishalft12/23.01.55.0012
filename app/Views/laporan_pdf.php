<?php \App\Core\View::section('content') ?>
<div class="pdf-header">
    <h1><?= \App\Core\View::escape($profil['nama_usaha'] ?? APP_NAME) ?></h1>
    <p><?= \App\Core\View::escape($profil['alamat'] ?? '') ?></p>
    <p><?= \App\Core\View::escape($profil['no_telepon'] ?? '') ?></p>
</div>

<div class="pdf-period">Laporan Periode: <?= \App\Core\View::escape($periodLabel) ?></div>

<div class="pdf-section">
    <h2>Ringkasan</h2>
    <div class="pdf-stats">
        <div class="pdf-stat-card">
            <div class="label">Total Menu</div>
            <div class="value"><?= number_format($ringkasan['total_menu'] ?? 0) ?></div>
        </div>
        <div class="pdf-stat-card">
            <div class="label">Total Pelanggan</div>
            <div class="value"><?= number_format($ringkasan['total_pelanggan'] ?? 0) ?></div>
        </div>
        <div class="pdf-stat-card">
            <div class="label">Total Pesanan</div>
            <div class="value"><?= number_format($ringkasan['total_pesanan'] ?? 0) ?></div>
        </div>
        <div class="pdf-stat-card">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp <?= number_format($ringkasan['total_pendapatan'] ?? 0, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<div class="pdf-section">
    <h2>Transaksi Terbaru</h2>
    <?php if (empty($transaksi)): ?>
        <p style="color: #B2BEC3;">Belum ada transaksi.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaksi as $t): ?>
                <tr>
                    <td><?= $t['id'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                    <td><?= \App\Core\View::escape($t['pelanggan']) ?></td>
                    <td>Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                    <td><?= \App\Core\View::escape($t['status']) ?></td>
                    <td><?= \App\Core\View::escape($t['payment_method'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="pdf-section">
    <h2>Menu Terlaris</h2>
    <?php if (empty($menuTerlaris)): ?>
        <p style="color: #B2BEC3;">Belum ada data menu terlaris.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Menu</th>
                    <th>Total Terjual</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php foreach ($menuTerlaris as $m): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= \App\Core\View::escape($m['nama_menu']) ?></td>
                    <td><?= $m['total_terjual'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="pdf-sign">
    <div class="pdf-sign-box">
        <div class="city"><?= date('d F Y') ?></div>
        <div class="name"><?= \App\Core\View::escape($user) ?></div>
    </div>
</div>

<?php \App\Core\View::endSection() ?>
<?php \App\Core\View::section('scripts') ?>
<script>
    window.onload = function() {
        if (window.location.search.includes('print=1')) {
            window.print();
        }
    };
</script>
<?php \App\Core\View::endSection() ?>

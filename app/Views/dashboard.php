<?php \App\Core\View::section('content') ?>
<div class="dashboard">
    <div class="dashboard-header">
        <h2 class="dashboard-welcome">Selamat datang, <?= \App\Core\View::escape($user['name']) ?>!</h2>
        <p class="dashboard-date"><?= date('l, d F Y') ?></p>
    </div>

    <div class="row">
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">📋</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($stats['hari_ini']) ?></div>
                    <div class="card-stat-label">Pesanan Hari Ini</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">🔄</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($stats['diproses']) ?></div>
                    <div class="card-stat-label">Sedang Diproses</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">✅</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($stats['selesai']) ?></div>
                    <div class="card-stat-label">Selesai Hari Ini</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">💰</div>
                <div class="card-stat-body">
                    <div class="card-stat-number">Rp <?= number_format($stats['penjualan'], 0, ',', '.') ?></div>
                    <div class="card-stat-label">Penjualan Hari Ini</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-1">
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">🍽</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($totalMenu) ?></div>
                    <div class="card-stat-label">Total Menu</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat" style="--stat-color:var(--info);">
                <div class="card-stat-icon" style="background:var(--info-light);">👥</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($totalPelanggan) ?></div>
                    <div class="card-stat-label">Total Pelanggan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat" style="--stat-color:var(--warning);">
                <div class="card-stat-icon" style="background:var(--warning-light);">📦</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($totalPesanan) ?></div>
                    <div class="card-stat-label">Total Pesanan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat" style="--stat-color:var(--success);">
                <div class="card-stat-icon" style="background:var(--success-light);">💵</div>
                <div class="card-stat-body">
                    <div class="card-stat-number">Rp <?= number_format($totalRevenueAll, 0, ',', '.') ?></div>
                    <div class="card-stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Pendapatan 7 Hari Terakhir</h3>
                </div>
                <div class="card-body">
                    <div style="font-size:1.75rem;font-weight:800;color:var(--sage-dark);margin-bottom:12px;">
                        Rp <?= number_format(array_sum(array_column($pendapatanBulan, 'pendapatan')), 0, ',', '.') ?>
                        <span style="font-size:0.8rem;font-weight:500;color:var(--text-muted);">bulan ini</span>
                    </div>
                    <div class="chart-container" style="height:200px;">
                        <canvas id="dashboardChart"></canvas>
                    </div>
                    <?php if (!empty($pendapatanBulan)): ?>
                    <div class="dashboard-list mt-1">
                        <?php foreach ($pendapatanBulan as $p): ?>
                        <div class="dashboard-list-item">
                            <div class="dashboard-list-item-left">
                                <span class="dashboard-list-item-name"><?= date('d/m', strtotime($p['tanggal'])) ?></span>
                            </div>
                            <div class="dashboard-list-item-right">
                                <span class="dashboard-list-item-price">Rp <?= number_format($p['pendapatan'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card mt-1">
                <div class="card-header">
                    <h3>Menu Terlaris</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($menuTerlaris)): ?>
                        <p class="text-muted">Belum ada data menu terlaris.</p>
                    <?php else: ?>
                        <div class="terlaris-list">
                            <?php $rank = 1; ?>
                            <?php foreach ($menuTerlaris as $m): ?>
                            <div class="terlaris-item">
                                <div class="terlaris-item-left">
                                    <span class="terlaris-rank"><?= $rank++ ?></span>
                                    <span class="terlaris-item-name"><?= \App\Core\View::escape($m['nama_menu']) ?></span>
                                </div>
                                <div class="terlaris-item-right">
                                    <?= $m['total_terjual'] ?> terjual
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3>Perbandingan Mingguan</h3>
                </div>
                <div class="card-body">
                    <div class="perbandingan-grid">
                        <div class="perbandingan-item">
                            <div class="perbandingan-label">Minggu Ini</div>
                            <div class="perbandingan-value"><?= $mingguIni ?> pesanan</div>
                            <div class="perbandingan-revenue">Rp <?= number_format($mingguIniRevenue, 0, ',', '.') ?></div>
                        </div>
                        <div class="perbandingan-vs">VS</div>
                        <div class="perbandingan-item">
                            <div class="perbandingan-label">Minggu Lalu</div>
                            <div class="perbandingan-value"><?= $mingguLalu ?> pesanan</div>
                            <div class="perbandingan-revenue">Rp <?= number_format($mingguLaluRevenue, 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <?php
                    $diff = $mingguLalu > 0 ? round(($mingguIni - $mingguLalu) / $mingguLalu * 100) : ($mingguIni > 0 ? 100 : 0);
                    $diffRevenue = $mingguLaluRevenue > 0 ? round(($mingguIniRevenue - $mingguLaluRevenue) / $mingguLaluRevenue * 100) : ($mingguIniRevenue > 0 ? 100 : 0);
                    ?>
                    <div style="display:flex;gap:16px;margin-top:12px;">
                        <div style="font-size:0.8rem;">
                            Pesanan: <strong style="color:<?= $diff >= 0 ? 'var(--success)' : 'var(--danger)' ?>"><?= $diff >= 0 ? '↑' : '↓' ?> <?= abs($diff) ?>%</strong>
                        </div>
                        <div style="font-size:0.8rem;">
                            Revenue: <strong style="color:<?= $diffRevenue >= 0 ? 'var(--success)' : 'var(--danger)' ?>"><?= $diffRevenue >= 0 ? '↑' : '↓' ?> <?= abs($diffRevenue) ?>%</strong>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($topPelanggan)): ?>
            <div class="card mt-1">
                <div class="card-header">
                    <h3>Top Pelanggan</h3>
                </div>
                <div class="card-body">
                    <?php $rank = 1; ?>
                    <?php foreach ($topPelanggan as $p): ?>
                    <div class="top-customer-item">
                        <div class="top-customer-rank">#<?= $rank++ ?></div>
                        <div class="top-customer-info">
                            <div class="top-customer-name"><?= \App\Core\View::escape($p['customer_name']) ?></div>
                            <div class="top-customer-sub"><?= $p['total_order'] ?>x pesan</div>
                        </div>
                        <div class="top-customer-spent">Rp <?= number_format($p['total_spent'], 0, ',', '.') ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="card mt-1">
                <div class="card-header">
                    <h3>Pesanan Terbaru</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($transaksiTerbaru)): ?>
                        <p class="text-muted">Belum ada pesanan.</p>
                    <?php else: ?>
                        <div class="dashboard-list">
                            <?php foreach ($transaksiTerbaru as $t): ?>
                            <a href="/pesanan/<?= $t['id'] ?>" class="dashboard-list-item" style="text-decoration:none;">
                                <div class="dashboard-list-item-left">
                                    <div>
                                        <div class="dashboard-list-item-name"><?= \App\Core\View::escape($t['pelanggan']) ?></div>
                                        <div class="dashboard-list-item-sub">#<?= $t['id'] ?> &middot; <?= date('H:i', strtotime($t['tanggal'])) ?></div>
                                    </div>
                                </div>
                                <div class="dashboard-list-item-right">
                                    <div class="dashboard-list-item-price">Rp <?= number_format($t['total'], 0, ',', '.') ?></div>
                                    <div>
                                        <?php if ($t['status'] === 'Selesai'): ?>
                                            <span class="badge badge-success">Selesai</span>
                                        <?php elseif ($t['status'] === 'Diproses'): ?>
                                            <span class="badge badge-warning">Diproses</span>
                                        <?php else: ?>
                                            <span class="badge badge-info">Baru</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-actions">
        <a href="/pesanan/tambah" class="btn btn-primary btn-lg btn-block">
            + Tambah Pesanan
        </a>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

<?php \App\Core\View::section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function() {
    var ctx = document.getElementById('dashboardChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_map(function($d) { return date('d/m', strtotime($d)); }, $grafikLabel)) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($grafikData) ?>,
                backgroundColor: 'rgba(123, 160, 91, 0.7)',
                borderColor: 'rgba(123, 160, 91, 1)',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) { return 'Rp' + v.toLocaleString('id-ID'); },
                        font: { size: 10 }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { font: { size: 10 } },
                    grid: { display: false }
                }
            }
        }
    });
})();
</script>
<?php \App\Core\View::endSection() ?>

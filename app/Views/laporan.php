<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Laporan & Ringkasan</h2>
        <div class="page-actions">
            <a href="/laporan/pdf?dari=<?= \App\Core\View::escape($dari) ?>&sampai=<?= \App\Core\View::escape($sampai) ?>" class="btn btn-outline" target="_blank">📄 Cetak PDF</a>
            <a href="/laporan/export?dari=<?= \App\Core\View::escape($dari) ?>&sampai=<?= \App\Core\View::escape($sampai) ?>" class="btn btn-outline">📥 Export CSV</a>
        </div>
    </div>

    <div class="card mb-1">
        <div class="card-body">
            <form action="/laporan" method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group" style="flex:0 0 auto;">
                        <select name="filter" class="form-input" onchange="this.form.submit()">
                            <option value="hari" <?= $filter === 'hari' ? 'selected' : '' ?>>Hari Ini</option>
                            <option value="minggu" <?= $filter === 'minggu' ? 'selected' : '' ?>>Minggu Ini</option>
                            <option value="bulan" <?= $filter === 'bulan' ? 'selected' : '' ?>>Bulan Ini</option>
                            <option value="custom" <?= $filter === 'custom' ? 'selected' : '' ?>>Kustom</option>
                        </select>
                    </div>
                    <div class="filter-group <?= $filter !== 'custom' ? 'd-none' : '' ?>" id="dateRange">
                        <input type="date" name="dari" class="form-input" value="<?= \App\Core\View::escape($dari) ?>">
                    </div>
                    <div class="filter-group <?= $filter !== 'custom' ? 'd-none' : '' ?>" id="dateRange2">
                        <input type="date" name="sampai" class="form-input" value="<?= \App\Core\View::escape($sampai) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary" id="filterBtn" style="<?= $filter !== 'custom' ? 'display:none;' : '' ?>">Terapkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">📦</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($ringkasan['total_pesanan']) ?></div>
                    <div class="card-stat-label">Total Pesanan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">💰</div>
                <div class="card-stat-body">
                    <div class="card-stat-number">Rp <?= number_format($ringkasan['total_pendapatan'], 0, ',', '.') ?></div>
                    <div class="card-stat-label">Total Pendapatan</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">📋</div>
                <div class="card-stat-body">
                    <div class="card-stat-number"><?= number_format($totalPesananPeriode) ?></div>
                    <div class="card-stat-label">Pesanan Periode Ini</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card card-stat">
                <div class="card-stat-icon">🏆</div>
                <div class="card-stat-body">
                    <div class="card-stat-number" style="font-size:1rem;"><?= \App\Core\View::escape($ringkasan['menu_terlaris']) ?></div>
                    <div class="card-stat-label">Menu Terlaris (<?= $ringkasan['terjual'] ?>x)</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header"><h3>Grafik Pendapatan</h3></div>
                <div class="card-body">
                    <canvas id="chartPendapatan" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card">
                <div class="card-header"><h3>Menu Terlaris</h3></div>
                <div class="card-body">
                    <?php if (empty($menuTerlaris)): ?>
                        <p class="text-muted">Belum ada data penjualan.</p>
                    <?php else: ?>
                    <table style="width:100%;font-size:0.85rem;">
                        <?php $no = 1; ?>
                        <?php foreach ($menuTerlaris as $m): ?>
                        <tr>
                            <td style="padding:4px 0;color:var(--text-muted);width:24px;"><?= $no++ ?>.</td>
                            <td style="padding:4px 0;"><?= \App\Core\View::escape($m['nama_menu']) ?></td>
                            <td style="padding:4px 0;text-align:right;font-weight:600;"><?= $m['total_terjual'] ?>x</td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-header">
            <h3>Transaksi Terbaru</h3>
        </div>
        <div class="card-body">
            <div class="table-wrapper">
                <table class="table" style="box-shadow:none;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($transaksi)): ?>
                        <tr><td colspan="5" style="text-align:center;padding:24px;color:var(--text-muted);">Belum ada transaksi.</td></tr>
                        <?php else: ?>
                        <?php foreach ($transaksi as $t): ?>
                        <tr>
                            <td class="fw-600">#<?= $t['id'] ?></td>
                            <td><?= date('d/m/Y', strtotime($t['tanggal'])) ?></td>
                            <td><?= \App\Core\View::escape($t['pelanggan']) ?></td>
                            <td>Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                            <td>
                                <?php if ($t['status'] === 'Selesai'): ?>
                                    <span class="badge badge-success">Selesai</span>
                                <?php elseif ($t['status'] === 'Diproses'): ?>
                                    <span class="badge badge-warning">Diproses</span>
                                <?php else: ?>
                                    <span class="badge badge-info">Baru</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var filterSelect = document.querySelector('select[name="filter"]');
    var dateInputs = document.querySelectorAll('input[name="dari"], input[name="sampai"]');
    var filterBtn = document.getElementById('filterBtn');

    filterSelect.addEventListener('change', function() {
        var isCustom = this.value === 'custom';
        document.getElementById('dateRange').classList.toggle('d-none', !isCustom);
        document.getElementById('dateRange2').classList.toggle('d-none', !isCustom);
        filterBtn.style.display = isCustom ? '' : 'none';
        if (!isCustom) this.form.submit();
    });

    var labels = <?= json_encode(array_map(fn($g) => date('d M', strtotime($g['tanggal'])), $grafik)) ?>;
    var pendapatan = <?= json_encode(array_map(fn($g) => (int)$g['pendapatan'], $grafik)) ?>;
    var pesanan = <?= json_encode(array_map(fn($g) => (int)$g['jumlah_pesanan'], $grafik)) ?>;

    if (labels.length > 0) {
        new Chart(document.getElementById('chartPendapatan'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pendapatan (Rp)',
                        data: pendapatan,
                        backgroundColor: 'rgba(123, 160, 91, 0.7)',
                        borderColor: '#7BA05B',
                        borderWidth: 1,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Pesanan',
                        data: pesanan,
                        backgroundColor: 'rgba(253, 203, 110, 0.7)',
                        borderColor: '#FDCB6E',
                        borderWidth: 1,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'top' } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: function(v) { return 'Rp ' + v.toLocaleString('id-ID'); } }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1 }
                    }
                }
            }
        });
    }
});
</script>
<?php \App\Core\View::endSection() ?>

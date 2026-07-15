<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Detail Pesanan #<?= $order['id'] ?></h2>
        <button class="btn btn-primary" data-print>🖨 Cetak Struk</button>
    </div>
    <div class="print-only">
        <div class="invoice">
            <div class="invoice-header">
                <h2><?= APP_NAME ?></h2>
                <p>Jl. Merdeka No. 1, Indonesia</p>
                <p>Telp: 021-123456</p>
            </div>
            <div class="invoice-divider"></div>
            <div class="invoice-info">
                <p><strong>Invoice:</strong> #<?= $order['id'] ?></p>
                <p><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($order['order_date'])) ?></p>
                <p><strong>Pelanggan:</strong> <?= \App\Core\View::escape($order['customer_name']) ?></p>
                <?php if ($order['payment_method']): ?>
                <p><strong>Pembayaran:</strong> <?= \App\Core\View::escape($order['payment_method']) ?></p>
                <?php endif; ?>
            </div>
            <div class="invoice-divider"></div>
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th style="text-align:center;">Qty</th>
                        <th style="text-align:right;">Harga</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td><?= \App\Core\View::escape($item['nama_menu']) ?></td>
                        <td style="text-align:center;"><?= $item['jumlah'] ?></td>
                        <td style="text-align:right;">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                        <td style="text-align:right;">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="invoice-divider"></div>
            <div class="invoice-total">
                <strong>Total: Rp <?= number_format($order['total'], 0, ',', '.') ?></strong>
            </div>
            <?php if ($order['catatan']): ?>
            <div class="invoice-catatan">
                <p><strong>Catatan:</strong> <?= \App\Core\View::escape($order['catatan']) ?></p>
            </div>
            <?php endif; ?>
            <div class="invoice-footer">
                <p>Terima kasih telah berbelanja!</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-md-4">
            <div class="card mb-1">
                <div class="card-header"><h3>Info Pesanan</h3></div>
                <div class="card-body">
                    <table style="width:100%; font-size:0.875rem;">
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">Pelanggan</td>
                            <td style="padding:4px 0;" class="fw-600"><?= \App\Core\View::escape($order['customer_name']) ?></td></tr>
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">Tanggal</td>
                            <td style="padding:4px 0;"><?= date('d/m/Y', strtotime($order['order_date'])) ?></td></tr>
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">Status</td>
                            <td style="padding:4px 0;">
                                <?php if ($order['status'] === 'Selesai'): ?>
                                    <span class="badge badge-success">Selesai</span>
                                <?php elseif ($order['status'] === 'Diproses'): ?>
                                    <span class="badge badge-warning">Diproses</span>
                                <?php else: ?>
                                    <span class="badge badge-info">Baru</span>
                                <?php endif; ?>
                            </td></tr>
                        <?php if ($order['payment_method']): ?>
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">Pembayaran</td>
                            <td style="padding:4px 0;">
                                <?php if ($order['payment_method'] === 'Tunai'): ?>💰 Tunai
                                <?php elseif ($order['payment_method'] === 'QRIS'): ?>📱 QRIS
                                <?php elseif ($order['payment_method'] === 'Transfer'): ?>🏦 Transfer
                                <?php else: ?><?= \App\Core\View::escape($order['payment_method']) ?>
                                <?php endif; ?>
                            </td></tr>
                        <?php endif; ?>
                        <?php if ($order['no_wa']): ?>
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">No. WA</td>
                            <td style="padding:4px 0;"><?= \App\Core\View::escape($order['no_wa']) ?></td></tr>
                        <?php endif; ?>
                        <?php if ($order['catatan']): ?>
                        <tr><td style="padding:4px 8px 4px 0; color:var(--text-secondary);">Catatan</td>
                            <td style="padding:4px 0;"><?= \App\Core\View::escape($order['catatan']) ?></td></tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <div class="card mb-1">
                <div class="card-header"><h3>Ubah Status</h3></div>
                <div class="card-body">
                    <form action="/pesanan/<?= $order['id'] ?>/status" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;">
                        <?= \App\Core\Csrf::field() ?>
                        <?php $nextStatuses = ['Baru' => 'Diproses', 'Diproses' => 'Selesai', 'Selesai' => 'Baru']; ?>
                        <?php $next = $nextStatuses[$order['status']] ?? 'Baru'; ?>
                        <button type="submit" name="status" value="<?= $next ?>" class="btn btn-primary">
                            <?php if ($next === 'Diproses'): ?>→ Proses
                            <?php elseif ($next === 'Selesai'): ?>✅ Selesaikan
                            <?php else: ?>↩ Kembalikan ke Baru
                            <?php endif; ?>
                        </button>
                    </form>
                </div>
            </div>

            <?php if ($order['no_wa']): ?>
            <div class="card mb-1">
                <div class="card-header"><h3>Bagikan ke WhatsApp</h3></div>
                <div class="card-body">
                    <?php
                    $waMsg = "Halo *{$order['customer_name']}*,\n\nTerima kasih sudah memesan di *Citra Rasa Nusantara*.\n\n";
                    $waMsg .= "*Pesanan #{$order['id']}*\n";
                    foreach ($order['items'] as $item) {
                        $waMsg .= "- {$item['nama_menu']} x{$item['jumlah']} = Rp " . number_format($item['subtotal'], 0, ',', '.') . "\n";
                    }
                    $waMsg .= "\n*Total: Rp " . number_format($order['total'], 0, ',', '.') . "*\n";
                    $waMsg .= "\nStatus: {$order['status']}";
                    $waUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $order['no_wa']) . '?text=' . urlencode($waMsg);
                    ?>
                    <a href="<?= $waUrl ?>" target="_blank" class="btn btn-primary btn-block" style="background:#25D366;border-color:#25D366;">
                        📱 Bagikan ke WhatsApp
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-12 col-md-8">
            <div class="card">
                <div class="card-header"><h3>Item Pesanan</h3></div>
                <div class="card-body">
                    <div class="table-wrapper">
                        <table class="table" style="box-shadow:none;">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <?php if ($item['foto']): ?>
                                                <img src="/storage/menus/<?= \App\Core\View::escape($item['foto']) ?>" alt="" class="table-foto">
                                            <?php else: ?>
                                                <span class="table-foto-placeholder">🍽</span>
                                            <?php endif; ?>
                                            <span class="fw-600"><?= \App\Core\View::escape($item['nama_menu']) ?></span>
                                        </div>
                                    </td>
                                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td><?= $item['jumlah'] ?></td>
                                    <td class="fw-600">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" style="text-align:right;font-weight:700;padding:12px 16px;">Total</td>
                                    <td style="font-weight:700;padding:12px 16px;">Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-2">
                <a href="/pesanan" class="btn btn-outline">← Kembali ke Daftar Pesanan</a>
            </div>
        </div>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

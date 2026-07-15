<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Tambah Pesanan</h2>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="/pesanan/tambah" method="POST" class="auth-form" id="formPesanan">
                <?= \App\Core\Csrf::field() ?>

                <div class="form-group">
                    <label for="customer_select" class="form-label">Pelanggan</label>
                    <select id="customer_select" class="form-input"
                            onchange="toggleCustomerInput()">
                        <option value="">+ Pelanggan Baru</option>
                        <?php foreach ($pelanggan as $c): ?>
                            <option value="<?= $c['id'] ?>" data-no_wa="<?= \App\Core\View::escape($c['no_wa'] ?? '') ?>">
                                <?= \App\Core\View::escape($c['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="hidden" name="customer_id" id="customer_id" value="">
                </div>

                <div class="row">
                    <div class="col-6">
                        <div class="form-group">
                            <label for="customer_name" class="form-label">Nama Pelanggan</label>
                            <input type="text" id="customer_name" name="customer_name"
                                   class="form-input <?= \App\Core\View::hasError('customer_name') ? 'is-invalid' : '' ?>"
                                   value="<?= \App\Core\View::escape(\App\Core\View::old('customer_name')) ?>"
                                   placeholder="Nama pelanggan" required>
                            <?php if (\App\Core\View::hasError('customer_name')): ?>
                                <span class="form-error"><?= \App\Core\View::error('customer_name') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="form-group">
                            <label for="no_wa" class="form-label">No. WhatsApp</label>
                            <input type="text" id="no_wa" name="no_wa"
                                   class="form-input"
                                   value="<?= \App\Core\View::escape(\App\Core\View::old('no_wa')) ?>"
                                   placeholder="0812xxxx">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="order_date" class="form-label">Tanggal Pesanan</label>
                    <input type="date" id="order_date" name="order_date"
                           class="form-input"
                           value="<?= \App\Core\View::escape(\App\Core\View::old('order_date') ?: date('Y-m-d')) ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Item Pesanan</label>
                    <?php if (\App\Core\View::hasError('items')): ?>
                        <span class="form-error"><?= \App\Core\View::error('items') ?></span>
                    <?php endif; ?>
                    <div id="itemsContainer">
                        <div class="item-row">
                            <select name="items[0][menu_id]" class="form-input menu-select" required>
                                <option value="">Pilih Menu</option>
                                <?php foreach ($menus as $menu): ?>
                                    <?php if ($menu['status'] === 'Tersedia'): ?>
                                    <option value="<?= $menu['id'] ?>" data-harga="<?= $menu['harga'] ?>">
                                        <?= \App\Core\View::escape($menu['nama']) ?> — Rp <?= number_format($menu['harga'], 0, ',', '.') ?>
                                    </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="items[0][jumlah]" class="form-input item-qty"
                                   value="1" min="1" style="width:80px;flex-shrink:0;" required>
                            <span class="item-subtotal">Rp 0</span>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item" onclick="this.parentElement.remove(); updateTotal();">✕</button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline mt-1" onclick="addItem()">+ Tambah Item</button>
                </div>

                <div class="form-group">
                    <label for="catatan" class="form-label">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="2" class="form-input"
                              placeholder="Catatan pesanan"><?= \App\Core\View::escape(\App\Core\View::old('catatan')) ?></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">Metode Pembayaran</label>
                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:4px;">
                        <label class="radio-label">
                            <input type="radio" name="payment_method" value="Tunai"
                                   <?= \App\Core\View::old('payment_method') === 'Tunai' || !\App\Core\View::old('payment_method') ? 'checked' : '' ?>>
                            <span>💰 Tunai</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="payment_method" value="QRIS"
                                   <?= \App\Core\View::old('payment_method') === 'QRIS' ? 'checked' : '' ?>>
                            <span>📱 QRIS</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="payment_method" value="Transfer"
                                   <?= \App\Core\View::old('payment_method') === 'Transfer' ? 'checked' : '' ?>>
                            <span>🏦 Transfer</span>
                        </label>
                    </div>
                </div>

                <div class="form-group" style="border-top:1px solid var(--border);padding-top:16px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <strong>Total: <span id="totalDisplay">Rp 0</span></strong>
                    </div>
                </div>

                <div class="form-group" style="flex-direction:row; gap:12px;">
                    <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
                    <a href="/pesanan" class="btn btn-outline">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
var itemIndex = 1;
var menus = <?= json_encode(array_map(function($m) {
    return ['id' => $m['id'], 'nama' => $m['nama'], 'harga' => (int)$m['harga'], 'status' => $m['status']];
}, array_filter($menus, fn($m) => $m['status'] === 'Tersedia'))) ?>;

function toggleCustomerInput() {
    var sel = document.getElementById('customer_select');
    var cid = document.getElementById('customer_id');
    var name = document.getElementById('customer_name');
    var wa = document.getElementById('no_wa');
    var opt = sel.options[sel.selectedIndex];
    if (sel.value) {
        cid.value = sel.value;
        name.value = opt.text;
        name.readOnly = true;
        wa.value = opt.dataset.no_wa || '';
        wa.readOnly = true;
    } else {
        cid.value = '';
        name.readOnly = false;
        wa.readOnly = false;
    }
}

function addItem() {
    var container = document.getElementById('itemsContainer');
    var row = document.createElement('div');
    row.className = 'item-row';
    var opts = '<option value="">Pilih Menu</option>';
    menus.forEach(function(m) {
        opts += '<option value="' + m.id + '" data-harga="' + m.harga + '">' + m.nama + ' — Rp ' + m.harga.toLocaleString('id-ID') + '</option>';
    });
    row.innerHTML = [
        '<select name="items[' + itemIndex + '][menu_id]" class="form-input menu-select" required>' + opts + '</select>',
        '<input type="number" name="items[' + itemIndex + '][jumlah]" class="form-input item-qty" value="1" min="1" style="width:80px;flex-shrink:0;" required>',
        '<span class="item-subtotal">Rp 0</span>',
        '<button type="button" class="btn btn-sm btn-outline-danger btn-remove-item" onclick="this.parentElement.remove(); updateTotal();">✕</button>'
    ].join('');
    container.appendChild(row);
    itemIndex++;
}

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('menu-select') || e.target.classList.contains('item-qty')) {
        updateTotal();
    }
});

document.addEventListener('DOMContentLoaded', function() {
    toggleCustomerInput();
    updateTotal();
});

function updateTotal() {
    var total = 0;
    document.querySelectorAll('.item-row').forEach(function(row) {
        var sel = row.querySelector('.menu-select');
        var qty = row.querySelector('.item-qty');
        var sub = row.querySelector('.item-subtotal');
        if (sel && sel.value && qty) {
            var harga = parseInt(sel.options[sel.selectedIndex].dataset.harga || 0);
            var jml = parseInt(qty.value) || 1;
            var st = harga * jml;
            total += st;
            if (sub) sub.textContent = 'Rp ' + st.toLocaleString('id-ID');
        } else {
            if (sub) sub.textContent = 'Rp 0';
        }
    });
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
<?php \App\Core\View::endSection() ?>

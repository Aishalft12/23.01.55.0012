<?php \App\Core\View::section('content') ?>
<div class="page">
    <div class="page-header">
        <h2 class="page-title">Kategori Menu</h2>
    </div>

    <div class="row">
        <div class="col-12 col-md-5">
            <div class="card">
                <div class="card-header"><h3>Tambah Kategori</h3></div>
                <div class="card-body">
                    <form action="/kategori/tambah" method="POST">
                        <?= \App\Core\Csrf::field() ?>
                        <div class="form-group">
                            <label class="form-label">Nama Kategori</label>
                            <input type="text" name="nama" class="input" placeholder="Contoh: Makanan Berat" required>
                        </div>
                        <div class="form-actions" style="justify-content:flex-start;">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-7">
            <div class="card">
                <div class="card-header"><h3>Daftar Kategori</h3></div>
                <div class="card-body">
                    <?php if (empty($kategoriList)): ?>
                        <p class="text-muted" style="text-align:center;padding:24px 0;">Belum ada kategori.</p>
                    <?php else: ?>
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th style="width:140px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kategoriList as $k): ?>
                                    <tr>
                                        <td class="fw-600"><?= \App\Core\View::escape($k['nama']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline" onclick="editKategori(<?= $k['id'] ?>, '<?= \App\Core\View::escape(addslashes($k['nama'])) ?>')">Edit</button>
                                            <form action="/kategori/<?= $k['id'] ?>/hapus" method="POST" style="display:inline;" data-confirm="Yakin hapus kategori ini?">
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
        </div>
    </div>
</div>

<div class="modal-overlay" id="editModal" style="display:none;">
    <div class="modal">
        <div class="modal-header">
            <h3>Edit Kategori</h3>
            <button class="modal-close" onclick="closeEdit()">&times;</button>
        </div>
        <form method="POST" id="editForm">
            <?= \App\Core\Csrf::field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama" id="editNama" class="input" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeEdit()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?php \App\Core\View::endSection() ?>

<?php \App\Core\View::section('scripts') ?>
<script>
function editKategori(id, nama) {
    document.getElementById('editNama').value = nama;
    document.getElementById('editForm').action = '/kategori/' + id + '/edit';
    document.getElementById('editModal').style.display = 'flex';
}
function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
}
document.getElementById('editModal').addEventListener('click', function(e) {
    if (e.target === this) closeEdit();
});
</script>
<?php \App\Core\View::endSection() ?>

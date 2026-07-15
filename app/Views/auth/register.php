<?php \App\Core\View::section('content') ?>
<div class="auth-card">
    <h2 class="auth-title">Daftar Akun Baru</h2>
    <form action="/register" method="POST" class="auth-form">
        <?= \App\Core\Csrf::field() ?>

        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username"
                   class="form-input <?= \App\Core\View::hasError('username') ? 'is-invalid' : '' ?>"
                   value="<?= \App\Core\View::escape(\App\Core\View::old('username')) ?>"
                   placeholder="Min. 3 karakter" required autofocus autocomplete="username">
            <?php if (\App\Core\View::hasError('username')): ?>
                <span class="form-error"><?= \App\Core\View::error('username') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="name" class="form-label">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   class="form-input <?= \App\Core\View::hasError('name') ? 'is-invalid' : '' ?>"
                   value="<?= \App\Core\View::escape(\App\Core\View::old('name')) ?>"
                   placeholder="Nama UMKM atau pemilik" required autocomplete="name">
            <?php if (\App\Core\View::hasError('name')): ?>
                <span class="form-error"><?= \App\Core\View::error('name') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email"
                   class="form-input <?= \App\Core\View::hasError('email') ? 'is-invalid' : '' ?>"
                   value="<?= \App\Core\View::escape(\App\Core\View::old('email')) ?>"
                   placeholder="contoh@email.com" required autocomplete="email">
            <?php if (\App\Core\View::hasError('email')): ?>
                <span class="form-error"><?= \App\Core\View::error('email') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" id="password" name="password"
                   class="form-input <?= \App\Core\View::hasError('password') ? 'is-invalid' : '' ?>"
                   placeholder="Min. 8 karakter, huruf besar, kecil, angka, simbol" required autocomplete="new-password">
            <?php if (\App\Core\View::hasError('password')): ?>
                <span class="form-error"><?= \App\Core\View::error('password') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-input <?= \App\Core\View::hasError('password_confirmation') ? 'is-invalid' : '' ?>"
                   placeholder="Ulangi kata sandi" required autocomplete="new-password">
            <?php if (\App\Core\View::hasError('password_confirmation')): ?>
                <span class="form-error"><?= \App\Core\View::error('password_confirmation') ?></span>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
    </form>

    <p class="auth-footer">
        Sudah punya akun? <a href="/login">Masuk</a>
    </p>
</div>
<?php \App\Core\View::endSection() ?>

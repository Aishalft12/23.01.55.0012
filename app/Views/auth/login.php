<?php \App\Core\View::section('content') ?>
<div class="auth-card">
    <h2 class="auth-title">Masuk</h2>
    <form action="/login" method="POST" class="auth-form">
        <?= \App\Core\Csrf::field() ?>

        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username"
                   class="form-input <?= \App\Core\View::hasError('username') ? 'is-invalid' : '' ?>"
                   value="<?= \App\Core\View::escape(\App\Core\View::old('username')) ?>"
                   placeholder="Masukkan username" required autofocus autocomplete="username">
            <?php if (\App\Core\View::hasError('username')): ?>
                <span class="form-error"><?= \App\Core\View::error('username') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password" class="form-label">Kata Sandi</label>
            <input type="password" id="password" name="password"
                   class="form-input <?= \App\Core\View::hasError('password') ? 'is-invalid' : '' ?>"
                   placeholder="Masukkan kata sandi" required autocomplete="current-password">
            <?php if (\App\Core\View::hasError('password')): ?>
                <span class="form-error"><?= \App\Core\View::error('password') ?></span>
            <?php endif; ?>
        </div>

        <div class="form-group form-checkbox">
            <label>
                <input type="checkbox" name="remember"> Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
    </form>

    <p class="auth-footer">
        Belum punya akun? <a href="/register">Daftar</a>
    </p>
</div>
<?php \App\Core\View::endSection() ?>

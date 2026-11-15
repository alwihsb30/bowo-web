<?php
// Halaman form login pengguna
require __DIR__ . '/../layouts/header.php';
$pubActive = 'login';
require __DIR__ . '/../layouts/pub_header.php';
?>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <a href="<?= BASE_URL ?>/index.php">
                <img src="<?= ASSET_URL ?>/images/bowo.png" alt="BOWO Logo">
                <h1>Masuk Akun</h1>
            </a>
            <p>Bank of Waste Online — Kelola Sampah Jadi Tabungan</p>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/index.php?c=auth&a=authenticate" method="POST">
            <div class="form-group">
                <label for="identity">Username atau Email</label>
                <input type="text"
                       id="identity"
                       name="identity"
                       value="<?= htmlspecialchars(isset($remembered_username) ? $remembered_username : '') ?>"
                       placeholder="Masukkan username atau email"
                       required>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Masukkan kata sandi"
                       required>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 13px;">
                <label style="display: inline-flex; align-items: center; gap: 6px; cursor: pointer; color: var(--slate-600);">
                    <input type="checkbox" name="remember" value="1" <?= !empty($remembered_username) ? 'checked' : '' ?>>
                    <span>Ingat username</span>
                </label>
                <a href="<?= BASE_URL ?>/index.php" class="link-subtle">Ke Beranda</a>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 14px;">
                Masuk Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; font-size: 13px; color: var(--slate-600);">
            Belum memiliki akun nasabah?
            <a href="<?= BASE_URL ?>/index.php?c=auth&a=register" class="link-subtle" style="font-weight: 700;">
                Daftar Sekarang
            </a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

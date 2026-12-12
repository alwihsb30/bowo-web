<?php
// Halaman form pendaftaran akun nasabah baru
require __DIR__ . '/../layouts/header.php';
$pubActive = 'register';
require __DIR__ . '/../layouts/pub_header.php';
?>
<div class="auth-wrapper">
    <div class="auth-card max-w-lg">
        <div class="auth-card-header">
            <a href="<?= BASE_URL ?>/index.php">
                <img src="<?= ASSET_URL ?>/images/bowo.png" alt="BOWO Logo">
                <h1>Daftar Nasabah</h1>
            </a>
            <p>Bergabunglah bersama BOWO dan ubah sampah jadi tabungan!</p>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/index.php?c=auth&a=store" method="POST">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="<?= htmlspecialchars(isset($old['name']) ? $old['name'] : '') ?>"
                       placeholder="Contoh: Budi Santoso"
                       required>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="<?= htmlspecialchars(isset($old['username']) ? $old['username'] : '') ?>"
                           placeholder="budi123"
                           required>
                </div>
                <div class="form-group">
                    <label for="phone">Nomor Telepon / WA</label>
                    <input type="text"
                           id="phone"
                           name="phone"
                           value="<?= htmlspecialchars(isset($old['phone']) ? $old['phone'] : '') ?>"
                           placeholder="081234567890"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="<?= htmlspecialchars(isset($old['email']) ? $old['email'] : '') ?>"
                       placeholder="budi@gmail.com"
                       required>
            </div>

            <div class="form-group">
                <label for="address">Alamat Tempat Tinggal</label>
                <textarea id="address"
                          name="address"
                          rows="2"
                          placeholder="Masukkan alamat lengkap beserta RT/RW"
                          required><?= htmlspecialchars(isset($old['address']) ? $old['address'] : '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi (Minimal 6 Karakter)</label>
                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Minimal 6 karakter"
                       required>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 12px; font-size: 14px; margin-top: 8px;">
                Daftar Akun Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 22px; font-size: 13px; color: var(--slate-600);">
            Sudah memiliki akun?
            <a href="<?= BASE_URL ?>/index.php?c=auth&a=login" class="link-subtle" style="font-weight: 700;">
                Masuk di Sini
            </a>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

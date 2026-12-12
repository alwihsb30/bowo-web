<?php
// Halaman formulir pengajuan setor sampah nasabah BOWO
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/user_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Formulir Setor Sampah</h1>
                <p>Pilih jenis sampah, masukkan berat, dan lampirkan foto bukti sampah yang diserahkan.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=dashboard" class="btn-secondary">
                &larr; Kembali ke Dashboard
            </a>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <div class="card" style="max-width: 680px; margin: 0 auto;">
            <form action="<?= BASE_URL ?>/index.php?c=deposit&a=store" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="waste_type_id">Pilih Jenis Sampah</label>
                    <select name="waste_type_id" id="waste_type_id" required>
                        <?php foreach ($waste_types as $w): ?>
                            <option value="<?= (int)$w['id'] ?>" data-price="<?= (float)$w['price_per_kg'] ?>">
                                <?= htmlspecialchars($w['name']) ?> — <?= htmlspecialchars($w['category']) ?> (Rp <?= number_format((float)$w['price_per_kg'], 0, ',', '.') ?>/Kg)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="weight">Berat Sampah (Kg)</label>
                        <input type="number" step="0.01" min="0.01" name="weight" id="weight" class="mono" placeholder="Contoh: 2.5" required>
                    </div>

                    <div class="form-group">
                        <label for="deposit_date">Tanggal Penyerahan</label>
                        <input type="date" name="deposit_date" id="deposit_date" value="<?= date('Y-m-d') ?>" class="mono" required>
                    </div>
                </div>

                <!-- Kotak Estimasi Nilai Rupiah & Poin Otomatis -->
                <div class="estimate-box">
                    <div class="estimate-row">
                        <span class="label">Estimasi Nilai Tabungan:</span>
                        <span id="est_val" class="val-rupiah mono">Rp 0</span>
                    </div>
                    <div class="estimate-row">
                        <span class="label">Estimasi Poin Lingkungan:</span>
                        <span id="est_pts" class="val-points mono">+0 Poin</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="photo_proof">Unggah Foto Bukti Sampah (JPG/PNG/WEBP, Maks. 2 MB)</label>
                    <input type="file" name="photo_proof" id="photo_proof" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>

                <div class="form-group">
                    <label for="notes">Catatan Tambahan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="2" placeholder="Contoh: Botol plastik sudah dibersihkan dan dipres rapi."></textarea>
                </div>

                <div class="actions-inline" style="margin-top: 12px;">
                    <button type="submit" class="btn-primary" style="flex: 1; padding: 12px;">
                        Kirim Pengajuan Setoran
                    </button>
                    <a href="<?= BASE_URL ?>/index.php?c=deposit&a=dashboard" class="btn-secondary" style="padding: 11px 20px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

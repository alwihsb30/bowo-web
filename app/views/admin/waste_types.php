<?php
// Halaman kelola jenis dan harga sampah untuk admin BOWO
require __DIR__ . '/../layouts/header.php';

$editing      = !empty($edit_item);
$formAction   = $editing ? 'update' : 'store';
$formName     = '';
$formCategory = '';
$formPrice    = '';
$formDesc     = '';

if ($editing) {
    $formName     = $edit_item['name'];
    $formCategory = $edit_item['category'];
    $formPrice    = $edit_item['price_per_kg'];
    $formDesc     = isset($edit_item['description']) ? $edit_item['description'] : '';
}
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Jenis &amp; Harga Sampah</h1>
                <p>Tambah, perbarui, atau sesuaikan harga beli sampah daur ulang per kilogram.</p>
            </div>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <!-- Formulir Tambah / Ubah Jenis Sampah -->
        <div class="card">
            <h2 style="font-size: 16px; font-weight: 700; color: var(--slate-800); margin-bottom: 16px;">
                <?= $editing ? 'Ubah Data Jenis Sampah' : 'Tambah Jenis Sampah Baru' ?>
            </h2>

            <form action="<?= BASE_URL ?>/index.php?c=wastetype&a=<?= $formAction ?>" method="POST">
                <?php if ($editing): ?>
                    <input type="hidden" name="id" value="<?= (int)$edit_item['id'] ?>">
                <?php endif; ?>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="name">Nama Sampah</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($formName) ?>" placeholder="Contoh: Plastik HDPE (Botol Sampo)" required>
                    </div>

                    <div class="form-group">
                        <label for="category">Kategori</label>
                        <input type="text" id="category" name="category" value="<?= htmlspecialchars($formCategory) ?>" placeholder="Contoh: Plastik, Kardus, Kertas, Logam" required>
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label for="price_per_kg">Harga Beli per Kg (Rp)</label>
                        <input type="number" step="100" min="0" id="price_per_kg" name="price_per_kg" class="mono" value="<?= htmlspecialchars($formPrice) ?>" placeholder="Contoh: 3500" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi / Kriteria</label>
                        <input type="text" id="description" name="description" value="<?= htmlspecialchars($formDesc) ?>" placeholder="Contoh: Bersih, kering, tanpa label">
                    </div>
                </div>

                <?php if ($editing): ?>
                    <div class="form-group" style="max-width: 240px;">
                        <label for="status">Status Ketersediaan</label>
                        <select id="status" name="status">
                            <option value="active" <?= ($edit_item['status'] === 'active') ? 'selected' : '' ?>>Aktif (Menerima)</option>
                            <option value="inactive" <?= ($edit_item['status'] === 'inactive') ? 'selected' : '' ?>>Nonaktif (Tutup)</option>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="status" value="active">
                <?php endif; ?>

                <div class="actions-inline" style="margin-top: 8px;">
                    <button type="submit" class="btn-primary">
                        <?= $editing ? 'Perbarui Jenis Sampah' : 'Simpan Jenis Sampah' ?>
                    </button>
                    <?php if ($editing): ?>
                        <a href="<?= BASE_URL ?>/index.php?c=wastetype&a=index" class="btn-secondary">
                            Batal
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Jenis Sampah -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Daftar Katalog Sampah (<?= count($types) ?>)</h2>
                <div class="actions-inline">
                    <input type="text"
                           id="admin-waste-search"
                           class="search-input"
                           style="width: 240px;"
                           placeholder="Cari jenis sampah...">
                    <?php if (count($types) > 10): ?>
                        <button type="button"
                                class="btn-sm js-expand-table"
                                data-target="admin-waste-table"
                                data-label="Lihat semua (<?= count($types) ?>)">
                            Lihat semua (<?= count($types) ?>)
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table id="admin-waste-table" class="is-compact">
                    <thead>
                        <tr>
                            <th>Nama Sampah</th>
                            <th>Kategori</th>
                            <th>Harga / Kg</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-waste-tbody">
                        <?php foreach ($types as $idx => $t): ?>
                            <tr<?= ($idx >= 10) ? ' class="extra-row"' : '' ?>>
                                <td>
                                    <div class="name-text"><?= htmlspecialchars($t['name']) ?></div>
                                    <div class="muted-text"><?= htmlspecialchars(isset($t['description']) ? $t['description'] : '-') ?></div>
                                </td>
                                <td>
                                    <span class="badge-category"><?= htmlspecialchars($t['category']) ?></span>
                                </td>
                                <td class="mono" style="font-weight: 800; color: var(--emerald-600); font-size: 15px;">
                                    Rp <?= number_format((float)$t['price_per_kg'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <?php if ($t['status'] === 'active'): ?>
                                        <span class="badge-pill badge-aktif"><span class="dot dot-green"></span>Aktif</span>
                                    <?php else: ?>
                                        <span class="badge-pill badge-nonaktif"><span class="dot dot-amber"></span>Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <div class="actions-inline" style="justify-content: flex-end;">
                                        <a href="<?= BASE_URL ?>/index.php?c=wastetype&a=index&edit_id=<?= (int)$t['id'] ?>" class="btn-sm">Ubah</a>
                                        <form action="<?= BASE_URL ?>/index.php?c=wastetype&a=delete" method="POST" style="display:inline;" onsubmit="return confirm('Hapus jenis sampah ini?');">
                                            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                                            <button type="submit" class="btn-sm btn-sm-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($types)): ?>
                            <tr>
                                <td colspan="5" class="muted-text" style="text-align: center; padding: 32px;">
                                    Data jenis sampah tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>

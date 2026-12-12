<?php
// Halaman dashboard verifikasi setoran untuk admin BOWO
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Verifikasi Setoran</h1>
                <p>Periksa pengajuan setoran fisik sampah dari nasabah dan lakukan persetujuan atau penolakan.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?c=transaction&a=exportCsv" class="btn-emerald">
                Unduh CSV
            </a>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <!-- Kartu Metrik Sistem -->
        <section class="metrics-row">
            <div class="metric-box accent-amber">
                <span class="metric-label">Menunggu Verifikasi</span>
                <div class="metric-value"><?= number_format((int)$stats['pending']) ?> Antrean</div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Volume Terverifikasi</span>
                <div class="metric-value"><?= number_format((float)$stats['weight'], 1) ?> Kg</div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Total Saldo Diberikan</span>
                <div class="metric-value">Rp <?= number_format((float)$stats['value'], 0, ',', '.') ?></div>
            </div>
        </section>

        <!-- Tabel Antrean Verifikasi -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Antrean Pengajuan Setoran (<?= count($pending) ?>)</h2>
                <?php if (count($pending) > 10): ?>
                    <button type="button"
                            class="btn-sm js-expand-table"
                            data-target="admin-pending-table"
                            data-label="Lihat semua (<?= count($pending) ?>)">
                        Lihat semua (<?= count($pending) ?>)
                    </button>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table id="admin-pending-table" class="is-compact">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nasabah</th>
                            <th>Jenis Sampah</th>
                            <th>Berat</th>
                            <th>Nilai &amp; Poin</th>
                            <th>Foto Bukti</th>
                            <th style="text-align: right;">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pending as $idx => $item): ?>
                            <tr<?= ($idx >= 10) ? ' class="extra-row"' : '' ?>>
                                <td class="mono muted-text"><?= htmlspecialchars($item['deposit_date']) ?></td>
                                <td>
                                    <div class="name-text"><?= htmlspecialchars($item['user_name']) ?></div>
                                    <div class="muted-text">@<?= htmlspecialchars($item['user_username']) ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--slate-800);"><?= htmlspecialchars($item['waste_name']) ?></div>
                                    <span class="badge-category"><?= htmlspecialchars($item['waste_category']) ?></span>
                                </td>
                                <td class="mono" style="font-weight: 700;"><?= number_format((float)$item['weight'], 1) ?> Kg</td>
                                <td>
                                    <div class="mono" style="font-weight: 800; color: var(--emerald-600);">
                                        Rp <?= number_format((float)$item['total_value'], 0, ',', '.') ?>
                                    </div>
                                    <div class="mono" style="font-size: 11.5px; font-weight: 700; color: var(--amber-600);">
                                        +<?= (int)$item['points'] ?> Poin
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($item['photo_proof'])): ?>
                                        <a href="<?= BASE_URL . '/' . ltrim($item['photo_proof'], '/') ?>" target="_blank" class="link-subtle">
                                            Lihat Foto &nearr;
                                        </a>
                                    <?php else: ?>
                                        <span class="muted-text">Tanpa foto</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <div class="actions-inline" style="justify-content: flex-end;">
                                        <form action="<?= BASE_URL ?>/index.php?c=transaction&a=verify" method="POST" style="display:inline;">
                                            <input type="hidden" name="deposit_id" value="<?= (int)$item['id'] ?>">
                                            <input type="hidden" name="action" value="diverifikasi">
                                            <button type="submit" class="btn-sm btn-sm-primary">Setujui</button>
                                        </form>
                                        <form action="<?= BASE_URL ?>/index.php?c=transaction&a=verify" method="POST" style="display:inline;" onsubmit="return confirm('Tolak pengajuan setoran ini?');">
                                            <input type="hidden" name="deposit_id" value="<?= (int)$item['id'] ?>">
                                            <input type="hidden" name="action" value="ditolak">
                                            <button type="submit" class="btn-sm btn-sm-danger">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($pending)): ?>
                            <tr>
                                <td colspan="7" class="muted-text" style="text-align: center; padding: 32px;">
                                    Tidak ada pengajuan setoran yang menunggu verifikasi saat ini.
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

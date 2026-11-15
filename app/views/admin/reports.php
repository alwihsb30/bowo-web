<?php
// Halaman laporan rekapitulasi sistem dan ekspor CSV untuk admin
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/admin_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Laporan Rekapitulasi</h1>
                <p>Ringkasan total volume daur ulang, pencairan saldo, dan seluruh riwayat setoran nasabah.</p>
            </div>
            <div class="actions-inline">
                <button type="button" onclick="window.print()" class="btn-secondary">
                    Cetak Laporan
                </button>
                <a href="<?= BASE_URL ?>/index.php?c=transaction&a=exportCsv" class="btn-emerald">
                    Ekspor CSV
                </a>
            </div>
        </div>

        <!-- Kartu Metrik Laporan -->
        <section class="metrics-row">
            <div class="metric-box accent-blue">
                <span class="metric-label">Nasabah Terdaftar</span>
                <div class="metric-value"><?= number_format((int)$summary['users']) ?> Orang</div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Total Volume Terverifikasi</span>
                <div class="metric-value"><?= number_format((float)$total_volume, 1) ?> Kg</div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Total Saldo Dicairkan</span>
                <div class="metric-value">Rp <?= number_format((float)$total_cashout, 0, ',', '.') ?></div>
            </div>
        </section>

        <!-- Tabel Riwayat Seluruh Setoran -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Riwayat Seluruh Setoran (<?= count($reports) ?>)</h2>
                <div class="actions-inline">
                    <input type="text"
                           id="report-search-input"
                           class="search-input"
                           style="width: 240px;"
                           placeholder="Cari nasabah / sampah...">
                    <?php if (count($reports) > 10): ?>
                        <button type="button"
                                class="btn-sm js-expand-table"
                                data-target="admin-report-table"
                                data-label="Lihat semua (<?= count($reports) ?>)">
                            Lihat semua (<?= count($reports) ?>)
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table id="admin-report-table" class="is-compact">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nasabah</th>
                            <th>Jenis Sampah</th>
                            <th>Berat</th>
                            <th>Nilai &amp; Poin</th>
                            <th>Foto Bukti</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $idx => $row): ?>
                            <?php
                            $rowClass = ($idx >= 10) ? 'report-row extra-row' : 'report-row';
                            $status = $row['status'];
                            $badgeClass = ($status === 'diverifikasi') ? 'badge-diverifikasi' : (($status === 'ditolak') ? 'badge-ditolak' : 'badge-menunggu');
                            $statusLabel = ucfirst($status);
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="mono muted-text"><?= htmlspecialchars($row['deposit_date']) ?></td>
                                <td>
                                    <div class="name-text"><?= htmlspecialchars($row['user_name']) ?></div>
                                    <div class="muted-text">@<?= htmlspecialchars($row['user_username']) ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: var(--slate-800);"><?= htmlspecialchars($row['waste_name']) ?></div>
                                    <span class="badge-category"><?= htmlspecialchars($row['waste_category']) ?></span>
                                </td>
                                <td class="mono" style="font-weight: 700;"><?= number_format((float)$row['weight'], 1) ?> Kg</td>
                                <td>
                                    <div class="mono" style="font-weight: 800; color: var(--emerald-600);">
                                        Rp <?= number_format((float)$row['total_value'], 0, ',', '.') ?>
                                    </div>
                                    <div class="mono" style="font-size: 11.5px; font-weight: 700; color: var(--amber-600);">
                                        +<?= (int)$row['points'] ?> Poin
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($row['photo_proof'])): ?>
                                        <a href="<?= BASE_URL . '/' . ltrim($row['photo_proof'], '/') ?>" target="_blank" class="link-subtle">
                                            Lihat Foto &nearr;
                                        </a>
                                    <?php else: ?>
                                        <span class="muted-text">Tanpa foto</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge-pill <?= $badgeClass ?>"><?= $statusLabel ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($reports)): ?>
                            <tr>
                                <td colspan="7" class="muted-text" style="text-align: center; padding: 32px;">
                                    Belum ada data setoran sampah di dalam sistem.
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

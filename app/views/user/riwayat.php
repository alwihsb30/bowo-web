<?php
// Halaman riwayat mutasi saldo (arus masuk & penarikan Rupiah) nasabah
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/user_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Mutasi Saldo</h1>
                <p>Catatan arus saldo masuk dari hasil setoran sampah dan riwayat penarikan dana.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=create" class="btn-emerald">
                + Setor Sampah
            </a>
        </div>

        <nav class="sub-tabs">
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=history">Pengajuan Setoran (Fisik)</a>
            <a href="<?= BASE_URL ?>/index.php?c=transaction&a=history" class="active">Mutasi Saldo (Rupiah)</a>
        </nav>
        <p class="sub-desc">Catatan arus masuk saldo tabungan dari setoran terverifikasi serta riwayat penarikan dana (Rupiah).</p>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <!-- Kartu Metrik Saldo -->
        <section class="metrics-row">
            <div class="metric-box accent-emerald">
                <span class="metric-label">Total Saldo Masuk</span>
                <div class="metric-value">+Rp <?= number_format((float)$total_masuk, 0, ',', '.') ?></div>
            </div>
            <div class="metric-box accent-amber">
                <span class="metric-label">Total Penarikan Saldo</span>
                <div class="metric-value">-Rp <?= number_format((float)$total_penarikan, 0, ',', '.') ?></div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Saldo Aktif Saat Ini</span>
                <div class="metric-value">Rp <?= number_format((float)$user['balance'], 0, ',', '.') ?></div>
            </div>
        </section>

        <!-- Tabel Daftar Transaksi Mutasi -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Catatan Mutasi Saldo (<?= count($transactions) ?>)</h2>
                <div class="actions-inline">
                    <input type="text"
                           id="tx-search-input"
                           class="search-input"
                           style="width: 240px;"
                           placeholder="Cari transaksi...">
                    <?php if (count($transactions) > 10): ?>
                        <button type="button"
                                class="btn-sm js-expand-table"
                                data-target="tx-history-table"
                                data-label="Lihat semua (<?= count($transactions) ?>)">
                            Lihat semua (<?= count($transactions) ?>)
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table id="tx-history-table" class="is-compact">
                    <thead>
                        <tr>
                            <th>Waktu Transaksi</th>
                            <th>Keterangan</th>
                            <th>Jenis Sampah</th>
                            <th>Tipe Mutasi</th>
                            <th style="text-align: right;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactions as $idx => $tx): ?>
                            <?php
                            $rowClass  = ($idx >= 10) ? 'tx-row extra-row' : 'tx-row';
                            $desc      = isset($tx['description']) ? $tx['description'] : '-';
                            $wasteName = !empty($tx['waste_name']) ? $tx['waste_name'] : '-';
                            $isMasuk   = ($tx['type'] === 'setoran_masuk');
                            $sign      = $isMasuk ? '+' : '-';
                            $color     = $isMasuk ? 'var(--emerald-600)' : 'var(--red-600)';
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="mono muted-text"><?= date('d M Y, H:i', strtotime($tx['created_at'])) ?></td>
                                <td class="name-text"><?= htmlspecialchars($desc) ?></td>
                                <td class="muted-text"><?= htmlspecialchars($wasteName) ?></td>
                                <td>
                                    <?php if ($isMasuk): ?>
                                        <span class="badge-pill badge-diverifikasi">Setoran Masuk</span>
                                    <?php else: ?>
                                        <span class="badge-pill badge-warning">Penarikan</span>
                                    <?php endif; ?>
                                </td>
                                <td class="mono" style="text-align: right; font-weight: 800; color: <?= $color ?>; font-size: 15px;">
                                    <?= $sign ?>Rp <?= number_format((float)$tx['amount'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($transactions)): ?>
                            <tr>
                                <td colspan="5" class="muted-text" style="text-align: center; padding: 32px;">
                                    Belum ada catatan mutasi saldo.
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

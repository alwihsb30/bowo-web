<?php
// Halaman riwayat pengajuan setoran fisik sampah milik nasabah
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/user_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Riwayat Aktivitas</h1>
                <p>Pantau seluruh pengajuan setoran fisik dan mutasi saldo tabungan Anda.</p>
            </div>
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=create" class="btn-emerald">
                + Setor Sampah
            </a>
        </div>

        <nav class="sub-tabs">
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=history" class="active">Pengajuan Setoran (Fisik)</a>
            <a href="<?= BASE_URL ?>/index.php?c=transaction&a=history">Mutasi Saldo (Rupiah)</a>
        </nav>
        <p class="sub-desc">Daftar pengajuan setoran fisik sampah berdasarkan jenis, berat (Kg), foto bukti, dan status verifikasi Admin.</p>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <!-- Kartu Metrik Setoran Nasabah -->
        <section class="metrics-row">
            <div class="metric-box accent-blue">
                <span class="metric-label">Total Pengajuan</span>
                <div class="metric-value"><?= number_format((int)$total_count) ?> Kali</div>
            </div>
            <div class="metric-box accent-emerald">
                <span class="metric-label">Sampah Terverifikasi</span>
                <div class="metric-value"><?= number_format((float)$verified_weight, 1) ?> Kg</div>
            </div>
            <div class="metric-box accent-amber">
                <span class="metric-label">Menunggu Verifikasi</span>
                <div class="metric-value"><?= number_format((int)$pending_count) ?> Antrean</div>
            </div>
        </section>

        <!-- Tabel Daftar Pengajuan Setoran -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Daftar Pengajuan Setoran (<?= count($deposits) ?>)</h2>
                <div class="actions-inline">
                    <input type="text"
                           id="deposit-search-input"
                           class="search-input"
                           style="width: 240px;"
                           placeholder="Cari setoran...">
                    <?php if (count($deposits) > 10): ?>
                        <button type="button"
                                class="btn-sm js-expand-table"
                                data-target="user-deposits-table"
                                data-label="Lihat semua (<?= count($deposits) ?>)">
                            Lihat semua (<?= count($deposits) ?>)
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table id="user-deposits-table" class="is-compact">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Sampah</th>
                            <th>Berat</th>
                            <th>Nilai &amp; Poin</th>
                            <th>Foto Bukti</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($deposits as $idx => $dep): ?>
                            <?php
                            $rowClass = ($idx >= 10) ? 'deposit-row extra-row' : 'deposit-row';
                            $status = $dep['status'];
                            $badgeClass = ($status === 'diverifikasi') ? 'badge-diverifikasi' : (($status === 'ditolak') ? 'badge-ditolak' : 'badge-menunggu');
                            $statusLabel = ucfirst($status);
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="mono muted-text"><?= htmlspecialchars($dep['deposit_date']) ?></td>
                                <td>
                                    <div class="name-text"><?= htmlspecialchars($dep['waste_name']) ?></div>
                                    <span class="badge-category"><?= htmlspecialchars(isset($dep['waste_category']) ? $dep['waste_category'] : '-') ?></span>
                                </td>
                                <td class="mono" style="font-weight: 700;"><?= number_format((float)$dep['weight'], 1) ?> Kg</td>
                                <td>
                                    <div class="mono" style="font-weight: 800; color: var(--emerald-600);">
                                        Rp <?= number_format((float)$dep['total_value'], 0, ',', '.') ?>
                                    </div>
                                    <div class="mono" style="font-size: 11.5px; font-weight: 700; color: var(--amber-600);">
                                        +<?= (int)$dep['points'] ?> Poin
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($dep['photo_proof'])): ?>
                                        <a href="<?= BASE_URL . '/' . ltrim($dep['photo_proof'], '/') ?>" target="_blank" class="link-subtle">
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
                        <?php if (empty($deposits)): ?>
                            <tr>
                                <td colspan="6" class="muted-text" style="text-align: center; padding: 32px;">
                                    Belum ada riwayat pengajuan setoran sampah.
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

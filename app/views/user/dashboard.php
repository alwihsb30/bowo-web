<?php
// Halaman dashboard utama nasabah BOWO
require __DIR__ . '/../layouts/header.php';
?>
<div class="app-shell">
    <?php require __DIR__ . '/../layouts/user_sidebar.php'; ?>

    <main class="main-canvas">
        <div class="page-header">
            <div>
                <h1>Halo, <?= htmlspecialchars($user['name']) ?> 👋</h1>
                <p>Selamat datang di dashboard tabungan sampah BOWO Anda.</p>
            </div>
            <div class="actions-inline">
                <span class="badge-pill badge-aktif" style="padding: 6px 14px; font-size: 12.5px;">Nasabah Aktif</span>
                <a href="<?= BASE_URL ?>/index.php?c=deposit&a=create" class="btn-emerald">
                    + Setor Sampah
                </a>
            </div>
        </div>

        <?php require __DIR__ . '/../layouts/flash.php'; ?>

        <!-- Kartu Metrik Nasabah -->
        <section class="metrics-row">
            <div class="metric-box accent-emerald">
                <span class="metric-label">Saldo Tabungan</span>
                <div class="metric-value">Rp <?= number_format((float)$user['balance'], 0, ',', '.') ?></div>
            </div>
            <div class="metric-box accent-amber">
                <span class="metric-label">Total Poin Kontribusi</span>
                <div class="metric-value"><?= number_format((int)$user['points']) ?> Poin</div>
            </div>
            <div class="metric-box accent-blue">
                <span class="metric-label">Sampah Terdaur Ulang</span>
                <div class="metric-value"><?= number_format((float)$total_weight, 1) ?> Kg</div>
            </div>
        </section>

        <!-- Tabel Riwayat Setoran Terbaru -->
        <div class="table-card">
            <div class="table-card-header">
                <h2>Aktivitas Setoran Terakhir</h2>
                <a href="<?= BASE_URL ?>/index.php?c=deposit&a=history" class="link-subtle">
                    Lihat Semua Riwayat &rarr;
                </a>
            </div>

            <div class="table-responsive">
                <table>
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
                        <?php foreach ($recent_deposits as $dep): ?>
                            <?php
                            $status = $dep['status'];
                            $badgeClass = ($status === 'diverifikasi') ? 'badge-diverifikasi' : (($status === 'ditolak') ? 'badge-ditolak' : 'badge-menunggu');
                            $statusLabel = ucfirst($status);
                            ?>
                            <tr>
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
                        <?php if (empty($recent_deposits)): ?>
                            <tr>
                                <td colspan="6" class="muted-text" style="text-align: center; padding: 32px;">
                                    Belum ada pengajuan setoran sampah. Ayo mulai setor sampah sekarang!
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

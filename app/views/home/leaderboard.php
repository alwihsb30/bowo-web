<?php
// Halaman peringkat 10 nasabah terbaik (Leaderboard Eco-Hero)
require __DIR__ . '/../layouts/header.php';

$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$isMember = ($userRole === 'admin' || $userRole === 'nasabah');
?>
<?php if ($isMember): ?>
<div class="app-shell">
    <?php
    if ($userRole === 'admin') {
        require __DIR__ . '/../layouts/admin_sidebar.php';
    } else {
        require __DIR__ . '/../layouts/user_sidebar.php';
    }
    ?>
    <main class="main-canvas">
<?php else: ?>
    <?php
    $pubActive = 'leaderboard';
    require __DIR__ . '/../layouts/pub_header.php';
    ?>
<main style="max-width: 960px; margin: 40px auto; padding: 0 20px 60px;">
<?php endif; ?>

        <div class="page-header" style="margin-bottom: 28px;">
            <div>
                <h1>Leaderboard Eco-Hero Top 10</h1>
                <p>Apresiasi bagi nasabah paling aktif yang berkontribusi mendaur ulang sampah bersama BOWO</p>
            </div>
            <?php if (!$isMember): ?>
                <a href="<?= BASE_URL ?>/index.php" class="btn-secondary">&larr; Kembali ke Beranda</a>
            <?php endif; ?>
        </div>

        <div class="table-card">
            <div style="padding: 12px 16px; display: flex; flex-direction: column; gap: 8px;">
                <?php foreach ($rankings as $index => $rank): ?>
                    <?php
                        $pos = $index + 1;
                        $medal = ($pos === 1) ? '🥇' : (($pos === 2) ? '🥈' : (($pos === 3) ? '🥉' : '#' . $pos));
                        $bgStyle = '';
                        $borderStyle = 'border: 1px solid var(--slate-100);';
                        if ($pos === 1) {
                            $bgStyle = 'background: linear-gradient(90deg, #fffbeb 0%, #ffffff 100%); border: 1px solid #fde68a;';
                        } elseif ($pos <= 3) {
                            $bgStyle = 'background: linear-gradient(90deg, #ecfdf5 0%, #ffffff 100%); border: 1px solid #a7f3d0;';
                        } else {
                            $bgStyle = 'background: #ffffff;';
                        }
                    ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 14px 18px; border-radius: 12px; <?= $bgStyle ?> <?= $borderStyle ?> transition: transform 0.15s ease;">
                        <div style="display: flex; align-items: center; gap: 16px;">
                            <div style="font-size: 24px; font-weight: 800; width: 44px; text-align: center; color: var(--slate-700);">
                                <?= $medal ?>
                            </div>
                            <div>
                                <div style="font-size: 16px; font-weight: 800; color: var(--slate-900);">
                                    <?= htmlspecialchars($rank['name']) ?>
                                </div>
                                <div class="muted-text" style="font-size: 12.5px; margin-top: 2px;">
                                    Terkumpul: <strong class="mono" style="color: var(--slate-800);"><?= number_format((float)$rank['total_weight'], 1) ?> Kg</strong> sampah
                                </div>
                            </div>
                        </div>

                        <div style="text-align: right;">
                            <div class="mono" style="font-size: 18px; font-weight: 800; color: var(--amber-600);">
                                <?= number_format((int)$rank['points']) ?> Poin
                            </div>
                            <div class="muted-text mono" style="font-size: 12px; margin-top: 2px;">
                                Saldo: Rp <?= number_format((float)$rank['balance'], 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($rankings)): ?>
                    <div style="padding: 40px; text-align: center;" class="muted-text">
                        Belum ada data peringkat nasabah.
                    </div>
                <?php endif; ?>
            </div>
        </div>

<?php if ($isMember): ?>
    </main>
</div>
<?php else: ?>
</main>
<footer class="pub-footer">
    <p>&copy; <?= date('Y') ?> BOWO (Bank of Waste Online) â€” Kelompok 03 PTI-D.</p>
</footer>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

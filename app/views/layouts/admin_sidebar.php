<?php
// Bilah navigasi kiri (Sidebar) untuk panel Administrator BOWO
$curC = isset($_GET['c']) ? strtolower($_GET['c']) : '';
$curA = isset($_GET['a']) ? strtolower($_GET['a']) : 'dashboard';
?>
<aside class="sidebar sidebar-admin">
    <div>
        <a href="<?= BASE_URL ?>/index.php?c=transaction&a=dashboard" class="sidebar-brand">
            <img src="<?= ASSET_URL ?>/images/bowo.png" alt="BOWO Logo">
            <div>
                <span class="brand-title">BOWO</span>
                <span class="brand-badge">Panel Administrator</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/index.php?c=transaction&a=dashboard"
               class="<?= ($curC === 'transaction' && $curA === 'dashboard') ? 'active' : '' ?>">
                <span>Verifikasi Setoran</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=wastetype&a=index"
               class="<?= ($curC === 'wastetype') ? 'active' : '' ?>">
                <span>Jenis &amp; Harga Sampah</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=transaction&a=reports"
               class="<?= ($curC === 'transaction' && $curA === 'reports') ? 'active' : '' ?>">
                <span>Laporan &amp; Ekspor CSV</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=home&a=leaderboard"
               class="<?= ($curC === 'home' && $curA === 'leaderboard') ? 'active' : '' ?>">
                <span>Leaderboard Eco-Hero</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php">
                <span>Lihat Halaman Publik &rarr;</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user-info">
            Admin Aktif:
            <strong><?= htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : 'Administrator') ?></strong>
        </div>
        <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="btn-sidebar-logout">
            Keluar (Logout)
        </a>
    </div>
</aside>

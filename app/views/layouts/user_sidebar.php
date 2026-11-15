<?php
// Bilah navigasi kiri (Sidebar) untuk panel Nasabah BOWO
$curC = isset($_GET['c']) ? strtolower($_GET['c']) : '';
$curA = isset($_GET['a']) ? strtolower($_GET['a']) : 'dashboard';
?>
<aside class="sidebar sidebar-user">
    <div>
        <a href="<?= BASE_URL ?>/index.php?c=deposit&a=dashboard" class="sidebar-brand">
            <img src="<?= ASSET_URL ?>/images/bowo.png" alt="BOWO Logo">
            <div>
                <span class="brand-title">BOWO</span>
                <span class="brand-badge">Panel Nasabah</span>
            </div>
        </a>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=dashboard"
               class="<?= ($curC === 'deposit' && ($curA === 'dashboard' || $curA === 'index')) ? 'active' : '' ?>">
                <span>Dashboard Utama</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=create"
               class="<?= ($curC === 'deposit' && $curA === 'create') ? 'active' : '' ?>">
                <span>Setor Sampah</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=deposit&a=history"
               class="<?= (($curC === 'deposit' && $curA === 'history') || $curC === 'transaction') ? 'active' : '' ?>">
                <span>Riwayat &amp; Mutasi</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php?c=home&a=leaderboard"
               class="<?= ($curC === 'home' && $curA === 'leaderboard') ? 'active' : '' ?>">
                <span>Leaderboard Eco-Hero</span>
            </a>
            <a href="<?= BASE_URL ?>/index.php">
                <span>Halaman Beranda &rarr;</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-user-info">
            Login sebagai:
            <strong><?= htmlspecialchars(isset($_SESSION['name']) ? $_SESSION['name'] : 'Nasabah') ?></strong>
        </div>
        <a href="<?= BASE_URL ?>/index.php?c=auth&a=logout" class="btn-sidebar-logout">
            Keluar (Logout)
        </a>
    </div>
</aside>

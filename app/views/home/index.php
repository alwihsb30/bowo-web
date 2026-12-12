<?php
// Halaman utama (Landing Page) publik BOWO
require __DIR__ . '/../layouts/header.php';
$pubActive = 'beranda';
require __DIR__ . '/../layouts/pub_header.php';
?>
<!-- Bagian Hero Beranda -->
<section class="hero-section">
    <div class="hero-container">
        <div>
            <span class="hero-tag">Bank of Waste Online (BOWO)</span>
            <h1 class="hero-title">Ubah Sampah Jadi Tabungan Berharga.</h1>
            <p class="hero-subtitle">
                Kelola sampah anorganik dari rumah secara digital, pantau saldo tabungan secara transparan, dan kumpulkan poin kontribusi untuk bumi yang lebih bersih.
            </p>
            <div class="hero-cta">
                <?php if (empty($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>/index.php?c=auth&a=register" class="btn-primary" style="padding: 12px 24px; font-size: 15px;">
                        Mulai Menabung Sampah
                    </a>
                <?php else: ?>
                    <a href="<?= (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') ? BASE_URL . '/index.php?c=transaction&a=dashboard' : BASE_URL . '/index.php?c=deposit&a=dashboard' ?>"
                       class="btn-primary" style="padding: 12px 24px; font-size: 15px;">
                        Buka Dashboard Saya
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/index.php?c=home&a=leaderboard" class="btn-secondary" style="padding: 12px 22px; font-size: 15px;">
                    Lihat Eco-Hero Top 10
                </a>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat-card">
                <div>
                    <div class="stat-label">Nasabah Terdaftar</div>
                    <div class="stat-val"><?= number_format((int)$total_users) ?> Orang</div>
                </div>
                <div class="badge-pill badge-aktif">Aktif</div>
            </div>
            <div class="hero-stat-card">
                <div>
                    <div class="stat-label">Sampah Terdaur Ulang</div>
                    <div class="stat-val"><?= number_format((float)$total_waste, 1) ?> Kg</div>
                </div>
                <div class="badge-pill badge-aktif">Terkumpul</div>
            </div>
            <div class="hero-stat-card">
                <div>
                    <div class="stat-label">Total Setoran Terverifikasi</div>
                    <div class="stat-val"><?= number_format((int)$total_deposits) ?> Transaksi</div>
                </div>
                <div class="badge-pill badge-aktif">Selesai</div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian 4 Langkah Cara Kerja -->
<section class="steps-section">
    <div class="section-header-center">
        <h2>Cara Kerja Bank Sampah BOWO</h2>
        <p>4 langkah mudah menyetor sampah daur ulang dan memperoleh saldo tabungan</p>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-num">01</div>
            <h3>Pilah Sampah</h3>
            <p>Pilah sampah anorganik (plastik, kardus, kertas, logam) dari rumah dalam kondisi bersih dan kering.</p>
        </div>
        <div class="step-card">
            <div class="step-num">02</div>
            <h3>Ajukan Setoran</h3>
            <p>Masuk ke akun nasabah, pilih jenis sampah, masukkan estimasi berat, dan lampirkan foto bukti sampah.</p>
        </div>
        <div class="step-card">
            <div class="step-num">03</div>
            <h3>Verifikasi Admin</h3>
            <p>Petugas Bank Sampah menimbang dan memverifikasi kesesuaian fisik sampah yang Anda setorkan.</p>
        </div>
        <div class="step-card">
            <div class="step-num">04</div>
            <h3>Saldo &amp; Poin Masuk</h3>
            <p>Setelah disetujui, saldo Rupiah dan poin kontribusi lingkungan otomatis bertambah di akun Anda.</p>
        </div>
    </div>
</section>

<!-- Bagian Top 3 Sampah Terbanyak -->
<?php if (!empty($top_wastes)): ?>
<section style="max-width: 1200px; margin: 0 auto; padding: 0 24px 40px;">
    <div class="card" style="background: linear-gradient(180deg, #ffffff 0%, var(--emerald-50) 100%); border-color: var(--emerald-200);">
        <h3 style="font-size: 16px; font-weight: 800; color: var(--emerald-900); margin-bottom: 16px;">
            Top 3 Jenis Sampah Terbanyak Disetor
        </h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
            <?php foreach ($top_wastes as $idx => $tw): ?>
                <div style="background: #ffffff; padding: 16px 20px; border-radius: 12px; border: 1px solid var(--emerald-200); box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
                    <div style="font-size: 11px; font-weight: 700; color: var(--emerald-600); text-transform: uppercase;">Peringkat #<?= $idx + 1 ?></div>
                    <div style="font-size: 16px; font-weight: 800; color: var(--slate-900); margin: 4px 0 2px;"><?= htmlspecialchars($tw['name']) ?></div>
                    <div class="muted-text mono"><?= number_format((float)$tw['total_weight'], 1) ?> Kg Â· Rp <?= number_format((float)$tw['price_per_kg'], 0, ',', '.') ?>/kg</div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Bagian Katalog Jenis & Harga Sampah -->
<section id="katalog" class="catalog-section">
    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h2>Katalog Jenis &amp; Harga Sampah</h2>
                <p class="muted-text">Daftar harga pembelian sampah per kilogram yang berlaku saat ini</p>
            </div>
            <div class="actions-inline">
                <input type="text"
                       id="public-waste-search"
                       class="search-input"
                       style="width: 240px;"
                       placeholder="Cari jenis sampah...">
                <?php if (!empty($waste_types)): ?>
                    <button type="button"
                            id="toggle-catalog-btn"
                            class="btn-sm js-expand-table"
                            data-target="public-catalog-table"
                            data-label="Lihat semua (<?= count($waste_types) ?>)">
                        Lihat semua (<?= count($waste_types) ?>)
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="table-responsive">
            <table id="public-catalog-table" class="is-compact">
                <thead>
                    <tr>
                        <th>Jenis Sampah</th>
                        <th>Kategori</th>
                        <th class="col-detail">Deskripsi</th>
                        <th style="text-align: right;">Harga / Kg</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($waste_types as $idx => $type): ?>
                        <?php
                        $rowClass = ($idx >= 10) ? 'waste-card extra-row' : 'waste-card';
                        $desc     = !empty($type['description']) ? $type['description'] : '-';
                        ?>
                        <tr class="<?= $rowClass ?>">
                            <td class="name-text"><?= htmlspecialchars($type['name']) ?></td>
                            <td>
                                <span class="badge-category"><?= htmlspecialchars($type['category']) ?></span>
                            </td>
                            <td class="col-detail muted-text"><?= htmlspecialchars($desc) ?></td>
                            <td class="mono" style="text-align: right; font-weight: 800; color: var(--emerald-600); font-size: 15px;">
                                Rp <?= number_format((float)$type['price_per_kg'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($waste_types)): ?>
                        <tr>
                            <td colspan="4" class="muted-text" style="text-align: center; padding: 24px;">Belum ada data katalog sampah.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Footer Publik -->
<footer class="pub-footer">
    <p>&copy; <?= date('Y') ?> BOWO (Bank of Waste Online) â€” Kelompok 03 PTI-D.</p>
</footer>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

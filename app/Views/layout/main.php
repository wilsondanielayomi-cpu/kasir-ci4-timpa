<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'Kasir') ?> - <?= esc(setting('store_name', 'Kasir')) ?></title>
    <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php $admin = is_admin(); ?>
<aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-shop"></i><span><?= esc(setting('store_name', 'Kasir')) ?></span></div>
    <nav>
        <a href="<?= base_url('dashboard') ?>" class="nav-link <?= menu_active('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="<?= base_url('pos') ?>" class="nav-link <?= menu_active('pos') ?>"><i class="bi bi-cart-check"></i> Kasir (POS)</a>

        <div class="nav-label">Data</div>
        <a href="<?= base_url('products') ?>" class="nav-link <?= menu_active('products') ?>"><i class="bi bi-box-seam"></i> Produk</a>
        <?php if ($admin): ?>
        <a href="<?= base_url('categories') ?>" class="nav-link <?= menu_active('categories') ?>"><i class="bi bi-tags"></i> Kategori</a>
        <?php endif; ?>
        <a href="<?= base_url('transactions') ?>" class="nav-link <?= menu_active('transactions') ?>"><i class="bi bi-receipt"></i> Riwayat Transaksi</a>

        <?php if ($admin): ?>
        <div class="nav-label">Laporan</div>
        <a href="<?= base_url('reports') ?>" class="nav-link <?= menu_active('reports', true) ?>"><i class="bi bi-graph-up-arrow"></i> Penjualan</a>
        <a href="<?= base_url('reports/products') ?>" class="nav-link <?= menu_active('reports/products') ?>"><i class="bi bi-bar-chart-line"></i> Produk Terjual</a>
        <a href="<?= base_url('reports/stock') ?>" class="nav-link <?= menu_active('reports/stock') ?>"><i class="bi bi-clipboard-data"></i> Stok Barang</a>

        <div class="nav-label">Pengaturan</div>
        <a href="<?= base_url('users') ?>" class="nav-link <?= menu_active('users') ?>"><i class="bi bi-people"></i> Pengguna</a>
        <a href="<?= base_url('settings') ?>" class="nav-link <?= menu_active('settings') ?>"><i class="bi bi-gear"></i> Pengaturan Toko</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-foot">
        <a href="<?= base_url('profile') ?>" class="nav-link <?= menu_active('profile') ?>"><i class="bi bi-person-circle"></i> Profil Saya</a>
        <form action="<?= base_url('logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="nav-btn"><i class="bi bi-box-arrow-right"></i> Keluar</button>
        </form>
    </div>
</aside>
<div class="overlay" id="overlay"></div>

<main class="main">
    <header class="topbar no-print">
        <div class="d-flex align-items-center">
            <button class="toggle" id="toggle" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1><?= esc($title ?? '') ?></h1>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="text-end lh-sm d-none d-sm-block">
                <div class="fw-semibold"><?= esc(session('full_name')) ?></div>
                <small class="text-muted"><?= role_label(session('role')) ?></small>
            </div>
            <div class="avatar"><?= esc(strtoupper(mb_substr((string) session('full_name'), 0, 1))) ?></div>
        </div>
    </header>

    <div class="content <?= ! empty($fullWidth) ? 'content-pos' : '' ?>">
        <?= $this->include('layout/_flash') ?>
        <?= $this->renderSection('content') ?>
    </div>
</main>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script>
(function () {
    var sb = document.getElementById('sidebar'), ov = document.getElementById('overlay');
    document.getElementById('toggle').addEventListener('click', function () { sb.classList.toggle('open'); ov.classList.toggle('open'); });
    ov.addEventListener('click', function () { sb.classList.remove('open'); ov.classList.remove('open'); });
    // konfirmasi untuk tombol/form berbahaya: <form data-confirm="Yakin?">
    document.addEventListener('submit', function (e) {
        var m = e.target.getAttribute('data-confirm');
        if (m && !confirm(m)) e.preventDefault();
    });
    setTimeout(function () {
        document.querySelectorAll('.alert-auto').forEach(function (a) { bootstrap.Alert.getOrCreateInstance(a).close(); });
    }, 6000);
})();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>

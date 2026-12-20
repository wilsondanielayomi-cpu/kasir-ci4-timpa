<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$qs = $_GET; unset($qs['export']);
$exportUrl = base_url('reports/stock') . '?' . http_build_query($qs) . (empty($qs) ? '' : '&') . 'export=xlsx';
$tm = $tj = $units = 0; $low = $empty = 0;
foreach ($rows as $p) { $tm += $p['cost_price'] * $p['stock']; $tj += $p['price'] * $p['stock']; $units += max(0, (int) $p['stock']); if ((int) $p['stock'] <= 0) { $empty++; } elseif ((int) $p['stock'] <= (int) $p['min_stock']) { $low++; } }
?>
<div class="card mb-3 no-print"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Kategori</label>
            <select name="category_id" class="form-select"><option value="">Semua</option>
                <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int) $f['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Tampilkan</label>
            <select name="stock" class="form-select"><option value="">Semua stok</option><option value="low" <?= $f['stock'] === 'low' ? 'selected' : '' ?>>Menipis & habis</option><option value="empty" <?= $f['stock'] === 'empty' ? 'selected' : '' ?>>Habis saja</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
    </form>
</div></div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">Laporan Stok Barang</h5><small class="text-muted">Per <?= tgl(date('Y-m-d H:i:s')) ?></small></div>
    <div class="no-print d-flex gap-2"><a href="<?= esc($exportUrl, 'attr') ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / PDF</button></div>
</div>
<div class="print-only mb-3"><h3 style="margin:0"><?= esc(setting('store_name')) ?></h3><div>Laporan Stok Barang &mdash; <?= tgl(date('Y-m-d H:i:s'), true, false) ?></div><hr></div>
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card stat"><div><div class="lbl">Jenis Produk</div><div class="val"><?= angka(count($rows)) ?></div><small class="text-muted"><?= angka($units) ?> unit total</small></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div><div class="lbl">Nilai Stok (Modal)</div><div class="val" style="font-size:1.1rem"><?= rupiah($tm) ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div><div class="lbl">Nilai Stok (Jual)</div><div class="val" style="font-size:1.1rem"><?= rupiah($tj) ?></div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div><div class="lbl">Menipis / Habis</div><div class="val"><span class="text-warning"><?= $low ?></span> / <span class="text-danger"><?= $empty ?></span></div></div></div></div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-sm table-hover">
    <thead><tr><th>Kode</th><th>Produk</th><th>Kategori</th><th class="text-center">Stok</th><th class="text-center">Min</th><th class="text-end">Modal</th><th class="text-end">Harga Jual</th><th class="text-end">Nilai Modal</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $p): $s = (int) $p['stock']; ?>
        <tr><td class="text-muted"><?= esc($p['code']) ?></td><td class="fw-semibold"><?= esc($p['name']) ?></td><td><?= esc($p['category_name'] ?? '-') ?></td>
            <td class="text-center fw-bold"><?= $s ?> <small class="text-muted fw-normal"><?= esc($p['unit']) ?></small></td><td class="text-center"><?= (int) $p['min_stock'] ?></td>
            <td class="text-end money"><?= rupiah($p['cost_price'], false) ?></td><td class="text-end money"><?= rupiah($p['price'], false) ?></td><td class="text-end money"><?= rupiah($p['cost_price'] * $s, false) ?></td>
            <td><?= $s <= 0 ? '<span class="badge text-bg-danger">Habis</span>' : ($s <= (int) $p['min_stock'] ? '<span class="badge text-bg-warning">Menipis</span>' : '<span class="badge text-bg-success">Aman</span>') ?></td></tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?><tr><td colspan="9"><div class="empty"><i class="bi bi-box-seam"></i>Tidak ada data</div></td></tr><?php endif; ?>
    </tbody></table></div></div>
<?= $this->endSection() ?>

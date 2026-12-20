<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$qs = $_GET; unset($qs['export']);
$exportUrl = base_url('reports/products') . '?' . http_build_query($qs + ['preset' => $preset, 'from' => $from, 'to' => $to]) . '&export=xlsx';
$tq = array_sum(array_column($rows, 'qty')); $tr = array_sum(array_column($rows, 'revenue')); $tp = array_sum(array_column($rows, 'profit')); $tc = array_sum(array_column($rows, 'cogs'));
?>
<div class="card mb-3 no-print"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <?= $this->include('reports/_range') ?>
        <div class="col-md-3"><label class="form-label">Urutkan</label>
            <select name="order" class="form-select"><option value="qty" <?= $order === 'qty' ? 'selected' : '' ?>>Jumlah terjual</option><option value="revenue" <?= $order === 'revenue' ? 'selected' : '' ?>>Nilai penjualan</option><option value="profit" <?= $order === 'profit' ? 'selected' : '' ?>>Laba</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
    </form>
</div></div>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">Produk Terjual</h5><small class="text-muted"><?= tgl($from, false) ?> &ndash; <?= tgl($to, false) ?></small></div>
    <div class="no-print d-flex gap-2"><a href="<?= esc($exportUrl, 'attr') ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / PDF</button></div>
</div>
<div class="print-only mb-3"><h3 style="margin:0"><?= esc(setting('store_name')) ?></h3><div>Laporan Produk Terjual &mdash; <?= tgl($from, false, false) ?> s/d <?= tgl($to, false, false) ?></div><hr></div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th style="width:50px">#</th><th>Kode</th><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Penjualan</th><th class="text-end">Modal</th><th class="text-end">Laba</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $p): ?>
        <tr><td><?= $i + 1 ?></td><td class="text-muted"><?= esc($p['code']) ?></td><td class="fw-semibold"><?= esc($p['name']) ?></td><td class="text-end"><?= angka($p['qty']) ?></td>
            <td class="text-end money"><?= rupiah($p['revenue']) ?></td><td class="text-end money text-muted"><?= rupiah($p['cogs']) ?></td><td class="text-end money <?= $p['profit'] < 0 ? 'text-danger' : 'text-success' ?>"><?= rupiah($p['profit']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (! $rows): ?><tr><td colspan="7"><div class="empty"><i class="bi bi-inbox"></i>Tidak ada penjualan pada periode ini</div></td></tr><?php endif; ?>
    </tbody>
    <?php if ($rows): ?><tfoot><tr class="fw-bold table-light"><td colspan="3">TOTAL</td><td class="text-end"><?= angka($tq) ?></td><td class="text-end money"><?= rupiah($tr) ?></td><td class="text-end money"><?= rupiah($tc) ?></td><td class="text-end money"><?= rupiah($tp) ?></td></tr></tfoot><?php endif; ?>
</table></div></div>
<p class="text-muted small mt-2">Catatan: "Laba" di sini = penjualan barang &minus; modal, sebelum diskon transaksi.</p>
<?= $this->endSection() ?>

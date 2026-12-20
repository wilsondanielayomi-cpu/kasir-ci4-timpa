<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$qs = $_GET; unset($qs['export']);
$exportUrl = base_url('reports') . '?' . http_build_query($qs + ['preset' => $preset, 'from' => $from, 'to' => $to]) . '&export=xlsx';
?>
<div class="card mb-3 no-print"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <?= $this->include('reports/_range') ?>
        <div class="col-md-2"><label class="form-label">Kasir</label>
            <select name="user_id" class="form-select"><option value="">Semua</option>
                <?php foreach ($cashiers as $u): ?><option value="<?= $u['id'] ?>" <?= (int) $f['user_id'] === (int) $u['id'] ? 'selected' : '' ?>><?= esc($u['full_name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label">Pembayaran</label>
            <select name="payment" class="form-select"><option value="">Semua</option>
                <?php foreach (['cash', 'card', 'qris', 'transfer'] as $m): ?><option value="<?= $m ?>" <?= $f['payment'] === $m ? 'selected' : '' ?>><?= payment_label($m) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-1"><button class="btn btn-primary w-100" title="Tampilkan"><i class="bi bi-search"></i></button></div>
    </form>
</div></div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h5 class="fw-bold mb-0">Laporan Penjualan</h5><small class="text-muted"><?= tgl($from, false) ?> &ndash; <?= tgl($to, false) ?></small></div>
    <div class="no-print d-flex gap-2"><a href="<?= esc($exportUrl, 'attr') ?>" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak / PDF</button></div>
</div>
<div class="print-only mb-3"><h3 style="margin:0"><?= esc(setting('store_name')) ?></h3><div>Laporan Penjualan &mdash; <?= tgl($from, false, false) ?> s/d <?= tgl($to, false, false) ?></div><div style="font-size:10pt">Dicetak: <?= tgl(date('Y-m-d H:i:s')) ?> oleh <?= esc(session('full_name')) ?></div><hr></div>

<?php
$cards = [
    ['Total Penjualan', rupiah($summary['total']), 'bi-cash-coin', '#4361ee', '#eef0ff'],
    ['Laba Kotor', rupiah($summary['profit']), 'bi-graph-up-arrow', '#16a34a', '#e8f8f0'],
    ['Jumlah Transaksi', angka($summary['trx']), 'bi-receipt', '#f59e0b', '#fff4e0'],
    ['Barang Terjual', angka($summary['qty']), 'bi-box-seam', '#8338ec', '#f1e8fd'],
    ['Rata-rata / Transaksi', rupiah($summary['avg']), 'bi-calculator', '#0ea5e9', '#e0f4fd'],
    ['Total Diskon', rupiah($summary['discount']), 'bi-tag', '#dc2626', '#fdeaea'],
    ['Total Pajak', rupiah($summary['tax']), 'bi-percent', '#64748b', '#eef1f5'],
    ['Modal Barang (HPP)', rupiah($summary['cogs']), 'bi-bag', '#d97706', '#fdf1de'],
];
?>
<div class="row g-3 mb-3">
<?php foreach ($cards as [$lbl, $val, $ico, $c, $bg]): ?>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico" style="background:<?= $bg ?>;color:<?= $c ?>"><i class="bi <?= $ico ?>"></i></div>
        <div><div class="lbl"><?= $lbl ?></div><div class="val" style="font-size:1.1rem"><?= $val ?></div></div></div></div>
<?php endforeach; ?>
</div>

<div class="card mb-3"><div class="card-header">Grafik Penjualan <?= $group === 'month' ? 'per Bulan' : 'per Hari' ?></div>
    <div class="card-body"><div style="height:280px"><canvas id="chart"></canvas></div></div></div>

<div class="card mb-3"><div class="card-header">Rincian per <?= $group === 'month' ? 'Bulan' : 'Hari' ?></div>
    <div class="table-responsive"><table class="table table-sm table-hover">
        <thead><tr><th><?= $group === 'month' ? 'Bulan' : 'Tanggal' ?></th><th class="text-end">Transaksi</th><th class="text-end">Item</th><th class="text-end">Subtotal</th><th class="text-end">Diskon</th><th class="text-end">Pajak</th><th class="text-end">Total</th><th class="text-end">Modal</th><th class="text-end">Laba</th></tr></thead>
        <tbody>
        <?php foreach ($periods as $p): ?>
            <tr class="<?= $p['trx'] === 0 ? 'text-muted' : '' ?>"><td><?= esc($p['label']) ?></td><td class="text-end"><?= $p['trx'] ?></td><td class="text-end"><?= $p['qty'] ?></td>
                <td class="text-end money"><?= rupiah($p['subtotal'], false) ?></td><td class="text-end money"><?= rupiah($p['discount'], false) ?></td><td class="text-end money"><?= rupiah($p['tax'], false) ?></td>
                <td class="text-end money fw-semibold"><?= rupiah($p['total'], false) ?></td><td class="text-end money"><?= rupiah($p['cogs'], false) ?></td><td class="text-end money <?= $p['profit'] < 0 ? 'text-danger' : '' ?>"><?= rupiah($p['profit'], false) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr class="fw-bold table-light"><td>TOTAL</td><td class="text-end"><?= $summary['trx'] ?></td><td class="text-end"><?= $summary['qty'] ?></td><td class="text-end money"><?= rupiah($summary['subtotal'], false) ?></td><td class="text-end money"><?= rupiah($summary['discount'], false) ?></td><td class="text-end money"><?= rupiah($summary['tax'], false) ?></td><td class="text-end money"><?= rupiah($summary['total'], false) ?></td><td class="text-end money"><?= rupiah($summary['cogs'], false) ?></td><td class="text-end money"><?= rupiah($summary['profit'], false) ?></td></tr></tfoot>
    </table></div></div>

<div class="row g-3">
    <div class="col-lg-4"><div class="card h-100"><div class="card-header">Metode Pembayaran</div>
        <table class="table table-sm"><thead><tr><th>Metode</th><th class="text-end">Trx</th><th class="text-end">Total</th></tr></thead><tbody>
        <?php foreach ($byPay as $p): ?><tr><td><?= payment_label($p['method']) ?></td><td class="text-end"><?= (int) $p['trx'] ?></td><td class="text-end money"><?= rupiah($p['total']) ?></td></tr><?php endforeach; ?>
        <?php if (! $byPay): ?><tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-header">Per Kasir</div>
        <table class="table table-sm"><thead><tr><th>Kasir</th><th class="text-end">Trx</th><th class="text-end">Total</th></tr></thead><tbody>
        <?php foreach ($byCash as $p): ?><tr><td><?= esc($p['name']) ?></td><td class="text-end"><?= (int) $p['trx'] ?></td><td class="text-end money"><?= rupiah($p['total']) ?></td></tr><?php endforeach; ?>
        <?php if (! $byCash): ?><tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr><?php endif; ?></tbody></table></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-header d-flex justify-content-between"><span>10 Produk Terlaris</span><a class="small no-print" href="<?= base_url('reports/products?preset=' . $preset . '&from=' . $from . '&to=' . $to) ?>">Semua &rarr;</a></div>
        <table class="table table-sm"><thead><tr><th>Produk</th><th class="text-end">Qty</th><th class="text-end">Penjualan</th></tr></thead><tbody>
        <?php foreach (array_slice($top, 0, 10) as $p): ?><tr><td><?= esc($p['name']) ?></td><td class="text-end"><?= $p['qty'] ?></td><td class="text-end money"><?= rupiah($p['revenue'], false) ?></td></tr><?php endforeach; ?>
        <?php if (! $top): ?><tr><td colspan="3" class="text-center text-muted py-3">Tidak ada data</td></tr><?php endif; ?></tbody></table></div></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.js') ?>"></script>
<script>
(function () {
    var labels = <?= json_encode(array_map(static fn ($p) => $p['label'], $periods), JSON_HEX_TAG) ?>;
    var sales  = <?= json_encode(array_map(static fn ($p) => $p['total'], $periods)) ?>;
    var profit = <?= json_encode(array_map(static fn ($p) => $p['profit'], $periods)) ?>;
    var rp = function (v) { return 'Rp ' + Math.round(v).toLocaleString('id-ID'); };
    new Chart(document.getElementById('chart'), {
        type: 'bar',
        data: { labels: labels, datasets: [
            { label: 'Penjualan', data: sales, backgroundColor: '#4361ee', borderRadius: 4, order: 2 },
            { label: 'Laba', data: profit, type: 'line', borderColor: '#16a34a', backgroundColor: '#16a34a', tension: .3, pointRadius: labels.length > 40 ? 0 : 3, order: 1 }
        ] },
        options: { maintainAspectRatio: false, animation: false, interaction: { mode: 'index', intersect: false },
            plugins: { tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + rp(c.parsed.y); } } } },
            scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return v >= 1e6 ? (v / 1e6) + ' jt' : (v >= 1e3 ? (v / 1e3) + ' rb' : v); } } }, x: { ticks: { maxTicksLimit: 16 } } } }
    });
})();
</script>
<?= $this->endSection() ?>

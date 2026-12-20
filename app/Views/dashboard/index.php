<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$admin = is_admin();
$chg   = $yesterday['total'] > 0 ? (($today['total'] - $yesterday['total']) / $yesterday['total'] * 100) : null;
?>
<div class="mb-3">
    <h5 class="fw-bold mb-0">Halo, <?= esc(session('full_name')) ?> 👋</h5>
    <small class="text-muted"><?= tgl(date('Y-m-d'), false, false) ?><?= $admin ? '' : ' &middot; data transaksi Anda sendiri' ?></small>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card stat">
        <div class="ico" style="background:#eef0ff;color:#4361ee"><i class="bi bi-cash-coin"></i></div>
        <div><div class="lbl">Penjualan Hari Ini</div><div class="val"><?= rupiah($today['total']) ?></div>
            <?php if ($chg !== null): ?><small class="<?= $chg >= 0 ? 'text-success' : 'text-danger' ?>"><i class="bi bi-arrow-<?= $chg >= 0 ? 'up' : 'down' ?>-short"></i><?= angka(abs($chg), 0) ?>% vs kemarin</small>
            <?php else: ?><small class="text-muted">Belum ada data kemarin</small><?php endif; ?></div>
    </div></div>
    <div class="col-6 col-xl-3"><div class="card stat">
        <div class="ico" style="background:#e8f8f0;color:#16a34a"><i class="bi bi-receipt"></i></div>
        <div><div class="lbl">Transaksi Hari Ini</div><div class="val"><?= angka($today['trx']) ?></div><small class="text-muted"><?= angka($today['qty']) ?> item terjual</small></div>
    </div></div>
    <?php if ($admin): ?>
    <div class="col-6 col-xl-3"><div class="card stat">
        <div class="ico" style="background:#fff4e0;color:#f59e0b"><i class="bi bi-graph-up-arrow"></i></div>
        <div><div class="lbl">Laba Kotor Hari Ini</div><div class="val"><?= rupiah($today['profit']) ?></div><small class="text-muted">Setelah modal & diskon</small></div>
    </div></div>
    <?php else: ?>
    <div class="col-6 col-xl-3"><div class="card stat">
        <div class="ico" style="background:#fff4e0;color:#f59e0b"><i class="bi bi-calculator"></i></div>
        <div><div class="lbl">Rata-rata / Transaksi</div><div class="val"><?= rupiah($today['avg']) ?></div><small class="text-muted">Hari ini</small></div>
    </div></div>
    <?php endif; ?>
    <div class="col-6 col-xl-3"><div class="card stat">
        <div class="ico" style="background:#fdeaea;color:#dc2626"><i class="bi bi-calendar-month"></i></div>
        <div><div class="lbl">Penjualan Bulan Ini</div><div class="val"><?= rupiah($month['total']) ?></div><small class="text-muted"><?= angka($month['trx']) ?> transaksi</small></div>
    </div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-bar-chart me-1"></i> Penjualan 7 Hari Terakhir</span>
                <?php if ($admin): ?><a href="<?= base_url('reports') ?>" class="small">Laporan lengkap &rarr;</a><?php endif; ?></div>
            <div class="card-body"><div style="height:260px"><canvas id="chart7"></canvas></div></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-1"></i> Terlaris Bulan Ini</div>
            <div class="list-group list-group-flush">
                <?php if (! $topProducts): ?><div class="empty"><i class="bi bi-inbox"></i>Belum ada penjualan</div><?php endif; ?>
                <?php foreach ($topProducts as $i => $p): ?>
                <div class="list-group-item d-flex align-items-center gap-2">
                    <span class="chip" style="background:var(--primary-l);color:var(--primary)">#<?= $i + 1 ?></span>
                    <div class="flex-grow-1 text-truncate"><?= esc($p['name']) ?></div>
                    <strong><?= angka($p['qty']) ?></strong>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-clock-history me-1"></i> Transaksi Terakhir</span><a href="<?= base_url('transactions') ?>" class="small">Semua &rarr;</a></div>
            <div class="table-responsive"><table class="table table-hover">
                <thead><tr><th>Invoice</th><th>Waktu</th><th>Bayar</th><th class="text-end">Total</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($recent as $t): ?>
                    <tr><td><a href="<?= base_url('transactions/show/' . $t['id']) ?>" class="fw-semibold"><?= esc($t['invoice_number']) ?></a></td>
                        <td><?= tgl($t['created_at']) ?></td><td><?= payment_label($t['payment_method']) ?></td>
                        <td class="text-end money"><?= rupiah($t['total']) ?></td><td><?= status_badge($t['status']) ?></td></tr>
                <?php endforeach; ?>
                <?php if (! $recent): ?><tr><td colspan="5"><div class="empty"><i class="bi bi-receipt"></i>Belum ada transaksi</div></td></tr><?php endif; ?>
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between"><span><i class="bi bi-exclamation-triangle text-warning me-1"></i> Stok Menipis <?php if ($lowCount): ?><span class="badge text-bg-warning"><?= $lowCount ?></span><?php endif; ?></span>
                <a href="<?= base_url('products?stock=low') ?>" class="small">Lihat &rarr;</a></div>
            <div class="list-group list-group-flush">
                <?php if (! $lowStock): ?><div class="empty"><i class="bi bi-check2-circle"></i>Semua stok aman</div><?php endif; ?>
                <?php foreach ($lowStock as $p): ?>
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="text-truncate me-2"><?= esc($p['name']) ?><br><small class="text-muted"><?= esc($p['code']) ?></small></div>
                    <span class="badge text-bg-<?= (int) $p['stock'] <= 0 ? 'danger' : 'warning' ?>"><?= (int) $p['stock'] ?> <?= esc($p['unit']) ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/chartjs/chart.umd.js') ?>"></script>
<script>
(function () {
    var labels = <?= json_encode(array_map(static fn ($p) => date('d/m', strtotime($p['period'])), $week), JSON_HEX_TAG) ?>;
    var data   = <?= json_encode(array_map(static fn ($p) => $p['total'], $week)) ?>;
    new Chart(document.getElementById('chart7'), {
        type: 'bar',
        data: { labels: labels, datasets: [{ label: 'Penjualan', data: data, backgroundColor: '#4361ee', borderRadius: 6, maxBarThickness: 46 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false },
            tooltip: { callbacks: { label: function (c) { return 'Rp ' + Math.round(c.parsed.y).toLocaleString('id-ID'); } } } },
            scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return v >= 1e6 ? (v / 1e6) + ' jt' : (v >= 1e3 ? (v / 1e3) + ' rb' : v); } } } } }
    });
})();
</script>
<?= $this->endSection() ?>

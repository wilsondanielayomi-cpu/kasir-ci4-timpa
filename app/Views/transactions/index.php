<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $admin = is_admin(); ?>
<div class="card mb-3"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Cari invoice / pelanggan</label><input type="text" name="q" class="form-control" value="<?= esc($f['q']) ?>" placeholder="INV-2026…"></div>
        <div class="col-6 col-md-2"><label class="form-label">Dari</label><input type="date" name="from" class="form-control" value="<?= esc($f['from']) ?>"></div>
        <div class="col-6 col-md-2"><label class="form-label">Sampai</label><input type="date" name="to" class="form-control" value="<?= esc($f['to']) ?>"></div>
        <div class="col-6 col-md-1"><label class="form-label">Status</label>
            <select name="status" class="form-select px-2"><option value="">Semua</option><option value="completed" <?= $f['status'] === 'completed' ? 'selected' : '' ?>>Selesai</option><option value="cancelled" <?= $f['status'] === 'cancelled' ? 'selected' : '' ?>>Batal</option></select></div>
        <div class="col-6 col-md-2"><label class="form-label">Pembayaran</label>
            <select name="payment" class="form-select"><option value="">Semua</option>
                <?php foreach (['cash', 'card', 'qris', 'transfer'] as $m): ?><option value="<?= $m ?>" <?= $f['payment'] === $m ? 'selected' : '' ?>><?= payment_label($m) ?></option><?php endforeach; ?></select></div>
        <?php if ($admin): ?>
        <div class="col-md-2"><label class="form-label">Kasir</label>
            <select name="user_id" class="form-select"><option value="">Semua</option>
                <?php foreach ($cashiers as $u): ?><option value="<?= $u['id'] ?>" <?= (int) $f['user_id'] === (int) $u['id'] ? 'selected' : '' ?>><?= esc($u['full_name']) ?></option><?php endforeach; ?></select></div>
        <?php endif; ?>
        <div class="col-12 col-md-auto d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-funnel"></i> Filter</button><a href="<?= base_url('transactions') ?>" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a></div>
    </form>
</div></div>

<div class="card">
    <div class="card-header d-flex justify-content-between flex-wrap gap-2"><span>Transaksi <span class="badge text-bg-light"><?= angka($sum['count']) ?></span></span>
        <span class="text-muted small">Total penjualan (selesai) pada filter ini: <strong class="text-dark"><?= rupiah($sum['total']) ?></strong></span></div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Invoice</th><th>Waktu</th><th>Kasir</th><th>Pelanggan</th><th>Bayar</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $t): ?>
            <tr class="<?= $t['status'] === 'cancelled' ? 'text-decoration-line-through text-muted' : '' ?>">
                <td class="fw-semibold"><a href="<?= base_url('transactions/show/' . $t['id']) ?>"><?= esc($t['invoice_number']) ?></a></td>
                <td><?= tgl($t['created_at']) ?></td><td><?= esc($t['cashier_name'] ?? '-') ?></td><td><?= esc($t['customer_name'] ?: '-') ?></td>
                <td><?= payment_label($t['payment_method']) ?></td><td class="text-end money"><?= rupiah($t['total']) ?></td><td><?= status_badge($t['status']) ?></td>
                <td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="<?= base_url('transactions/show/' . $t['id']) ?>" title="Detail"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-sm btn-outline-secondary" target="_blank" href="<?= base_url('transactions/receipt/' . $t['id']) ?>" title="Cetak struk"><i class="bi bi-printer"></i></a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $rows): ?><tr><td colspan="8"><div class="empty"><i class="bi bi-receipt"></i>Tidak ada transaksi</div></td></tr><?php endif; ?>
        </tbody></table></div>
    <div class="card-footer bg-white d-flex justify-content-end"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>

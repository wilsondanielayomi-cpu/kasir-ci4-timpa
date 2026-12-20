<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $id = $trx['id']; $cancelled = $trx['status'] === 'cancelled'; ?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center"><span><?= esc($trx['invoice_number']) ?></span><?= status_badge($trx['status']) ?></div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($items as $i): ?>
                    <tr><td><div class="fw-semibold"><?= esc($i['product_name']) ?></div><small class="text-muted"><?= esc($i['product_code']) ?></small></td>
                        <td class="text-end money"><?= rupiah($i['price']) ?></td><td class="text-center"><?= (int) $i['quantity'] ?></td><td class="text-end money"><?= rupiah($i['subtotal']) ?></td></tr>
                <?php endforeach; ?>
                </tbody></table></div>
        </div>
        <?php if ($cancelled): ?>
        <div class="alert alert-danger"><strong><i class="bi bi-x-octagon"></i> Transaksi dibatalkan</strong> pada <?= tgl($trx['cancelled_at']) ?> oleh <?= esc($trx['cancelled_by_name'] ?? '-') ?>.<br>Alasan: <?= esc($trx['cancel_reason']) ?></div>
        <?php endif; ?>
    </div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <div class="srow d-flex justify-content-between"><span class="text-muted">Tanggal</span><span><?= tgl($trx['created_at']) ?></span></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Kasir</span><span><?= esc($trx['cashier_name'] ?? '-') ?></span></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Pelanggan</span><span><?= esc($trx['customer_name'] ?: '-') ?></span></div>
            <div class="d-flex justify-content-between"><span class="text-muted">Metode bayar</span><span><?= payment_label($trx['payment_method']) ?></span></div>
            <?php if ($trx['notes']): ?><div class="mt-2 small"><span class="text-muted">Catatan:</span> <?= esc($trx['notes']) ?></div><?php endif; ?>
            <hr>
            <div class="d-flex justify-content-between"><span>Subtotal</span><span class="money"><?= rupiah($trx['subtotal']) ?></span></div>
            <?php if ((float) $trx['discount_amount'] > 0): ?><div class="d-flex justify-content-between"><span>Diskon<?= $trx['discount_type'] === 'percent' ? ' (' . angka($trx['discount_value'], 0) . '%)' : '' ?></span><span class="money text-danger">- <?= rupiah($trx['discount_amount']) ?></span></div><?php endif; ?>
            <?php if ((float) $trx['tax_amount'] > 0): ?><div class="d-flex justify-content-between"><span>Pajak<?= $trx['tax_type'] === 'percent' ? ' (' . angka($trx['tax_value'], 0) . '%)' : '' ?></span><span class="money"><?= rupiah($trx['tax_amount']) ?></span></div><?php endif; ?>
            <div class="d-flex justify-content-between fs-5 fw-bold text-primary mt-1"><span>TOTAL</span><span class="money"><?= rupiah($trx['total']) ?></span></div>
            <div class="d-flex justify-content-between mt-2"><span>Dibayar</span><span class="money"><?= rupiah($trx['paid_amount']) ?></span></div>
            <div class="d-flex justify-content-between"><span>Kembalian</span><span class="money"><?= rupiah($trx['change_amount']) ?></span></div>
        </div></div>

        <div class="card"><div class="card-header">Cetak</div><div class="card-body d-grid gap-2">
            <a href="<?= base_url('transactions/receipt/' . $id . '?f=80') ?>" target="_blank" class="btn btn-primary"><i class="bi bi-printer"></i> Struk 80 mm</a>
            <a href="<?= base_url('transactions/receipt/' . $id . '?f=58') ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Struk 58 mm</a>
            <a href="<?= base_url('transactions/receipt/' . $id . '?f=a4') ?>" target="_blank" class="btn btn-outline-primary"><i class="bi bi-file-earmark-text"></i> Nota A4</a>
            <?php if (is_admin() && ! $cancelled && $trx['status'] === 'completed'): ?>
            <hr class="my-1"><button class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#cancelModal"><i class="bi bi-x-octagon"></i> Batalkan Transaksi</button>
            <?php endif; ?>
            <a href="<?= base_url('transactions') ?>" class="btn btn-link">&larr; Kembali</a>
        </div></div>
    </div>
</div>

<?php if (is_admin() && $trx['status'] === 'completed'): ?>
<div class="modal fade" id="cancelModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?= base_url('transactions/cancel/' . $id) ?>"><?= csrf_field() ?>
    <div class="modal-header"><h6 class="modal-title">Batalkan <?= esc($trx['invoice_number']) ?></h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><p class="text-muted small">Stok semua barang akan dikembalikan dan transaksi tidak dihitung di laporan. Tindakan ini tidak bisa diurungkan.</p>
        <label class="form-label">Alasan pembatalan *</label><input type="text" name="reason" class="form-control" required minlength="3" maxlength="255" placeholder="mis. Salah input / pelanggan batal"></div>
    <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Tutup</button><button class="btn btn-danger">Ya, Batalkan</button></div>
</form></div></div>
<?php endif; ?>
<?= $this->endSection() ?>

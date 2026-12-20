<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Detail Transaksi</h2>
    <div class="d-flex gap-2">
        <a href="<?= base_url('transactions/print/' . $transaction['id']) ?>" class="btn btn-outline-secondary" target="_blank">
            <i class="bi bi-printer me-2"></i>Cetak
        </a>
        <a href="<?= base_url('transactions') ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Detail Transaksi</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transaction['items'] as $item): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($item['product_name']) ?></strong>
                                    <br><small class="text-muted"><?= esc($item['product_code']) ?></small>
                                </td>
                                <td><?= formatCurrency($item['price']) ?></td>
                                <td><?= $item['quantity'] ?></td>
                                <td><?= formatCurrency($item['subtotal']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Informasi Transaksi</h5>
            </div>
            <div class="card-body">
                <dl class="row mb-3">
                    <dt class="col-sm-4 text-muted small">Invoice</dt>
                    <dd class="col-sm-8 fw-bold"><?= esc($transaction['invoice_number']) ?></dd>
                    
                    <dt class="col-sm-4 text-muted small">Tanggal</dt>
                    <dd class="col-sm-8"><?= date('d M Y H:i', strtotime($transaction['created_at'])) ?></dd>
                    
                    <dt class="col-sm-4 text-muted small">Kasir</dt>
                    <dd class="col-sm-8"><?= esc($transaction['full_name'] ?? $transaction['username']) ?></dd>
                    
                    <dt class="col-sm-4 text-muted small">Pelanggan</dt>
                    <dd class="col-sm-8">
                        <?php if ($transaction['customer_name']): ?>
                            <?= esc($transaction['customer_name']) ?>
                            <?php if ($transaction['customer_phone']): ?>
                                <br><small class="text-muted"><?= esc($transaction['customer_phone']) ?></small>
                            <?php endif; ?>
                        <?php else: ?>
                            <span class="text-muted">-</span>
                        <?php endif; ?>
                    </dd>
                    
                    <dt class="col-sm-4 text-muted small">Metode</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= 
                            $transaction['payment_method'] === 'cash' ? 'success' : 
                            ($transaction['payment_method'] === 'card' ? 'primary' : 
                            ($transaction['payment_method'] === 'qris' ? 'warning' : 'info')) ?>">
                            <?= ucfirst($transaction['payment_method']) ?>
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4 text-muted small">Status</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-<?= 
                            $transaction['status'] === 'completed' ? 'success' : 
                            ($transaction['status'] === 'pending' ? 'warning' : 
                            ($transaction['status'] === 'cancelled' ? 'danger' : 'info')) ?>">
                            <?= ucfirst($transaction['status']) ?>
                        </span>
                    </dd>
                </dl>

                <hr>

                <dl class="row mb-2">
                    <dt class="col-sm-6 text-muted">Subtotal</dt>
                    <dd class="col-sm-6 text-end"><?= formatCurrency($transaction['subtotal']) ?></dd>
                    
                    <dt class="col-sm-6 text-muted">
                        Diskon (<?= $transaction['discount_type'] === 'percent' ? $transaction['discount_value'] . '%' : formatCurrency($transaction['discount_value']) ?>)
                    </dt>
                    <dd class="col-sm-6 text-end text-danger">-<?= formatCurrency(
                        $transaction['discount_type'] === 'percent' 
                            ? $transaction['subtotal'] * ($transaction['discount_value'] / 100)
                            : $transaction['discount_value']
                    ) ?></dd>
                    
                    <dt class="col-sm-6 text-muted">
                        Pajak (<?= $transaction['tax_type'] === 'percent' ? $transaction['tax_value'] . '%' : formatCurrency($transaction['tax_value']) ?>)
                    </dt>
                    <dd class="col-sm-6 text-end text-success">+<?= formatCurrency(
                        $transaction['tax_type'] === 'percent' 
                            ? ($transaction['subtotal'] - ($transaction['discount_type'] === 'percent' ? $transaction['subtotal'] * ($transaction['discount_value'] / 100) : $transaction['discount_value'])) * ($transaction['tax_value'] / 100)
                            : $transaction['tax_value']
                    ) ?></dd>
                </dl>

                <hr>

                <dl class="row mb-2">
                    <dt class="col-sm-6 fw-bold">Total</dt>
                    <dd class="col-sm-6 text-end fw-bold fs-5"><?= formatCurrency($transaction['total']) ?></dd>
                    
                    <dt class="col-sm-6 text-muted">Bayar</dt>
                    <dd class="col-sm-6 text-end"><?= formatCurrency($transaction['paid_amount']) ?></dd>
                    
                    <dt class="col-sm-6 text-muted">Kembalian</dt>
                    <dd class="col-sm-6 text-end text-success fw-bold"><?= formatCurrency($transaction['change_amount']) ?></dd>
                </dl>

                <?php if ($transaction['notes']): ?>
                <hr>
                <div class="mb-0">
                    <small class="text-muted">Catatan:</small>
                    <p class="mb-0"><?= esc($transaction['notes']) ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

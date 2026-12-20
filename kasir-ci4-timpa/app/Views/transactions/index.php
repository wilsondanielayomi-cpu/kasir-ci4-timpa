<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Riwayat Transaksi</h2>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Kasir</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Bayar</th>
                        <th>Kembalian</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transactions)): ?>
                        <?php foreach ($transactions as $tx): ?>
                        <tr>
                            <td><strong><?= esc($tx['invoice_number']) ?></strong></td>
                            <td><?= date('d M Y H:i', strtotime($tx['created_at'])) ?></td>
                            <td><?= esc($tx['full_name'] ?? $tx['username']) ?></td>
                            <td>
                                <?php if ($tx['customer_name']): ?>
                                    <div><?= esc($tx['customer_name']) ?></div>
                                    <small class="text-muted"><?= esc($tx['customer_phone'] ?? '-') ?></small>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= formatCurrency($tx['total']) ?></td>
                            <td><?= formatCurrency($tx['paid_amount']) ?></td>
                            <td><?= formatCurrency($tx['change_amount']) ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $tx['payment_method'] === 'cash' ? 'success' : 
                                    ($tx['payment_method'] === 'card' ? 'primary' : 
                                    ($tx['payment_method'] === 'qris' ? 'warning' : 'info')) ?>">
                                    <?= ucfirst($tx['payment_method']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-<?= 
                                    $tx['status'] === 'completed' ? 'success' : 
                                    ($tx['status'] === 'pending' ? 'warning' : 
                                    ($tx['status'] === 'cancelled' ? 'danger' : 'info')) ?>">
                                    <?= ucfirst($tx['status']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="<?= base_url('transactions/show/' . $tx['id']) ?>" class="btn btn-outline-primary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('transactions/print/' . $tx['id']) ?>" class="btn btn-outline-secondary" title="Cetak" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Belum ada transaksi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

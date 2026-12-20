<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Transaksi Hari Ini</div>
                    <div class="stat-value"><?= $stats['total_transactions'] ?? 0 ?></div>
                </div>
                <div class="stat-icon primary">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Penjualan</div>
                    <div class="stat-value"><?= formatCurrency($stats['total_sales'] ?? 0) ?></div>
                </div>
                <div class="stat-icon success">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card warning">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Total Bayar</div>
                    <div class="stat-value"><?= formatCurrency($stats['total_paid'] ?? 0) ?></div>
                </div>
                <div class="stat-icon warning">
                    <i class="bi bi-credit-card"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="stat-card danger">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label">Stok Rendah</div>
                    <div class="stat-value"><?= count($lowStock) ?></div>
                </div>
                <div class="stat-icon danger">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Transaksi Terbaru</span>
                <a href="<?= base_url('transactions') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentTransactions)): ?>
                                <?php foreach ($recentTransactions as $tx): ?>
                                <tr>
                                    <td><strong><?= esc($tx['invoice_number']) ?></strong></td>
                                    <td><?= esc($tx['full_name'] ?? $tx['username']) ?></td>
                                    <td><?= formatCurrency($tx['total']) ?></td>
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
                                    <td><?= date('d M Y H:i', strtotime($tx['created_at'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Produk Stok Rendah</span>
                <a href="<?= base_url('products/low-stock') ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (!empty($lowStock)): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Stok</th>
                                    <th>Min</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lowStock as $product): ?>
                                <tr>
                                    <td>
                                        <div class="fw-medium"><?= esc($product['name']) ?></div>
                                        <small class="text-muted"><?= esc($product['code']) ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $product['stock'] <= 0 ? 'danger' : 'warning' ?>">
                                            <?= $product['stock'] ?>
                                        </span>
                                    </td>
                                    <td><?= $product['min_stock'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Semua stok aman</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

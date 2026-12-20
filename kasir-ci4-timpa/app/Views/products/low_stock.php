<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Produk Stok Rendah</h2>
    <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <?php if (!empty($products)): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Min Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                <?php else: ?>
                                    <div class="bg-light d-inline-flex align-items-center justify-content-center rounded" style="width: 50px; height: 50px;">
                                        <i class="bi bi-box-seam text-muted"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= esc($product['code']) ?></strong></td>
                            <td><?= esc($product['name']) ?></td>
                            <td><?= esc($product['category_name'] ?? '-') ?></td>
                            <td>
                                <span class="badge bg-<?= $product['stock'] <= 0 ? 'danger' : 'warning' ?> fs-6 px-3 py-2">
                                    <?= $product['stock'] ?>
                                </span>
                            </td>
                            <td><?= $product['min_stock'] ?></td>
                            <td>
                                <span class="badge bg-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                    <?= $product['is_active'] ? 'Aktif' : 'Tidak Aktif' ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= base_url('products/edit/' . $product['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil me-1"></i>Edit Stok
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Semua Stok Aman</h4>
                <p class="text-muted">Tidak ada produk dengan stok di bawah minimum</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

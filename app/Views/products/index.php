<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $admin = is_admin(); ?>
<div class="card mb-3 no-print"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Cari</label><input type="text" name="q" class="form-control" placeholder="Nama atau kode produk" value="<?= esc($f['q']) ?>"></div>
        <div class="col-6 col-md-2"><label class="form-label">Kategori</label>
            <select name="category_id" class="form-select"><option value="">Semua</option>
                <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (int) $f['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-6 col-md-2"><label class="form-label">Stok</label>
            <select name="stock" class="form-select"><option value="">Semua</option>
                <option value="low" <?= $f['stock'] === 'low' ? 'selected' : '' ?>>Menipis</option>
                <option value="empty" <?= $f['stock'] === 'empty' ? 'selected' : '' ?>>Habis</option>
                <option value="ok" <?= $f['stock'] === 'ok' ? 'selected' : '' ?>>Aman</option></select></div>
        <div class="col-6 col-md-2"><label class="form-label">Status</label>
            <select name="status" class="form-select"><option value="">Semua</option><option value="1" <?= $f['status'] === '1' ? 'selected' : '' ?>>Aktif</option><option value="0" <?= $f['status'] === '0' ? 'selected' : '' ?>>Nonaktif</option></select></div>
        <div class="col-6 col-md-2 d-flex gap-2"><button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            <a href="<?= base_url('products') ?>" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a></div>
    </form>
</div></div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Produk <span class="badge text-bg-light"><?= $pager->getTotal() ?></span></span>
        <?php if ($admin): ?><a href="<?= base_url('products/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Produk</a><?php endif; ?>
    </div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga Jual</th><?php if ($admin): ?><th class="text-end">Modal</th><?php endif; ?><th class="text-center">Stok</th><th>Status</th><?php if ($admin): ?><th class="text-end">Aksi</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $p): $s = (int) $p['stock']; $low = $s <= (int) $p['min_stock']; ?>
            <tr>
                <td><div class="d-flex align-items-center gap-2">
                    <?php if ($p['image']): ?><img class="thumb" src="<?= base_url('uploads/products/' . $p['image']) ?>" alt="">
                    <?php else: ?><div class="thumb-ph" style="background:<?= product_color($p['name']) ?>"><?= esc(mb_strtoupper(mb_substr($p['name'], 0, 1))) ?></div><?php endif; ?>
                    <div><div class="fw-semibold"><?= esc($p['name']) ?></div><small class="text-muted"><?= esc($p['code']) ?></small></div></div></td>
                <td><?= esc($p['category_name'] ?? '-') ?></td>
                <td class="text-end money"><?= rupiah($p['price']) ?></td>
                <?php if ($admin): ?><td class="text-end money text-muted"><?= rupiah($p['cost_price']) ?></td><?php endif; ?>
                <td class="text-center"><span class="badge text-bg-<?= $s <= 0 ? 'danger' : ($low ? 'warning' : 'success') ?>"><?= $s ?> <?= esc($p['unit']) ?></span></td>
                <td><?= (int) $p['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                <?php if ($admin): ?>
                <td class="text-end text-nowrap">
                    <a href="<?= base_url('products/stock/' . $p['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Atur stok"><i class="bi bi-box-arrow-in-down"></i></a>
                    <a href="<?= base_url('products/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                    <form action="<?= base_url('products/delete/' . $p['id']) ?>" method="post" class="d-inline" data-confirm="Hapus produk &quot;<?= esc($p['name'], 'attr') ?>&quot;?">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
                </td><?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (! $rows): ?><tr><td colspan="7"><div class="empty"><i class="bi bi-box-seam"></i>Produk tidak ditemukan</div></td></tr><?php endif; ?>
        </tbody></table></div>
    <div class="card-footer bg-white d-flex justify-content-end no-print"><?= $pager->links('default', 'bootstrap') ?></div>
</div>
<?= $this->endSection() ?>

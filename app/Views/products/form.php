<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $p = $product ?? []; $edit = ! empty($p); $v = static fn (string $k, $d = '') => old($k, $p[$k] ?? $d); ?>
<form action="<?= base_url($edit ? 'products/update/' . $p['id'] : 'products/store') ?>" method="post" enctype="multipart/form-data">
<?= csrf_field() ?>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><div class="card-header">Informasi Produk</div><div class="card-body"><div class="row g-3">
        <div class="col-md-8"><label class="form-label">Nama Produk *</label><input type="text" name="name" class="form-control" maxlength="150" required value="<?= $v('name') ?>"></div>
        <div class="col-md-4"><label class="form-label">Kode / Barcode</label><input type="text" name="code" class="form-control" maxlength="50" placeholder="Kosongkan = otomatis" value="<?= $v('code') ?>"></div>
        <div class="col-md-6"><label class="form-label">Kategori</label>
            <select name="category_id" class="form-select"><option value="">— Tanpa kategori —</option>
                <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (string) $v('category_id') === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-6"><label class="form-label">Satuan</label><input type="text" name="unit" class="form-control" maxlength="20" placeholder="pcs, kg, btl, bks…" value="<?= $v('unit', 'pcs') ?>"></div>
        <div class="col-md-6"><label class="form-label">Harga Jual (Rp) *</label><input type="number" name="price" class="form-control" min="0" step="any" required value="<?= $v('price', 0) ?>"></div>
        <div class="col-md-6"><label class="form-label">Harga Modal (Rp)</label><input type="number" name="cost_price" class="form-control" min="0" step="any" value="<?= $v('cost_price', 0) ?>"><div class="form-text">Dipakai untuk menghitung laba di laporan.</div></div>
        <div class="col-md-6"><label class="form-label">Stok <?= $edit ? '' : 'Awal' ?></label>
            <?php if ($edit): ?><div class="input-group"><input type="text" class="form-control" value="<?= (int) $p['stock'] ?>" disabled><a class="btn btn-outline-secondary" href="<?= base_url('products/stock/' . $p['id']) ?>">Atur stok</a></div>
            <?php else: ?><input type="number" name="stock" class="form-control" min="0" value="<?= $v('stock', 0) ?>"><?php endif; ?></div>
        <div class="col-md-6"><label class="form-label">Stok Minimum (peringatan)</label><input type="number" name="min_stock" class="form-control" min="0" value="<?= $v('min_stock', 5) ?>"></div>
        <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"><?= $v('description') ?></textarea></div>
    </div></div></div></div>

    <div class="col-lg-4"><div class="card"><div class="card-header">Gambar & Status</div><div class="card-body">
        <?php if ($edit && $p['image']): ?>
            <img src="<?= base_url('uploads/products/' . $p['image']) ?>" class="img-fluid rounded mb-2" alt="">
            <div class="form-check mb-2"><input type="checkbox" class="form-check-input" name="remove_image" value="1" id="rm"><label class="form-check-label" for="rm">Hapus gambar ini</label></div>
        <?php endif; ?>
        <label class="form-label">Gambar (opsional)</label>
        <input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
        <div class="form-text">JPG / PNG / WEBP, maksimal 2 MB.</div>
        <div class="form-check form-switch mt-3">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" <?= (int) $v('is_active', 1) === 1 || $v('is_active', 1) === '1' ? 'checked' : '' ?>>
            <label class="form-check-label" for="act">Produk aktif (tampil di kasir)</label></div>
    </div></div></div>
</div>
<div class="mt-3 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button><a href="<?= base_url('products') ?>" class="btn btn-outline-secondary">Batal</a></div>
</form>
<?= $this->endSection() ?>

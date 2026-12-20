<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $types = ['initial' => ['Stok awal', 'secondary'], 'in' => ['Masuk', 'success'], 'out' => ['Keluar', 'warning'], 'adjust' => ['Koreksi', 'info'], 'sale' => ['Penjualan', 'primary'], 'cancel' => ['Batal jual', 'dark']]; ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body">
            <div class="text-muted small"><?= esc($product['code']) ?></div>
            <h5 class="fw-bold"><?= esc($product['name']) ?></h5>
            <div class="display-6 fw-bold text-primary"><?= (int) $product['stock'] ?> <small class="fs-6 text-muted"><?= esc($product['unit']) ?></small></div>
            <small class="text-muted">Stok minimum: <?= (int) $product['min_stock'] ?></small>
        </div></div>
        <div class="card"><div class="card-header">Ubah Stok</div><div class="card-body">
            <form method="post" action="<?= base_url('products/stock/' . $product['id']) ?>"><?= csrf_field() ?>
                <div class="mb-3"><label class="form-label">Jenis</label>
                    <select name="mode" class="form-select">
                        <option value="in" <?= old('mode') === 'in' ? 'selected' : '' ?>>Stok masuk (tambah)</option>
                        <option value="out" <?= old('mode') === 'out' ? 'selected' : '' ?>>Stok keluar (rusak/hilang)</option>
                        <option value="set" <?= old('mode') === 'set' ? 'selected' : '' ?>>Koreksi (set jumlah pasti)</option></select></div>
                <div class="mb-3"><label class="form-label">Jumlah</label><input type="number" name="qty" class="form-control" min="0" required value="<?= esc(old('qty')) ?>"></div>
                <div class="mb-3"><label class="form-label">Catatan</label><input type="text" name="note" class="form-control" maxlength="255" placeholder="mis. Kulakan dari supplier" value="<?= esc(old('note')) ?>"></div>
                <button class="btn btn-primary w-100"><i class="bi bi-check2"></i> Simpan</button>
            </form>
        </div></div>
        <a href="<?= base_url('products') ?>" class="btn btn-link mt-2">&larr; Kembali ke produk</a>
    </div>
    <div class="col-lg-8"><div class="card"><div class="card-header">Riwayat Stok (20 terakhir)</div>
        <div class="table-responsive"><table class="table table-sm">
            <thead><tr><th>Waktu</th><th>Jenis</th><th class="text-end">Perubahan</th><th class="text-end">Sebelum</th><th class="text-end">Sesudah</th><th>Oleh</th><th>Catatan</th></tr></thead>
            <tbody>
            <?php foreach ($logs as $l): [$lbl, $col] = $types[$l['type']] ?? [$l['type'], 'secondary']; ?>
                <tr><td><?= tgl($l['created_at']) ?></td><td><span class="badge text-bg-<?= $col ?>"><?= $lbl ?></span></td>
                    <td class="text-end fw-bold <?= $l['quantity'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= $l['quantity'] > 0 ? '+' : '' ?><?= (int) $l['quantity'] ?></td>
                    <td class="text-end"><?= (int) $l['stock_before'] ?></td><td class="text-end"><?= (int) $l['stock_after'] ?></td>
                    <td><?= esc($l['user_name'] ?? '-') ?></td><td><?= esc($l['note'] ?? '') ?></td></tr>
            <?php endforeach; ?>
            <?php if (! $logs): ?><tr><td colspan="7"><div class="empty">Belum ada riwayat stok</div></td></tr><?php endif; ?>
            </tbody></table></div>
    </div></div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"><span>Daftar Kategori</span>
        <a href="<?= base_url('categories/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Kategori</a></div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Nama</th><th>Deskripsi</th><th class="text-center">Produk</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $c): ?>
            <tr><td class="fw-semibold"><?= esc($c['name']) ?></td><td class="text-muted"><?= esc($c['description'] ?? '') ?></td>
                <td class="text-center"><a href="<?= base_url('products?category_id=' . $c['id']) ?>"><?= (int) $c['product_count'] ?></a></td>
                <td><?= (int) $c['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
                <td class="text-end text-nowrap"><a href="<?= base_url('categories/edit/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="<?= base_url('categories/delete/' . $c['id']) ?>" method="post" class="d-inline" data-confirm="Hapus kategori &quot;<?= esc($c['name'], 'attr') ?>&quot;? Produknya akan menjadi tanpa kategori."><?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form></td></tr>
        <?php endforeach; ?>
        <?php if (! $rows): ?><tr><td colspan="5"><div class="empty"><i class="bi bi-tags"></i>Belum ada kategori</div></td></tr><?php endif; ?>
        </tbody></table></div>
</div>
<?= $this->endSection() ?>

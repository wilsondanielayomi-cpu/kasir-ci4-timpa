<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $c = $category ?? []; $edit = ! empty($c); ?>
<div class="card" style="max-width:620px"><div class="card-body">
<form action="<?= base_url($edit ? 'categories/update/' . $c['id'] : 'categories/store') ?>" method="post"><?= csrf_field() ?>
    <div class="mb-3"><label class="form-label">Nama Kategori *</label><input type="text" name="name" class="form-control" maxlength="100" required value="<?= esc(old('name', $c['name'] ?? '')) ?>"></div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="2"><?= esc(old('description', $c['description'] ?? '')) ?></textarea></div>
    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" <?= (int) old('is_active', $c['is_active'] ?? 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Aktif</label></div>
    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button> <a href="<?= base_url('categories') ?>" class="btn btn-outline-secondary">Batal</a>
</form></div></div>
<?= $this->endSection() ?>

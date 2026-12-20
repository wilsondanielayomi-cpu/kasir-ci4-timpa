<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $u = $user ?? []; $edit = ! empty($u); $v = static fn (string $k, $d = '') => old($k, $u[$k] ?? $d); ?>
<div class="card" style="max-width:680px"><div class="card-body">
<form action="<?= base_url($edit ? 'users/update/' . $u['id'] : 'users/store') ?>" method="post" autocomplete="off"><?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input type="text" name="full_name" class="form-control" maxlength="100" required value="<?= $v('full_name') ?>"></div>
        <div class="col-md-6"><label class="form-label">Username *</label><input type="text" name="username" class="form-control" maxlength="50" required value="<?= $v('username') ?>"></div>
        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" maxlength="100" required value="<?= $v('email') ?>"></div>
        <div class="col-md-6"><label class="form-label">Peran *</label>
            <select name="role" class="form-select"><option value="kasir" <?= $v('role', 'kasir') === 'kasir' ? 'selected' : '' ?>>Kasir</option><option value="admin" <?= $v('role') === 'admin' ? 'selected' : '' ?>>Admin</option></select></div>
        <div class="col-md-6"><label class="form-label">Password <?= $edit ? '(isi hanya jika ingin diganti)' : '*' ?></label>
            <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password" <?= $edit ? '' : 'required' ?>></div>
        <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" <?= (int) $v('is_active', 1) ? 'checked' : '' ?>><label class="form-check-label" for="act">Akun aktif</label></div></div>
    </div>
    <div class="alert alert-light border mt-3 mb-0 small"><strong>Admin</strong>: semua menu, laporan, pengaturan. <strong>Kasir</strong>: hanya kasir, melihat produk, dan riwayat transaksi miliknya.</div>
    <div class="mt-3"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button> <a href="<?= base_url('users') ?>" class="btn btn-outline-secondary">Batal</a></div>
</form></div></div>
<?= $this->endSection() ?>

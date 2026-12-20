<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row g-3" style="max-width:980px">
    <div class="col-md-6"><div class="card"><div class="card-header">Data Akun</div><div class="card-body">
        <form action="<?= base_url('profile') ?>" method="post"><?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Username</label><input class="form-control" value="<?= esc($user['username']) ?>" disabled></div>
            <div class="mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="full_name" class="form-control" required maxlength="100" value="<?= esc(old('full_name', $user['full_name'])) ?>"></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required maxlength="100" value="<?= esc(old('email', $user['email'])) ?>"></div>
            <div class="mb-3"><label class="form-label">Peran</label><div><span class="badge text-bg-primary"><?= role_label($user['role']) ?></span></div></div>
            <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        </form></div></div></div>
    <div class="col-md-6"><div class="card"><div class="card-header">Ganti Password</div><div class="card-body">
        <form action="<?= base_url('profile/password') ?>" method="post" autocomplete="off"><?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Password saat ini</label><input type="password" name="current_password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password baru</label><input type="password" name="new_password" class="form-control" minlength="6" required></div>
            <div class="mb-3"><label class="form-label">Ulangi password baru</label><input type="password" name="confirm_password" class="form-control" minlength="6" required></div>
            <button class="btn btn-outline-primary"><i class="bi bi-key"></i> Ganti Password</button>
        </form></div></div></div>
</div>
<?= $this->endSection() ?>

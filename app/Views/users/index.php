<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center"><span>Daftar Pengguna</span>
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Tambah Pengguna</a></div>
    <div class="table-responsive"><table class="table table-hover">
        <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Peran</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $u): $me = (int) $u['id'] === (int) session('user_id'); ?>
            <tr><td class="fw-semibold"><?= esc($u['full_name']) ?> <?= $me ? '<span class="badge text-bg-info">Anda</span>' : '' ?></td>
                <td><?= esc($u['username']) ?></td><td><?= esc($u['email']) ?></td>
                <td><span class="badge text-bg-<?= $u['role'] === 'admin' ? 'primary' : 'secondary' ?>"><?= role_label($u['role']) ?></span></td>
                <td><?= (int) $u['is_active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-danger">Nonaktif</span>' ?></td>
                <td><?= tgl($u['created_at'], false) ?></td>
                <td class="text-end text-nowrap"><a href="<?= base_url('users/edit/' . $u['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <?php if (! $me): ?><form action="<?= base_url('users/delete/' . $u['id']) ?>" method="post" class="d-inline" data-confirm="Hapus pengguna &quot;<?= esc($u['full_name'], 'attr') ?>&quot;?"><?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form><?php endif; ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
</div>
<?= $this->endSection() ?>

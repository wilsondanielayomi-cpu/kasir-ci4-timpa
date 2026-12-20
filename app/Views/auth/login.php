<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - <?= esc(setting('store_name', 'Kasir')) ?></title>
    <link href="<?= base_url('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="avatar mx-auto mb-2" style="width:60px;height:60px;font-size:1.8rem"><i class="bi bi-shop"></i></div>
            <h4 class="fw-bold mb-0"><?= esc(setting('store_name', 'Kasir')) ?></h4>
            <small class="text-muted">Masuk untuk memulai transaksi</small>
        </div>
        <?php if ($e = session()->getFlashdata('error')): ?><div class="alert alert-danger py-2"><?= esc($e) ?></div><?php endif; ?>
        <?php if ($s = session()->getFlashdata('success')): ?><div class="alert alert-success py-2"><?= esc($s) ?></div><?php endif; ?>
        <form action="<?= base_url('login') ?>" method="post" autocomplete="off">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username atau Email</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control form-control-lg" value="<?= esc(old('username')) ?>" autofocus required></div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" id="pw" class="form-control form-control-lg" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="var p=document.getElementById('pw');p.type=p.type==='password'?'text':'password'"><i class="bi bi-eye"></i></button></div>
            </div>
            <button class="btn btn-primary btn-lg w-100" type="submit"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
        </form>
    </div>
</div>
</body>
</html>

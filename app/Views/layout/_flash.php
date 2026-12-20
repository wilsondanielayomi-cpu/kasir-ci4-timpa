<?php
$ok   = session()->getFlashdata('success');
$err  = session()->getFlashdata('error');
$errs = session()->getFlashdata('errors');
?>
<?php if ($ok): ?>
<div class="alert alert-success alert-dismissible alert-auto fade show no-print" role="alert"><i class="bi bi-check-circle me-1"></i> <?= esc($ok) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($err): ?>
<div class="alert alert-danger alert-dismissible fade show no-print" role="alert"><i class="bi bi-exclamation-triangle me-1"></i> <?= esc($err) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (! empty($errs) && is_array($errs)): ?>
<div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
    <strong><i class="bi bi-exclamation-triangle me-1"></i> Periksa kembali isian Anda:</strong>
    <ul class="mb-0 mt-1"><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

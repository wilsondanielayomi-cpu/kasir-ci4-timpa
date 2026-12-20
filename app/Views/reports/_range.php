<?php /** Pilihan periode: preset + tanggal manual. Dipakai di dalam <form method="get"> */ ?>
<div class="col-md-3"><label class="form-label">Periode</label>
    <select name="preset" id="preset" class="form-select">
        <?php foreach ($presets as $k => $label): ?><option value="<?= $k ?>" <?= $preset === $k ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
        <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Pilih tanggal…</option>
    </select></div>
<div class="col-6 col-md-2"><label class="form-label">Dari</label><input type="date" name="from" id="dFrom" class="form-control" value="<?= esc($from) ?>"></div>
<div class="col-6 col-md-2"><label class="form-label">Sampai</label><input type="date" name="to" id="dTo" class="form-control" value="<?= esc($to) ?>"></div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    ['dFrom', 'dTo'].forEach(function (id) { document.getElementById(id).addEventListener('change', function () { document.getElementById('preset').value = 'custom'; }); });
});
</script>

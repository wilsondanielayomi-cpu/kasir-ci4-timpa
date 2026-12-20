<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn (string $k) => old($k, $s[$k] ?? ''); ?>
<form action="<?= base_url('settings') ?>" method="post"><?= csrf_field() ?>
<div class="row g-3">
    <div class="col-lg-7"><div class="card"><div class="card-header"><i class="bi bi-shop me-1"></i> Identitas Toko (tampil di struk)</div><div class="card-body"><div class="row g-3">
        <div class="col-12"><label class="form-label">Nama Toko *</label><input type="text" name="store_name" class="form-control" maxlength="100" required value="<?= esc($v('store_name')) ?>"></div>
        <div class="col-12"><label class="form-label">Alamat</label><input type="text" name="store_address" class="form-control" maxlength="255" value="<?= esc($v('store_address')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Telepon / WhatsApp</label><input type="text" name="store_phone" class="form-control" maxlength="40" value="<?= esc($v('store_phone')) ?>"></div>
        <div class="col-12"><label class="form-label">Kalimat penutup struk</label><input type="text" name="receipt_footer" class="form-control" maxlength="255" value="<?= esc($v('receipt_footer')) ?>"></div>
        <div class="col-12"><label class="form-label">Catatan kecil di bawah struk</label><input type="text" name="receipt_note" class="form-control" maxlength="255" value="<?= esc($v('receipt_note')) ?>"></div>
    </div></div></div></div>
    <div class="col-lg-5"><div class="card"><div class="card-header"><i class="bi bi-sliders me-1"></i> Transaksi & Cetak</div><div class="card-body">
        <div class="mb-3"><label class="form-label">Ukuran struk bawaan</label>
            <select name="receipt_paper" class="form-select">
                <option value="58" <?= $v('receipt_paper') === '58' ? 'selected' : '' ?>>Printer thermal 58 mm</option>
                <option value="80" <?= $v('receipt_paper') === '80' ? 'selected' : '' ?>>Printer thermal 80 mm</option>
                <option value="a4" <?= $v('receipt_paper') === 'a4' ? 'selected' : '' ?>>Nota / faktur A4</option></select></div>
        <div class="mb-3"><label class="form-label">Pajak / PPN (%)</label><input type="number" name="tax_percent" class="form-control" min="0" max="100" step="any" value="<?= esc($v('tax_percent')) ?>"><div class="form-text">Isi 0 jika toko tidak memungut pajak. Berlaku untuk transaksi berikutnya.</div></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="receipt_auto_print" value="1" id="ap" <?= $v('receipt_auto_print') === '1' ? 'checked' : '' ?>><label class="form-check-label" for="ap">Langsung buka dialog cetak setelah pembayaran</label></div>
    </div></div></div>
</div>
<div class="mt-3"><button class="btn btn-primary"><i class="bi bi-save"></i> Simpan Pengaturan</button></div>
</form>
<?= $this->endSection() ?>

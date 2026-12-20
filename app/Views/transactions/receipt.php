<?php
/**
 * Struk / nota. Halaman mandiri (tanpa sidebar) supaya hasil cetak bersih.
 * $format: 58 | 80 | a4
 */
$isA4   = $format === 'a4';
$cancel = $trx['status'] === 'cancelled';
$disc   = (float) $trx['discount_amount'];
$tax    = (float) $trx['tax_amount'];
$method = payment_label($trx['payment_method']);
$q      = static fn (string $f): string => base_url('transactions/receipt/' . $trx['id']) . '?f=' . $f;
$totalQty = 0;
foreach ($items as $i) { $totalQty += (int) $i['quantity']; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $isA4 ? 'Nota' : 'Struk' ?> <?= esc($trx['invoice_number']) ?></title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#e5e7eb;font-family:"Courier New",Courier,monospace;color:#000}
.toolbar{position:sticky;top:0;background:#1e293b;color:#fff;padding:.6rem 1rem;display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;font-family:system-ui,Arial,sans-serif;font-size:14px;z-index:5}
.toolbar a,.toolbar button{background:#334155;color:#fff;border:0;border-radius:6px;padding:.45rem .8rem;text-decoration:none;cursor:pointer;font-size:14px}
.toolbar a.on{background:#4361ee}.toolbar .print{background:#16a34a;font-weight:700}.toolbar .sp{flex:1}
.sheet{margin:1rem auto;background:#fff;box-shadow:0 2px 14px rgba(0,0,0,.2);position:relative}
.wm{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;font:700 28px/1 Arial,sans-serif;color:rgba(220,38,38,.28);transform:rotate(-22deg);letter-spacing:2px;text-align:center}
<?php if (! $isA4): ?>
/* ============ STRUK THERMAL ============ */
.sheet{width:<?= $format === '58' ? '58mm' : '80mm' ?>;padding:3mm <?= $format === '58' ? '3mm' : '4mm' ?> 6mm;font-size:<?= $format === '58' ? '11px' : '12.5px' ?>;line-height:1.35}
.c{text-align:center}.b{font-weight:700}
.store{font-size:<?= $format === '58' ? '14px' : '17px' ?>;font-weight:700;text-transform:uppercase}
.dash{border:0;border-top:1px dashed #000;margin:5px 0}
.dbl{border:0;border-top:2px solid #000;margin:5px 0}
.ln{display:flex;justify-content:space-between;gap:6px}
.ln span:last-child{text-align:right;white-space:nowrap}
.it{margin-bottom:3px}.it .nm{word-break:break-word}
.big{font-size:<?= $format === '58' ? '13px' : '15px' ?>;font-weight:700}
.small{font-size:<?= $format === '58' ? '10px' : '11px' ?>}
@page{margin:0}
<?php else: ?>
/* ============ NOTA A4 ============ */
body{font-family:Arial,Helvetica,sans-serif}
.sheet{width:210mm;min-height:297mm;padding:16mm 15mm;font-size:12.5px;line-height:1.45}
.hd{display:flex;justify-content:space-between;align-items:flex-start;border-bottom:3px solid #111;padding-bottom:10px;margin-bottom:12px}
.hd .store{font-size:24px;font-weight:800;text-transform:uppercase}
.hd .doc{text-align:right}.hd .doc h2{margin:0;font-size:22px;letter-spacing:2px}
.meta{display:flex;justify-content:space-between;gap:20px;margin-bottom:12px}
.meta td{padding:1px 8px 1px 0;vertical-align:top}
table.t{width:100%;border-collapse:collapse;margin-top:6px}
table.t th{background:#111;color:#fff;padding:7px 8px;text-align:left;font-size:12px}
table.t td{padding:7px 8px;border-bottom:1px solid #ccc}
.r,table.t th.r{text-align:right}.cn,table.t th.cn{text-align:center}
.sum{width:46%;margin-left:auto;margin-top:10px}.sum td{padding:3px 8px}
.sum .tot td{font-size:16px;font-weight:800;border-top:2px solid #111;padding-top:7px}
.sign{display:flex;justify-content:space-around;margin-top:46px;text-align:center}
.sign div{width:30%}.sign .ln2{margin-top:62px;border-top:1px solid #111;padding-top:3px}
.foot{margin-top:22px;text-align:center;color:#444;font-size:12px}
@page{size:A4;margin:0}
<?php endif; ?>
@media print{
  body{background:#fff}.toolbar{display:none!important}
  .sheet{margin:0!important;box-shadow:none!important}
}
</style>
</head>
<body>
<div class="toolbar">
    <button class="print" onclick="window.print()">🖨 Cetak</button>
    <a href="<?= $q('58') ?>" class="<?= $format === '58' ? 'on' : '' ?>">58 mm</a>
    <a href="<?= $q('80') ?>" class="<?= $format === '80' ? 'on' : '' ?>">80 mm</a>
    <a href="<?= $q('a4') ?>" class="<?= $isA4 ? 'on' : '' ?>">Nota A4</a>
    <span class="sp"></span>
    <a href="<?= base_url('pos') ?>">← Kasir</a>
    <a href="<?= base_url('transactions/show/' . $trx['id']) ?>">Detail</a>
</div>

<?php if (! $isA4): ?>
<!-- ======================= STRUK THERMAL ======================= -->
<div class="sheet">
    <?php if ($cancel): ?><div class="wm">DIBATALKAN</div><?php endif; ?>
    <div class="c">
        <div class="store"><?= esc($store['store_name']) ?></div>
        <?php if ($store['store_address']): ?><div><?= esc($store['store_address']) ?></div><?php endif; ?>
        <?php if ($store['store_phone']): ?><div>Telp: <?= esc($store['store_phone']) ?></div><?php endif; ?>
    </div>
    <hr class="dash">
    <div class="ln"><span>No</span><span><?= esc($trx['invoice_number']) ?></span></div>
    <div class="ln"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($trx['created_at'])) ?></span></div>
    <div class="ln"><span>Kasir</span><span><?= esc($trx['cashier_name'] ?? '-') ?></span></div>
    <?php if ($trx['customer_name']): ?><div class="ln"><span>Pelanggan</span><span><?= esc($trx['customer_name']) ?></span></div><?php endif; ?>
    <hr class="dash">
    <?php foreach ($items as $i): ?>
        <div class="it">
            <div class="nm"><?= esc($i['product_name']) ?></div>
            <div class="ln"><span><?= (int) $i['quantity'] ?> x <?= rupiah($i['price'], false) ?></span><span><?= rupiah($i['subtotal'], false) ?></span></div>
        </div>
    <?php endforeach; ?>
    <hr class="dash">
    <div class="ln"><span>Jumlah item</span><span><?= $totalQty ?></span></div>
    <div class="ln"><span>Subtotal</span><span><?= rupiah($trx['subtotal'], false) ?></span></div>
    <?php if ($disc > 0): ?><div class="ln"><span>Diskon<?= $trx['discount_type'] === 'percent' ? ' ' . angka($trx['discount_value'], 0) . '%' : '' ?></span><span>-<?= rupiah($disc, false) ?></span></div><?php endif; ?>
    <?php if ($tax > 0): ?><div class="ln"><span>PPN<?= $trx['tax_type'] === 'percent' ? ' ' . angka($trx['tax_value'], 0) . '%' : '' ?></span><span><?= rupiah($tax, false) ?></span></div><?php endif; ?>
    <hr class="dbl">
    <div class="ln big"><span>TOTAL</span><span>Rp <?= rupiah($trx['total'], false) ?></span></div>
    <hr class="dbl">
    <div class="ln"><span>Bayar (<?= esc($method) ?>)</span><span><?= rupiah($trx['paid_amount'], false) ?></span></div>
    <div class="ln b"><span>Kembali</span><span><?= rupiah($trx['change_amount'], false) ?></span></div>
    <hr class="dash">
    <div class="c">
        <?php if ($store['receipt_footer']): ?><div class="b"><?= esc($store['receipt_footer']) ?></div><?php endif; ?>
        <?php if ($store['receipt_note']): ?><div class="small"><?= esc($store['receipt_note']) ?></div><?php endif; ?>
        <div class="small" style="margin-top:4px">*** <?= $cancel ? 'TRANSAKSI DIBATALKAN' : 'TERIMA KASIH' ?> ***</div>
    </div>
</div>

<?php else: ?>
<!-- ======================= NOTA A4 ======================= -->
<div class="sheet">
    <?php if ($cancel): ?><div class="wm" style="font-size:90px">DIBATALKAN</div><?php endif; ?>
    <div class="hd">
        <div>
            <div class="store"><?= esc($store['store_name']) ?></div>
            <?php if ($store['store_address']): ?><div><?= esc($store['store_address']) ?></div><?php endif; ?>
            <?php if ($store['store_phone']): ?><div>Telp: <?= esc($store['store_phone']) ?></div><?php endif; ?>
        </div>
        <div class="doc"><h2>NOTA PENJUALAN</h2><div><?= esc($trx['invoice_number']) ?></div></div>
    </div>
    <div class="meta">
        <table>
            <tr><td>Tanggal</td><td>: <?= tgl($trx['created_at'], true, false) ?></td></tr>
            <tr><td>Kasir</td><td>: <?= esc($trx['cashier_name'] ?? '-') ?></td></tr>
        </table>
        <table>
            <tr><td>Pelanggan</td><td>: <?= esc($trx['customer_name'] ?: 'Umum') ?></td></tr>
            <tr><td>Pembayaran</td><td>: <?= esc($method) ?></td></tr>
        </table>
    </div>
    <table class="t">
        <thead><tr><th style="width:36px">No</th><th>Nama Barang</th><th class="r" style="width:110px">Harga</th><th class="cn" style="width:60px">Qty</th><th class="r" style="width:120px">Jumlah</th></tr></thead>
        <tbody>
        <?php foreach ($items as $n => $i): ?>
            <tr><td><?= $n + 1 ?></td><td><?= esc($i['product_name']) ?></td><td class="r"><?= rupiah($i['price'], false) ?></td><td class="cn"><?= (int) $i['quantity'] ?></td><td class="r"><?= rupiah($i['subtotal'], false) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <table class="sum">
        <tr><td>Subtotal</td><td class="r"><?= rupiah($trx['subtotal']) ?></td></tr>
        <?php if ($disc > 0): ?><tr><td>Diskon<?= $trx['discount_type'] === 'percent' ? ' (' . angka($trx['discount_value'], 0) . '%)' : '' ?></td><td class="r">- <?= rupiah($disc) ?></td></tr><?php endif; ?>
        <?php if ($tax > 0): ?><tr><td>PPN<?= $trx['tax_type'] === 'percent' ? ' (' . angka($trx['tax_value'], 0) . '%)' : '' ?></td><td class="r"><?= rupiah($tax) ?></td></tr><?php endif; ?>
        <tr class="tot"><td>TOTAL</td><td class="r"><?= rupiah($trx['total']) ?></td></tr>
        <tr><td>Dibayar</td><td class="r"><?= rupiah($trx['paid_amount']) ?></td></tr>
        <tr><td>Kembalian</td><td class="r"><?= rupiah($trx['change_amount']) ?></td></tr>
    </table>
    <?php if ($trx['notes']): ?><p><strong>Catatan:</strong> <?= esc($trx['notes']) ?></p><?php endif; ?>
    <div class="sign"><div>Penerima<div class="ln2">(&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)</div></div><div>Hormat kami<div class="ln2">(<?= esc($trx['cashier_name'] ?? '') ?>)</div></div></div>
    <div class="foot"><?= esc($store['receipt_footer']) ?><br><small><?= esc($store['receipt_note']) ?></small></div>
</div>
<?php endif; ?>

<?php if ($autoprint): ?>
<script>window.addEventListener('load', function () { setTimeout(function () { window.focus(); window.print(); }, 300); });</script>
<?php endif; ?>
</body>
</html>

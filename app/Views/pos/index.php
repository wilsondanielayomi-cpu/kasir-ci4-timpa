<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="pos">
    <!-- ================= KIRI: produk ================= -->
    <section class="pos-left">
        <div class="pos-search">
            <i class="bi bi-search"></i>
            <input type="text" id="search" class="form-control" placeholder="Cari nama / scan barcode, lalu tekan Enter…  (F2)" autocomplete="off" autofocus>
        </div>
        <div class="pos-cats" id="cats"></div>
        <div class="pos-grid" id="grid"></div>
    </section>

    <!-- ================= KANAN: keranjang ================= -->
    <aside class="pos-right">
        <div class="cart-head">
            <strong><i class="bi bi-basket me-1"></i> Keranjang <span class="badge text-bg-primary" id="cartCount">0</span></strong>
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-secondary" id="btnHold" title="Tahan transaksi"><i class="bi bi-pause-circle"></i> Tahan</button>
                <button class="btn btn-outline-secondary" id="btnHeld" title="Daftar transaksi ditahan"><i class="bi bi-collection"></i> <span class="badge text-bg-secondary" id="heldCount">0</span></button>
                <button class="btn btn-outline-danger" id="btnClear" title="Kosongkan"><i class="bi bi-trash3"></i></button>
            </div>
        </div>

        <div class="cart-items" id="cartItems"></div>

        <div class="cart-foot">
            <input type="text" id="customer" class="form-control form-control-sm mb-2" placeholder="Nama pelanggan (opsional)" maxlength="100">

            <div class="srow"><span class="text-muted">Subtotal</span><strong class="money" id="vSubtotal">Rp 0</strong></div>
            <div class="srow">
                <span class="text-muted">Diskon</span>
                <div class="input-group input-group-sm" style="width:175px">
                    <select id="discType" class="form-select" style="max-width:62px"><option value="nominal">Rp</option><option value="percent">%</option></select>
                    <input type="number" id="discValue" class="form-control text-end" min="0" step="any" value="0">
                </div>
            </div>
            <div class="srow" id="rowDisc" style="display:none"><span class="text-muted small">Potongan</span><span class="money text-danger" id="vDiscount">- Rp 0</span></div>
            <div class="srow" id="rowTax" style="display:none"><span class="text-muted">Pajak (<span id="taxPct"></span>%)</span><span class="money" id="vTax">Rp 0</span></div>
            <div class="srow total-row"><span>TOTAL</span><span class="money" id="vTotal">Rp 0</span></div>

            <div class="pay-methods" id="methods">
                <button type="button" data-m="cash" class="on"><i class="bi bi-cash-stack"></i>Tunai</button>
                <button type="button" data-m="card"><i class="bi bi-credit-card"></i>Kartu</button>
                <button type="button" data-m="qris"><i class="bi bi-qr-code"></i>QRIS</button>
                <button type="button" data-m="transfer"><i class="bi bi-bank"></i>Transfer</button>
            </div>

            <div id="cashBox">
                <div class="input-group">
                    <span class="input-group-text">Bayar Rp</span>
                    <input type="text" id="paid" class="form-control form-control-lg text-end fw-bold" inputmode="numeric" autocomplete="off" placeholder="0">
                </div>
                <div class="quick" id="quick"></div>
                <div class="srow"><span class="text-muted">Kembalian</span><strong class="money fs-5" id="vChange">Rp 0</strong></div>
            </div>

            <input type="text" id="notes" class="form-control form-control-sm my-2" placeholder="Catatan (opsional)" maxlength="255">
            <button class="btn btn-primary btn-pay w-100" id="btnPay" disabled><i class="bi bi-check2-circle me-1"></i> BAYAR <span class="kbd bg-white bg-opacity-25 text-white">F9</span></button>
            <div class="text-center text-muted mt-1" style="font-size:.7rem"><span class="kbd">F2</span> cari &nbsp; <span class="kbd">F8</span> uang bayar &nbsp; <span class="kbd">F9</span> bayar &nbsp; <span class="kbd">Esc</span> hapus pencarian</div>
        </div>
    </aside>
</div>

<!-- ============ Modal: berhasil ============ -->
<div class="modal fade" id="okModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-body text-center p-4">
            <div class="mb-2" style="font-size:3.2rem;color:var(--ok)"><i class="bi bi-check-circle-fill"></i></div>
            <h5 class="fw-bold mb-0">Pembayaran Berhasil</h5>
            <div class="text-muted mb-3" id="okInvoice"></div>
            <div class="row g-2 text-start mb-3">
                <div class="col-6"><div class="border rounded p-2"><small class="text-muted d-block">Total</small><strong id="okTotal"></strong></div></div>
                <div class="col-6"><div class="border rounded p-2"><small class="text-muted d-block">Kembalian</small><strong class="text-success fs-5" id="okChange"></strong></div></div>
            </div>
            <div class="d-grid gap-2">
                <button class="btn btn-primary btn-lg" id="btnPrint"><i class="bi bi-printer me-1"></i> Cetak Struk</button>
                <div class="btn-group">
                    <a class="btn btn-outline-secondary" id="lnk58" target="_blank">Struk 58mm</a>
                    <a class="btn btn-outline-secondary" id="lnk80" target="_blank">Struk 80mm</a>
                    <a class="btn btn-outline-secondary" id="lnkA4" target="_blank">Nota A4</a>
                </div>
                <button class="btn btn-success" id="btnNew" data-bs-dismiss="modal"><i class="bi bi-plus-circle me-1"></i> Transaksi Baru</button>
            </div>
        </div>
    </div></div>
</div>

<!-- ============ Modal: transaksi ditahan ============ -->
<div class="modal fade" id="heldModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h6 class="modal-title">Transaksi Ditahan</h6><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-0" id="heldList"></div>
    </div></div>
</div>

<div class="toast-box" id="toasts"></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.POS = {
    products:   <?= json_encode($products, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    categories: <?= json_encode(array_map(static fn ($c) => ['id' => (int) $c['id'], 'name' => $c['name']], $categories), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    taxPercent: <?= json_encode($taxPercent) ?>,
    autoPrint:  <?= $autoPrint ? 'true' : 'false' ?>,
    paper:      <?= json_encode($paper) ?>,
    csrf:       <?= json_encode(csrf_hash()) ?>,
    urls: { checkout: <?= json_encode(base_url('pos/checkout')) ?>, login: <?= json_encode(base_url('login')) ?> }
};
</script>
<script src="<?= base_url('assets/js/pos.js') ?>"></script>
<?= $this->endSection() ?>

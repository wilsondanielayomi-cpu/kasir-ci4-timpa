/* Layar kasir (POS) - JavaScript murni, tanpa library tambahan */
(function () {
    'use strict';
    var D = window.POS;
    var $ = function (id) { return document.getElementById(id); };
    var rp = function (n) { return (n < 0 ? '-' : '') + 'Rp ' + Math.round(Math.abs(n)).toLocaleString('id-ID'); };
    var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };

    var products = D.products;
    var byId = {};
    products.forEach(function (p) { byId[p.id] = p; });

    var cart = {};            // id -> qty
    var order = [];           // urutan produk di keranjang
    var catId = 0, query = '', method = 'cash';
    var lastReceipt = null;

    // ------------------------------------------------------------ util
    function toast(msg, isErr) {
        var box = $('toasts'), el = document.createElement('div');
        el.textContent = msg; if (isErr) el.className = 'err';
        box.appendChild(el); setTimeout(function () { el.remove(); }, isErr ? 4500 : 2200);
    }
    function parseMoney(s) { return parseInt(String(s).replace(/\D/g, ''), 10) || 0; }
    function store(key, val) { try { if (val === undefined) { return JSON.parse(localStorage.getItem(key) || 'null'); } localStorage.setItem(key, JSON.stringify(val)); } catch (e) { return null; } }

    // ------------------------------------------------------------ produk
    function renderCats() {
        var h = '<button data-c="0" class="' + (catId === 0 ? 'on' : '') + '">Semua</button>';
        D.categories.forEach(function (c) { h += '<button data-c="' + c.id + '" class="' + (catId === c.id ? 'on' : '') + '">' + esc(c.name) + '</button>'; });
        $('cats').innerHTML = h;
    }
    function filtered() {
        var q = query.trim().toLowerCase();
        return products.filter(function (p) {
            if (catId && p.category_id !== catId) return false;
            return !q || p.name.toLowerCase().indexOf(q) > -1 || p.code.toLowerCase().indexOf(q) > -1;
        });
    }
    function renderGrid() {
        var list = filtered(), h = '';
        list.forEach(function (p) {
            var cls = 'pcard' + (p.stock <= 0 ? ' out' : (p.stock <= 5 ? ' low' : ''));
            var pic = p.image ? 'style="background-image:url(\'' + esc(p.image) + '\')"' : 'style="background:' + p.color + '"';
            h += '<button type="button" class="' + cls + '" data-id="' + p.id + '">' +
                (cart[p.id] ? '<span class="inc">' + cart[p.id] + '</span>' : '') +
                '<div class="pic" ' + pic + '>' + (p.image ? '' : esc(p.name.charAt(0).toUpperCase())) + '</div>' +
                '<div class="nm">' + esc(p.name) + '</div><div class="pr">' + rp(p.price) + '</div>' +
                '<div class="st">' + (p.stock <= 0 ? 'Stok habis' : 'Stok: ' + p.stock + ' ' + esc(p.unit)) + '</div></button>';
        });
        $('grid').innerHTML = h || '<div class="empty" style="grid-column:1/-1"><i class="bi bi-search"></i>Produk tidak ditemukan</div>';
    }

    // ------------------------------------------------------------ keranjang
    function add(id, n) {
        var p = byId[id]; if (!p) return;
        var q = (cart[id] || 0) + (n || 1);
        if (p.stock <= 0) { toast('Stok "' + p.name + '" habis', true); return; }
        if (q > p.stock) { toast('Stok "' + p.name + '" hanya ' + p.stock, true); q = p.stock; }
        if (!cart[id]) order.push(id);
        cart[id] = q; refresh();
    }
    function setQty(id, q) {
        var p = byId[id]; q = parseInt(q, 10) || 0;
        if (q <= 0) { remove(id); return; }
        if (q > p.stock) { toast('Stok "' + p.name + '" hanya ' + p.stock, true); q = p.stock; }
        cart[id] = q; refresh();
    }
    function remove(id) { delete cart[id]; order = order.filter(function (x) { return x !== id; }); refresh(); }
    function clearCart() { cart = {}; order = []; $('discValue').value = 0; $('customer').value = ''; $('notes').value = ''; $('paid').value = ''; refresh(); }

    function totals() {
        var sub = 0;
        order.forEach(function (id) { sub += Math.round(byId[id].price * cart[id]); });
        var dv = Math.max(0, parseFloat($('discValue').value) || 0), type = $('discType').value;
        if (type === 'percent' && dv > 100) { dv = 100; }
        var disc = type === 'percent' ? Math.round(sub * dv / 100) : Math.round(dv);
        if (disc > sub) disc = sub;
        var tax = Math.round((sub - disc) * D.taxPercent / 100);
        return { sub: sub, disc: disc, tax: tax, total: sub - disc + tax, dv: dv, type: type };
    }

    function renderCart() {
        var h = '', count = 0;
        order.forEach(function (id) {
            var p = byId[id], q = cart[id]; count += q;
            h += '<div class="citem"><div><div class="n">' + esc(p.name) + '</div><div class="p">' + rp(p.price) + ' / ' + esc(p.unit) + '</div></div>' +
                '<div class="t">' + rp(p.price * q) + '</div>' +
                '<div class="qty"><button data-a="dec" data-id="' + id + '">&minus;</button><input type="number" min="1" value="' + q + '" data-a="set" data-id="' + id + '"><button data-a="inc" data-id="' + id + '">+</button></div>' +
                '<div class="text-end"><button class="btn btn-sm btn-link text-danger p-0" data-a="del" data-id="' + id + '"><i class="bi bi-x-circle"></i></button></div></div>';
        });
        $('cartItems').innerHTML = h || '<div class="empty"><i class="bi bi-cart3"></i>Keranjang kosong<br><small>Klik produk atau scan barcode</small></div>';
        $('cartCount').textContent = count;
    }

    function renderTotals() {
        var t = totals();
        $('vSubtotal').textContent = rp(t.sub);
        $('rowDisc').style.display = t.disc > 0 ? '' : 'none';
        $('vDiscount').textContent = '- ' + rp(t.disc);
        $('rowTax').style.display = D.taxPercent > 0 ? '' : 'none';
        $('taxPct').textContent = D.taxPercent; $('vTax').textContent = rp(t.tax);
        $('vTotal').textContent = rp(t.total);

        if (method !== 'cash') { $('paid').value = t.total ? t.total.toLocaleString('id-ID') : ''; }
        var paid = method === 'cash' ? parseMoney($('paid').value) : t.total;
        var change = paid - t.total;
        $('vChange').textContent = rp(Math.max(0, change));
        $('vChange').className = 'money fs-5 ' + (change < 0 && method === 'cash' && paid > 0 ? 'text-danger' : '');
        if (method === 'cash' && paid > 0 && change < 0) { $('vChange').textContent = 'Kurang ' + rp(-change); }
        $('btnPay').disabled = !order.length || (method === 'cash' && paid < t.total);

        // tombol uang cepat
        var q = '', seen = {};
        if (method === 'cash' && t.total > 0) {
            var opts = [t.total];
            [1000, 2000, 5000, 10000, 20000, 50000, 100000].forEach(function (d) { var v = Math.ceil(t.total / d) * d; if (v > t.total) opts.push(v); });
            opts.forEach(function (v) {
                if (seen[v] || Object.keys(seen).length >= 5) return; seen[v] = 1;
                q += '<button type="button" data-v="' + v + '">' + (v === t.total ? 'Uang Pas' : v.toLocaleString('id-ID')) + '</button>';
            });
        }
        $('quick').innerHTML = q;
        $('cashBox').querySelector('.input-group').style.display = method === 'cash' ? '' : 'none';
        $('quick').style.display = method === 'cash' ? '' : 'none';
        $('vChange').parentNode.style.display = method === 'cash' ? '' : 'none';
    }

    function refresh() { renderCart(); renderTotals(); renderGrid(); }

    // ------------------------------------------------------------ ditahan
    function held() { return store('kasir_held') || []; }
    function renderHeldCount() { $('heldCount').textContent = held().length; }
    function holdCurrent() {
        if (!order.length) { toast('Keranjang kosong', true); return; }
        var list = held();
        list.push({ at: Date.now(), cart: cart, order: order, customer: $('customer').value, notes: $('notes').value, dtype: $('discType').value, dval: $('discValue').value });
        store('kasir_held', list); clearCart(); renderHeldCount(); toast('Transaksi ditahan');
    }
    function showHeld() {
        var list = held(), h = '';
        list.forEach(function (x, i) {
            var n = 0, tot = 0; x.order.forEach(function (id) { if (byId[id]) { n += x.cart[id]; tot += byId[id].price * x.cart[id]; } });
            h += '<div class="d-flex align-items-center justify-content-between p-3 border-bottom"><div><strong>' + (esc(x.customer) || 'Tanpa nama') + '</strong><br><small class="text-muted">' +
                new Date(x.at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' &middot; ' + n + ' item &middot; ' + rp(tot) + '</small></div>' +
                '<div class="btn-group btn-group-sm"><button class="btn btn-primary" data-recall="' + i + '">Lanjutkan</button><button class="btn btn-outline-danger" data-drop="' + i + '"><i class="bi bi-trash"></i></button></div></div>';
        });
        $('heldList').innerHTML = h || '<div class="empty"><i class="bi bi-collection"></i>Tidak ada transaksi ditahan</div>';
        bootstrap.Modal.getOrCreateInstance($('heldModal')).show();
    }
    function recall(i) {
        var list = held(), x = list[i]; if (!x) return;
        if (order.length) { toast('Kosongkan atau tahan keranjang saat ini dulu', true); return; }
        cart = {}; order = [];
        x.order.forEach(function (id) { if (byId[id] && byId[id].stock > 0) { cart[id] = Math.min(x.cart[id], byId[id].stock); order.push(id); } });
        $('customer').value = x.customer || ''; $('notes').value = x.notes || ''; $('discType').value = x.dtype || 'nominal'; $('discValue').value = x.dval || 0;
        list.splice(i, 1); store('kasir_held', list); renderHeldCount(); refresh();
        bootstrap.Modal.getOrCreateInstance($('heldModal')).hide();
    }

    // ------------------------------------------------------------ bayar
    function pay() {
        var t = totals();
        if (!order.length || $('btnPay').disabled) return;
        var btn = $('btnPay'); btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Memproses…';
        var body = {
            items: order.map(function (id) { return { id: id, qty: cart[id] }; }),
            discount_type: t.type, discount_value: t.dv, payment_method: method,
            paid_amount: method === 'cash' ? parseMoney($('paid').value) : t.total,
            customer_name: $('customer').value, notes: $('notes').value
        };
        fetch(D.urls.checkout, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': D.csrf },
            body: JSON.stringify(body)
        }).then(function (res) {
            if (res.status === 401) { location.href = D.urls.login; throw new Error('login'); }
            return res.json().catch(function () { return { ok: false, message: 'Sesi kedaluwarsa. Muat ulang halaman (F5) lalu coba lagi.' }; });
        }).then(function (r) {
            if (!r.ok) { toast(r.message || 'Gagal memproses', true); return; }
            Object.keys(r.stocks || {}).forEach(function (id) { if (byId[id]) byId[id].stock = r.stocks[id]; });
            lastReceipt = r.receipt_url;
            $('okInvoice').textContent = r.invoice; $('okTotal').textContent = rp(r.total); $('okChange').textContent = rp(r.change);
            $('lnk58').href = lastReceipt + '?f=58'; $('lnk80').href = lastReceipt + '?f=80'; $('lnkA4').href = lastReceipt + '?f=a4';
            clearCart(); method = 'cash'; setMethod('cash');
            bootstrap.Modal.getOrCreateInstance($('okModal')).show();
            if (D.autoPrint) printReceipt();
        }).catch(function (e) { if (e.message !== 'login') toast('Gagal terhubung ke server', true); })
          .then(function () { btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> BAYAR <span class="kbd bg-white bg-opacity-25 text-white">F9</span>'; renderTotals(); });
    }

    // cetak lewat iframe tersembunyi (tanpa membuka tab)
    function printReceipt() {
        if (!lastReceipt) return;
        var old = document.getElementById('printFrame'); if (old) old.remove();
        var f = document.createElement('iframe'); f.id = 'printFrame';
        f.style.cssText = 'position:fixed;width:0;height:0;border:0;right:0;bottom:0';
        f.src = lastReceipt + '?f=' + encodeURIComponent(D.paper) + '&autoprint=1';
        document.body.appendChild(f);
    }

    function setMethod(m) {
        method = m;
        Array.prototype.forEach.call($('methods').children, function (b) { b.classList.toggle('on', b.getAttribute('data-m') === m); });
        if (m === 'cash') $('paid').value = '';
        renderTotals();
    }

    // ------------------------------------------------------------ event
    $('cats').addEventListener('click', function (e) { var b = e.target.closest('button'); if (!b) return; catId = parseInt(b.getAttribute('data-c'), 10); renderCats(); renderGrid(); });
    $('grid').addEventListener('click', function (e) { var b = e.target.closest('.pcard'); if (b) add(parseInt(b.getAttribute('data-id'), 10)); });
    $('cartItems').addEventListener('click', function (e) {
        var b = e.target.closest('[data-a]'); if (!b) return;
        var id = parseInt(b.getAttribute('data-id'), 10), a = b.getAttribute('data-a');
        if (a === 'inc') add(id); else if (a === 'dec') setQty(id, cart[id] - 1); else if (a === 'del') remove(id);
    });
    $('cartItems').addEventListener('change', function (e) { var i = e.target; if (i.getAttribute('data-a') === 'set') setQty(parseInt(i.getAttribute('data-id'), 10), i.value); });
    $('cartItems').addEventListener('focusin', function (e) { if (e.target.tagName === 'INPUT') e.target.select(); });

    $('search').addEventListener('input', function () { query = this.value; renderGrid(); });
    $('search').addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        var q = this.value.trim().toLowerCase(); if (!q) return;
        var exact = products.filter(function (p) { return p.code.toLowerCase() === q; })[0];
        var hit = exact || (filtered().length === 1 ? filtered()[0] : null);
        if (hit) { add(hit.id); this.value = ''; query = ''; renderGrid(); } else { toast('Produk "' + this.value + '" tidak ditemukan atau lebih dari satu hasil', true); }
    });

    $('discType').addEventListener('change', renderTotals);
    $('discValue').addEventListener('input', renderTotals);
    $('paid').addEventListener('input', function () { var v = parseMoney(this.value); this.value = v ? v.toLocaleString('id-ID') : ''; renderTotals(); });
    $('paid').addEventListener('focus', function () { this.select(); });
    $('quick').addEventListener('click', function (e) { var b = e.target.closest('button'); if (!b) return; $('paid').value = parseInt(b.getAttribute('data-v'), 10).toLocaleString('id-ID'); renderTotals(); });
    $('methods').addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) setMethod(b.getAttribute('data-m')); });
    $('btnPay').addEventListener('click', pay);
    $('btnClear').addEventListener('click', function () { if (order.length && confirm('Kosongkan keranjang?')) clearCart(); });
    $('btnHold').addEventListener('click', holdCurrent);
    $('btnHeld').addEventListener('click', showHeld);
    $('heldList').addEventListener('click', function (e) {
        var r = e.target.closest('[data-recall]'), d = e.target.closest('[data-drop]');
        if (r) recall(parseInt(r.getAttribute('data-recall'), 10));
        if (d && confirm('Hapus transaksi tertahan ini?')) { var l = held(); l.splice(parseInt(d.getAttribute('data-drop'), 10), 1); store('kasir_held', l); renderHeldCount(); showHeld(); }
    });
    $('btnPrint').addEventListener('click', printReceipt);
    $('okModal').addEventListener('hidden.bs.modal', function () { $('search').focus(); });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'F2') { e.preventDefault(); $('search').focus(); $('search').select(); }
        else if (e.key === 'F8') { e.preventDefault(); if (method !== 'cash') setMethod('cash'); $('paid').focus(); }
        else if (e.key === 'F9') { e.preventDefault(); pay(); }
        else if (e.key === 'Escape' && document.activeElement === $('search')) { $('search').value = ''; query = ''; renderGrid(); }
    });

    // ------------------------------------------------------------ mulai
    renderCats(); renderHeldCount(); refresh();
})();

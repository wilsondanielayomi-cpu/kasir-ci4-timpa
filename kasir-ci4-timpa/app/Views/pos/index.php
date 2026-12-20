<?= $this->extend("layout/main") ?>

<?= $this->section("content") ?>
<div class="pos-layout">
    <!-- Product Panel -->
    <div class="product-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="search-box flex-grow-1 me-3" style="max-width: 300px;">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="form-control" placeholder="Cari produk..." autocomplete="off">
            </div>
        </div>

        <div class="category-tabs" id="categoryTabs">
            <button class="category-tab active" data-category="all">Semua</button>
            <?php foreach ($categories as $cat): ?>
            <button class="category-tab" data-category="<?= $cat["id"] ?>"><?= esc($cat["name"]) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="product-grid" id="productGrid">
            <?php foreach ($products as $product): ?>
            <div class="product-card" data-id="<?= $product["id"] ?>" data-category="<?= $product["category_id"] ?>" data-name="<?= esc($product["name"]) ?>" data-code="<?= esc($product["code"]) ?>" data-price="<?= $product["price"] ?>" data-stock="<?= $product["stock"] ?>" data-image="<?= $product["image"] ?>">
                <?php if ($product["image"]): ?>
                    <img src="<?= base_url("uploads/products/" . $product["image"]) ?>" alt="<?= esc($product["name"]) ?>" onerror="this.style.display=\"none\"">
                <?php else: ?>
                    <div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 100px;">
                        <i class="bi bi-box-seam text-muted" style="font-size: 2.5rem;"></i>
                    </div>
                <?php endif; ?>
                <div class="product-name"><?= esc($product["name"]) ?></div>
                <div class="product-price"><?= formatCurrency($product["price"]) ?></div>
                <div class="product-stock">Stok: <?= $product["stock"] ?> <?= esc($product["unit"]) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Cart Panel -->
    <div class="cart-panel">
        <div class="cart-summary">
            <h5 class="fw-bold mb-4">Keranjang</h5>
            
            <div id="cartItems">
                <div class="text-center text-muted py-5" id="emptyCart">
                    <i class="bi bi-cart-x" style="font-size: 2.5rem;"></i>
                    <p class="mt-2 mb-0">Keranjang kosong</p>
                    <small>Klik produk untuk menambah ke keranjang</small>
                </div>
            </div>

            <div class="d-flex gap-2 mb-3" id="customerInfo" style="display: none;">
                <input type="text" id="customerName" class="form-control form-control-sm" placeholder="Nama Pelanggan">
                <input type="text" id="customerPhone" class="form-control form-control-sm" placeholder="No. HP">
            </div>

            <div class="summary-row">
                <span>Subtotal</span>
                <span id="subtotal">Rp0</span>
            </div>

            <div class="d-flex gap-2 mb-2">
                <select id="discountType" class="form-select form-select-sm" style="width: 80px;">
                    <option value="nominal">Nominal</option>
                    <option value="percent">Persen</option>
                </select>
                <input type="number" id="discountValue" class="form-control form-control-sm" placeholder="Diskon" value="0" min="0" step="100">
            </div>
            <div class="summary-row">
                <span>Diskon</span>
                <span id="discountAmount" class="text-danger">-Rp0</span>
            </div>

            <div class="d-flex gap-2 mb-2">
                <select id="taxType" class="form-select form-select-sm" style="width: 80px;">
                    <option value="percent">%</option>
                    <option value="nominal">Nominal</option>
                </select>
                <input type="number" id="taxValue" class="form-control form-control-sm" placeholder="Pajak" value="0" min="0" step="0.1">
            </div>
            <div class="summary-row">
                <span>Pajak</span>
                <span id="taxAmount">+Rp0</span>
            </div>

            <div class="summary-row total">
                <span>Total</span>
                <span id="grandTotal">Rp0</span>
            </div>

            <hr>

            <div class="mb-3">
                <label class="form-label small fw-medium">Metode Pembayaran</label>
                <select id="paymentMethod" class="form-select">
                    <option value="cash">Tunai</option>
                    <option value="card">Kartu Debit/Kredit</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer Bank</option>
                </select>
            </div>

            <div class="mb-3" id="cashPayment" style="display: none;">
                <label class="form-label small fw-medium">Bayar</label>
                <input type="number" id="paidAmount" class="form-control" placeholder="Jumlah bayar" min="0" step="100">
                <div class="form-text">Kembalian: <span id="changeAmount" class="fw-bold text-success">Rp0</span></div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-success btn-lg" id="checkoutBtn" disabled>
                    <i class="bi bi-check-circle me-2"></i>Bayar
                </button>
                <button class="btn btn-outline-secondary" id="clearCartBtn">
                    <i class="bi bi-trash me-2"></i>Kosongkan Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label small">Total</label>
                        <div class="fw-bold fs-5" id="modalTotal">Rp0</div>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Bayar</label>
                        <input type="number" id="modalPaidAmount" class="form-control" min="0" step="100">
                    </div>
                </div>
                <div class="alert alert-info mb-0">
                    Kembalian: <strong id="modalChange">Rp0</strong>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmPaymentBtn">
                    <i class="bi bi-check me-2"></i>Konfirmasi
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section("scripts") ?>
<script>
let cart = [];
const productsData = <?= json_encode($products) ?>;
const baseUrl = "<?= base_url() ?>";

const productGrid = document.getElementById("productGrid");
const cartItems = document.getElementById("cartItems");
const emptyCart = document.getElementById("emptyCart");
const searchInput = document.getElementById("searchInput");
const categoryTabs = document.getElementById("categoryTabs");
const subtotalEl = document.getElementById("subtotal");
const discountAmountEl = document.getElementById("discountAmount");
const taxAmountEl = document.getElementById("taxAmount");
const grandTotalEl = document.getElementById("grandTotal");
const discountTypeEl = document.getElementById("discountType");
const discountValueEl = document.getElementById("discountValue");
const taxTypeEl = document.getElementById("taxType");
const taxValueEl = document.getElementById("taxValue");
const paymentMethodEl = document.getElementById("paymentMethod");
const cashPaymentEl = document.getElementById("cashPayment");
const paidAmountEl = document.getElementById("paidAmount");
const changeAmountEl = document.getElementById("changeAmount");
const checkoutBtn = document.getElementById("checkoutBtn");
const clearCartBtn = document.getElementById("clearCartBtn");
const customerInfoEl = document.getElementById("customerInfo");
const customerNameEl = document.getElementById("customerName");
const customerPhoneEl = document.getElementById("customerPhone");

const modalTotalEl = document.getElementById("modalTotal");
const modalPaidAmountEl = document.getElementById("modalPaidAmount");
const modalChangeEl = document.getElementById("modalChange");
const confirmPaymentBtn = document.getElementById("confirmPaymentBtn");

let currentCategory = "all";

function formatCurrency(amount) {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        minimumFractionDigits: 0
    }).format(amount);
}

function parseCurrency(str) {
    return parseInt(str.replace(/[^\d]/g, "")) || 0;
}

function renderProducts() {
    const keyword = searchInput.value.toLowerCase();
    productGrid.innerHTML = "";
    
    productsData.filter(p => {
        const matchCategory = currentCategory === "all" || p.category_id == currentCategory;
        const matchSearch = p.name.toLowerCase().includes(keyword) || p.code.toLowerCase().includes(keyword);
        return matchCategory && matchSearch;
    }).forEach(product => {
        const card = document.createElement("div");
        card.className = "product-card" + (cart.some(c => c.id === product.id) ? " selected" : "");
        card.dataset.id = product.id;
        const imageHtml = product.image 
            ? `<img src="${baseUrl}uploads/products/${product.image}" alt="${product.name}" onerror="this.style.display=\"none\"">`
            : `<div class="d-flex align-items-center justify-content-center bg-light rounded" style="height: 100px;"><i class="bi bi-box-seam text-muted" style="font-size: 2.5rem;"></i></div>`;
        card.innerHTML = `
            ${imageHtml}
            <div class="product-name">${product.name}</div>
            <div class="product-price">${formatCurrency(product.price)}</div>
            <div class="product-stock">Stok: ${product.stock} ${product.unit}</div>
        `;
        card.addEventListener("click", () => addToCart(product));
        productGrid.appendChild(card);
    });
}

function addToCart(product) {
    if (product.stock <= 0) {
        alert("Stok habis!");
        return;
    }
    
    const existing = cart.find(item => item.id === product.id);
    if (existing) {
        if (existing.quantity >= product.stock) {
            alert("Stok tidak mencukupi!");
            return;
        }
        existing.quantity++;
    } else {
        cart.push({
            id: product.id,
            code: product.code,
            name: product.name,
            price: product.price,
            quantity: 1,
            stock: product.stock,
            image: product.image
        });
    }
    updateCart();
    renderProducts();
}

function updateCart() {
    if (cart.length === 0) {
        cartItems.innerHTML = `<div class="text-center text-muted py-5" id="emptyCart"><i class="bi bi-cart-x" style="font-size: 2.5rem;"></i><p class="mt-2 mb-0">Keranjang kosong</p><small>Klik produk untuk menambah ke keranjang</small></div>`;
        checkoutBtn.disabled = true;
        customerInfoEl.style.display = "none";
    } else {
        customerInfoEl.style.display = "flex";
        checkoutBtn.disabled = false;
        let html = "";
        cart.forEach((item, index) => {
            const imageHtml = item.image
                ? `<img src="${baseUrl}uploads/products/${item.image}" alt="${item.name}" class="cart-item-image" onerror="this.style.display=\"none\"">`
                : `<div class="cart-item-image bg-light d-flex align-items-center justify-content-center"><i class="bi bi-box-seam text-muted"></i></div>`;
            html += `
                <div class="cart-item" data-index="${index}">
                    ${imageHtml}
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">${formatCurrency(item.price)} x ${item.quantity}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button class="qty-btn" onclick="updateQty(${index}, -1)"><i class="bi bi-dash"></i></button>
                        <span class="qty-value">${item.quantity}</span>
                        <button class="qty-btn" onclick="updateQty(${index}, 1)"><i class="bi bi-plus"></i></button>
                    </div>
                    <div class="fw-bold" style="min-width: 80px; text-align: right;">${formatCurrency(item.price * item.quantity)}</div>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})"><i class="bi bi-trash"></i></button>
                </div>
            `;
        });
        cartItems.innerHTML = html;
    }
    calculateTotals();
}

function updateQty(index, delta) {
    const item = cart[index];
    const newQty = item.quantity + delta;
    if (newQty <= 0) {
        removeFromCart(index);
        return;
    }
    if (newQty > item.stock) {
        alert("Stok tidak mencukupi!");
        return;
    }
    item.quantity = newQty;
    updateCart();
}

function removeFromCart(index) {
    cart.splice(index, 1);
    updateCart();
    renderProducts();
}

function calculateTotals() {
    const subtotal = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
    
    const discountType = discountTypeEl.value;
    const discountValue = parseFloat(discountValueEl.value) || 0;
    let discountAmount = 0;
    if (discountType === "percent") {
        discountAmount = subtotal * (discountValue / 100);
    } else {
        discountAmount = discountValue;
    }
    discountAmount = Math.min(discountAmount, subtotal);
    
    const taxableAmount = subtotal - discountAmount;
    
    const taxType = taxTypeEl.value;
    const taxValue = parseFloat(taxValueEl.value) || 0;
    let taxAmount = 0;
    if (taxType === "percent") {
        taxAmount = taxableAmount * (taxValue / 100);
    } else {
        taxAmount = taxValue;
    }
    
    const total = taxableAmount + taxAmount;
    
    subtotalEl.textContent = formatCurrency(subtotal);
    discountAmountEl.textContent = "-" + formatCurrency(discountAmount);
    taxAmountEl.textContent = "+" + formatCurrency(taxAmount);
    grandTotalEl.textContent = formatCurrency(total);
    
    // Update checkout button
    const paidAmount = parseFloat(paidAmountEl.value) || 0;
    const paymentMethod = paymentMethodEl.value;
    
    if (paymentMethod === "cash") {
        cashPaymentEl.style.display = "block";
        checkoutBtn.disabled = paidAmount < total;
        changeAmountEl.textContent = formatCurrency(Math.max(0, paidAmount - total));
    } else {
        cashPaymentEl.style.display = "none";
        checkoutBtn.disabled = cart.length === 0;
    }
    
    // Modal
    modalTotalEl.textContent = formatCurrency(total);
    modalPaidAmountEl.value = total;
    modalChangeEl.textContent = formatCurrency(0);
}

function clearCart() {
    cart = [];
    updateCart();
    renderProducts();
    discountValueEl.value = 0;
    taxValueEl.value = 0;
    paidAmountEl.value = "";
    customerNameEl.value = "";
    customerPhoneEl.value = "";
}

// Event listeners
searchInput.addEventListener("input", debounce(renderProducts, 300));

categoryTabs.addEventListener("click", (e) => {
    if (e.target.classList.contains("category-tab")) {
        document.querySelectorAll(".category-tab").forEach(btn => btn.classList.remove("active"));
        e.target.classList.add("active");
        currentCategory = e.target.dataset.category;
        renderProducts();
    }
});

discountTypeEl.addEventListener("change", calculateTotals);
discountValueEl.addEventListener("input", calculateTotals);
taxTypeEl.addEventListener("change", calculateTotals);
taxValueEl.addEventListener("input", calculateTotals);
paymentMethodEl.addEventListener("change", calculateTotals);
paidAmountEl.addEventListener("input", calculateTotals);

clearCartBtn.addEventListener("click", clearCart);

checkoutBtn.addEventListener("click", () => {
    const paymentMethod = paymentMethodEl.value;
    if (paymentMethod === "cash") {
        const total = parseCurrency(grandTotalEl.textContent);
        const paid = parseFloat(paidAmountEl.value) || 0;
        if (paid < total) {
            alert("Jumlah bayar tidak mencukupi!");
            return;
        }
        new bootstrap.Modal(document.getElementById("paymentModal")).show();
    } else {
        processPayment();
    }
});

modalPaidAmountEl.addEventListener("input", () => {
    const total = parseCurrency(modalTotalEl.textContent);
    const paid = parseFloat(modalPaidAmountEl.value) || 0;
    modalChangeEl.textContent = formatCurrency(Math.max(0, paid - total));
});

confirmPaymentBtn.addEventListener("click", () => {
    const total = parseCurrency(modalTotalEl.textContent);
    const paid = parseFloat(modalPaidAmountEl.value) || 0;
    if (paid < total) {
        alert("Jumlah bayar tidak mencukupi!");
        return;
    }
    paidAmountEl.value = paid;
    bootstrap.Modal.getInstance(document.getElementById("paymentModal")).hide();
    processPayment();
});

function processPayment() {
    const data = {
        items: cart.map(item => ({
            id: item.id,
            code: item.code,
            name: item.name,
            price: item.price,
            quantity: item.quantity
        })),
        customer_name: customerNameEl.value || null,
        customer_phone: customerPhoneEl.value || null,
        discount_type: discountTypeEl.value,
        discount_value: parseFloat(discountValueEl.value) || 0,
        tax_type: taxTypeEl.value,
        tax_value: parseFloat(taxValueEl.value) || 0,
        paid_amount: parseFloat(paidAmountEl.value) || parseCurrency(grandTotalEl.textContent),
        payment_method: paymentMethodEl.value,
        notes: ""
    };
    
    checkoutBtn.disabled = true;
    checkoutBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Memproses...`;
    
    fetch("<?= base_url("pos/process-sale") ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-Requested-With": "XMLHttpRequest"
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            alert("Transaksi berhasil! Invoice: " + res.invoice_number);
            clearCart();
            // Optional: print invoice
            // window.open("<?= base_url("transactions/print/") ?>" + res.transaction_id, "_blank");
        } else {
            alert("Error: " + res.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Terjadi kesalahan saat memproses transaksi");
    })
    .finally(() => {
        checkoutBtn.disabled = false;
        checkoutBtn.innerHTML = `<i class="bi bi-check-circle me-2"></i>Bayar`;
    });
}

function debounce(func, wait) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

// Initial render
renderProducts();
</script>
<?= $this->endSection() ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= esc($transaction['invoice_number']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: "Inter", sans-serif; }
        body { font-size: 12px; padding: 20px; }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
        .invoice-header { text-align: center; margin-bottom: 20px; }
        .invoice-header h2 { font-size: 24px; font-weight: 700; margin: 0; color: #4361ee; }
        .invoice-header p { margin: 4px 0; font-size: 11px; color: #64748b; }
        .invoice-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 11px; }
        .invoice-info dt { color: #64748b; }
        .invoice-info dd { margin: 0; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        th { background: #f1f5f9; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: #475569; }
        .text-end { text-align: right; }
        .totals { margin-top: 16px; font-size: 11px; }
        .totals dl { display: flex; justify-content: space-between; margin: 4px 0; }
        .totals dt { color: #64748b; }
        .totals dd { margin: 0; }
        .totals .total-row { border-top: 2px solid #4361ee; padding-top: 8px; margin-top: 8px; font-weight: 700; font-size: 13px; color: #4361ee; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #94a3b8; }
    </style>
</head>
<body>
    <div class="no-print text-center mb-3">
        <button class="btn btn-primary btn-sm" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
        <a href="<?= base_url('transactions') ?>" class="btn btn-secondary btn-sm ms-2">Kembali</a>
    </div>

    <div class="invoice-header">
        <h2>KASIR CI4</h2>
        <p>Jl. Contoh Alamat No. 123, Kota Anda</p>
        <p>Telp: 0812-3456-7890 | Email: kasir@example.com</p>
    </div>

    <div class="invoice-info">
        <dl>
            <dt>Invoice</dt>
            <dd><?= esc($transaction['invoice_number']) ?></dd>
            <dt>Tanggal</dt>
            <dd><?= date('d M Y H:i', strtotime($transaction['created_at'])) ?></dd>
            <dt>Kasir</dt>
            <dd><?= esc($transaction['full_name'] ?? $transaction['username']) ?></dd>
        </dl>
        <dl class="text-end">
            <?php if ($transaction['customer_name']): ?>
            <dt>Pelanggan</dt>
            <dd><?= esc($transaction['customer_name']) ?></dd>
            <?php if ($transaction['customer_phone']): ?>
            <dt>Telp</dt>
            <dd><?= esc($transaction['customer_phone']) ?></dd>
            <?php endif; ?>
            <?php endif; ?>
        </dl>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Produk</th>
                <th style="width: 15%;" class="text-end">Harga</th>
                <th style="width: 10%;" class="text-end">Qty</th>
                <th style="width: 25%;" class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transaction['items'] as $item): ?>
            <tr>
                <td>
                    <strong><?= esc($item['product_name']) ?></strong>
                    <br><small class="text-muted"><?= esc($item['product_code']) ?></small>
                </td>
                <td class="text-end"><?= formatCurrency($item['price']) ?></td>
                <td class="text-end"><?= $item['quantity'] ?></td>
                <td class="text-end"><?= formatCurrency($item['subtotal']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="totals">
        <dl>
            <dt>Subtotal</dt>
            <dd><?= formatCurrency($transaction['subtotal']) ?></dd>
        </dl>
        <dl>
            <dt>Diskon (<?= $transaction['discount_type'] === 'percent' ? $transaction['discount_value'] . '%' : formatCurrency($transaction['discount_value']) ?>)</dt>
            <dd class="text-danger">-<?= formatCurrency(
                $transaction['discount_type'] === 'percent' 
                    ? $transaction['subtotal'] * ($transaction['discount_value'] / 100)
                    : $transaction['discount_value']
            ) ?></dd>
        </dl>
        <dl>
            <dt>Pajak (<?= $transaction['tax_type'] === 'percent' ? $transaction['tax_value'] . '%' : formatCurrency($transaction['tax_value']) ?>)</dt>
            <dd class="text-success">+<?= formatCurrency(
                $transaction['tax_type'] === 'percent' 
                    ? ($transaction['subtotal'] - ($transaction['discount_type'] === 'percent' ? $transaction['subtotal'] * ($transaction['discount_value'] / 100) : $transaction['discount_value'])) * ($transaction['tax_value'] / 100)
                    : $transaction['tax_value']
            ) ?></dd>
        </dl>
        <dl class="total-row">
            <dt>TOTAL</dt>
            <dd><?= formatCurrency($transaction['total']) ?></dd>
        </dl>
        <dl>
            <dt>Bayar (<?= ucfirst($transaction['payment_method']) ?>)</dt>
            <dd><?= formatCurrency($transaction['paid_amount']) ?></dd>
        </dl>
        <dl>
            <dt>Kembalian</dt>
            <dd class="text-success fw-bold"><?= formatCurrency($transaction['change_amount']) ?></dd>
        </dl>
    </div>

    <div class="footer">
        <p>Terima kasih telah berbelanja!</p>
        <p>Barang yang sudah dibeli tidak dapat dikembalikan/ditukar kecuali ada kerusakan pabrik.</p>
        <p>Invoice ini dicetak otomatis oleh sistem Kasir CI4 pada <?= date('d M Y H:i') ?></p>
    </div>
</body>
</html>

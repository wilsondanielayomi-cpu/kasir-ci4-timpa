<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\TransactionModel;
use App\Models\TransactionItemModel;

class PosController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $transactionModel;
    protected $transactionItemModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->transactionModel = new TransactionModel();
        $this->transactionItemModel = new TransactionItemModel();
    }

    public function index()
    {
        $categories = $this->categoryModel->getActiveCategories();
        $products = $this->productModel->getProductsWithCategory();

        return view('pos/index', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }

    public function searchProducts()
    {
        $keyword = $this->request->getGet('q');
        $products = $this->productModel->searchProducts($keyword);
        return $this->response->setJSON($products);
    }

    public function processSale()
    {
        $data = $this->request->getJSON(true);
        
        if (!$data || empty($data['items'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Keranjang kosong']);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Create transaction
            $invoiceNumber = $this->transactionModel->generateInvoiceNumber();
            
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $discountType = $data['discount_type'] ?? 'nominal';
            $discountValue = $data['discount_value'] ?? 0;
            $taxType = $data['tax_type'] ?? 'percent';
            $taxValue = $data['tax_value'] ?? 0;

            $discountAmount = 0;
            if ($discountType === 'percent') {
                $discountAmount = $subtotal * ($discountValue / 100);
            } else {
                $discountAmount = $discountValue;
            }

            $taxableAmount = $subtotal - $discountAmount;
            $taxAmount = 0;
            if ($taxType === 'percent') {
                $taxAmount = $taxableAmount * ($taxValue / 100);
            } else {
                $taxAmount = $taxValue;
            }

            $total = $taxableAmount + $taxAmount;
            $paidAmount = $data['paid_amount'] ?? $total;
            $changeAmount = max(0, $paidAmount - $total);

            $transactionData = [
                'invoice_number' => $invoiceNumber,
                'user_id'        => session('user_id'),
                'customer_name'  => $data['customer_name'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'subtotal'       => $subtotal,
                'discount_type'  => $discountType,
                'discount_value' => $discountValue,
                'tax_type'       => $taxType,
                'tax_value'      => $taxValue,
                'total'          => $total,
                'paid_amount'    => $paidAmount,
                'change_amount'  => $changeAmount,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'status'         => 'completed',
                'notes'          => $data['notes'] ?? null,
            ];

            $transactionId = $this->transactionModel->insert($transactionData);
            if (!$transactionId) {
                throw new \Exception('Gagal menyimpan transaksi');
            }

            // Save transaction items and update stock
            foreach ($data['items'] as $item) {
                $itemData = [
                    'transaction_id' => $transactionId,
                    'product_id'     => $item['id'],
                    'product_name'   => $item['name'],
                    'product_code'   => $item['code'],
                    'price'          => $item['price'],
                    'quantity'       => $item['quantity'],
                    'subtotal'       => $item['price'] * $item['quantity'],
                ];
                
                $this->transactionItemModel->insert($itemData);
                
                // Reduce stock
                $this->productModel->reduceStock($item['id'], $item['quantity']);
            }

            $db->transCommit();

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Transaksi berhasil',
                'invoice_number' => $invoiceNumber,
                'transaction_id' => $transactionId,
                'change_amount' => $changeAmount,
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function getTransaction($id)
    {
        $transaction = $this->transactionModel->getTransactionWithItems($id);
        return $this->response->setJSON($transaction);
    }
}

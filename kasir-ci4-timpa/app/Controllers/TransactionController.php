<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class TransactionController extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        $transactions = $this->transactionModel->getTransactionsWithUser();
        return view('transactions/index', ['transactions' => $transactions]);
    }

    public function show($id)
    {
        $transaction = $this->transactionModel->getTransactionWithItems($id);
        if (!$transaction) {
            return redirect()->to('/transactions')->with('error', 'Transaksi tidak ditemukan');
        }
        return view('transactions/show', ['transaction' => $transaction]);
    }

    public function printInvoice($id)
    {
        $transaction = $this->transactionModel->getTransactionWithItems($id);
        if (!$transaction) {
            return redirect()->to('/transactions')->with('error', 'Transaksi tidak ditemukan');
        }
        return view('transactions/print', ['transaction' => $transaction]);
    }
}

<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\ProductModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $transactionModel = new TransactionModel();
        $productModel = new ProductModel();

        $stats = $transactionModel->getTodayStats();
        $lowStock = $productModel->getLowStockProducts();
        $recentTransactions = $transactionModel->getTransactionsWithUser();
        $recentTransactions = array_slice($recentTransactions, 0, 5);

        return view('dashboard/index', [
            'stats' => $stats,
            'lowStock' => $lowStock,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}

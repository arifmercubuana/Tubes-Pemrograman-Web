<?php

namespace App\Controllers;

use App\Models\TransactionModel;

class DashboardController extends BaseController
{
    protected TransactionModel $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index(): string
    {
        $userId = session()->get('user_id');

        $totalIncome  = $this->transactionModel->getTotalIncome($userId);
        $totalExpense = $this->transactionModel->getTotalExpense($userId);
        $balance      = $totalIncome - $totalExpense;

        $data = [
            'title'              => 'Dashboard',
            'total_income'       => $totalIncome,
            'total_expense'      => $totalExpense,
            'balance'            => $balance,
            'recent_transactions' => $this->transactionModel->getRecentTransactions(5, $userId),
        ];

        return view('dashboard/index', $data);
    }
}
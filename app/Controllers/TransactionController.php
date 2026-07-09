<?php

namespace App\Controllers;

use App\Models\TransactionModel;
use App\Models\CategoryModel;

class TransactionController extends BaseController
{
    protected TransactionModel $transactionModel;
    protected CategoryModel    $categoryModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
        $this->categoryModel    = new CategoryModel();
    }

    // GET /transaction
    public function index(): string
    {
        $userId = session()->get('user_id');
        $data = [
            'title'        => 'Riwayat Transaksi',
            'transactions' => $this->transactionModel->getAllWithCategory($userId),
        ];
        return view('transaction/index', $data);
    }

    // GET /transaction/create
    public function create(): string
    {
        $userId = session()->get('user_id');
        $data = [
            'title'      => 'Tambah Transaksi',
            'categories' => $this->categoryModel->getCategoriesByUser($userId),
            'validation' => \Config\Services::validation(),
        ];
        return view('transaction/create', $data);
    }

    // POST /transaction/store
    public function store()
    {
        $rules = [
            'date'        => 'required|valid_date[Y-m-d]',
            'category_id' => 'required|integer',
            'amount'      => 'required|decimal|greater_than[0]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->transactionModel->insert([
            'user_id'     => session()->get('user_id'),
            'date'        => $this->request->getPost('date'),
            'category_id' => $this->request->getPost('category_id'),
            'amount'      => $this->request->getPost('amount'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/transaction')->with('success', 'Transaksi berhasil ditambahkan!');
    }

    // GET /transaction/edit/{id}
    public function edit(int $id): string
    {
        $transaction = $this->transactionModel->getByIdWithCategory($id);
        if (!$transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }
        $userId = session()->get('user_id');
        $data = [
            'title'       => 'Edit Transaksi',
            'transaction' => $transaction,
            'categories'  => $this->categoryModel->getCategoriesByUser($userId),
            'validation'  => \Config\Services::validation(),
        ];
        return view('transaction/edit', $data);
    }

    // POST /transaction/update/{id}
    public function update(int $id)
    {
        $transaction = $this->transactionModel->find($id);
        if (!$transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }

        $rules = [
            'date'        => 'required|valid_date[Y-m-d]',
            'category_id' => 'required|integer',
            'amount'      => 'required|decimal|greater_than[0]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->transactionModel->update($id, [
            'date'        => $this->request->getPost('date'),
            'category_id' => $this->request->getPost('category_id'),
            'amount'      => $this->request->getPost('amount'),
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/transaction')->with('success', 'Transaksi berhasil diperbarui!');
    }

    // GET /transaction/delete/{id}
    public function delete(int $id)
    {
        $transaction = $this->transactionModel->find($id);
        if (!$transaction) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Transaksi dengan ID $id tidak ditemukan.");
        }
        $this->transactionModel->delete($id);
        return redirect()->to('/transaction')->with('success', 'Transaksi berhasil dihapus!');
    }
}
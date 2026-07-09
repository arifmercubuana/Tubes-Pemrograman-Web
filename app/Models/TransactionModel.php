<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['date', 'category_id', 'amount', 'description', 'user_id'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'date' => 'required|valid_date',
        'category_id' => 'required|integer',
        'amount' => 'required|decimal|greater_than[0]',
        'description' => 'permit_empty|max_length[500]',
    ];

    // ----------------------------------------------------------------
    // Method Kustom (menggunakan JOIN)
    // ----------------------------------------------------------------

    /**
     * Ambil semua transaksi beserta nama & tipe kategorinya (JOIN).
     * Digunakan untuk menampilkan tabel riwayat transaksi.
     * Filter berdasarkan user_id.
     */
    public function getAllWithCategory(?int $userId = null): array
    {
        $builder = $this->db->table($this->table . ' t')
            ->select('t.id, t.date, t.amount, t.description, c.name AS category_name, c.type AS category_type')
            ->join('categories c', 'c.id = t.category_id')
            ->orderBy('t.date', 'DESC');

        if ($userId !== null) {
            $builder->where('t.user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Ambil satu transaksi beserta data kategorinya (JOIN).
     * Digunakan untuk form Edit.
     */
    public function getByIdWithCategory(int $id): ?array
    {
        return $this->db->table($this->table . ' t')
            ->select('t.*, c.name AS category_name, c.type AS category_type')
            ->join('categories c', 'c.id = t.category_id')
            ->where('t.id', $id)
            ->get()
            ->getRowArray();
    }

    /**
     * Hitung total pemasukan (income) untuk Dashboard.
     * Filter berdasarkan user_id.
     */
    public function getTotalIncome(?int $userId = null): float
    {
        $builder = $this->db->table($this->table . ' t')
            ->selectSum('t.amount', 'total')
            ->join('categories c', 'c.id = t.category_id')
            ->where('c.type', 'income');

        if ($userId !== null) {
            $builder->where('t.user_id', $userId);
        }

        $result = $builder->get()->getRowArray();
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Hitung total pengeluaran (expense) untuk Dashboard.
     * Filter berdasarkan user_id.
     */
    public function getTotalExpense(?int $userId = null): float
    {
        $builder = $this->db->table($this->table . ' t')
            ->selectSum('t.amount', 'total')
            ->join('categories c', 'c.id = t.category_id')
            ->where('c.type', 'expense');

        if ($userId !== null) {
            $builder->where('t.user_id', $userId);
        }

        $result = $builder->get()->getRowArray();
        return (float) ($result['total'] ?? 0);
    }

    /**
     * Ambil 5 transaksi terakhir untuk ringkasan Dashboard.
     * Filter berdasarkan user_id.
     */
    public function getRecentTransactions(int $limit = 5, ?int $userId = null): array
    {
        $builder = $this->db->table($this->table . ' t')
            ->select('t.date, t.amount, t.description, c.name AS category_name, c.type AS category_type')
            ->join('categories c', 'c.id = t.category_id')
            ->orderBy('t.date', 'DESC')
            ->limit($limit);

        if ($userId !== null) {
            $builder->where('t.user_id', $userId);
        }

        return $builder->get()->getResultArray();
    }
}
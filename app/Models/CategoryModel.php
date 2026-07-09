<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['name', 'type', 'user_id'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'name' => 'required|max_length[50]',
        'type' => 'required|in_list[income,expense]',
    ];

    protected $validationMessages = [
        'type' => [
            'in_list' => 'Tipe kategori harus "income" atau "expense".',
        ],
    ];

    // ----------------------------------------------------------------
    // Method Kustom
    // ----------------------------------------------------------------

    /**
     * Ambil semua kategori bertipe 'income'.
     * Filter berdasarkan user_id (kategori milik user atau global tanpa user_id).
     */
    public function getIncomeCategories(?int $userId = null): array
    {
        $builder = $this->where('type', 'income');
        if ($userId !== null) {
            $builder = $this->groupStart()
                ->where('user_id', $userId)
                ->orWhere('user_id', null)
                ->groupEnd()
                ->where('type', 'income');
        }
        return $builder->findAll();
    }

    /**
     * Ambil semua kategori bertipe 'expense'.
     * Filter berdasarkan user_id (kategori milik user atau global tanpa user_id).
     */
    public function getExpenseCategories(?int $userId = null): array
    {
        $builder = $this->where('type', 'expense');
        if ($userId !== null) {
            $builder = $this->groupStart()
                ->where('user_id', $userId)
                ->orWhere('user_id', null)
                ->groupEnd()
                ->where('type', 'expense');
        }
        return $builder->findAll();
    }

    /**
     * Ambil semua kategori milik user tertentu (atau global tanpa user_id).
     */
    public function getCategoriesByUser(?int $userId = null): array
    {
        if ($userId !== null) {
            return $this->groupStart()
                ->where('user_id', $userId)
                ->orWhere('user_id', null)
                ->groupEnd()
                ->orderBy('type', 'ASC')
                ->findAll();
        }
        return $this->orderBy('type', 'ASC')->findAll();
    }
}
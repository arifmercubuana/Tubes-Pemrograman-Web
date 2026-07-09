<?php
namespace App\Models;
use CodeIgniter\Model;
class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['username', 'password', 'name', 'role'];
    protected $useTimestamps = false;
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
        'password' => 'required|min_length[6]',
        'name' => 'required|max_length[100]',
    ];
    protected $validationMessages = [
        'username' => [
            'is_unique' => 'Username sudah digunakan, pilih username lain.',
        ],
    ];
    // Method kustom: Cari user berdasarkan username (untuk login)
    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}
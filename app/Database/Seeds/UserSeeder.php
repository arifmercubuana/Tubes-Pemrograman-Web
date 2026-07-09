<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'name'     => 'Administrator',
            'role'     => 'admin',
        ];
        $this->db->table('users')->insert($data);
        echo "✅ User admin berhasil dibuat.\n";
        echo "   Username : admin\n";
        echo "   Password : password\n";
    }
}
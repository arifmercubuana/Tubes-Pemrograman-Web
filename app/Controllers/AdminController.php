<?php
namespace App\Controllers;
use App\Models\UserModel;
class AdminController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // GET /admin/users
    public function index(): string
    {
        $data = [
            'title' => 'Manajemen User',
            'users' => $this->userModel->orderBy('id', 'ASC')->findAll(),
        ];
        return view('admin/user/index', $data);
    }

    // GET /admin/users/create
    public function create(): string
    {
        $data = [
            'title'      => 'Tambah User',
            'validation' => \Config\Services::validation(),
        ];
        return view('admin/user/create', $data);
    }

    // POST /admin/users/store
    public function store()
    {
        $rules = [
            'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'name'             => 'required|max_length[100]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[admin,user]',
        ];

        $messages = [
            'username' => [
                'is_unique' => 'Username sudah digunakan, pilih username lain.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'name'     => $this->request->getPost('name'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/admin/users')->with('success', 'User berhasil ditambahkan!');
    }

    // GET /admin/users/edit/{id}
    public function edit(int $id): string
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }
        $data = [
            'title'      => 'Edit User',
            'user'       => $user,
            'validation' => \Config\Services::validation(),
        ];
        return view('admin/user/edit', $data);
    }

    // POST /admin/users/update/{id}
    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        $usernameRule = 'required|min_length[3]|max_length[50]';
        if ($this->request->getPost('username') !== $user['username']) {
            $usernameRule .= '|is_unique[users.username]';
        }

        $rules = [
            'username' => $usernameRule,
            'name'     => 'required|max_length[100]',
            'role'     => 'required|in_list[admin,user]',
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $rules['password']         = 'min_length[6]';
            $rules['password_confirm'] = 'matches[password]';
        }

        $messages = [
            'username' => [
                'is_unique' => 'Username sudah digunakan, pilih username lain.',
            ],
            'password_confirm' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'name'     => $this->request->getPost('name'),
            'role'     => $this->request->getPost('role'),
        ];

        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $updateData);
        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui!');
    }

    // GET /admin/users/delete/{id}
    public function delete(int $id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        // Cegah admin menghapus diri sendiri
        if ($user['id'] == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus!');
    }
}
<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    // GET /login
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    // POST /login
    public function login()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            session()->setFlashdata('error', 'Username dan password wajib diisi!');
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            session()->setFlashdata('error', 'Username atau password salah!');
            return redirect()->to('/login');
        }

        // Simpan data ke session
        session()->set('user_id',   $user['id']);
        session()->set('username',  $user['username']);
        session()->set('name',      $user['name']);
        session()->set('role',      $user['role'] ?? 'user');
        session()->set('logged_in', true);

        return redirect()->to('/dashboard');
    }

    // GET /register
    public function registerForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    // POST /register
    public function register()
    {
        $username        = $this->request->getPost('username');
        $name            = $this->request->getPost('name');
        $password        = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('password_confirm');

        $errors = [];

        if (empty($username) || strlen($username) < 3) {
            $errors[] = 'Username wajib diisi (minimal 3 karakter).';
        }
        if (empty($name)) {
            $errors[] = 'Nama lengkap wajib diisi.';
        }
        if (empty($password) || strlen($password) < 6) {
            $errors[] = 'Password wajib diisi (minimal 6 karakter).';
        }
        if ($password !== $confirmPassword) {
            $errors[] = 'Konfirmasi password tidak cocok.';
        }

        $userModel = new UserModel();
        if (!empty($username) && $userModel->findByUsername($username)) {
            $errors[] = 'Username sudah digunakan, pilih username lain.';
        }

        if (!empty($errors)) {
            session()->setFlashdata('errors', $errors);
            return redirect()->back()->withInput();
        }

        $userModel->insert([
            'username' => $username,
            'name'     => $name,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        ]);

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    }

    // GET /logout
    public function logout()
    {
        session()->destroy();
        session()->setFlashdata('success', 'Anda berhasil logout.');
        return redirect()->to('/login');
    }
}
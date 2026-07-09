<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    // GET /category
    public function index(): string
    {
        $userId = session()->get('user_id');
        $data = [
            'title'      => 'Master Kategori',
            'categories' => $this->categoryModel->getCategoriesByUser($userId),
        ];
        return view('category/index', $data);
    }

    // GET /category/create
    public function create(): string
    {
        $data = [
            'title'      => 'Tambah Kategori',
            'validation' => \Config\Services::validation(),
        ];
        return view('category/create', $data);
    }

    // POST /category/store
    public function store()
    {
        $rules = [
            'name' => 'required|max_length[50]',
            'type' => 'required|in_list[income,expense]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->insert([
            'user_id' => session()->get('user_id'),
            'name'    => $this->request->getPost('name'),
            'type'    => $this->request->getPost('type'),
        ]);

        return redirect()->to('/category')->with('success', 'Kategori berhasil ditambahkan!');
    }

    // GET /category/edit/{id}
    public function edit(int $id): string
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kategori dengan ID $id tidak ditemukan.");
        }
        $data = [
            'title'      => 'Edit Kategori',
            'category'   => $category,
            'validation' => \Config\Services::validation(),
        ];
        return view('category/edit', $data);
    }

    // POST /category/update/{id}
    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kategori dengan ID $id tidak ditemukan.");
        }

        $rules = [
            'name' => 'required|max_length[50]',
            'type' => 'required|in_list[income,expense]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->to('/category')->with('success', 'Kategori berhasil diperbarui!');
    }

    // GET /category/delete/{id}
    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kategori dengan ID $id tidak ditemukan.");
        }
        $this->categoryModel->delete($id);
        return redirect()->to('/category')->with('success', 'Kategori berhasil dihapus!');
    }
}
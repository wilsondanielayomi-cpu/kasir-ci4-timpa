<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $categories = $this->categoryModel->orderBy('name', 'ASC')->findAll();
        return view('categories/index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('categories/create');
    }

    public function store()
    {
        $data = $this->request->getPost();
        if ($this->categoryModel->save($data)) {
            return redirect()->to('/categories')->with('success', 'Kategori berhasil ditambahkan');
        }
        return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Kategori tidak ditemukan');
        }
        return view('categories/edit', ['category' => $category]);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Kategori tidak ditemukan');
        }

        $data = $this->request->getPost();
        if ($this->categoryModel->update($id, $data)) {
            return redirect()->to('/categories')->with('success', 'Kategori berhasil diupdate');
        }
        return redirect()->back()->withInput()->with('errors', $this->categoryModel->errors());
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        if ($category) {
            $this->categoryModel->delete($id);
            return redirect()->to('/categories')->with('success', 'Kategori berhasil dihapus');
        }
        return redirect()->to('/categories')->with('error', 'Kategori tidak ditemukan');
    }
}

<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel();
    }

    public function index()
    {
        return view('categories/index', ['title' => 'Kategori', 'rows' => $this->categories->withProductCount()]);
    }

    public function create()
    {
        return view('categories/form', ['title' => 'Tambah Kategori', 'category' => null]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(null))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->categories->insert($this->payload());

        return redirect()->to('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('categories/form', ['title' => 'Edit Kategori', 'category' => $this->find($id)]);
    }

    public function update(int $id)
    {
        $this->find($id);
        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->categories->update($id, $this->payload());

        return redirect()->to('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $cat = $this->find($id);
        // produk di kategori ini dipindah menjadi "tanpa kategori"
        db_connect()->table('products')->where('category_id', $id)->update(['category_id' => null]);
        $this->categories->delete($id);

        return redirect()->to('/categories')->with('success', 'Kategori "' . $cat['name'] . '" dihapus.');
    }

    private function find(int $id): array
    {
        $c = $this->categories->find($id);
        if (! $c) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $c;
    }

    private function rules(?int $id): array
    {
        $unique = $id ? "is_unique[categories.name,id,{$id}]" : 'is_unique[categories.name]';

        return [
            'name'        => "required|max_length[100]|{$unique}",
            'description' => 'permit_empty|max_length[500]',
        ];
    }

    private function payload(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')) ?: null,
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];
    }
}

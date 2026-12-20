<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $products = $this->productModel->getProductsWithCategory();
        $categories = $this->categoryModel->getActiveCategories();

        return view('products/index', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = $this->categoryModel->getActiveCategories();
        return view('products/create', ['categories' => $categories]);
    }

    public function store()
    {
        $data = $this->request->getPost();
        
        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/products', $newName);
            $data['image'] = $newName;
        }

        if ($this->productModel->save($data)) {
            return redirect()->to('/products')->with('success', 'Produk berhasil ditambahkan');
        }

        return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
        }

        $categories = $this->categoryModel->getActiveCategories();
        return view('products/edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
        }

        $data = $this->request->getPost();
        
        // Handle image upload
        $image = $this->request->getFile('image');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            // Delete old image
            if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/products/' . $product['image'])) {
                unlink(ROOTPATH . 'public/uploads/products/' . $product['image']);
            }
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/uploads/products', $newName);
            $data['image'] = $newName;
        }

        if ($this->productModel->update($id, $data)) {
            return redirect()->to('/products')->with('success', 'Produk berhasil diupdate');
        }

        return redirect()->back()->withInput()->with('errors', $this->productModel->errors());
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if ($product) {
            if ($product['image'] && file_exists(ROOTPATH . 'public/uploads/products/' . $product['image'])) {
                unlink(ROOTPATH . 'public/uploads/products/' . $product['image']);
            }
            $this->productModel->delete($id);
            return redirect()->to('/products')->with('success', 'Produk berhasil dihapus');
        }
        return redirect()->to('/products')->with('error', 'Produk tidak ditemukan');
    }

    public function lowStock()
    {
        $products = $this->productModel->getLowStockProducts();
        return view('products/low_stock', ['products' => $products]);
    }
}

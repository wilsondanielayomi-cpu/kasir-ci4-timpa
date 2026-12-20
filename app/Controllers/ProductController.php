<?php

namespace App\Controllers;

use App\Libraries\SaleService;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\StockLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    private const IMAGE_RULE = 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';

    private ProductModel $products;

    public function __construct()
    {
        $this->products = new ProductModel();
    }

    public function index()
    {
        $f = [
            'q'           => trim((string) $this->request->getGet('q')),
            'category_id' => (int) $this->request->getGet('category_id'),
            'stock'       => (string) $this->request->getGet('stock'),
            'status'      => (string) $this->request->getGet('status'),
        ];

        $rows = $this->products->listing($f)->paginate(15);

        return view('products/index', [
            'title'      => 'Produk',
            'rows'       => $rows,
            'pager'      => $this->products->pager,
            'f'          => $f,
            'categories' => (new CategoryModel())->activeList(),
        ]);
    }

    public function lowStock()
    {
        return redirect()->to('/products?stock=low');
    }

    public function create()
    {
        return view('products/form', [
            'title'      => 'Tambah Produk',
            'product'    => null,
            'categories' => (new CategoryModel())->activeList(),
        ]);
    }

    public function store()
    {
        $rules = $this->rules(null) + ['stock' => 'permit_empty|is_natural'];
        if (! $this->validate($rules) || ! $this->checkImage()) {
            return $this->backWithErrors();
        }

        $image = $this->saveImage();
        $stock = (int) $this->request->getPost('stock');
        $code  = trim((string) $this->request->getPost('code')) ?: $this->products->generateCode();

        $id = $this->products->insert($this->payload() + [
            'code' => $code, 'stock' => $stock, 'image' => $image,
        ]);

        if ($stock > 0) {
            db_connect()->table('stock_logs')->insert([
                'product_id' => $id, 'user_id' => (int) session('user_id'), 'type' => 'initial',
                'quantity' => $stock, 'stock_before' => 0, 'stock_after' => $stock,
                'note' => 'Stok awal', 'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/products')->with('success', 'Produk "' . $this->request->getPost('name') . '" berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $product = $this->find($id);

        return view('products/form', [
            'title'      => 'Edit Produk',
            'product'    => $product,
            'categories' => (new CategoryModel())->activeList(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->find($id);
        if (! $this->validate($this->rules($id)) || ! $this->checkImage()) {
            return $this->backWithErrors();
        }

        $data = $this->payload() + ['code' => trim((string) $this->request->getPost('code')) ?: $product['code']];

        $new = $this->saveImage();
        if ($new) {
            $this->deleteImage($product['image']);
            $data['image'] = $new;
        } elseif ($this->request->getPost('remove_image')) {
            $this->deleteImage($product['image']);
            $data['image'] = null;
        }

        $this->products->update($id, $data);

        return redirect()->to('/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $product = $this->find($id);
        $this->products->delete($id); // soft delete: riwayat transaksi tetap aman

        return redirect()->to('/products')->with('success', 'Produk "' . $product['name'] . '" dihapus.');
    }

    public function stock(int $id)
    {
        return view('products/stock', [
            'title'   => 'Atur Stok',
            'product' => $this->find($id),
            'logs'    => (new StockLogModel())->forProduct($id, 20),
        ]);
    }

    public function stockUpdate(int $id)
    {
        $this->find($id);
        if (! $this->validate([
            'mode' => 'required|in_list[in,out,set]',
            'qty'  => 'required|is_natural',
            'note' => 'permit_empty|max_length[255]',
        ])) {
            return $this->backWithErrors();
        }

        $res = (new SaleService())->adjustStock(
            $id,
            (int) session('user_id'),
            (string) $this->request->getPost('mode'),
            (int) $this->request->getPost('qty'),
            (string) $this->request->getPost('note')
        );
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        return redirect()->to('/products/stock/' . $id)->with(
            'success',
            'Stok "' . $res['name'] . '" berubah dari ' . $res['before'] . ' menjadi ' . $res['after'] . '.'
        );
    }

    // ---------------------------------------------------------------
    private function find(int $id): array
    {
        $p = $this->products->find($id);
        if (! $p) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return $p;
    }

    private function rules(?int $id): array
    {
        $unique = $id ? "is_unique[products.code,id,{$id}]" : 'is_unique[products.code]';

        return [
            'name'        => 'required|max_length[150]',
            'code'        => "permit_empty|max_length[50]|{$unique}",
            'category_id' => 'permit_empty|is_natural_no_zero',
            'price'       => 'required|numeric|greater_than_equal_to[0]',
            'cost_price'  => 'permit_empty|numeric|greater_than_equal_to[0]',
            'min_stock'   => 'permit_empty|is_natural',
            'unit'        => 'permit_empty|max_length[20]',
        ];
    }

    private function payload(): array
    {
        $r = $this->request;

        return [
            'name'        => trim((string) $r->getPost('name')),
            'category_id' => $r->getPost('category_id') ?: null,
            'description' => trim((string) $r->getPost('description')) ?: null,
            'price'       => (float) $r->getPost('price'),
            'cost_price'  => (float) $r->getPost('cost_price'),
            'min_stock'   => (int) ($r->getPost('min_stock') !== '' && $r->getPost('min_stock') !== null ? $r->getPost('min_stock') : 5),
            'unit'        => trim((string) $r->getPost('unit')) ?: 'pcs',
            'is_active'   => $r->getPost('is_active') ? 1 : 0,
        ];
    }

    private function checkImage(): bool
    {
        $file = $this->request->getFile('image');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return true;
        }

        return $this->validate(['image' => self::IMAGE_RULE]);
    }

    private function saveImage(): ?string
    {
        $file = $this->request->getFile('image');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $dir = FCPATH . 'uploads/products';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $name = $file->getRandomName();
        $file->move($dir, $name);

        return $name;
    }

    private function deleteImage(?string $name): void
    {
        if ($name && is_file(FCPATH . 'uploads/products/' . basename($name))) {
            @unlink(FCPATH . 'uploads/products/' . basename($name));
        }
    }

    private function backWithErrors()
    {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
}

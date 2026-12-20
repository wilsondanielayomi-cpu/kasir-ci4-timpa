<?php

namespace App\Controllers;

use App\Libraries\SaleService;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use App\Models\SettingModel;

class PosController extends BaseController
{
    public function index()
    {
        $settings = new SettingModel();

        $products = array_map(static function (array $p): array {
            return [
                'id'          => (int) $p['id'],
                'category_id' => $p['category_id'] ? (int) $p['category_id'] : null,
                'code'        => (string) $p['code'],
                'name'        => $p['name'],
                'price'       => (float) $p['price'],
                'stock'       => (int) $p['stock'],
                'unit'        => $p['unit'] ?: 'pcs',
                'image'       => $p['image'] ? base_url('uploads/products/' . $p['image']) : null,
                'color'       => product_color((string) $p['name']),
            ];
        }, (new ProductModel())->forPos());

        return view('pos/index', [
            'title'      => 'Kasir',
            'products'   => $products,
            'categories' => (new CategoryModel())->activeList(),
            'taxPercent' => (float) $settings->get('tax_percent', '0'),
            'autoPrint'  => $settings->get('receipt_auto_print', '0') === '1',
            'paper'      => $settings->get('receipt_paper', '80'),
            'fullWidth'  => true,
        ]);
    }

    public function checkout()
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'Permintaan tidak valid.']);
        }

        $result = (new SaleService())->checkout((int) session('user_id'), $payload);
        if (! $result['ok']) {
            return $this->response->setStatusCode(422)->setJSON($result);
        }
        $result['receipt_url'] = base_url('transactions/receipt/' . $result['id']);

        return $this->response->setJSON($result);
    }
}

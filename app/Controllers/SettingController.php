<?php

namespace App\Controllers;

use App\Models\SettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        return view('settings/index', ['title' => 'Pengaturan Toko', 's' => (new SettingModel())->allWithDefaults()]);
    }

    public function save()
    {
        if (! $this->validate([
            'store_name'     => 'required|max_length[100]',
            'store_address'  => 'permit_empty|max_length[255]',
            'store_phone'    => 'permit_empty|max_length[40]',
            'receipt_footer' => 'permit_empty|max_length[255]',
            'receipt_note'   => 'permit_empty|max_length[255]',
            'receipt_paper'  => 'required|in_list[58,80,a4]',
            'tax_percent'    => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[100]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $p = $this->request->getPost();
        (new SettingModel())->setMany([
            'store_name'         => trim($p['store_name']),
            'store_address'      => trim((string) ($p['store_address'] ?? '')),
            'store_phone'        => trim((string) ($p['store_phone'] ?? '')),
            'receipt_footer'     => trim((string) ($p['receipt_footer'] ?? '')),
            'receipt_note'       => trim((string) ($p['receipt_note'] ?? '')),
            'receipt_paper'      => $p['receipt_paper'],
            'receipt_auto_print' => ! empty($p['receipt_auto_print']) ? '1' : '0',
            'tax_percent'        => (string) (float) $p['tax_percent'],
        ]);

        return redirect()->to('/settings')->with('success', 'Pengaturan toko disimpan.');
    }
}

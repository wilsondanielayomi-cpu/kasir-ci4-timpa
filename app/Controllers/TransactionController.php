<?php

namespace App\Controllers;

use App\Libraries\SaleService;
use App\Models\SettingModel;
use App\Models\TransactionItemModel;
use App\Models\TransactionModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class TransactionController extends BaseController
{
    public function index()
    {
        $get = $this->request->getGet();
        $f   = [
            'q'       => trim((string) ($get['q'] ?? '')),
            'status'  => (string) ($get['status'] ?? ''),
            'payment' => (string) ($get['payment'] ?? ''),
            'from'    => $this->validDate($get['from'] ?? ''),
            'to'      => $this->validDate($get['to'] ?? ''),
            'user_id' => is_admin() ? (int) ($get['user_id'] ?? 0) : (int) session('user_id'),
        ];

        $model = new TransactionModel();
        $rows  = $model->listing($f)->paginate(20);

        return view('transactions/index', [
            'title'    => 'Riwayat Transaksi',
            'rows'     => $rows,
            'pager'    => $model->pager,
            'f'        => $f,
            'sum'      => (new TransactionModel())->summary($f),
            'cashiers' => is_admin() ? model(UserModel::class)->orderBy('full_name')->findAll() : [],
        ]);
    }

    public function show(int $id)
    {
        $trx = $this->load($id);

        return view('transactions/show', [
            'title' => 'Detail ' . $trx['invoice_number'],
            'trx'   => $trx,
            'items' => (new TransactionItemModel())->forTransaction($id),
        ]);
    }

    /** Struk / nota. ?f=58 | 80 | a4   &autoprint=1 */
    public function receipt(int $id)
    {
        $trx      = $this->load($id);
        $settings = (new SettingModel())->allWithDefaults();

        $format = (string) $this->request->getGet('f');
        if (! in_array($format, ['58', '80', 'a4'], true)) {
            $format = in_array($settings['receipt_paper'], ['58', '80', 'a4'], true) ? $settings['receipt_paper'] : '80';
        }

        return view('transactions/receipt', [
            'trx'       => $trx,
            'items'     => (new TransactionItemModel())->forTransaction($id),
            'store'     => $settings,
            'format'    => $format,
            'autoprint' => (bool) $this->request->getGet('autoprint'),
        ]);
    }

    public function cancel(int $id)
    {
        $trx = $this->load($id);
        if (! $this->validate(['reason' => 'required|min_length[3]|max_length[255]'])) {
            return redirect()->back()->with('error', 'Alasan pembatalan wajib diisi (minimal 3 karakter).');
        }

        $res = (new SaleService())->cancel($id, (int) session('user_id'), trim((string) $this->request->getPost('reason')));
        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['message']);
        }

        return redirect()->to('/transactions/show/' . $trx['id'])->with('success', 'Transaksi ' . $res['invoice'] . ' dibatalkan dan stok dikembalikan.');
    }

    // ---------------------------------------------------------------
    private function load(int $id): array
    {
        $trx = (new TransactionModel())->detail($id);
        if (! $trx || (! is_admin() && (int) $trx['user_id'] !== (int) session('user_id'))) {
            throw PageNotFoundException::forPageNotFound('Transaksi tidak ditemukan.');
        }

        return $trx;
    }

    private function validDate($v): string
    {
        $v = (string) $v;

        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) ? $v : '';
    }
}

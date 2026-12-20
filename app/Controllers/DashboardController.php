<?php

namespace App\Controllers;

use App\Models\ReportModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $report = new ReportModel();
        $admin  = is_admin();
        $f      = $admin ? [] : ['user_id' => (int) session('user_id')];

        $today      = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $weekStart  = date('Y-m-d', strtotime('-6 days'));

        return view('dashboard/index', [
            'title'      => 'Dashboard',
            'today'      => $report->summary($today, $today, $f),
            'yesterday'  => $report->summary(date('Y-m-d', strtotime('-1 day')), date('Y-m-d', strtotime('-1 day')), $f),
            'month'      => $report->summary($monthStart, $today, $f),
            'week'       => $report->periods($weekStart, $today, 'day', $f),
            'payments'   => $report->byPayment($today, $today, $f),
            'topProducts'=> $report->topProducts($monthStart, $today, $f, 5),
            'lowStock'   => $report->lowStock(8),
            'lowCount'   => $report->lowStockCount(),
            'recent'     => $report->recent(8, $admin ? null : (int) session('user_id')),
        ]);
    }
}

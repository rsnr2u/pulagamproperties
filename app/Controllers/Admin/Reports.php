<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\PlotAllotmentModel;
use App\Models\CustomerModel;

class Reports extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        // 1. Total Sales (Plot Price) vs Collections
        $data['total_collection'] = $db->table('payments')->selectSum('amount')->get()->getRow()->amount ?? 0;
        
        // 2. Project-wise Sales
        $data['project_sales'] = $db->table('plot_allotments pa')
            ->select('pr.title as project_title, COUNT(pa.id) as total_plots, SUM(pa.total_price) as total_value')
            ->join('projects pr', 'pr.id = pa.project_id')
            ->groupBy('pa.project_id')
            ->get()->getResultArray();

        // 3. Customer Conversion Funnel
        $data['customer_stats'] = $db->table('customers')
            ->select('status, COUNT(id) as count')
            ->groupBy('status')
            ->get()->getResultArray();

        return view('admin/reports/index', $data);
    }
}

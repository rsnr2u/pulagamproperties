<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PaymentModel;
use App\Models\CustomerModel;
use App\Models\PlotAllotmentModel;

class Payments extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        
        $data['payments'] = $db->table('payments p')
            ->select('p.*, c.name as customer_name, pr.title as project_title, pt.plot_number')
            ->join('customers c', 'c.id = p.customer_id')
            ->join('projects pr', 'pr.id = p.project_id')
            ->join('project_plots pt', 'pt.id = p.plot_id')
            ->orderBy('p.payment_date', 'DESC')
            ->get()->getResultArray();

        return view('admin/payments/index', $data);
    }

    public function create()
    {
        $db = \Config\Database::connect();
        $data['allotments'] = $db->table('plot_allotments pa')
            ->select('pa.*, c.name as customer_name, pr.title as project_title, pt.plot_number')
            ->join('customers c', 'c.id = pa.customer_id')
            ->join('projects pr', 'pr.id = pa.project_id')
            ->join('project_plots pt', 'pt.id = pa.plot_id')
            ->get()->getResultArray();

        return view('admin/payments/create', $data);
    }

    public function store()
    {
        $paymentModel = new PaymentModel();
        
        $paymentModel->insert([
            'customer_id'   => $this->request->getPost('customer_id'),
            'project_id'    => $this->request->getPost('project_id'),
            'plot_id'       => $this->request->getPost('plot_id'),
            'amount'        => $this->request->getPost('amount'),
            'payment_date'  => $this->request->getPost('payment_date'),
            'payment_mode'  => $this->request->getPost('payment_mode'),
            'reference_id'  => $this->request->getPost('reference_id'),
            'notes'         => $this->request->getPost('notes')
        ]);

        return redirect()->to(base_url('admin/payments'))->with('success', 'Payment recorded successfully.');
    }
}

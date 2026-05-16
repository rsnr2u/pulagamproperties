<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\InvoiceModel;
use App\Models\CustomerModel;
use App\Models\ProjectPlotModel;

class Invoices extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new InvoiceModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'title' => 'Financial Invoicing & Payment Tracking',
            'invoices' => $this->model->getInvoices()
        ];
        return view('admin/invoices/index', $data);
    }

    public function edit($id)
    {
        $invoice = $this->model->find($id);
        if (!$invoice) return redirect()->to('admin/invoices')->with('error', 'Invoice not found');

        $data = [
            'title' => 'Invoice Update: ' . $invoice['invoice_number'],
            'invoice' => $invoice
        ];
        return view('admin/invoices/form', $data);
    }

    public function update($id)
    {
        $total = $this->request->getPost('total_amount') ?: 0;
        $paid = $this->request->getPost('paid_amount') ?: 0;
        $balance = $total - $paid;

        $this->model->update($id, array_merge($this->request->getPost(), ['balance_amount' => $balance]));
        return redirect()->to('admin/invoices')->with('success', 'Financial record synchronized');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('admin/invoices')->with('success', 'Document archived');
    }
}

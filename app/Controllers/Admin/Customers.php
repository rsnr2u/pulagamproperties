<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CustomerModel;
use App\Models\ProjectModel;
use App\Models\ProjectPlotModel;
use App\Models\PlotAllotmentModel;
use App\Models\PaymentModel;
use App\Models\DocumentModel;

class Customers extends BaseController
{
    protected $model;
    protected $projectModel;
    protected $plotModel;
    protected $allotmentModel;
    protected $paymentModel;
    protected $documentModel;

    public function __construct()
    {
        $this->model = new CustomerModel();
        $this->projectModel = new ProjectModel();
        $this->plotModel = new ProjectPlotModel();
        $this->allotmentModel = new PlotAllotmentModel();
        $this->paymentModel = new PaymentModel();
        $this->documentModel = new DocumentModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $db = \Config\Database::connect();
        
        $search = $this->request->getGet('search');
        $status = $this->request->getGet('status');
        $projectId = $this->request->getGet('project_id');

        $builder = $db->table('customers c')
            ->select('c.*, p.title as project_name, pp.plot_number, pa.total_price, 
                     (SELECT SUM(amount) FROM payments WHERE customer_id = c.id) as total_paid')
            ->join('plot_allotments pa', 'pa.customer_id = c.id', 'left')
            ->join('projects p', 'p.id = pa.project_id', 'left')
            ->join('project_plots pp', 'pp.id = pa.plot_id', 'left');

        if ($search) {
            $builder->groupStart()
                    ->like('c.name', $search)
                    ->orLike('c.phone', $search)
                    ->groupEnd();
        }

        if ($status) {
            $builder->where('c.status', $status);
        }

        if ($projectId) {
            $builder->where('pa.project_id', $projectId);
        }

        $data['customers'] = $builder->orderBy('c.id', 'DESC')->get()->getResultArray();

        // Summary Cards
        $data['total_count'] = $db->table('customers')->countAllResults();
        $data['booked_count'] = $db->table('customers')->where('status', 'booked')->countAllResults();
        $data['allotted_count'] = $db->table('customers')->where('status', 'allotted')->countAllResults();
        $data['registered_count'] = $db->table('customers')->where('status', 'registered')->countAllResults();

        $data['projects'] = $this->projectModel->findAll();
        $data['search'] = $search;
        $data['status_filter'] = $status;
        $data['project_filter'] = $projectId;

        return view('admin/customers/index', $data);
    }

    public function view($id)
    {
        $customer = $this->model->find($id);
        if (!$customer) return redirect()->to('admin/customers')->with('error', 'Customer not found');

        $db = \Config\Database::connect();
        
        $data['customer'] = $customer;
        $data['allotment'] = $db->table('plot_allotments pa')
            ->select('pa.*, p.title as project_title, pp.plot_number, pp.plot_size, pp.facing')
            ->join('projects p', 'p.id = pa.project_id')
            ->join('project_plots pp', 'pp.id = pa.plot_id')
            ->where('pa.customer_id', $id)
            ->get()->getRowArray();

        $data['payments'] = $this->paymentModel->where('customer_id', $id)->orderBy('payment_date', 'DESC')->findAll();
        $data['documents'] = $this->documentModel->where('customer_id', $id)->findAll();
        
        // Total Paid
        $paidResult = $db->table('payments')->selectSum('amount')->where('customer_id', $id)->get()->getRowArray();
        $data['total_paid'] = $paidResult['amount'] ?? 0;

        $data['projects'] = $this->projectModel->findAll();

        return view('admin/customers/view', $data);
    }

    public function allot_plot($id)
    {
        $projectId = $this->request->getPost('project_id');
        $plotId = $this->request->getPost('plot_id');
        $totalPrice = $this->request->getPost('total_price');

        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Create Allotment
        $this->allotmentModel->insert([
            'company_id' => 1,
            'project_id' => $projectId,
            'plot_id' => $plotId,
            'customer_id' => $id,
            'allotment_date' => date('Y-m-d'),
            'total_price' => $totalPrice,
            'booking_status' => 'allotted'
        ]);

        // 2. Update Customer Status
        $this->model->update($id, ['status' => 'allotted']);

        // 3. Update Plot Status
        $this->plotModel->update($plotId, ['status' => 'allotted']);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to allot plot.');
        }

        return redirect()->back()->with('success', 'Plot successfully allotted.');
    }

    public function add_payment($id)
    {
        $allotment = $this->allotmentModel->where('customer_id', $id)->first();
        
        $paymentData = [
            'customer_id'  => $id,
            'project_id'   => $allotment ? $allotment['project_id'] : null,
            'plot_id'      => $allotment ? $allotment['plot_id'] : null,
            'amount'       => $this->request->getPost('amount'),
            'payment_date' => $this->request->getPost('payment_date'),
            'payment_mode' => $this->request->getPost('payment_mode'),
            'reference_id' => $this->request->getPost('reference_id'),
            'notes'        => $this->request->getPost('notes'),
        ];

        $this->paymentModel->insert($paymentData);

        // Check if full payment is done to mark as Registered
        if ($allotment) {
            $db = \Config\Database::connect();
            $paidResult = $db->table('payments')->selectSum('amount')->where('customer_id', $id)->get()->getRowArray();
            $totalPaid = $paidResult['amount'] ?? 0;

            if ($totalPaid >= $allotment['total_price']) {
                $this->model->update($id, ['status' => 'registered']);
            }
        }

        return redirect()->back()->with('success', 'Payment recorded successfully.');
    }

    public function upload_document($id)
    {
        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/documents', $newName);

            $this->documentModel->insert([
                'customer_id' => $id,
                'title'       => $this->request->getPost('title'),
                'file_path'   => $newName,
                'created_at'  => date('Y-m-d H:i:s')
            ]);

            return redirect()->back()->with('success', 'Document uploaded successfully.');
        }
        return redirect()->back()->with('error', 'Failed to upload document.');
    }
}

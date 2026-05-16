<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PlotAllotmentModel;
use App\Models\ProjectModel;
use App\Models\ProjectPlotModel;
use App\Models\CustomerModel;

class PlotAllotments extends BaseController
{
    protected $allotmentModel;
    protected $projectModel;
    protected $plotModel;
    protected $customerModel;
    protected $db;

    public function __construct()
    {
        $this->allotmentModel = new PlotAllotmentModel();
        $this->projectModel = new ProjectModel();
        $this->plotModel = new ProjectPlotModel();
        $this->customerModel = new CustomerModel();
        $this->db = \Config\Database::connect();
        helper(['url', 'form']);
    }

    public function index()
    {
        $searchCustomer = $this->request->getGet('customer');
        $searchPlot = $this->request->getGet('plot_number');
        $status = $this->request->getGet('status');
        $projectId = $this->request->getGet('project_id');
        $dateRange = $this->request->getGet('date_range');

        $builder = $this->db->table('plot_allotments pa')
            ->select('pa.*, c.name as customer_name, c.phone as customer_phone, p.title as project_name, pp.plot_number, pp.plot_size, pp.facing')
            ->join('customers c', 'c.id = pa.customer_id')
            ->join('projects p', 'p.id = pa.project_id')
            ->join('project_plots pp', 'pp.id = pa.plot_id');

        if ($searchCustomer) {
            $builder->like('c.name', $searchCustomer);
        }
        if ($searchPlot) {
            $builder->where('pp.plot_number', $searchPlot);
        }
        if ($status) {
            $builder->where('pa.booking_status', $status);
        }
        if ($projectId) {
            $builder->where('pa.project_id', $projectId);
        }
        if ($dateRange) {
            $dates = explode(' to ', $dateRange);
            if (count($dates) == 2) {
                $builder->where('pa.allotment_date >=', $dates[0]);
                $builder->where('pa.allotment_date <=', $dates[1]);
            }
        }

        $data['allotments'] = $builder->orderBy('pa.allotment_date', 'DESC')->get()->getResultArray();

        // Summary Cards
        $data['total_plots'] = $this->db->table('project_plots')->countAllResults();
        $data['available_plots'] = $this->db->table('project_plots')->where('status', 'available')->countAllResults();
        $data['allotted_count'] = $this->db->table('plot_allotments')->where('booking_status', 'allotted')->countAllResults();
        $data['registered_count'] = $this->db->table('plot_allotments')->where('booking_status', 'registered')->countAllResults();

        $data['projects'] = $this->projectModel->findAll();
        $data['filters'] = [
            'customer' => $searchCustomer,
            'plot_number' => $searchPlot,
            'status' => $status,
            'project_id' => $projectId,
            'date_range' => $dateRange
        ];

        return view('admin/plot_allotments/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create New Allotment',
            'projects' => $this->projectModel->findAll(),
            'customers' => $this->customerModel->where('status', 'booked')->findAll()
        ];
        return view('admin/plot_allotments/create', $data);
    }

    public function store()
    {
        $this->db->transStart();

        $plotId = $this->request->getPost('plot_id');
        $customerId = $this->request->getPost('customer_id');

        // Prevent duplicate plot assignment
        $existing = $this->allotmentModel->where('plot_id', $plotId)->where('booking_status !=', 'cancelled')->first();
        if ($existing) {
            return redirect()->back()->with('error', 'This plot is already allotted.');
        }

        // 1. Save Allotment
        $this->allotmentModel->insert([
            'company_id'     => 1,
            'project_id'     => $this->request->getPost('project_id'),
            'plot_id'        => $plotId,
            'customer_id'    => $customerId,
            'allotment_date' => $this->request->getPost('allotment_date'),
            'total_price'    => $this->request->getPost('total_price'),
            'booking_status' => 'allotted',
            'notes'          => $this->request->getPost('notes'),
        ]);

        // 2. Update Plot Status
        $this->plotModel->update($plotId, ['status' => 'allotted']);

        // 3. Update Customer Status
        $this->customerModel->update($customerId, ['status' => 'allotted']);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to save allotment.');
        }

        return redirect()->to(base_url('admin/plot-allotments'))->with('success', 'Plot allotted successfully.');
    }

    public function update_status($id, $status)
    {
        $allotment = $this->allotmentModel->find($id);
        if (!$allotment) return redirect()->back()->with('error', 'Allotment not found.');

        $this->db->transStart();

        // Update Allotment Status
        $this->allotmentModel->update($id, ['booking_status' => $status]);

        if ($status == 'cancelled') {
            // Reset plot and customer status
            $this->plotModel->update($allotment['plot_id'], ['status' => 'available']);
            $this->customerModel->update($allotment['customer_id'], ['status' => 'booked']);
        } elseif ($status == 'registered') {
            $this->customerModel->update($allotment['customer_id'], ['status' => 'registered']);
        }

        $this->db->transComplete();

        return redirect()->back()->with('success', 'Status updated to ' . ucfirst($status));
    }

    public function change_plot($id)
    {
        $newPlotId = $this->request->getPost('new_plot_id');
        $allotment = $this->allotmentModel->find($id);

        if (!$allotment || !$newPlotId) {
            return redirect()->back()->with('error', 'Invalid request.');
        }

        $this->db->transStart();

        // 1. Release the old plot
        $this->plotModel->update($allotment['plot_id'], ['status' => 'available']);

        // 2. Update the allotment with the new plot
        $this->allotmentModel->update($id, [
            'plot_id' => $newPlotId,
            'total_price' => $this->request->getPost('total_price') // Allow price update if needed
        ]);

        // 3. Set the new plot as Allotted
        $this->plotModel->update($newPlotId, ['status' => 'allotted']);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Failed to change plot.');
        }

        return redirect()->back()->with('success', 'Plot successfully changed.');
    }

    public function get_available_plots($projectId)
    {
        $plots = $this->plotModel->where('project_id', $projectId)
                                 ->where('status', 'available')
                                 ->findAll();
        return $this->response->setJSON($plots);
    }
}

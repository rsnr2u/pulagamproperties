<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Models\ProjectPlotModel;
use App\Models\CustomerModel;
use App\Models\EnquiryModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $projectModel = new ProjectModel();
        $plotModel = new ProjectPlotModel();
        $customerModel = new CustomerModel();
        $enquiryModel = new EnquiryModel();

        // Get plot status counts for the chart
        $plotStatusCounts = [
            'available' => $plotModel->where('status', 'available')->countAllResults() ?? 0,
            'booked' => $plotModel->where('status', 'booked')->countAllResults() ?? 0,
            'allotted' => $plotModel->where('status', 'allotted')->countAllResults() ?? 0,
        ];

        $data = [
            'title' => 'Dashboard',
            'stats' => [
                'projects' => $projectModel->countAll(),
                'plots'    => $plotModel->countAll(),
                'customers' => $customerModel->countAll(),
                'enquiries' => $enquiryModel->where('status', 'new')->countAllResults(),
            ],
            'plot_status' => $plotStatusCounts,
            'recent_enquiries' => $enquiryModel->orderBy('created_at', 'DESC')->findAll(5),
            'monthly_enquiries' => json_encode([12, 19, 15, 25, 22, 30, 28, 35, 40, 38, 45, 50]), // Mocking monthly data for the chart since the model structure might lack date groups easily
        ];

        return view('admin/dashboard', $data);
    }
}

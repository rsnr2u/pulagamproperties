<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RegistrationModel;
use App\Models\CustomerModel;
use App\Models\ProjectPlotModel;

class Registrations extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $data['registrations'] = $db->table('registrations r')
            ->select('r.*, c.name as customer_name, pt.plot_number, pr.title as project_title')
            ->join('customers c', 'c.id = r.customer_id')
            ->join('project_plots pt', 'pt.id = r.plot_id')
            ->join('projects pr', 'pr.id = pt.project_id')
            ->orderBy('r.registration_date', 'DESC')
            ->get()->getResultArray();

        $data['customers'] = (new CustomerModel())->where('status', 'allotted')->findAll();

        return view('admin/registrations/index', $data);
    }

    public function store()
    {
        $regModel = new RegistrationModel();
        $customerModel = new CustomerModel();
        $plotModel = new ProjectPlotModel();

        $customerId = $this->request->getPost('customer_id');
        $plotId = $this->request->getPost('plot_id');

        $regModel->insert([
            'customer_id'       => $customerId,
            'plot_id'           => $plotId,
            'registration_date' => $this->request->getPost('registration_date'),
            'notes'             => $this->request->getPost('notes')
        ]);

        // Automations
        $customerModel->update($customerId, ['status' => 'registered']);
        $plotModel->update($plotId, ['status' => 'sold']);

        return redirect()->back()->with('success', 'Property registration completed and statuses updated.');
    }
}

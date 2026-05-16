<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectPlotModel;
use App\Models\ProjectModel;

class PlotManagement extends BaseController
{
    protected $plotModel;
    protected $projectModel;

    public function __construct()
    {
        $this->plotModel = new ProjectPlotModel();
        $this->projectModel = new ProjectModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $projectId = $this->request->getGet('project_id');
        $status = $this->request->getGet('status');
        $facing = $this->request->getGet('facing');
        $search = $this->request->getGet('search');
        
        $query = $this->plotModel->select('project_plots.*, projects.title as project_title')
                                 ->join('projects', 'projects.id = project_plots.project_id');

        if ($projectId) {
            $query->where('project_plots.project_id', $projectId);
        }

        if ($status) {
            $query->where('project_plots.status', $status);
        }

        if ($facing) {
            $query->where('project_plots.facing', $facing);
        }

        if ($search) {
            $query->groupStart()
                  ->like('project_plots.plot_number', $search)
                  ->orLike('projects.title', $search)
                  ->groupEnd();
        }

        $data = [
            'title' => 'Plot Inventory Management',
            'plots' => $query->orderBy('project_plots.id', 'DESC')->findAll(),
            'projects' => $this->projectModel->findAll(),
            'selectedProject' => $projectId
        ];

        return view('admin/plot_management/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Plot to Project',
            'projects' => $this->projectModel->findAll(),
            'plot' => null
        ];
        return view('admin/plot_management/form', $data);
    }

    public function store()
    {
        $rules = [
            'project_id'  => 'required',
            'plot_number' => 'required',
            'plot_size'   => 'required|numeric',
            'facing'      => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->plotModel->insert($this->request->getPost());
        return redirect()->to('admin/plot-management')->with('success', 'Plot added successfully');
    }

    public function update($id)
    {
        $rules = [
            'project_id'    => 'required',
            'plot_number'   => 'required',
            'plot_size'     => 'required|numeric',
            'property_type' => 'required',
            'size_unit'     => 'required',
            'status'        => 'required',
            'facing'        => 'permit_empty'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->request->getPost();
        $data['id'] = $id; // Ensure ID is present for save()
        
        if ($this->plotModel->save($data)) {
            return redirect()->to('admin/plot-management')->with('success', 'Plot updated successfully');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update plot: ' . implode(', ', $this->plotModel->errors()));
        }
    }

    public function delete($id)
    {
        $this->plotModel->delete($id);
        return redirect()->to('admin/plot-management')->with('success', 'Plot removed successfully');
    }
}

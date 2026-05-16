<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApprovalTypeModel;

class ApprovalTypes extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ApprovalTypeModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'title' => 'Approval Types',
            'approvals' => $this->model->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/approval_types/index', $data);
    }

    public function create()
    {
        $data = [
            'id' => null,
            'title' => 'Add Approval Type',
            'approval'  => null
        ];
        return view('admin/approval_types/form', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[approval_types.name]',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('admin/approval-types')->with('success', 'Approval type created successfully');
    }

    public function edit($id)
    {
        $approval = $this->model->find($id);
        if (!$approval) return redirect()->to('admin/approval-types')->with('error', 'Approval type not found');

        $data = [
            'title' => 'Edit Approval Type',
            'approval'  => $approval
        ];
        return view('admin/approval_types/form', $data);
    }

    public function update($id)
    {
        $approval = $this->model->find($id);
        if (!$approval) return redirect()->to('admin/approval-types')->with('error', 'Approval type not found');

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[approval_types.name,id,{$id}]",
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status')
        ]);

        return redirect()->to('admin/approval-types')->with('success', 'Approval type updated successfully');
    }

    public function delete($id)
    {
        if ($this->model->delete($id)) {
            return redirect()->to('admin/approval-types')->with('success', 'Approval type removed successfully');
        }
        return redirect()->to('admin/approval-types')->with('error', 'Failed to remove');
    }
}

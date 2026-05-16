<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PropertyTypeModel;

class PropertyTypes extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PropertyTypeModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'title' => 'Property Types',
            'types' => $this->model->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/property_types/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Property Type',
            'type'  => null
        ];
        return view('admin/property_types/form', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[property_types.name]',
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

        return redirect()->to('admin/property-types')->with('success', 'Property type created successfully');
    }

    public function edit($id)
    {
        $type = $this->model->find($id);
        if (!$type) return redirect()->to('admin/property-types')->with('error', 'Type not found');

        $data = [
            'title' => 'Edit Property Type',
            'type'  => $type
        ];
        return view('admin/property_types/form', $data);
    }

    public function update($id)
    {
        $type = $this->model->find($id);
        if (!$type) return redirect()->to('admin/property-types')->with('error', 'Type not found');

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[property_types.name,id,{$id}]",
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

        return redirect()->to('admin/property-types')->with('success', 'Property type updated successfully');
    }

    public function delete($id)
    {
        if ($this->model->delete($id)) {
            return redirect()->to('admin/property-types')->with('success', 'Property type deleted successfully');
        }
        return redirect()->to('admin/property-types')->with('error', 'Failed to delete');
    }
}

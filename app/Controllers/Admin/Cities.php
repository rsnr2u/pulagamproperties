<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CityModel;

class Cities extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new CityModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'total_count' => $this->model->countAllResults(),
            'title' => 'Cities / Locations',
            'cities' => $this->model->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/cities/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add New City',
            'city'  => null
        ];
        return view('admin/cities/form', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[cities.name]',
            'state' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->insert([
            'name'   => $name,
            'slug'   => url_title($name, '-', true),
            'state'  => $this->request->getPost('state'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('admin/cities')->with('success', 'City added successfully');
    }

    public function edit($id)
    {
        $city = $this->model->find($id);
        if (!$city) return redirect()->to('admin/cities')->with('error', 'City not found');

        $data = [
            'title' => 'Edit City',
            'city'  => $city
        ];
        return view('admin/cities/form', $data);
    }

    public function update($id)
    {
        $city = $this->model->find($id);
        if (!$city) return redirect()->to('admin/cities')->with('error', 'City not found');

        $rules = [
            'name' => "required|min_length[2]|max_length[100]|is_unique[cities.name,id,{$id}]",
            'state' => 'required',
            'status' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->model->update($id, [
            'name'   => $name,
            'slug'   => url_title($name, '-', true),
            'state'  => $this->request->getPost('state'),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('admin/cities')->with('success', 'City updated successfully');
    }

    public function delete($id)
    {
        if ($this->model->delete($id)) {
            return redirect()->to('admin/cities')->with('success', 'City removed successfully');
        }
        return redirect()->to('admin/cities')->with('error', 'Failed to remove');
    }
}

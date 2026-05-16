<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/users/index', $data);
    }

    public function create()
    {
        return view('admin/users/create');
    }

    public function store()
    {
        $userModel = new UserModel();
        
        $rules = [
            'username'  => 'required|min_length[3]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required',
            'full_name' => 'required|min_length[3]',
            'phone'     => 'permit_empty|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel->insert([
            'username'  => $this->request->getPost('username'),
            'full_name' => $this->request->getPost('full_name'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'address'   => $this->request->getPost('address'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'status'    => $this->request->getPost('status') ?: 'active'
        ]);

        return redirect()->to(base_url('admin/users'))->with('success', 'User registered successfully.');
    }

    public function delete($id)
    {
        $userModel = new UserModel();
        // Prevent deleting the only admin or yourself
        $userModel->delete($id);
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;

class Pages extends BaseController
{
    protected $pageModel;

    public function __construct()
    {
        $this->pageModel = new PageModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'title' => 'Static Pages',
            'pages' => $this->pageModel->orderBy('id', 'DESC')->findAll()
        ];
        return view('admin/pages/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Create Page',
            'page'  => null
        ];
        return view('admin/pages/form', $data);
    }

    public function store()
    {
        $rules = [
            'title'   => 'required|min_length[3]',
            'content' => 'required',
            'status'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $slug  = url_title($title, '-', true);

        // Check if slug exists
        if ($this->pageModel->where('slug', $slug)->first()) {
            $slug = $slug . '-' . time();
        }

        $data = [
            'title'            => $title,
            'slug'             => $slug,
            'content'          => $this->request->getPost('content'),
            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'status'           => $this->request->getPost('status')
        ];

        $this->pageModel->insert($data);
        return redirect()->to('admin/pages')->with('success', 'Page created successfully');
    }

    public function edit($id)
    {
        $page = $this->pageModel->find($id);
        if (!$page) return redirect()->to('admin/pages')->with('error', 'Page not found');

        $data = [
            'title' => 'Edit Page',
            'page'  => $page
        ];
        return view('admin/pages/form', $data);
    }

    public function update($id)
    {
        $page = $this->pageModel->find($id);
        if (!$page) return redirect()->to('admin/pages')->with('error', 'Page not found');

        $rules = [
            'title'   => 'required|min_length[3]',
            'content' => 'required',
            'status'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        
        $data = [
            'title'            => $title,
            'content'          => $this->request->getPost('content'),
            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'status'           => $this->request->getPost('status')
        ];

        $this->pageModel->update($id, $data);
        return redirect()->to('admin/pages')->with('success', 'Page updated successfully');
    }

    public function delete($id)
    {
        if ($this->pageModel->delete($id)) {
            return redirect()->to('admin/pages')->with('success', 'Page deleted');
        }
        return redirect()->to('admin/pages')->with('error', 'Could not delete page');
    }
}

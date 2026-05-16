<?php

namespace App\Controllers\Admin\Blog;

use App\Controllers\BaseController;
use App\Models\Blog\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Blog Categories',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('admin/blog/categories/index', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true),
            'description' => $this->request->getPost('description')
        ];

        if ($id) {
            $this->categoryModel->update($id, $data);
            $msg = 'Category updated';
        } else {
            $this->categoryModel->insert($data);
            $msg = 'Category created';
        }

        return redirect()->to('admin/blog/categories')->with('success', $msg);
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('admin/blog/categories')->with('success', 'Category deleted');
    }
}

<?php

namespace App\Controllers\Admin\Blog;

use App\Controllers\BaseController;
use App\Models\Blog\TagModel;

class Tags extends BaseController
{
    protected $tagModel;

    public function __construct()
    {
        $this->tagModel = new TagModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Blog Tags',
            'tags'  => $this->tagModel->findAll()
        ];
        return view('admin/blog/tags/index', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug') ?: url_title($this->request->getPost('name'), '-', true)
        ];

        if ($id) {
            $this->tagModel->update($id, $data);
            $msg = 'Tag updated';
        } else {
            $this->tagModel->insert($data);
            $msg = 'Tag created';
        }

        return redirect()->to('admin/blog/tags')->with('success', $msg);
    }

    public function delete($id)
    {
        $this->tagModel->delete($id);
        return redirect()->to('admin/blog/tags')->with('success', 'Tag deleted');
    }
}

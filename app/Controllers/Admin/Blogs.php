<?php

namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\BlogModel;
use CodeIgniter\Controller;

class Blogs extends BaseController
{
    protected $blogModel;

    public function __construct()
    {
        $this->blogModel = new BlogModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        $data = [
            'title' => 'Manage Blogs',
            'blogs' => $this->blogModel->orderBy('id', 'DESC')->findAll()
        ];

        return view('admin/blogs/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add New Blog Post',
            'blog' => null
        ];

        return view('admin/blogs/form', $data);
    }

    public function store()
    {
        $rules = [
            'title'   => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        
        // Handle Featured Image
        $imageName = null;
        if ($img = $this->request->getFile('image')) {
            if ($img->isValid() && !$img->hasMoved()) {
                $imageName = $img->getRandomName();
                $path = ROOTPATH . 'public/uploads/blogs';
                if (!is_dir($path)) mkdir($path, 0777, true);
                $img->move($path, $imageName);

                helper('image');
                $webpName = convert_to_webp($path . '/' . $imageName);
                $imageName = $webpName ?: $imageName;
            }
        }

        $data = [
            'title'   => $title,
            'slug'    => url_title($title, '-', true),
            'content' => $this->request->getPost('content'),
            'author'  => session()->get('username') ?? 'Admin',
            'status'  => $this->request->getPost('status'),
            'image'   => $imageName
        ];

        $this->blogModel->insert($data);

        return redirect()->to('admin/blogs')->with('success', 'Blog post created successfully');
    }

    public function edit($id)
    {
        $blog = $this->blogModel->find($id);

        if (!$blog) {
            return redirect()->to('admin/blogs')->with('error', 'Blog post not found');
        }

        $data = [
            'title' => 'Edit Blog Post',
            'blog' => $blog
        ];

        return view('admin/blogs/form', $data);
    }

    public function update($id)
    {
        $blog = $this->blogModel->find($id);

        if (!$blog) {
            return redirect()->to('admin/blogs')->with('error', 'Blog post not found');
        }

        $rules = [
            'title'   => 'required|min_length[3]|max_length[255]',
            'content' => 'required',
            'status'  => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $imageName = $blog['image'];

        // Handle New Featured Image
        if ($img = $this->request->getFile('image')) {
            if ($img->isValid() && !$img->hasMoved()) {
                $path = ROOTPATH . 'public/uploads/blogs';
                // Delete old image
                if ($imageName && file_exists($path . '/' . $imageName)) {
                    unlink($path . '/' . $imageName);
                }
                $imageName = $img->getRandomName();
                $img->move($path, $imageName);

                helper('image');
                $webpName = convert_to_webp($path . '/' . $imageName);
                $imageName = $webpName ?: $imageName;
            }
        }

        $data = [
            'title'   => $title,
            'slug'    => url_title($title, '-', true),
            'content' => $this->request->getPost('content'),
            'status'  => $this->request->getPost('status'),
            'image'   => $imageName
        ];

        $this->blogModel->update($id, $data);

        return redirect()->to('admin/blogs')->with('success', 'Blog post updated successfully');
    }

    public function delete($id)
    {
        $blog = $this->blogModel->find($id);

        if ($blog) {
            // Delete image from folder
            if ($blog['image'] && file_exists(ROOTPATH . 'public/uploads/blogs/' . $blog['image'])) {
                unlink(ROOTPATH . 'public/uploads/blogs/' . $blog['image']);
            }
            $this->blogModel->delete($id);
            return redirect()->to('admin/blogs')->with('success', 'Blog post deleted successfully');
        }

        return redirect()->to('admin/blogs')->with('error', 'Blog post not found');
    }
}

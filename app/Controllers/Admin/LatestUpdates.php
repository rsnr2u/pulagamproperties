<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LatestUpdateModel;
use App\Models\LatestUpdateImageModel;
use App\Models\ProjectModel;

class LatestUpdates extends BaseController
{
    protected $updateModel;
    protected $imageModel;
    protected $projectModel;

    public function __construct()
    {
        $this->updateModel = new LatestUpdateModel();
        $this->imageModel = new LatestUpdateImageModel();
        $this->projectModel = new ProjectModel();
        helper(['url', 'form', 'text']);
    }

    public function index()
    {
        $updates = $this->updateModel->select('latest_updates.*, projects.title as project_title')
            ->join('projects', 'projects.id = latest_updates.project_id', 'left')
            ->orderBy('latest_updates.created_at', 'DESC')
            ->findAll();

        foreach ($updates as &$up) {
            $up['thumbnail'] = $this->imageModel->where('update_id', $up['id'])->orderBy('sort_order', 'ASC')->first();
        }

        $data = [
            'title'   => 'Latest Updates',
            'updates' => $updates
        ];

        return view('admin/latest_updates/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Create New Update',
            'projects' => $this->projectModel->whereIn('status', ['upcoming', 'ongoing', 'completed'])->findAll(),
            'update'   => null,
            'images'   => []
        ];

        return view('admin/latest_updates/form', $data);
    }

    public function store()
    {
        $title = $this->request->getPost('title');
        $data = [
            'title'            => $title,
            'slug'             => url_title($title, '-', true),
            'content'          => $this->request->getPost('content'),
            'hashtags'         => $this->request->getPost('hashtags'),
            'project_id'       => $this->request->getPost('project_id') ?: null,

            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'schema_markup'    => $this->request->getPost('schema_markup'),
            'status'           => $this->request->getPost('status') ?: 'published'
        ];

        $id = $this->updateModel->insert($data);

        if ($id) {
            $this->handleImages($id);
            return redirect()->to('admin/latest-updates')->with('success', 'Update published successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to publish update');
    }

    public function edit($id)
    {
        $update = $this->updateModel->find($id);
        if (!$update) return redirect()->to('admin/latest-updates')->with('error', 'Update not found');

        $data = [
            'title'    => 'Edit Update',
            'update'   => $update,
            'projects' => $this->projectModel->whereIn('status', ['upcoming', 'ongoing', 'completed'])->findAll(),
            'images'   => $this->imageModel->where('update_id', $id)->orderBy('sort_order', 'ASC')->findAll()
        ];

        return view('admin/latest_updates/form', $data);
    }

    public function update($id)
    {
        $title = $this->request->getPost('title');
        $data = [
            'title'            => $title,
            'slug'             => url_title($title, '-', true),
            'content'          => $this->request->getPost('content'),
            'hashtags'         => $this->request->getPost('hashtags'),
            'project_id'       => $this->request->getPost('project_id') ?: null,

            'meta_title'       => $this->request->getPost('meta_title'),
            'meta_description' => $this->request->getPost('meta_description'),
            'schema_markup'    => $this->request->getPost('schema_markup'),
            'status'           => $this->request->getPost('status') ?: 'published'
        ];

        if ($this->updateModel->update($id, $data)) {
            $this->handleImages($id);
            return redirect()->to('admin/latest-updates')->with('success', 'Update refreshed successfully');
        }

        return redirect()->back()->withInput()->with('error', 'Failed to update post');
    }

    public function delete($id)
    {
        // Delete associated images first (or just the records)
        $this->imageModel->where('update_id', $id)->delete();
        $this->updateModel->delete($id);

        return redirect()->to('admin/latest-updates')->with('success', 'Update removed successfully');
    }

    public function deleteImage($id)
    {
        $this->imageModel->delete($id);
        return redirect()->back()->with('success', 'Image removed from post');
    }

    private function handleImages($updateId)
    {
        $imagesLib = $this->request->getPost('images_lib');
        if ($imagesLib) {
            $images = json_decode($imagesLib, true);
            if (is_array($images)) {
                foreach ($images as $imgPath) {
                    $this->imageModel->insert([
                        'update_id'  => $updateId,
                        'image_path' => $imgPath,
                        'sort_order' => 0
                    ]);
                }
            }
        }
    }
}

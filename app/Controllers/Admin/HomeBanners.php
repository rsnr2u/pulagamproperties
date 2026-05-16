<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HomeBannerModel;

class HomeBanners extends BaseController
{
    protected $bannerModel;

    public function __construct()
    {
        $this->bannerModel = new HomeBannerModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $data = [
            'title'   => 'Home Page Banners',
            'banners' => $this->bannerModel->orderBy('sort_order', 'ASC')->findAll()
        ];

        return view('admin/cms/banners/index', $data);
    }

    public function store()
    {
        $images = $this->request->getPost('banner_images');
        
        if (empty($images)) {
            return redirect()->back()->with('error', 'Please select at least one image.');
        }

        foreach ($images as $img) {
            $this->bannerModel->insert([
                'image' => $img,
                'sort_order' => 0
            ]);
        }

        return redirect()->back()->with('success', 'Banners added successfully.');
    }

    public function update()
    {
        $ids = $this->request->getPost('ids');
        $titles = $this->request->getPost('titles');
        $subtitles = $this->request->getPost('subtitles');
        $links = $this->request->getPost('links');
        $sortOrders = $this->request->getPost('sort_orders');

        if ($ids) {
            foreach ($ids as $index => $id) {
                $this->bannerModel->update($id, [
                    'title'      => $titles[$index] ?? '',
                    'subtitle'   => $subtitles[$index] ?? '',
                    'link'       => $links[$index] ?? '',
                    'sort_order' => $sortOrders[$index] ?? 0
                ]);
            }
        }

        return redirect()->back()->with('success', 'Banners updated successfully.');
    }

    public function delete($id)
    {
        $this->bannerModel->delete($id);
        return redirect()->back()->with('success', 'Banner removed successfully.');
    }
}

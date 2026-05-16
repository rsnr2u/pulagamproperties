<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Cms extends BaseController
{
    protected $settingsModel;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
        helper(['form', 'url']);
    }

    /**
     * Edit Homepage Content
     */
    public function home()
    {
        $data = [
            'title'    => 'Manage Homepage Content',
            'settings' => $this->settingsModel->getSettings()
        ];

        return view('admin/cms/home', $data);
    }

    /**
     * Update Homepage Settings
     */
    public function updateHome()
    {
        $postData = $this->request->getPost();
        
        // Handle Hero Static Image
        $heroStaticImg = $this->request->getPost('hero_static_image');
        if ($heroStaticImg) {
            $this->settingsModel->setSetting('hero_static_image', $heroStaticImg);
        }

        // Handle Toggles
        $heroShowStatic = $this->request->getPost('hero_show_static') ? '1' : '0';
        $this->settingsModel->setSetting('hero_show_static', $heroShowStatic);

        foreach ($postData as $key => $value) {
            if ($key === 'csrf_test_name' || $key === 'hero_show_static') continue;
            $this->settingsModel->setSetting($key, $value);
        }

        return redirect()->back()->with('success', 'Homepage content updated successfully.');
    }

    /**
     * Edit About Us Content
     */
    public function about()
    {
        $data = [
            'title'    => 'Manage About Us Content',
            'settings' => $this->settingsModel->getSettings()
        ];

        return view('admin/cms/about', $data);
    }

    /**
     * Update About Us Settings
     */
    public function updateAbout()
    {
        $postData = $this->request->getPost();

        // Handle Images
        $images = ['about_hero_image', 'about_who_image', 'about_offer_image'];
        foreach ($images as $imgKey) {
            if (isset($postData[$imgKey])) {
                $this->settingsModel->setSetting($imgKey, $postData[$imgKey]);
            }
        }

        foreach ($postData as $key => $value) {
            if ($key === 'csrf_test_name' || in_array($key, $images)) continue;
            $this->settingsModel->setSetting($key, $value);
        }

        return redirect()->back()->with('success', 'About Us content updated successfully.');
    }
}

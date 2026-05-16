<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Settings extends BaseController
{
    /**
     * Render the main settings page.
     */
    public function index()
    {
        $settingsModel = new SettingsModel();
        
        $data = [
            'title'    => 'System Settings',
            'settings' => $settingsModel->getSettings()
        ];
        
        return view('admin/settings/index', $data);
    }

    /**
     * Handle updating of settings.
     * This is a generic handler for POST requests from the settings tabs.
     */
    public function update()
    {
        $settingsModel = new SettingsModel();
        $postData      = $this->request->getPost();

        // 1. Validation Rules
        $rules = [
            'site_name'        => 'required|max_length[100]',
            'admin_email'      => 'required|valid_email',
            'site_url'         => 'required|valid_url',
            'meta_title'       => 'permit_empty|max_length[100]',
            'meta_description' => 'permit_empty|max_length[255]',

            'company_name'     => 'permit_empty|max_length[100]',
            'company_tagline'  => 'permit_empty|max_length[255]',
            'company_phone'    => 'permit_empty|max_length[50]',
            'whatsapp_number'  => 'permit_empty|max_length[50]',
            'company_email'    => 'permit_empty|valid_email',
            'company_address'  => 'permit_empty',
            'google_map_iframe' => 'permit_empty',
            'footer_credits'   => 'permit_empty|max_length[255]',

            'canonical_url'    => 'permit_empty|valid_url',
            'ga_measurement_id' => 'permit_empty',
            'gtm_id'           => 'permit_empty',
            'smtp_host'        => 'permit_empty',
            'smtp_port'        => 'permit_empty|numeric',
            'smtp_user'        => 'permit_empty',
            'smtp_pass'        => 'permit_empty',
            'smtp_from_email'  => 'permit_empty|valid_email',
            'smtp_from_name'   => 'permit_empty',
            'ai_provider'      => 'permit_empty|in_list[gemini,openai]',
            'gemini_api_key'   => 'permit_empty',
            'openai_api_key'   => 'permit_empty',
            'openai_model'     => 'permit_empty',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please check the form for errors.');
        }



        // 2. Handle Image Uploads (Direct or Library)
        $files = ['logo', 'favicon', 'og_image'];
        $uploadPath = FCPATH . 'uploads/media/';
        
        foreach ($files as $fileKey) {
            // Check if selected from library (Post data will have path)
            if (isset($postData[$fileKey]) && strpos($postData[$fileKey], 'uploads/media/') === 0) {
                $settingsModel->setSetting($fileKey, $postData[$fileKey]);
            }

            // Check if uploaded directly
            $file = $this->request->getFile($fileKey);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $newName = $file->getRandomName();
                if ($file->move($uploadPath, $newName)) {
                    $settingsModel->setSetting($fileKey, 'uploads/media/' . $newName);
                }
            }
        }

        // 3. Save Other Settings
        if (isset($postData['csrf_test_name'])) unset($postData['csrf_test_name']);

        // List of toggle/checkbox fields to handle (default to '0' if not in POST)
        $toggles = ['enable_enquiry_form', 'enable_whatsapp_button', 'enable_indexing', 'enable_ga', 'enable_gtm', 'enable_meta_pixel', 'hero_show_static'];

        foreach ($toggles as $toggle) {
            if (!isset($postData[$toggle])) {
                $postData[$toggle] = '0';
            }
        }

        foreach ($postData as $key => $value) {
            // Skip files as they are handled above
            if (in_array($key, $files)) continue;
            
            $settingsModel->setSetting($key, $value);
        }

        return redirect()->to(base_url('admin/settings'))->with('success', 'Settings updated successfully.');
    }

    /**
     * Send a test email using current settings.
     */
    public function testEmail()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $json = $this->request->getJSON();
        $targetEmail = $json->email ?? null;

        if (!$targetEmail || !filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid recipient email address.']);
        }

        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getSettings();

        $email = \Config\Services::email();

        $config = [
            'protocol'   => $settings['mail_protocol'] ?? 'smtp',
            'SMTPHost'   => $settings['smtp_host'] ?? '',
            'SMTPUser'   => $settings['smtp_user'] ?? '',
            'SMTPPass'   => $settings['smtp_pass'] ?? '',
            'SMTPPort'   => $settings['smtp_port'] ?? 587,
            'SMTPCrypto' => $settings['smtp_encryption'] ?? 'tls',
            'mailType'   => 'html',
            'charset'    => 'utf-8',
        ];

        $email->initialize($config);
        $email->setFrom($settings['smtp_from_email'] ?? 'noreply@test.com', $settings['smtp_from_name'] ?? 'Test System');
        $email->setTo($targetEmail);
        $email->setSubject('SMTP Test Connection - ' . ($settings['site_name'] ?? 'System'));
        $email->setMessage('<h4>Connection Successful!</h4><p>This is a test email to verify your SMTP configuration. If you are reading this, your system is correctly configured to send emails.</p>');

        if ($email->send()) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Test email sent successfully! Please check your inbox.']);
        } else {
            $debugger = $email->printDebugger(['headers', 'subject', 'body']);
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to send email. Check your SMTP settings.', 'debug' => $debugger]);
        }
    }
}


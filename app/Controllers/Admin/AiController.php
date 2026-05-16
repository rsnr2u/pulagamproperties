<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\GeminiService;
use App\Libraries\OpenAiService;
use App\Models\SettingsModel;

class AiController extends BaseController
{
    protected $service;

    public function __construct()
    {
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getSettings();
        $provider = $settings['ai_provider'] ?? 'gemini';

        if ($provider === 'openai') {
            $this->service = new OpenAiService();
        } else {
            $this->service = new GeminiService();
        }
    }

    public function generateProjectDescription()
    {
        $title = $this->request->getPost('title');
        $location = $this->request->getPost('location');
        $features = $this->request->getPost('features');

        if (empty($title)) {
            return $this->response->setJSON(['error' => 'Project title is required.']);
        }

        $content = $this->service->generateProjectDescription($title, $location, $features);
        
        if (strpos($content, 'Error:') === 0 || strpos($content, 'AI Error:') === 0 || strpos($content, 'Exception:') === 0) {
            return $this->response->setJSON(['error' => $content, 'raw_content' => $content]);
        }

        return $this->response->setJSON(['content' => $content]);
    }

    public function generateSeo()
    {
        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');

        if (empty($title)) {
            return $this->response->setJSON(['error' => 'Title is required.']);
        }

        $content = $this->service->generateSeoMetadata($title, $description);
        
        if (strpos($content, 'Error:') === 0 || strpos($content, 'AI Error:') === 0 || strpos($content, 'Exception:') === 0) {
            return $this->response->setJSON(['error' => $content, 'raw_content' => $content]);
        }
        
        // Clean markdown blocks if present
        $cleanContent = $this->cleanJsonResponse($content);

        // Try to parse JSON
        $data = json_decode($cleanContent, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            return $this->response->setJSON($data);
        }

        return $this->response->setJSON([
            'raw_content' => $content, 
            'clean_content' => $cleanContent,
            'error' => 'AI response was not in valid JSON format.'
        ]);
    }

    private function cleanJsonResponse($content)
    {
        // 1. Remove markdown code blocks if they exist
        $content = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($content));
        
        // 2. Try to find the JSON object if there's still surrounding text
        $start = strpos($content, '{');
        $end = strrpos($content, '}');
        
        if ($start !== false && $end !== false) {
            return substr($content, $start, $end - $start + 1);
        }
        
        return $content;
    }

    public function generateBlog()
    {
        $title = $this->request->getPost('title');
        $keywords = $this->request->getPost('keywords');

        if (empty($title)) {
            return $this->response->setJSON(['error' => 'Blog title is required.']);
        }

        $content = $this->service->generateBlogPost($title, $keywords);

        if (strpos($content, 'Error:') === 0 || strpos($content, 'AI Error:') === 0 || strpos($content, 'Exception:') === 0) {
            return $this->response->setJSON(['error' => $content, 'raw_content' => $content]);
        }

        return $this->response->setJSON(['content' => $content]);
    }
}

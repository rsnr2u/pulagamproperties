<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use App\Models\SettingsModel;

class OpenAiService
{
    protected $apiKey;
    protected $model;
    protected $apiUrl = "https://api.openai.com/v1/chat/completions";

    public function __construct()
    {
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getSettings();
        
        $this->apiKey = $settings['openai_api_key'] ?? '';
        $this->model = $settings['openai_model'] ?? 'gpt-4o';
    }

    public function generateProjectDescription($title, $location, $features)
    {
        $prompt = "Write a professional real estate marketing description for a project named '{$title}' located in '{$location}'. Features: {$features}. Keep it elegant, trust-worthy and compelling. Format the response as HTML without any <html> or <body> tags. Include <h3> for headings if needed.";
        return $this->callApi($prompt);
    }

    public function generateBlogPost($title, $keywords = '')
    {
        $prompt = "Write a comprehensive, SEO-friendly blog post about '{$title}'. Focus keywords: {$keywords}. The tone should be professional and informative. Format the output in clean HTML. Start directly with the content. Avoid adding a title h1 inside the content as it is handled by the system.";
        return $this->callApi($prompt);
    }

    public function generateSeoMetadata($title, $description)
    {
        $prompt = "Based on the following blog title and content, generate SEO metadata.
        Title: {$title}
        Content: " . substr(strip_tags($description), 0, 1000) . "
        
        Return the result ONLY as a JSON object with these keys: 
        meta_title, meta_description, meta_keywords, og_title, og_description.
        Make them highly optimized for CTR.";
        
        return $this->callApi($prompt, true);
    }

    private function callApi($prompt, $jsonMode = false)
    {
        if (empty($this->apiKey)) {
            return "Error: OpenAI API Key is not configured in System Settings.";
        }

        $client = \Config\Services::curlrequest();

        try {
            $body = [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.7
            ];

            if ($jsonMode) {
                $body['response_format'] = ['type' => 'json_object'];
            }

            $response = $client->request('POST', $this->apiUrl, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => $body,
                'verify' => false, // Set to true in production
                'timeout' => 60
            ]);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['choices'][0]['message']['content'])) {
                return $result['choices'][0]['message']['content'];
            }

            return "AI Error: " . ($result['error']['message'] ?? 'Unknown OpenAI error.');

        } catch (\Exception $e) {
            return "Exception: " . $e->getMessage();
        }
    }
}

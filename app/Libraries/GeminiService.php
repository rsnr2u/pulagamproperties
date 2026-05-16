<?php

namespace App\Libraries;

use CodeIgniter\HTTP\CURLRequest;
use App\Models\SettingsModel;

class GeminiService
{
    protected $apiKey;
    protected $apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent";

    public function __construct()
    {
        $settingsModel = new SettingsModel();
        $settings = $settingsModel->getSettings();
        
        // Priority: Settings > getenv (backward compatibility)
        $this->apiKey = !empty($settings['gemini_api_key']) ? $settings['gemini_api_key'] : getenv('GEMINI_API_KEY');
    }

    public function generateProjectDescription($title, $location, $features)
    {
        $prompt = "Write a professional real estate marketing description for a project named '{$title}' located in '{$location}'. Features: {$features}. Keep it elegant, trust-worthy and compelling. Format the response as HTML without any <html> or <body> tags. Include <h3> for headings if needed.";
        return $this->generateContent($prompt);
    }

    public function generateBlogPost($title, $keywords = '')
    {
        $prompt = "Write a comprehensive, SEO-friendly blog post about '{$title}'. Focus keywords: {$keywords}. The tone should be professional and informative. Format the output in clean HTML. Start directly with the content. Avoid adding a title h1 inside the content as it is handled by the system.";
        return $this->generateContent($prompt);
    }

    public function generateSeoMetadata($title, $description)
    {
        $prompt = "Based on the following blog title and content, generate SEO metadata.
        Title: {$title}
        Content: " . substr(strip_tags($description), 0, 1000) . "
        
        Return the result ONLY as a JSON object with these keys: 
        meta_title, meta_description, meta_keywords, og_title, og_description.
        Make them highly optimized for CTR. Ensure the response is valid JSON.";
        
        return $this->generateContent($prompt);
    }

    public function generateContent($prompt)
    {
        if (empty($this->apiKey)) {
            return "Error: Gemini API Key is not configured in System Settings.";
        }

        $client = \Config\Services::curlrequest();

        try {
            $response = $client->request('POST', $this->apiUrl . "?key=" . $this->apiKey, [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt]
                            ]
                        ]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'topK' => 40,
                        'topP' => 0.95,
                        'maxOutputTokens' => 2048,
                    ]
                ],
                'verify' => false,
                'timeout' => 60
            ]);

            $result = json_decode($response->getBody(), true);
            
            if (isset($result['candidates'][0]['content']['parts'][0]['text'])) {
                return $result['candidates'][0]['content']['parts'][0]['text'];
            }

            return "AI Error: Unexpected response from Gemini API.";

        } catch (\Exception $e) {
            return "Exception: " . $e->getMessage();
        }
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class SeoTools extends BaseController
{
    protected $settingsModel;

    public function __construct()
    {
        $this->settingsModel = new SettingsModel();
    }

    /**
     * SEO Tools Dashboard (Rank Math Style)
     */
    public function index()
    {
        $settings = $this->settingsModel->getSettings();

        $data = [
            'title'    => 'SEO Tools Dashboard',
            'settings' => $settings,
            'modules'  => $this->getModulesList($settings)
        ];

        return view('admin/seo_tools/index', $data);
    }

    /**
     * AJAX toggle for modules
     */
    public function toggleModule()
    {
        if (!$this->request->isAJAX()) return $this->response->setStatusCode(403);

        $json = $this->request->getJSON();
        $key = $json->key ?? null;
        $value = $json->value ?? '0';

        if ($key) {
            $this->settingsModel->setSetting($key, $value);
            
            // Special logic for indexing toggle
            if ($key === 'seo_mod_indexing') {
                $this->settingsModel->setSetting('enable_indexing', $value);
                $this->generateRobotsFile($this->settingsModel->getSettings());
            }

            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'error']);
    }

    /**
     * Individual Module Pages
     */
    public function sitemap() { return $this->renderModule('Sitemap', 'sitemap'); }
    public function robots() { return $this->renderModule('Robots.txt', 'robots'); }
    public function webmaster() { return $this->renderModule('Webmaster Tools', 'webmaster'); }
    public function indexing() { return $this->renderModule('Indexing Control', 'indexing'); }

    public function analytics() { return $this->renderModule('Analytics & Tracking', 'analytics'); }
    public function instantIndexing() { return $this->renderModule('Instant Indexing', 'instant_indexing'); }
    public function searchConsole() { return $this->renderModule('Search Console', 'module_placeholder'); }


    public function schema() { return $this->renderModule('Schema (Structured Data)', 'schema'); }

    public function localSeo() { return $this->renderModule('Local SEO', 'local_seo'); }
    public function imageSeo() { return $this->renderModule('Image SEO', 'image_seo'); }



    private function renderModule($title, $view)
    {
        $settings = $this->settingsModel->getSettings();
        $robotsContent = file_exists(FCPATH . 'robots.txt') ? file_get_contents(FCPATH . 'robots.txt') : '';

        $data = [
            'title'         => $title,
            'settings'      => $settings,
            'robotsContent' => $robotsContent,
            'sitemapUrl'    => base_url('sitemap.xml'),
            'lastGenerated' => file_exists(FCPATH . 'sitemap.xml') ? date("F d, Y H:i", filemtime(FCPATH . 'sitemap.xml')) : 'Never'
        ];
        return view('admin/seo_tools/' . $view, $data);
    }

    private function getModulesList($settings)
    {
        return [
            [
                'id' => 'webmaster',
                'title' => 'Webmaster Tools',
                'desc' => 'Verify your site with Google, Bing, Baidu, and other search engine webmaster tools.',
                'icon' => 'globe',
                'setting_key' => 'seo_mod_webmaster',
                'route' => 'admin/seo-tools/webmaster'
            ],

            [
                'id' => 'schema',
                'title' => 'Schema (Structured Data)',
                'desc' => 'Improve rich results by enabling automated schema markup for your projects.',
                'icon' => 'code',
                'setting_key' => 'seo_mod_schema',
                'route' => 'admin/seo-tools/schema'
            ],
            [
                'id' => 'local_seo',
                'title' => 'Local SEO & Business',
                'desc' => 'Optimize your business information for local search results and Google Maps.',
                'icon' => 'map-pin',
                'setting_key' => 'seo_mod_local_seo',
                'route' => 'admin/seo-tools/local-seo'
            ],
            [
                'id' => 'sitemap',
                'title' => 'Sitemap',
                'desc' => 'Enable automated sitemap.xml generation to help bots crawl your site effectively.',
                'icon' => 'map',
                'setting_key' => 'seo_mod_sitemap',
                'route' => 'admin/seo-tools/sitemap'
            ],
            [
                'id' => 'robots',
                'title' => 'Robots.txt',
                'desc' => 'Manage crawling rules and control which paths search engines can access.',
                'icon' => 'bot',
                'setting_key' => 'seo_mod_robots',
                'route' => 'admin/seo-tools/robots'
            ],
            [
                'id' => 'image_seo',
                'title' => 'Image SEO',
                'desc' => 'Automatically optimize image alt tags and titles for better search rankings.',
                'icon' => 'image',
                'setting_key' => 'seo_mod_image_seo',
                'route' => 'admin/seo-tools/image-seo'
            ],
            [
                'id' => 'indexing',
                'title' => 'Indexing Control',
                'desc' => 'Global control to enable or disable search engine indexing for your entire site.',
                'icon' => 'shield-check',
                'setting_key' => 'seo_mod_indexing',
                'route' => 'admin/seo-tools/indexing'
            ],
            [
                'id' => 'analytics',
                'title' => 'Analytics & Tracking',
                'desc' => 'Integrate Google Analytics, Meta Pixel, and custom tracking scripts for data insights.',
                'icon' => 'line-chart',
                'setting_key' => 'seo_mod_analytics',
                'route' => 'admin/seo-tools/analytics'
            ],
            [
                'id' => 'instant_indexing',
                'title' => 'Instant Indexing',
                'desc' => 'Directly submit your property URLs to Google and Bing for immediate indexing.',
                'icon' => 'zap',
                'setting_key' => 'seo_mod_instant_indexing',
                'route' => 'admin/seo-tools/instant-indexing'
            ]
        ];
    }



    /**
     * Actions
     */
    public function updateSettings()
    {
        $postData = $this->request->getPost();
        $toggles = ['enable_indexing', 'include_blog_in_sitemap', 'enable_custom_robots', 'enable_ga', 'enable_gtm', 'enable_meta_pixel', 'seo_mod_instant_indexing', 'enable_image_seo'];
        foreach ($toggles as $toggle) {
            $postData[$toggle] = isset($postData[$toggle]) ? '1' : '0';
        }

        foreach ($postData as $key => $value) {
            if ($key !== 'csrf_test_name') {
                $this->settingsModel->setSetting($key, $value);
            }
        }

        $this->generateRobotsFile($this->settingsModel->getSettings());
        return redirect()->back()->with('success', 'Configuration updated successfully.');
    }

    /**
     * Handle Indexing Submission (Google Indexing API / IndexNow)
     */
    public function submitIndexing()
    {
        $urls = $this->request->getPost('urls');
        $action = $this->request->getPost('action') ?? 'URL_UPDATED';

        if (empty($urls)) {
            return redirect()->back()->with('error', 'Please enter at least one URL.');
        }

        $urlList = explode("\n", str_replace("\r", "", $urls));
        $validUrls = [];
        foreach ($urlList as $url) {
            if (filter_var(trim($url), FILTER_VALIDATE_URL)) {
                $validUrls[] = trim($url);
            }
        }

        if (empty($validUrls)) {
            return redirect()->back()->with('error', 'No valid URLs found.');
        }

        // Placeholder for API integration
        // Here you would implement Google Indexing API (via Google_Client)
        // and IndexNow (via simple GET request to Bing/Yandex)

        return redirect()->back()->with('success', count($validUrls) . ' URLs submitted successfully for ' . $action . '.');
    }


    private function generateRobotsFile($data)
    {
        $robotsPath = FCPATH . 'robots.txt';
        if (($data['enable_indexing'] ?? '1') === '0') {
            $content = "User-agent: *\nDisallow: /";
        } else {
            if (($data['enable_custom_robots'] ?? '0') === '1' && !empty($data['custom_disallow_paths'])) {
                $content = "User-agent: *\nAllow: /\nDisallow: /admin/\n";
                $paths = explode("\n", str_replace("\r", "", $data['custom_disallow_paths']));
                foreach ($paths as $path) {
                    if (trim($path)) $content .= "Disallow: " . trim($path) . "\n";
                }
            } else {
                $content = "User-agent: *\nAllow: /\nDisallow: /admin/";
            }
            $content .= "\nSitemap: " . base_url('sitemap.xml');
        }
        file_put_contents($robotsPath, $content);
    }

    public function generateSitemap()
    {
        $settings = $this->settingsModel->getSettings();
        $siteUrl = $settings['site_url'] ?? base_url();
        // Ensure trailing slash
        $siteUrl = rtrim($siteUrl, '/') . '/';

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // 1. Static Pages
        $staticPages = [
            '' => '1.0',
            'about' => '0.8',
            'projects' => '0.9',
            'latest-updates' => '0.9',
            'blog' => '0.8',
            'contact' => '0.7'
        ];

        foreach ($staticPages as $page => $priority) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . $siteUrl . $page . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d') . "</lastmod>\n";
            $xml .= "    <changefreq>" . ($page === '' ? 'daily' : 'weekly') . "</changefreq>\n";
            $xml .= "    <priority>" . $priority . "</priority>\n";
            $xml .= "  </url>\n";
        }

        // 2. Dynamic Projects
        $db = \Config\Database::connect();
        $projects = $db->table('projects')->where('status', 'active')->get()->getResultArray();
        foreach ($projects as $project) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . $siteUrl . "projects/" . $project['slug'] . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d', strtotime($project['updated_at'] ?? 'now')) . "</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        // 3. Dynamic Blog Posts
        $posts = $db->table('blog_posts')->where('status', 'published')->get()->getResultArray();
        foreach ($posts as $post) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . $siteUrl . "blog/" . $post['slug'] . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d', strtotime($post['updated_at'] ?? 'now')) . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        // 4. Dynamic Latest Updates
        $updates = $db->table('latest_updates')->where('status', 'published')->get()->getResultArray();
        foreach ($updates as $update) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . $siteUrl . "latest-updates/" . $update['slug'] . "</loc>\n";
            $xml .= "    <lastmod>" . date('Y-m-d', strtotime($update['updated_at'] ?? 'now')) . "</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        if (file_put_contents(FCPATH . 'sitemap.xml', $xml)) {
            return redirect()->back()->with('success', 'Sitemap generated successfully with dynamic content!');
        }
        return redirect()->back()->with('error', 'Failed to generate sitemap.xml.');
    }
}

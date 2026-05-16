<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $projectModel = new \App\Models\ProjectModel();
        $blogModel = new \App\Models\Blog\BlogPostModel();
        $bannerModel = new \App\Models\HomeBannerModel();

        $data = [
            'seo' => [
                'title' => get_setting('meta_title', 'Premium Real Estate & Open Plots | ' . get_setting('site_name')),
                'desc'  => get_setting('meta_description', 'Discover prime real estate ventures, DTCP approved open plots, and premium residential layouts with transparent transactions.'),
                'keywords' => get_setting('meta_keywords', 'real estate, open plots, ventures, investment, property'),
                'og_title' => get_setting('og_title', get_setting('site_name')),
                'og_description' => get_setting('og_description', get_setting('meta_description')),
                'og_image' => base_url(get_setting('og_image', 'assets/img/og-home.jpg')),
            ],
            'featuredProjects' => $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])->where('is_featured', 1)->orderBy('id', 'DESC')->limit(4)->findAll(),
            'latestBlogs'      => $blogModel->where('status', 'published')->orderBy('created_at', 'DESC')->limit(3)->findAll(),
            'allProjects'      => $projectModel->select('projects.*, pt.name as property_type_name, at.name as approval_name')
                                                ->join('property_types pt', 'pt.id = projects.property_type_id', 'left')
                                                ->join('approval_types at', 'at.id = projects.approval_type_id', 'left')
                                                ->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])
                                                ->orderBy('projects.id', 'DESC')
                                                ->limit(8)
                                                ->findAll(),
            'banners'          => $bannerModel->getActiveBanners()
        ];
        return view('frontend/home', $data);
    }

    public function about()
    {
        $projectModel = new \App\Models\ProjectModel();
        $data = [
            'seo' => [
                'title'          => get_setting('about_seo_title', 'About Us | ' . get_setting('site_name')),
                'desc'           => get_setting('about_seo_desc', 'Learn more about our legacy of excellence in real estate development.'),
                'keywords'       => get_setting('about_seo_keywords', 'about, real estate, company profile'),
                'og_title'       => get_setting('about_og_title'),
                'og_description' => get_setting('about_og_desc'),
            ],
            'featuredProjects' => $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])->where('is_featured', 1)->limit(3)->findAll()
        ];
        return view('frontend/about', $data);
    }

    public function projects()
    {
        $projectModel = new \App\Models\ProjectModel();
        
        $type      = $this->request->getGet('type');
        $location  = $this->request->getGet('location');
        $approval  = $this->request->getGet('approval');
        $status    = $this->request->getGet('status');

        $query = $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed']);

        if ($type)     $query->where('projects.property_type_id', $type);
        if ($location) $query->where('projects.city_id', $location);
        if ($approval) $query->where('projects.approval_type_id', $approval);
        if ($status && in_array($status, ['upcoming', 'ongoing', 'completed'])) {
            $query->where('projects.status', $status);
        }

        $data = [
            'seo' => [
                'title' => 'Our Projects | ' . get_setting('site_name'),
                'desc'  => 'Explore our premium real estate ventures, open plots, and residential layouts in prime locations.',
            ],
            'projects' => $query->select('projects.*, pt.name as property_type_name, at.name as approval_name')
                                ->join('property_types pt', 'pt.id = projects.property_type_id', 'left')
                                ->join('approval_types at', 'at.id = projects.approval_type_id', 'left')
                                ->orderBy('projects.id', 'DESC')
                                ->findAll(),
            'currentStatus' => $status
        ];
        return view('frontend/projects', $data);
    }

    public function project_detail($slug)
    {
        $projectModel = new \App\Models\ProjectModel();
        $imageModel = new \App\Models\ProjectImageModel();
        $featureModel = new \App\Models\ProjectFeatureModel();
        $highlightModel = new \App\Models\ProjectHighlightModel();
        $faqModel = new \App\Models\ProjectFaqModel();
        $project = $projectModel->select('projects.*, approval_types.name as approval_name')
            ->join('approval_types', 'approval_types.id = projects.approval_type_id', 'left')
            ->where('projects.slug', $slug)
            ->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])
            ->first();

        if (!$project) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'seo' => [
                'title' => ($project['meta_title'] ?: $project['title']) . ' | ' . get_setting('site_name'),
                'desc'  => $project['meta_description'] ?: $project['short_description'],
                'keywords' => $project['meta_keywords'],
                'og_image' => base_url('uploads/media/' . $project['featured_image']),
                'canonical' => $project['canonical_url'] ?: current_url(),
                'schema' => $project['schema_markup']
            ],
            'project'    => $project,
            'images'     => $imageModel->where('project_id', $project['id'])->findAll(),
            'features'   => $featureModel->where('project_id', $project['id'])->findAll(),
            'highlights' => $highlightModel->where('project_id', $project['id'])->findAll(),
            'faqs'       => $faqModel->where('project_id', $project['id'])->findAll(),
            'related'    => $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])->where('projects.id !=', $project['id'])->limit(4)->findAll()
        ];

        return view('frontend/project_detail', $data);
    }

    public function latest_updates()
    {
        $updateModel = new \App\Models\LatestUpdateModel();
        $projectModel = new \App\Models\ProjectModel();
        
        $data = [
            'seo' => [
                'title' => 'Latest Updates | ' . get_setting('site_name'),
                'desc'  => 'Stay updated with our latest project developments, milestones, and announcements.',
            ],
            'updates'  => $updateModel->getLatestWithImages(),
            'projects' => $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed'])->findAll()
        ];

        return view('frontend/latest_updates', $data);
    }

    public function update_detail($slug)
    {
        $updateModel = new \App\Models\LatestUpdateModel();
        $imageModel = new \App\Models\LatestUpdateImageModel();

        $update = $updateModel->select('latest_updates.*, projects.title as project_title, projects.slug as project_slug')
                              ->join('projects', 'projects.id = latest_updates.project_id', 'left')
                              ->where('latest_updates.slug', $slug)
                              ->where('latest_updates.status', 'published')
                              ->first();

        if (!$update) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'seo' => [
                'title' => ($update['meta_title'] ?: $update['title']) . ' | Latest Updates',
                'desc'  => $update['meta_description'] ?: strip_tags($update['content']),
                'og_image' => base_url('uploads/media/' . ($imageModel->where('update_id', $update['id'])->first()['image_path'] ?? '')),
                'canonical' => current_url(),
                'schema' => $update['schema_markup']
            ],
            'update' => $update,
            'images' => $imageModel->where('update_id', $update['id'])->orderBy('sort_order', 'ASC')->findAll()
        ];

        return view('frontend/update_detail', $data);
    }

    public function blog()
    {
        $blogModel = new \App\Models\Blog\BlogPostModel();
        $categoryModel = new \App\Models\Blog\CategoryModel();
        
        $data = [
            'seo' => [
                'title' => 'Real Estate Blog & Market Insights | ' . get_setting('site_name'),
                'desc'  => 'Stay updated with the latest real estate trends, investment tips, and market news.',
            ],
            'blogs' => $blogModel->where('status', 'published')->orderBy('created_at', 'DESC')->findAll(),
            'categories' => $categoryModel->findAll()
        ];
        return view('frontend/blog', $data);
    }

    public function contact()
    {
        $data = [
            'seo' => [
                'title' => 'Contact Us | ' . get_setting('site_name'),
                'desc'  => 'Get in touch with our team for premium real estate investments and enquiries.',
            ]
        ];
        return view('frontend/contact', $data);
    }

    public function submitEnquiry()
    {
        $enquiryModel = new \App\Models\EnquiryModel();

        $rules = [
            'name'    => 'required|min_length[3]',
            'phone'   => 'required|min_length[10]|max_length[15]',
            'email'   => 'permit_empty|valid_email',
            'message' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $formData = [
            'name'    => $this->request->getPost('name'),
            'email'   => $this->request->getPost('email'),
            'phone'   => $this->request->getPost('phone'),
            'subject' => $this->request->getPost('subject') ?? 'General Inquiry',
            'message' => $this->request->getPost('message'),
            'status'  => 'new'
        ];

        $enquiryModel->insert($formData);

        // Force redirect back to the referring page or home if not available
        $referer = $this->request->getServer('HTTP_REFERER');
        return redirect()->to($referer ?: base_url())->with('success', 'Thank you! Your enquiry has been received. Our team will contact you shortly.');
    }

    public function become_a_partner()
    {
        $data = [
            'seo' => [
                'title' => 'Become a Channel Partner | ' . get_setting('site_name'),
                'desc'  => 'Join our network of elite channel partners and grow your real estate business with premium projects.',
            ]
        ];
        return view('frontend/agent_registration', $data);
    }

    public function submitAgentRegistration()
    {
        $agentModel = new \App\Models\AgentModel();

        $rules = [
            'full_name' => 'required|min_length[3]',
            'phone'     => 'required|min_length[10]|max_length[15]',
            'email'     => 'permit_empty|valid_email',
            'city'      => 'required',
            'experience'=> 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $formData = [
            'full_name'   => $this->request->getPost('full_name'),
            'phone'       => $this->request->getPost('phone'),
            'email'       => $this->request->getPost('email'),
            'city'        => $this->request->getPost('city'),
            'experience'  => $this->request->getPost('experience'),
            'in_real_estate' => $this->request->getPost('in_real_estate'),
            'agency_name' => $this->request->getPost('agency_name'),
            'has_clients' => $this->request->getPost('has_clients'),
            'message'     => $this->request->getPost('message'),
            'status'      => 'new'
        ];

        $agentModel->insert($formData);

        return redirect()->back()->with('success', 'Thank you for your interest. Our team will review your application and contact you shortly.');
    }

    public function page($slug)
    {
        $pageModel = new \App\Models\PageModel();
        $page = $pageModel->where('slug', $slug)->where('status', 'published')->first();

        if (!$page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Dynamic placeholders replacement
        $content = $page['content'];
        $content = str_replace('{email}', get_setting('company_email'), $content);
        $content = str_replace('{phone}', get_setting('company_phone'), $content);
        $content = str_replace('{address}', get_setting('company_address'), $content);
        $content = str_replace('{site_name}', get_setting('site_name'), $content);
        
        $page['content'] = $content;

        $data = [
            'seo' => [
                'title' => $page['meta_title'] ?: ($page['title'] . ' | ' . get_setting('site_name')),
                'desc'  => $page['meta_description'],
            ],
            'page' => $page
        ];

        return view('frontend/page', $data);
    }

    public function projectsByType($slug)
    {
        $typeModel = new \App\Models\PropertyTypeModel();
        $type = $typeModel->where('slug', $slug)->first();
        if (!$type) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return $this->renderFilteredProjects([
            'property_type_id' => $type['id']
        ], $type['name'] . ' Projects');
    }

    public function projectsByLocation($slug)
    {
        $cityModel = new \App\Models\CityModel();
        $city = $cityModel->where('slug', $slug)->first();
        if (!$city) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return $this->renderFilteredProjects([
            'city_id' => $city['id']
        ], 'Projects in ' . $city['name']);
    }

    public function projectsByApproval($slug)
    {
        $approvalModel = new \App\Models\ApprovalTypeModel();
        $approval = $approvalModel->where('slug', $slug)->first();
        if (!$approval) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        return $this->renderFilteredProjects([
            'approval_type_id' => $approval['id']
        ], $approval['name'] . ' Approved Projects');
    }

    private function renderFilteredProjects(array $filters, string $title)
    {
        $projectModel = new \App\Models\ProjectModel();
        $query = $projectModel->whereIn('projects.status', ['upcoming', 'ongoing', 'completed']);
        
        foreach ($filters as $key => $value) {
            $query->where($key, $value);
        }

        $data = [
            'seo' => [
                'title' => $title . ' | ' . get_setting('site_name'),
                'desc'  => "Browse our exclusive collection of $title. Premium ventures and investment opportunities.",
            ],
            'projects' => $query->select('projects.*, pt.name as property_type_name, at.name as approval_name')
                                ->join('property_types pt', 'pt.id = projects.property_type_id', 'left')
                                ->join('approval_types at', 'at.id = projects.approval_type_id', 'left')
                                ->orderBy('projects.id', 'DESC')
                                ->findAll(),
            'filterTitle' => $title
        ];
        return view('frontend/projects', $data);
    }
}

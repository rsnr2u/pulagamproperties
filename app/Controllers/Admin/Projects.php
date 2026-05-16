<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Models\ProjectImageModel;
use App\Models\ProjectFeatureModel;
use App\Models\ProjectHighlightModel;
use App\Models\PropertyTypeModel;
use App\Models\CityModel;
use App\Models\ApprovalTypeModel;
use App\Models\ProjectPlotModel;
use App\Models\ProjectFaqModel;

class Projects extends BaseController
{
    protected $projectModel;
    protected $imageModel;
    protected $featureModel;
    protected $highlightModel;
    protected $faqModel;
    protected $typeModel;
    protected $cityModel;
    protected $approvalModel;
    protected $plotModel;
    protected $db;

    public function __construct()
    {
        $this->projectModel  = new ProjectModel();
        $this->imageModel    = new ProjectImageModel();
        $this->featureModel  = new ProjectFeatureModel();
        $this->highlightModel = new ProjectHighlightModel();
        $this->faqModel      = new ProjectFaqModel();
        $this->typeModel     = new PropertyTypeModel();
        $this->cityModel     = new CityModel();
        $this->approvalModel = new ApprovalTypeModel();
        $this->plotModel     = new ProjectPlotModel();
        $this->db            = \Config\Database::connect();
        helper(['url', 'form', 'text']);
    }

    public function index()
    {
        $projects = $this->projectModel
            ->select('projects.*, property_types.name as property_type_name, cities.name as city_name')
            ->join('property_types', 'property_types.id = projects.property_type_id', 'left')
            ->join('cities', 'cities.id = projects.city_id', 'left')
            ->orderBy('projects.created_at', 'DESC')
            ->findAll();

        $data = [
            'title'    => 'Manage Properties',
            'projects' => $projects
        ];
        return view('admin/projects/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Launch New Property',
            'project'    => null,
            'features'   => [],
            'highlights' => [],
            'images'     => [],
            'types'      => $this->typeModel->where('status', 'active')->findAll(),
            'cities'     => $this->cityModel->where('status', 'active')->findAll(),
            'approvals'  => $this->approvalModel->where('status', 'active')->findAll(),
        ];
        return view('admin/projects/form', $data);
    }

    public function store()
    {
        if (!$this->validate($this->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->transBegin();

        try {
            // 1. Primary Project Data
            $title = $this->request->getPost('title');
            $projectData = [
                'property_type_id'  => $this->request->getPost('property_type_id'),
                'city_id'           => $this->request->getPost('city_id'),
                'approval_type_id'  => $this->request->getPost('approval_type_id'),
                'approval_number'   => $this->request->getPost('approval_number'),
                'title'             => $title,
                'slug'              => $this->request->getPost('slug') ?: url_title($title, '-', true),
                'pricing_type'      => $this->request->getPost('pricing_type'),
                'price_per_unit'    => $this->request->getPost('price_per_unit'),
                'offer_price'       => $this->request->getPost('offer_price') ?: null,
                'area'              => $this->request->getPost('area'),
                'total_plots'       => $this->request->getPost('total_plots'),
                'plot_sizes'        => $this->request->getPost('plot_sizes'),
                'area_unit'         => $this->request->getPost('area_unit'),
                'total_price'       => $this->request->getPost('total_price'),
                'price_label'       => $this->request->getPost('price_label') ?: null,
                'address'           => $this->request->getPost('address'),

                'short_description' => $this->request->getPost('short_description'),
                'description'       => $this->request->getPost('description'),
                'status'            => $this->request->getPost('status') ?: 'upcoming',
                'is_featured'       => $this->request->getPost('is_featured') ? 1 : 0,
                'meta_title'        => $this->request->getPost('meta_title'),
                'meta_description'  => $this->request->getPost('meta_description'),
                'meta_keywords'     => $this->request->getPost('meta_keywords'),
                'canonical_url'     => $this->request->getPost('canonical_url'),
                'og_title'          => $this->request->getPost('og_title'),
                'og_description'    => $this->request->getPost('og_description'),
                'og_image'          => $this->request->getPost('og_image'),
                'schema_markup'     => $this->request->getPost('schema_markup'),
                'robots_meta'       => $this->request->getPost('robots_meta'),
                'geo_region'        => $this->request->getPost('geo_region') ?: 'IN-AP',
                'geo_placename'     => $this->request->getPost('geo_placename') ?: 'Guntur',
            ];

            // Handle Featured Image
            $projectData['featured_image'] = $this->request->getPost('featured_image');
            $featuredImg = $this->request->getFile('featured_image');
            if ($featuredImg && $featuredImg->isValid() && !$featuredImg->hasMoved()) {
                $newName = $featuredImg->getRandomName();
                $featuredImg->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['featured_image'] = $webpName ?: $newName;
            }


            // Handle Brochure Upload
            $projectData['brochure'] = $this->request->getPost('brochure');
            $brochureFile = $this->request->getFile('brochure');
            if ($brochureFile && $brochureFile->isValid() && !$brochureFile->hasMoved()) {
                $newName = $brochureFile->getRandomName();
                $brochureFile->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['brochure'] = $webpName ?: $newName;
            }

            // Handle Project Layout Upload
            $projectData['project_layout'] = $this->request->getPost('project_layout');
            $layoutFile = $this->request->getFile('project_layout');
            if ($layoutFile && $layoutFile->isValid() && !$layoutFile->hasMoved()) {
                $newName = $layoutFile->getRandomName();
                $layoutFile->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['project_layout'] = $webpName ?: $newName;
            }

            $projectId = $this->projectModel->insert($projectData);

            if (!$projectId) {
                // If model validation or insert fails, throw exception with errors
                $errors = $this->projectModel->errors();
                throw new \Exception('Database Insert Failed: ' . (is_array($errors) ? implode(', ', $errors) : 'Unknown error'));
            }

            // 2. Relational Features
            $features = $this->request->getPost('features');
            if (!empty($features)) {
                foreach ($features as $f) {
                    if (trim($f)) $this->featureModel->insert(['project_id' => $projectId, 'feature' => $f]);
                }
            }

            // 3. Relational Highlights
            $highlights = $this->request->getPost('highlights');
            if (!empty($highlights)) {
                foreach ($highlights as $h) {
                    if (trim($h)) $this->highlightModel->insert(['project_id' => $projectId, 'highlight' => $h]);
                }
            }

            // 3.5 Relational FAQs
            $faqs = $this->request->getPost('faqs');
            if (!empty($faqs)) {
                foreach ($faqs as $faq) {
                    if (!empty($faq['question']) && !empty($faq['answer'])) {
                        $this->faqModel->insert([
                            'project_id' => $projectId,
                            'question'   => $faq['question'],
                            'answer'     => $faq['answer']
                        ]);
                    }
                }
            }

            // 4. Multi-Media (Gallery & Slider)
            $this->uploadRelationalMedia($projectId, 'gallery_images', 'gallery', 'gallery_images_lib');
            $this->uploadRelationalMedia($projectId, 'slider_images', 'slider', 'slider_images_lib');

            // 5. Automated Plot Generation (CRM)
            $totalPlots = (int)$this->request->getPost('total_plots');
            $this->syncProjectPlots($projectId, $totalPlots);

            $this->db->transCommit();
            return redirect()->to('admin/projects')->with('success', 'Project published successfully');

        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Project Store Failed: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Operation failed: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return redirect()->to('admin/projects')->with('error', 'Project not found');

        $data = [
            'title'      => 'Refine Property: ' . $project['title'],
            'project'    => $project,
            'features'   => $this->featureModel->where('project_id', $id)->findAll(),
            'highlights' => $this->highlightModel->where('project_id', $id)->findAll(),
            'faqs'       => $this->faqModel->where('project_id', $id)->findAll(),
            'images'     => $this->imageModel->where('project_id', $id)->findAll(),
            'types'      => $this->typeModel->where('status', 'active')->findAll(),
            'cities'     => $this->cityModel->where('status', 'active')->findAll(),
            'approvals'  => $this->approvalModel->where('status', 'active')->findAll(),
        ];
        return view('admin/projects/form', $data);
    }

    public function update($id)
    {
        if (!$this->projectModel->find($id)) return redirect()->to('admin/projects')->with('error', 'Project not found');
        if (!$this->validate($this->getValidationRules())) return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());

        $this->db->transBegin();

        try {
            $projectData = [
                'property_type_id'  => $this->request->getPost('property_type_id'),
                'city_id'           => $this->request->getPost('city_id'),
                'approval_type_id'  => $this->request->getPost('approval_type_id'),
                'approval_number'   => $this->request->getPost('approval_number'),
                'title'             => $this->request->getPost('title'),
                'slug'              => $this->request->getPost('slug'),
                'pricing_type'      => $this->request->getPost('pricing_type'),
                'price_per_unit'    => $this->request->getPost('price_per_unit'),
                'offer_price'       => $this->request->getPost('offer_price') ?: null,
                'area'              => $this->request->getPost('area'),
                'total_plots'       => $this->request->getPost('total_plots'),
                'plot_sizes'        => $this->request->getPost('plot_sizes'),
                'area_unit'         => $this->request->getPost('area_unit'),
                'total_price'       => $this->request->getPost('total_price'),
                'price_label'       => $this->request->getPost('price_label') ?: null,
                'address'           => $this->request->getPost('address'),

                'short_description' => $this->request->getPost('short_description'),
                'description'       => $this->request->getPost('description'),
                'status'            => $this->request->getPost('status') ?: 'upcoming',
                'is_featured'       => $this->request->getPost('is_featured') ? 1 : 0,
                'meta_title'        => $this->request->getPost('meta_title'),
                'meta_description'  => $this->request->getPost('meta_description'),
                'meta_keywords'     => $this->request->getPost('meta_keywords'),
                'canonical_url'     => $this->request->getPost('canonical_url'),
                'og_title'          => $this->request->getPost('og_title'),
                'og_description'    => $this->request->getPost('og_description'),
                'og_image'          => $this->request->getPost('og_image'),
                'schema_markup'     => $this->request->getPost('schema_markup'),
                'robots_meta'       => $this->request->getPost('robots_meta'),
                'geo_region'        => $this->request->getPost('geo_region') ?: 'IN-AP',
                'geo_placename'     => $this->request->getPost('geo_placename') ?: 'Guntur',
            ];

            // New Featured Image
            if ($this->request->getPost('featured_image')) {
                $projectData['featured_image'] = $this->request->getPost('featured_image');
            }
            $featuredImg = $this->request->getFile('featured_image');
            if ($featuredImg && $featuredImg->isValid() && !$featuredImg->hasMoved()) {
                $newName = $featuredImg->getRandomName();
                $featuredImg->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['featured_image'] = $webpName ?: $newName;
            }


            // Handle Brochure Upload
            if ($this->request->getPost('brochure')) {
                $projectData['brochure'] = $this->request->getPost('brochure');
            }
            $brochureFile = $this->request->getFile('brochure');
            if ($brochureFile && $brochureFile->isValid() && !$brochureFile->hasMoved()) {
                $newName = $brochureFile->getRandomName();
                $brochureFile->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['brochure'] = $webpName ?: $newName;
            }

            // Handle Project Layout Upload
            if ($this->request->getPost('project_layout')) {
                $projectData['project_layout'] = $this->request->getPost('project_layout');
            }
            $layoutFile = $this->request->getFile('project_layout');
            if ($layoutFile && $layoutFile->isValid() && !$layoutFile->hasMoved()) {
                $newName = $layoutFile->getRandomName();
                $layoutFile->move(FCPATH . 'uploads/media', $newName);
                
                helper('image');
                $webpName = convert_to_webp(FCPATH . 'uploads/media/' . $newName);
                $projectData['project_layout'] = $webpName ?: $newName;
            }

            if (!$this->projectModel->update($id, $projectData)) {
                $errors = $this->projectModel->errors();
                throw new \Exception('Database Update Failed: ' . (is_array($errors) ? implode(', ', $errors) : 'Unknown error'));
            }

            // Refresh Relational Lists
            $this->featureModel->where('project_id', $id)->delete();
            $features = $this->request->getPost('features');
            if (!empty($features)) {
                foreach ($features as $f) {
                    if (trim($f)) $this->featureModel->insert(['project_id' => $id, 'feature' => $f]);
                }
            }

            $this->highlightModel->where('project_id', $id)->delete();
            $highlights = $this->request->getPost('highlights');
            if (!empty($highlights)) {
                foreach ($highlights as $h) {
                    if (trim($h)) $this->highlightModel->insert(['project_id' => $id, 'highlight' => $h]);
                }
            }

            // Sync FAQs
            $this->faqModel->where('project_id', $id)->delete();
            $faqs = $this->request->getPost('faqs');
            if (!empty($faqs)) {
                foreach ($faqs as $faq) {
                    if (!empty($faq['question']) && !empty($faq['answer'])) {
                        $this->faqModel->insert([
                            'project_id' => $id,
                            'question'   => $faq['question'],
                            'answer'     => $faq['answer']
                        ]);
                    }
                }
            }

            // Append New Media
            $this->uploadRelationalMedia($id, 'gallery_images', 'gallery', 'gallery_images_lib');
            $this->uploadRelationalMedia($id, 'slider_images', 'slider', 'slider_images_lib');

            // Sync Plots (Add missing plots if total_plots increased)
            $totalPlots = (int)$this->request->getPost('total_plots');
            $this->syncProjectPlots($id, $totalPlots);

            $this->db->transCommit();
            return redirect()->to('admin/projects')->with('success', 'Project updated successfully');

        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return redirect()->to('admin/projects')->with('error', 'Project not found');

        $this->db->transBegin();
        try {
            // Delete all physical files
            $this->deleteProjectFiles($id, $project['featured_image']);
            
            $this->projectModel->delete($id);
            $this->db->transCommit();
            return redirect()->to('admin/projects')->with('success', 'Project purged successfully');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('admin/projects')->with('error', 'Purge failed: ' . $e->getMessage());
        }
    }

    private function getValidationRules()
    {
        return [
            'title'             => 'required|min_length[3]|max_length[255]',
            'property_type_id'  => 'required',
            'city_id'           => 'required',
            'pricing_type'      => 'required',
            'price_per_unit'    => 'required|numeric',
            'area'              => 'permit_empty|numeric',
            'total_plots'       => 'permit_empty|numeric',
            'description'       => 'required'
        ];
    }

    private function uploadRelationalMedia($projectId, $postName, $mediaType, $libPostName = null)
    {
        $files = $this->request->getFiles();
        
        // 1. Handle Library Selections
        if ($libPostName && $libData = $this->request->getPost($libPostName)) {
            $images = json_decode($libData, true);
            if (is_array($images)) {
                foreach ($images as $imgName) {
                    $this->imageModel->insert([
                        'project_id' => $projectId,
                        'image'      => $imgName,
                        'type'       => $mediaType
                    ]);
                }
            }
        }

        // 2. Handle Direct Uploads
        if (isset($files[$postName])) {
            foreach ($files[$postName] as $img) {
                if ($img->isValid() && !$img->hasMoved()) {
                    $newName = $img->getRandomName();
                    $img->move(FCPATH . 'uploads/media', $newName);
                    $this->imageModel->insert([
                        'project_id' => $projectId,
                        'image'      => $newName,
                        'type'       => $mediaType
                    ]);
                }
            }
        }
    }

    private function deleteProjectFiles($projectId, $featuredImage)
    {
        $images = $this->imageModel->where('project_id', $projectId)->findAll();
        $basePath = FCPATH . 'uploads/media/';
        
        // Relational Gallery/Slider images
        foreach ($images as $img) {
            if (file_exists($basePath . $img['image'])) unlink($basePath . $img['image']);
        }

        // Primary featured image
        if ($featuredImage && file_exists($basePath . $featuredImage)) {
            unlink($basePath . $featuredImage);
        }

    }

    private function syncProjectPlots(int $projectId, int $totalPlots)
    {
        if ($totalPlots <= 0) return;

        // 1. Get existing plots for this project to avoid duplicates
        $existingPlots = $this->plotModel->where('project_id', $projectId)
                                         ->select('plot_number')
                                         ->findAll();
        $existingNumbers = array_column($existingPlots, 'plot_number');

        $plotsToInsert = [];
        for ($i = 1; $i <= $totalPlots; $i++) {
            $plotNumber = (string)$i;
            
            if (!in_array($plotNumber, $existingNumbers)) {
                $plotsToInsert[] = [
                    'company_id'  => 1, // Default company
                    'project_id'  => $projectId,
                    'plot_number' => $plotNumber,
                    'status'      => 'available'
                ];
            }
        }

        // 2. Batch insert new plots
        if (!empty($plotsToInsert)) {
            $this->plotModel->insertBatch($plotsToInsert);
        }
    }
}

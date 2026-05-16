<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="<?= base_url('admin/projects') ?>" class="text-decoration-none text-secondary small fw-medium d-flex align-items-center gap-1 mb-1 hover:text-primary">
                <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Back to Projects
            </a>
            <h1 class="h4 fw-bold text-dark mb-0"><?= esc($title ?? 'Add Project') ?></h1>
        </div>
    </div>

    <!-- ERROR BLOCK -->
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 small py-2 fade show mb-3">
            <i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> <?= esc(session('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 small py-2 fade show">
            <ul class="mb-0 ps-3">
                <?php foreach (session('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= isset($project) ? base_url('admin/projects/update/' . $project['id']) : base_url('admin/projects/store') ?>" method="POST" enctype="multipart/form-data" id="projectForm">
        <?= csrf_field() ?>
        
        <div class="row g-4 position-relative">
            
            <!-- LEFT COLUMN (70%) -->
            <div class="col-12 col-lg-8 pe-lg-3">
                <div class="d-flex flex-column gap-4 pb-5">
                    
                    <!-- 1. Basic Information -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom">
                            <i data-lucide="info" style="width: 18px; height: 18px;"></i> Basic Information
                        </div>
                        <div class="p-3">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-bold small text-secondary">Project Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" id="title" value="<?= old('title', $project['title'] ?? '') ?>" placeholder="Enter project name..." required>
                            </div>
                            <div class="mb-3">
                                <label for="slug" class="form-label fw-bold small text-secondary">URL Slug <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted"><i data-lucide="link" style="width: 14px; height: 14px;"></i></span>
                                    <input type="text" class="form-control text-muted" name="slug" id="slug" value="<?= old('slug', $project['slug'] ?? '') ?>" placeholder="auto-generated-slug" required>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label for="short_description" class="form-label fw-bold small text-secondary">Short Description</label>
                                <textarea class="form-control" name="short_description" id="short_description" rows="2" placeholder="Brief marketing catchphrase..."><?= old('short_description', $project['short_description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Full Description -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 pt-2 pb-0 mb-0 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div><i data-lucide="align-left" style="width: 18px; height: 18px;"></i> Full Description</div>
                                <button type="button" class="btn btn-xs btn-outline-primary fw-bold" id="btnAiProject">
                                    <i data-lucide="sparkles" style="width: 12px; height: 12px;"></i> Write with AI
                                </button>
                            </div>
                            <ul class="nav nav-tabs border-bottom-0" id="descTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active py-1 px-3 small fw-bold" id="visual-tab" data-bs-toggle="tab" data-bs-target="#visual-panel" type="button" role="tab">Visual Editor</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-1 px-3 small fw-bold" id="html-tab" data-bs-toggle="tab" data-bs-target="#html-panel" type="button" role="tab">HTML Source</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content" id="descTabsContent">
                            <div class="tab-pane fade show active" id="visual-panel" role="tabpanel" aria-labelledby="visual-tab">
                                <div class="p-0">
                                    <textarea class="form-control" id="richEditor"><?= old('description', $project['description'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="html-panel" role="tabpanel" aria-labelledby="html-tab">
                                <div class="p-3">
                                    <textarea class="form-control font-monospace text-dark bg-light" id="htmlEditor" name="description" rows="15" style="font-size: 13px; line-height: 1.5;"><?= old('description', $project['description'] ?? '') ?></textarea>
                                    <div class="mt-2 x-small text-muted italic">Note: Any changes made here will be reflected in the visual editor when you switch back.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Project Details -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom">
                            <i data-lucide="map-pin" style="width: 18px; height: 18px;"></i> Project Details
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="property_type_id" class="form-label fw-bold small text-secondary">Property Type <span class="text-danger">*</span></label>
                                    <select class="form-select" name="property_type_id" id="property_type_id" required>
                                        <option value="">Select Type</option>
                                        <?php if(isset($types)) foreach($types as $t): ?>
                                            <option value="<?= $t['id'] ?>" <?= old('property_type_id', $project['property_type_id'] ?? '') == $t['id'] ? 'selected' : '' ?>><?= esc($t['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="approval_type_id" class="form-label fw-bold small text-secondary">Approval Type</label>
                                    <select class="form-select" name="approval_type_id" id="approval_type_id">
                                        <option value="">Select Approval</option>
                                        <?php if(isset($approvals)) foreach($approvals as $a): ?>
                                            <option value="<?= $a['id'] ?>" <?= old('approval_type_id', $project['approval_type_id'] ?? '') == $a['id'] ? 'selected' : '' ?>><?= esc($a['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="city_id" class="form-label fw-bold small text-secondary">Location / City <span class="text-danger">*</span></label>
                                    <select class="form-select" name="city_id" id="city_id" required>
                                        <option value="">Select Location</option>
                                        <?php if(isset($cities)) foreach($cities as $c): ?>
                                            <option value="<?= $c['id'] ?>" <?= old('city_id', $project['city_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-12">
                                    <label for="approval_number" class="form-label fw-bold small text-secondary">Approval Number (RERA/DTCP/LP No.)</label>
                                    <input type="text" class="form-control" name="approval_number" id="approval_number" value="<?= old('approval_number', $project['approval_number'] ?? '') ?>" placeholder="e.g. RERA-123/2024 or LP No. 45/2023">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label fw-bold small text-secondary">Full Address</label>
                                <textarea class="form-control" name="address" id="address" rows="2" placeholder="Sector 4, Main Road, Landmark..."><?= old('address', $project['address'] ?? '') ?></textarea>
                            </div>

                        </div>
                    </div>

                    <!-- 3.5 Pricing & Inventory -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom">
                            <i data-lucide="banknote" style="width: 18px; height: 18px;"></i> Pricing & Inventory
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="pricing_type" class="form-label fw-bold small text-secondary">Pricing Type <span class="text-danger">*</span></label>
                                    <select class="form-select" name="pricing_type" id="pricing_type" required>
                                        <option value="sqyd" <?= old('pricing_type', $project['pricing_type'] ?? '') === 'sqyd' ? 'selected' : '' ?>>Per Sq.Yd</option>
                                        <option value="sqft" <?= old('pricing_type', $project['pricing_type'] ?? '') === 'sqft' ? 'selected' : '' ?>>Per Sq.Ft</option>
                                        <option value="unit" <?= old('pricing_type', $project['pricing_type'] ?? '') === 'unit' ? 'selected' : '' ?>>Fixed Price</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="price_per_unit" class="form-label fw-bold small text-secondary">Price Per Unit <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="price_per_unit" id="price_per_unit" value="<?= old('price_per_unit', $project['price_per_unit'] ?? '') ?>" placeholder="e.g. 15000" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="offer_price" class="form-label fw-bold small text-secondary">Offer Price (Optional)</label>
                                    <input type="number" class="form-control" name="offer_price" id="offer_price" value="<?= old('offer_price', $project['offer_price'] ?? '') ?>" placeholder="e.g. 13500">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="area" class="form-label fw-bold small text-secondary">Total Project Area</label>
                                    <input type="number" step="0.01" class="form-control" name="area" id="area" value="<?= old('area', $project['area'] ?? '') ?>" placeholder="e.g. 10.5">
                                </div>
                                <div class="col-md-4">
                                    <label for="area_unit" class="form-label fw-bold small text-secondary">Area Unit</label>
                                    <select class="form-select" name="area_unit" id="area_unit">
                                        <option value="Acres" <?= old('area_unit', $project['area_unit'] ?? '') === 'Acres' ? 'selected' : '' ?>>Acres</option>
                                        <option value="Sq.Yds" <?= old('area_unit', $project['area_unit'] ?? '') === 'Sq.Yds' ? 'selected' : '' ?>>Sq.Yds</option>
                                        <option value="Sq.Ft" <?= old('area_unit', $project['area_unit'] ?? '') === 'Sq.Ft' ? 'selected' : '' ?>>Sq.Ft</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="total_plots" class="form-label fw-bold small text-secondary">Total Plots / Units</label>
                                    <input type="number" class="form-control" name="total_plots" id="total_plots" value="<?= old('total_plots', $project['total_plots'] ?? '') ?>" placeholder="e.g. 150">
                                </div>
                                <div class="col-md-12">
                                    <label for="plot_sizes" class="form-label fw-bold small text-secondary">Plot Sizes (Comma Separated)</label>
                                    <input type="text" class="form-control" name="plot_sizes" id="plot_sizes" value="<?= old('plot_sizes', $project['plot_sizes'] ?? '') ?>" placeholder="e.g. 150, 200, 250 Sq.Yds">
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="total_price" class="form-label fw-bold small text-secondary">Price Starting From</label>
                                    <input type="text" class="form-control" name="total_price" id="total_price" value="<?= old('total_price', $project['total_price'] ?? '') ?>" placeholder="e.g. 25 Lakhs or 1.5 Cr">
                                </div>
                                <div class="col-md-6">
                                    <label for="price_label" class="form-label fw-bold small text-secondary">Price Label (Badge)</label>
                                    <input type="text" class="form-control" name="price_label" id="price_label" value="<?= old('price_label', $project['price_label'] ?? '') ?>" placeholder="e.g. Affordable Luxury">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4, 5 & 5.5 Features, Highlights and FAQs -->
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card-crm p-0 overflow-hidden h-100">
                                <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom d-flex justify-content-between align-items-center">
                                    <div><i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i> Project Features</div>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addRow('featuresContainer', 'features[]', 'Add feature (e.g. Gated Community)')">+</button>
                                </div>
                                <div class="p-3" id="featuresContainer">
                                    <?php 
                                    $currentFeatures = old('features', array_column($features ?? [], 'feature'));
                                    if (empty($currentFeatures)) $currentFeatures = [''];
                                    foreach ($currentFeatures as $f): ?>
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="text" class="form-control" name="features[]" value="<?= esc($f) ?>" placeholder="Add feature...">
                                            <button class="btn btn-outline-danger" type="button" onclick="this.parentElement.remove()"><i data-lucide="trash-2" style="width:14px; height:14px;"></i></button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card-crm p-0 overflow-hidden h-100">
                                <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom d-flex justify-content-between align-items-center">
                                    <div><i data-lucide="map" style="width: 18px; height: 18px;"></i> Location Highlights</div>
                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addRow('highlightsContainer', 'highlights[]', 'Add highlight (e.g. Near Airport)')">+</button>
                                </div>
                                <div class="p-3" id="highlightsContainer">
                                    <?php 
                                    $currentHighlights = old('highlights', array_column($highlights ?? [], 'highlight'));
                                    if (empty($currentHighlights)) $currentHighlights = [''];
                                    foreach ($currentHighlights as $h): ?>
                                        <div class="input-group input-group-sm mb-2">
                                            <input type="text" class="form-control" name="highlights[]" value="<?= esc($h) ?>" placeholder="Add highlight...">
                                            <button class="btn btn-outline-danger" type="button" onclick="this.parentElement.remove()"><i data-lucide="trash-2" style="width:14px; height:14px;"></i></button>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card-crm p-0 overflow-hidden">
                                <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom d-flex justify-content-between align-items-center">
                                    <div><i data-lucide="help-circle" style="width: 18px; height: 18px;"></i> Project FAQs (Schema Integrated)</div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-xs btn-outline-success fw-bold" id="btnGenFaqSchema">
                                            <i data-lucide="code" style="width: 12px; height: 12px;"></i> Auto Generate Schema
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick="addFaqRow()">+ Add FAQ</button>
                                    </div>
                                </div>
                                <div class="p-3" id="faqsContainer">
                                    <?php 
                                    $currentFaqs = old('faqs', $faqs ?? []);
                                    if (empty($currentFaqs)) $currentFaqs = [['question' => '', 'answer' => '']];
                                    foreach ($currentFaqs as $idx => $faq): ?>
                                        <div class="faq-row bg-light p-3 rounded-3 mb-3 border position-relative">
                                            <button type="button" class="btn btn-link text-danger position-absolute top-0 end-0 p-2" onclick="this.parentElement.remove()">
                                                <i data-lucide="x-circle" width="18"></i>
                                            </button>
                                            <div class="mb-2">
                                                <label class="x-small fw-bold text-secondary mb-1">Question</label>
                                                <input type="text" class="form-control form-control-sm faq-q" name="faqs[<?= $idx ?>][question]" value="<?= esc($faq['question']) ?>" placeholder="e.g. Is this project RERA approved?">
                                            </div>
                                            <div class="mb-0">
                                                <label class="x-small fw-bold text-secondary mb-1">Answer</label>
                                                <textarea class="form-control form-control-sm faq-a" name="faqs[<?= $idx ?>][answer]" rows="2" placeholder="Provide a detailed answer..."><?= esc($faq['answer']) ?></textarea>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 6. Enterprise SEO & Social -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom">
                            <div><i data-lucide="globe" style="width: 18px; height: 18px;"></i> Enterprise SEO & Social Media</div>
                        </div>
                        <div class="p-4">
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label for="meta_title" class="form-label fw-bold small text-secondary">SEO Meta Title</label>
                                    <input type="text" class="form-control" name="meta_title" id="meta_title" value="<?= old('meta_title', $project['meta_title'] ?? '') ?>" placeholder="Search Engine Title">
                                </div>
                                <div class="col-md-6">
                                    <label for="canonical_url" class="form-label fw-bold small text-secondary">Canonical URL</label>
                                    <input type="url" class="form-control" name="canonical_url" id="canonical_url" value="<?= old('canonical_url', $project['canonical_url'] ?? '') ?>" placeholder="https://...">
                                </div>
                                <div class="col-12">
                                    <label for="meta_description" class="form-label fw-bold small text-secondary">Meta Description</label>
                                    <textarea class="form-control" name="meta_description" id="meta_description" rows="2"><?= old('meta_description', $project['meta_description'] ?? '') ?></textarea>
                                </div>
                                <div class="col-md-6">
                                    <label for="meta_keywords" class="form-label fw-bold small text-secondary">Meta Keywords</label>
                                    <input type="text" class="form-control" name="meta_keywords" id="meta_keywords" value="<?= old('meta_keywords', $project['meta_keywords'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label for="robots_meta" class="form-label fw-bold small text-secondary">Robots Meta</label>
                                    <select class="form-select" name="robots_meta" id="robots_meta">
                                        <option value="index, follow" <?= old('robots_meta', $project['robots_meta'] ?? '') == 'index, follow' ? 'selected' : '' ?>>Index, Follow</option>
                                        <option value="noindex, follow" <?= old('robots_meta', $project['robots_meta'] ?? '') == 'noindex, follow' ? 'selected' : '' ?>>NoIndex, Follow</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="geo_region" class="form-label fw-bold small text-secondary">Geo Region</label>
                                    <input type="text" class="form-control" name="geo_region" id="geo_region" value="<?= old('geo_region', $project['geo_region'] ?? 'IN-AP') ?>" placeholder="e.g. IN-AP">
                                </div>
                                <div class="col-md-6">
                                    <label for="geo_placename" class="form-label fw-bold small text-secondary">Geo Placename</label>
                                    <input type="text" class="form-control" name="geo_placename" id="geo_placename" value="<?= old('geo_placename', $project['geo_placename'] ?? 'Guntur') ?>" placeholder="e.g. Guntur">
                                </div>
                            </div>
                            <div class="border rounded-4 p-3 mb-4 bg-light">
                                <h6 class="fw-bold small text-dark mb-3">Open Graph (Social Sharing)</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold x-small text-secondary">OG Title</label>
                                        <input type="text" class="form-control form-control-sm" name="og_title" value="<?= old('og_title', $project['og_title'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold x-small text-secondary">OG Image URL</label>
                                        <input type="text" class="form-control form-control-sm" name="og_image" value="<?= old('og_image', $project['og_image'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold x-small text-secondary">OG Description</label>
                                        <textarea class="form-control form-control-sm" name="og_description" rows="2"><?= old('og_description', $project['og_description'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="schema_markup" class="form-label fw-bold small text-secondary mb-0">JSON-LD Schema Markup</label>
                                    <button type="button" class="btn btn-xs btn-outline-primary fw-bold" id="btnGenSchema">
                                        <i data-lucide="code" style="width: 12px; height: 12px;"></i> Auto Generate
                                    </button>
                                </div>
                                <textarea class="form-control font-monospace x-small" name="schema_markup" id="schema_markup" rows="6" placeholder="Paste or generate JSON-LD schema here..."><?= old('schema_markup', $project['schema_markup'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- 7. Media Upload -->
                    <div class="card-crm p-0 overflow-hidden">
                        <div class="card-crm-header bg-light px-3 py-2 mb-0 border-bottom">
                            <i data-lucide="image" style="width: 18px; height: 18px;"></i> Media Upload
                        </div>
                        <div class="p-3">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="brochure" class="form-label fw-bold small text-secondary">Brochure (PDF or Image)</label>
                                    <input type="file" class="form-control form-control-sm" name="brochure" id="brochure" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="mt-2">
                                        <?php if (!empty($project['brochure'])): ?>
                                            <div class="d-flex align-items-center gap-2 p-2 border rounded bg-light">
                                                <i data-lucide="file-check" class="text-success" width="16"></i>
                                                <span class="x-small text-truncate"><?= esc($project['brochure']) ?></span>
                                                <a href="<?= base_url('uploads/media/' . $project['brochure']) ?>" target="_blank" class="ms-auto x-small fw-bold text-primary">View</a>
                                            </div>
                                        <?php else: ?>
                                            <div class="x-small text-muted italic">No file uploaded.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="project_layout" class="form-label fw-bold small text-secondary">Project Layout (PDF or Image)</label>
                                    <input type="file" class="form-control form-control-sm" name="project_layout" id="project_layout" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="mt-2">
                                        <?php if (!empty($project['project_layout'])): ?>
                                            <div class="d-flex align-items-center gap-2 p-2 border rounded bg-light">
                                                <i data-lucide="map-pin" class="text-success" width="16"></i>
                                                <span class="x-small text-truncate"><?= esc($project['project_layout']) ?></span>
                                                <a href="<?= base_url('uploads/media/' . $project['project_layout']) ?>" target="_blank" class="ms-auto x-small fw-bold text-primary">View</a>
                                            </div>
                                        <?php else: ?>
                                            <div class="x-small text-muted italic">No file uploaded.</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small text-secondary mb-0">Project Gallery (Multiple)</label>
                                    <span class="badge bg-light text-muted border-0 fw-normal x-small">1200x800 px</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" id="btnSelectGallery">
                                    <i data-lucide="images" class="icon-sm"></i> Select Gallery Images
                                </button>
                                <input type="hidden" name="gallery_images_lib" id="gallery_images_input">
                                <div class="d-flex flex-wrap gap-2" id="galleryPreview">
                                    <?php if(isset($images)) foreach ($images as $img): if ($img['type'] === 'gallery'): ?>
                                        <div class="position-relative border rounded overflow-hidden" style="width: 80px; height: 80px;">
                                            <img src="<?= base_url('uploads/media/' . $img['image']) ?>" class="w-100 h-100 object-fit-cover">
                                        </div>
                                    <?php endif; endforeach; ?>
                                </div>
                            </div>
                            <div class="mb-0 pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small text-secondary mb-0">Slider Images (Multiple)</label>
                                    <span class="badge bg-light text-muted border-0 fw-normal x-small">1200x800 px</span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" id="btnSelectSlider">
                                    <i data-lucide="layout-template" class="icon-sm"></i> Select Slider Images
                                </button>
                                <input type="hidden" name="slider_images_lib" id="slider_images_input">
                                <div class="d-flex flex-wrap gap-2" id="sliderPreview">
                                    <?php if(isset($images)) foreach ($images as $img): if ($img['type'] === 'slider'): ?>
                                        <div class="position-relative border rounded overflow-hidden" style="width: 120px; height: 80px;">
                                            <img src="<?= base_url('uploads/media/' . $img['image']) ?>" class="w-100 h-100 object-fit-cover">
                                        </div>
                                    <?php endif; endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- End Flex Column -->
            </div> <!-- End Col-8 -->

            <!-- RIGHT COLUMN (30% Sticky) -->
            <div class="col-12 col-lg-4">
                <div class="d-flex flex-column gap-4 position-sticky" style="top: 80px;">
                    
                    <!-- 1. Action Panel -->
                    <div class="card-crm p-3">
                        <h6 class="fw-bold text-dark mb-3">Publish Actions</h6>
                        <div class="d-flex flex-column gap-2">
                            <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 py-2">
                                <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                                <?= isset($project) ? 'Update Project' : 'Save & Publish' ?>
                            </button>
                            <button type="button" class="btn btn-light border text-secondary fw-medium py-2">Save Draft</button>
                        </div>
                    </div>

                    <!-- 2. Listing Options -->
                    <div class="card-crm p-3">
                        <h6 class="fw-bold text-dark mb-3">Listing Options</h6>
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold small text-secondary">Project Status</label>
                            <select class="form-select form-select-sm" name="status" id="status">
                                <option value="upcoming" <?= old('status', $project['status'] ?? '') === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
                                <option value="ongoing" <?= old('status', $project['status'] ?? '') === 'ongoing' || old('status', $project['status'] ?? '') === 'active' ? 'selected' : '' ?>>Ongoing</option>
                                <option value="completed" <?= old('status', $project['status'] ?? '') === 'completed' ? 'selected' : '' ?>>Completed</option>
                            </select>
                        </div>
                        <div class="form-check form-switch m-0 pt-2 border-top">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="is_featured" value="1" <?= old('is_featured', $project['is_featured'] ?? 0) ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold text-dark" for="is_featured">Featured Property</label>
                        </div>
                    </div>

                    <!-- 3. Featured Image -->
                    <div class="card-crm p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0">Featured Image</h6>
                            <span class="badge bg-dark text-white border-0 fw-bold x-small">OG Image | 1200x800 px</span>
                        </div>
                        <div class="mb-2">
                            <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" id="btnSelectFeatured">
                                <i data-lucide="image" class="icon-sm"></i> Select from Library
                            </button>
                            <input type="hidden" name="featured_image" id="featured_image_input" value="<?= old('featured_image', $project['featured_image'] ?? '') ?>">
                        </div>
                        <div class="border rounded bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 150px;" id="featuredImagePreview">
                            <?php if (!empty($project['featured_image'])): ?>
                                <img src="<?= base_url('uploads/media/' . $project['featured_image']) ?>" class="w-100 h-100 object-fit-cover">
                            <?php else: ?>
                                <div class="text-muted small d-flex flex-column align-items-center">
                                    <i data-lucide="image" style="width: 24px; height: 24px; opacity: 0.5"></i>
                                    <span>No image selected</span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    </div>
                </div>
            </div>

        </div> <!-- End Row -->
    </form>
</div>

<!-- CKEditor 5 CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => { 
        lucide.createIcons(); 
        
        const editorElement = document.querySelector('#richEditor');
        const htmlElement = document.querySelector('#htmlEditor');
        const visualTab = document.querySelector('#visual-tab');
        const htmlTab = document.querySelector('#html-tab');

        if (editorElement) {
            ClassicEditor
                .create(editorElement, {
                    toolbar: {
                        items: [
                            'heading', '|',
                            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                            'outdent', 'indent', '|',
                            'blockQuote', 'insertTable', 'undo', 'redo'
                        ]
                    }
                })
                .then(newEditor => { 
                    window.editor = newEditor; 
                    
                    // Sync Visual -> HTML when switching tabs
                    htmlTab.addEventListener('shown.bs.tab', () => {
                        htmlElement.value = window.editor.getData();
                    });

                    // Sync HTML -> Visual when switching tabs
                    visualTab.addEventListener('shown.bs.tab', () => {
                        window.editor.setData(htmlElement.value);
                    });

                    // On form submit, ensure HTML element is updated from editor if currently in visual mode
                    document.getElementById('projectForm').addEventListener('submit', () => {
                        const activeTabId = document.querySelector('#descTabs .nav-link.active').id;
                        if (activeTabId === 'visual-tab') {
                            htmlElement.value = window.editor.getData();
                        }
                    });
                })
                .catch(error => { 
                    console.error('CKEditor Error:', error); 
                });
        }


        // Initialize Media Selectors
        initMediaSelector('btnSelectFeatured', 'featured_image_input', 'featuredImagePreview');
        initMediaSelector('btnSelectGallery', 'gallery_images_input', 'galleryPreview', { multiple: true });
        initMediaSelector('btnSelectSlider', 'slider_images_input', 'sliderPreview', { multiple: true });

        // AI Generation for Projects
        const btnAiProject = document.getElementById('btnAiProject');
        if (btnAiProject) {
            btnAiProject.addEventListener('click', async function() {
                const title = document.getElementById('title').value;
                const location = document.getElementById('city_id').options[document.getElementById('city_id').selectedIndex].text;
                const features = Array.from(document.querySelectorAll('input[name="features[]"]')).map(i => i.value).join(', ');

                if (!title) {
                    alert('Please enter a project title first.');
                    return;
                }

                btnAiProject.disabled = true;
                btnAiProject.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Writing...';

                try {
                    const response = await fetch('<?= base_url('admin/ai/generate-project-description') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body: `title=${encodeURIComponent(title)}&location=${encodeURIComponent(location)}&features=${encodeURIComponent(features)}`
                    });
                    const data = await response.json();
                    if (data.content) {
                        window.editor.setData(data.content);
                    } else {
                        alert(data.error || 'Failed to generate project description.');
                    }
                } catch (e) {
                    alert('Error connecting to AI service.');
                } finally {
                    btnAiProject.disabled = false;
                    btnAiProject.innerHTML = '<i data-lucide="sparkles" style="width: 12px;"></i> Write with AI';
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('#btnGenFaqSchema') || e.target.closest('#btnGenSchema')) {
            const btn = e.target.closest('#btnGenFaqSchema') || e.target.closest('#btnGenSchema');
            const originalHtml = btn.innerHTML;
            
            // 1. PROJECT SCHEMA (RealEstateListing)
            const title = document.getElementById('title').value;
            const shortDesc = document.getElementById('short_description').value;
            const slug = document.getElementById('slug').value;
            const address = document.getElementById('address').value;
            const citySelect = document.getElementById('city_id');
            const cityName = citySelect.options[citySelect.selectedIndex]?.text || '';
            const price = document.getElementById('total_price').value; // Use the text price
            const featuredImg = document.getElementById('featured_image_input').value;

            if (!title) {
                alert('Please enter a project title first.');
                return;
            }

            const projectSchema = {
                "@context": "https://schema.org/",
                "@type": "RealEstateListing",
                "name": title,
                "description": shortDesc || title,
                "url": "<?= base_url('projects/') ?>" + (slug || ""),
                "image": featuredImg ? "<?= base_url('uploads/media/') ?>" + featuredImg : "",
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": address || cityName,
                    "addressLocality": cityName,
                    "addressCountry": "IN"
                },
                "offers": {
                    "@type": "Offer",
                    "priceCurrency": "INR",
                    "price": price || "0",
                    "category": "Real Estate",
                    "availability": "https://schema.org/InStock"
                }
            };

            // 2. FAQ SCHEMA (FAQPage)
            const questions = document.querySelectorAll('.faq-q');
            const answers = document.querySelectorAll('.faq-a');
            const faqSchema = {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": []
            };

            questions.forEach((q, i) => {
                if (q.value.trim() && answers[i].value.trim()) {
                    faqSchema.mainEntity.push({
                        "@type": "Question",
                        "name": q.value.trim(),
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": answers[i].value.trim()
                        }
                    });
                }
            });

            // 3. BREADCRUMB SCHEMA (BreadcrumbList)
            const breadcrumbSchema = {
                "@context": "https://schema.org",
                "@type": "BreadcrumbList",
                "itemListElement": [{
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "<?= base_url() ?>"
                },{
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Projects",
                    "item": "<?= base_url('projects') ?>"
                },{
                    "@type": "ListItem",
                    "position": 3,
                    "name": title,
                    "item": "<?= base_url('projects/') ?>" + (slug || "")
                }]
            };

            // COMBINE ALL
            const fullSchema = 
                `<script type="application/ld+json">\n${JSON.stringify(projectSchema, null, 4)}\n<\/script>\n\n` +
                `<script type="application/ld+json">\n${JSON.stringify(breadcrumbSchema, null, 4)}\n<\/script>\n\n` +
                (faqSchema.mainEntity.length > 0 ? `<script type="application/ld+json">\n${JSON.stringify(faqSchema, null, 4)}\n<\/script>` : '');

            const schemaField = document.getElementById('schema_markup');
            const currentVal = schemaField.value.trim();

            if (currentVal && !confirm('This will replace your current schema markup with a freshly generated set (Project + Breadcrumb + FAQ). Proceed?')) {
                return;
            }

            schemaField.value = fullSchema;
            
            // Visual feedback
            btn.innerHTML = '<i data-lucide="check" style="width:12px;"></i> All Generated!';
            if(window.lucide) window.lucide.createIcons();
            setTimeout(() => { 
                btn.innerHTML = originalHtml;
                if(window.lucide) window.lucide.createIcons();
            }, 2000);
        }
    });

    function addRow(containerId, name, placeholder) {
        const container = document.getElementById(containerId);
        if (!container) return;
        const div = document.createElement('div');
        div.className = 'input-group input-group-sm mb-2';
        div.innerHTML = `
            <input type="text" class="form-control" name="${name}" placeholder="${placeholder}">
            <button class="btn btn-outline-danger" type="button" onclick="this.parentElement.remove()"><i data-lucide="trash-2" style="width:14px; height:14px;"></i></button>
        `;
        container.appendChild(div);
        if (window.lucide) lucide.createIcons();
    }

    function addFaqRow() {
        const container = document.getElementById('faqsContainer');
        if (!container) return;
        const index = container.querySelectorAll('.faq-row').length;
        const div = document.createElement('div');
        div.className = 'faq-row bg-light p-3 rounded-3 mb-3 border position-relative';
        div.innerHTML = `
            <button type="button" class="btn btn-link text-danger position-absolute top-0 end-0 p-2" onclick="this.parentElement.remove()">
                <i data-lucide="x-circle" width="18"></i>
            </button>
            <div class="mb-2">
                <label class="x-small fw-bold text-secondary mb-1">Question</label>
                <input type="text" class="form-control form-control-sm faq-q" name="faqs[${index}][question]" placeholder="Enter question...">
            </div>
            <div class="mb-0">
                <label class="x-small fw-bold text-secondary mb-1">Answer</label>
                <textarea class="form-control form-control-sm faq-a" name="faqs[${index}][answer]" rows="2" placeholder="Enter answer..."></textarea>
            </div>
        `;
        container.appendChild(div);
        if (window.lucide) lucide.createIcons();
    }
</script>

<style>
    .ck-editor__editable { min-height: 400px !important; border-top: 0 !important; border-bottom-left-radius: 0 !important; border-bottom-right-radius: 0 !important; border-left: 0 !important; border-right: 0 !important; }
    .ck-toolbar { border-top: 0 !important; border-left: 0 !important; border-right: 0 !important; background: #f8f9fa !important; }
    #descTabs .nav-link { border: none; color: #6c757d; border-bottom: 2px solid transparent; border-radius: 0; }
    #descTabs .nav-link.active { color: var(--brand-primary); border-bottom-color: var(--brand-primary); background: transparent; }
    #descTabs .nav-link:hover:not(.active) { color: #333; border-bottom-color: #dee2e6; }
</style>
<?= $this->endSection() ?>

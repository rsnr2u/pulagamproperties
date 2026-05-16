<?= $this->extend('admin/blog/layout') ?>

<?= $this->section('blog_content') ?>

<!-- Summernote Content Scripts -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<div class="container-fluid py-2">

    <form action="<?= base_url('admin/blog/posts/save') ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= $post['id'] ?? '' ?>">
        
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-start">
                    <i data-lucide="alert-circle" class="me-2 text-danger mt-1"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Please fix the following errors:</h6>
                        <ul class="mb-0 small ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Page Header -->
        <div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <h4 class="mb-0 fw-bold text-dark"><?= isset($post) ? 'Edit Post' : 'Add New Post' ?></h4>
                <p class="text-muted small mb-0">Create SEO-optimized content for your audience.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= base_url('admin/blog/posts') ?>" class="btn btn-light fw-bold px-4">Cancel</a>
                <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">Save Post</button>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Side: Content -->
            <div class="col-lg-8">
                <!-- Post Tabs -->
                <ul class="nav nav-pills bg-white p-1 rounded-3 mb-4 shadow-sm" id="postTabs" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 active fw-bold py-2 border-0" id="content-tab" data-bs-toggle="tab" data-bs-target="#content-section" type="button" role="tab">General</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 fw-bold py-2 border-0" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo-section" type="button" role="tab">SEO</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 fw-bold py-2 border-0" id="social-tab" data-bs-toggle="tab" data-bs-target="#social-section" type="button" role="tab">Social</button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100 fw-bold py-2 border-0" id="advanced-tab" data-bs-toggle="tab" data-bs-target="#advanced-section" type="button" role="tab">Advanced</button>
                    </li>
                </ul>

                <div class="tab-content" id="postTabsContent">
                    <!-- 1. Content Section -->
                    <div class="tab-pane fade show active" id="content-section" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label fw-bold text-dark small mb-0">Post Title <span class="text-danger">*</span></label>
                                        <button type="button" class="btn btn-xs btn-outline-primary d-flex align-items-center gap-1" id="btnAiBlog">
                                            <i data-lucide="sparkles" style="width: 12px;"></i> Write with AI
                                        </button>
                                    </div>
                                    <input type="text" name="title" id="post_title" class="form-control form-control-lg fw-bold" value="<?= esc($post['title'] ?? '') ?>" placeholder="Enter post title...">
                                    <div class="d-flex justify-content-between mt-1">
                                        <p class="text-muted small mb-0">Slug: <span id="slug_preview" class="text-primary"><?= esc($post['slug'] ?? 'post-slug') ?></span></p>
                                        <input type="hidden" name="slug" id="post_slug" value="<?= esc($post['slug'] ?? '') ?>">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold text-dark small mb-0">Post Content <span class="text-danger">*</span></label>
                                        <div class="nav nav-pills bg-light p-1 rounded-2 shadow-none border" style="font-size: 0.75rem;">
                                            <button class="nav-link active py-1 px-3 border-0 fw-bold" id="btn-visual" type="button" onclick="switchEditor('visual')">Visual</button>
                                            <button class="nav-link py-1 px-3 border-0 fw-bold text-muted" id="btn-html" type="button" onclick="switchEditor('html')">HTML</button>
                                        </div>
                                    </div>
                                    <div id="visual-container">
                                        <textarea name="content" id="editor" class="form-control" rows="20"><?= esc($post['content'] ?? '') ?></textarea>
                                    </div>
                                    <div id="html-container" style="display: none;">
                                        <textarea id="html-editor" class="form-control font-monospace bg-dark text-light" rows="25" style="font-size: 0.85rem;"></textarea>
                                    </div>
                                </div>


                                <div>
                                    <label class="form-label fw-bold text-dark small mb-1">Excerpt (Optional)</label>
                                    <textarea name="excerpt" class="form-control" rows="3" placeholder="Brief summary for list pages..."><?= esc($post['excerpt'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. SEO Section -->
                    <div class="tab-pane fade" id="seo-section" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                                    <h6 class="fw-bold text-dark mb-0">Search Engine Optimization</h6>
                                    <button type="button" class="btn btn-xs btn-outline-primary d-flex align-items-center gap-1" id="btnAiSeoBlog">
                                        <i data-lucide="sparkles" style="width: 12px;"></i> AI SEO
                                    </button>
                                </div>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Meta Title</label>
                                    <input type="text" name="meta_title" id="meta_title" class="form-control" value="<?= esc($post['meta_title'] ?? '') ?>" placeholder="Article Title | Site Name">
                                    <div class="progress mt-2" style="height: 4px;">
                                        <div id="title_progress" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <p class="text-muted small mt-1 mb-0">Ideal length: 50-60 characters. <span id="title_count">0</span> characters.</p>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Meta Description</label>
                                    <textarea name="meta_description" id="meta_desc" class="form-control" rows="3" placeholder="SEO summary..."><?= esc($post['meta_description'] ?? '') ?></textarea>
                                    <div class="progress mt-2" style="height: 4px;">
                                        <div id="desc_progress" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                                    </div>
                                    <p class="text-muted small mt-1 mb-0">Ideal length: 120-160 characters. <span id="desc_count">0</span> characters.</p>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Focus Keyword</label>
                                    <input type="text" name="focus_keyword" id="focus_keyword" class="form-control" value="<?= esc($post['focus_keyword'] ?? '') ?>" placeholder="e.g. real estate tips">
                                    <p class="text-muted small mt-1 mb-0">The main keyword you want to rank for.</p>
                                </div>

                                <div class="pt-3 border-top">
                                    <label class="form-label fw-bold text-dark small mb-3">Associated Tags</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <?php foreach ($tags as $tag) : ?>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" id="tag_<?= $tag['id'] ?>" <?= in_array($tag['id'], $selectedTags ?? []) ? 'checked' : '' ?>>
                                                <label class="form-check-label small fw-medium" for="tag_<?= $tag['id'] ?>">
                                                    <?= esc($tag['name']) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (empty($tags)) : ?>
                                        <p class="text-muted small mb-0 italic">No tags created yet. Manage tags in the Blog menu.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Social Section -->
                    <div class="tab-pane fade" id="social-section" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <h6 class="fw-bold text-dark mb-4 border-bottom pb-2">Social Sharing (Open Graph)</h6>
                                
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Facebook/Social Title</label>
                                    <input type="text" name="og_title" class="form-control" value="<?= esc($post['og_title'] ?? '') ?>">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Facebook/Social Description</label>
                                    <textarea name="og_description" class="form-control" rows="3"><?= esc($post['og_description'] ?? '') ?></textarea>
                                </div>

                                <div>
                                    <label class="form-label fw-bold text-dark small mb-1">Social Image (OG Image)</label>
                                    <button type="button" class="btn btn-sm btn-outline-primary w-100 mb-2" id="btnSelectOg">
                                        <i data-lucide="image" class="icon-sm"></i> Select Social Image
                                    </button>
                                    <input type="hidden" name="og_image" id="og-input" value="<?= $post['og_image'] ?? '' ?>">
                                    <div id="og-preview-container">
                                        <?php if (isset($post['og_image'])) : ?>
                                            <img src="<?= base_url('uploads/media/' . $post['og_image']) ?>" class="mt-2 rounded" style="max-width: 200px;">
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Advanced Section -->
                    <div class="tab-pane fade" id="advanced-section" role="tabpanel">
                        <div class="card border-0 shadow-sm rounded-3">
                            <div class="card-body p-4">
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Canonical URL</label>
                                    <input type="url" name="canonical_url" class="form-control" value="<?= esc($post['canonical_url'] ?? '') ?>" placeholder="https://example.com/original-post">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold text-dark small mb-1">Robots Meta</label>
                                    <select name="robots_meta" class="form-select">
                                        <option value="index, follow" <?= ($post['robots_meta'] ?? '') === 'index, follow' ? 'selected' : '' ?>>Index, Follow (Default)</option>
                                        <option value="noindex, follow" <?= ($post['robots_meta'] ?? '') === 'noindex, follow' ? 'selected' : '' ?>>Noindex, Follow</option>
                                        <option value="noindex, nofollow" <?= ($post['robots_meta'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>Noindex, Nofollow</option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold text-dark small mb-0">Schema Markup (JSON-LD)</label>
                                    <button type="button" class="btn btn-xs btn-outline-primary d-flex align-items-center gap-1" onclick="generateSchema()">
                                        <i data-lucide="refresh-cw" style="width: 12px;"></i> Auto Generate
                                    </button>
                                </div>
                                <textarea name="schema_markup" id="schema_markup" class="form-control font-monospace" rows="10" placeholder='<script type="application/ld+json">...</script>'><?= esc($post['schema_markup'] ?? '') ?></textarea>
                                <p class="text-muted small mt-1 mb-0">Paste your JSON-LD script here or use the generator above.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Sidebar Settings -->
            <div class="col-lg-4">
                <!-- Status & Publish -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0 text-dark">Publishing</h6>
                    </div>
                    <div class="card-body p-3">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Post Status</label>
                            <select name="status" class="form-select">
                                <option value="draft" <?= ($post['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-bold">Publish Date</label>
                            <input type="datetime-local" name="published_at" class="form-control" value="<?= isset($post['published_at']) ? date('Y-m-d\TH:i', strtotime($post['published_at'])) : date('Y-m-d\TH:i') ?>">
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0 text-dark">Category</h6>
                    </div>
                    <div class="card-body p-3">
                        <select name="category_id" class="form-select">
                            <option value="">Select Category</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>" <?= ($post['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>


                <!-- Featured Image -->
                <div class="card border-0 shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="fw-bold mb-0 text-dark">Featured Image</h6>
                    </div>
                        <div id="featured-preview-container">
                            <?php if (!empty($post['featured_image'])) : ?>
                                <img src="<?= base_url('uploads/media/' . $post['featured_image']) ?>" class="img-fluid rounded mb-3 shadow-sm border" id="img_preview">
                            <?php else : ?>
                                <div class="bg-light rounded p-4 mb-3 border border-dashed text-center" id="img_placeholder">
                                    <i data-lucide="image" class="text-muted mb-2" style="width: 32px; height: 32px;"></i>
                                    <p class="small text-muted mb-0">No image selected</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary w-100" id="btnSelectFeatured">
                            <i data-lucide="image" class="icon-sm"></i> Select Featured Image
                        </button>
                        <input type="hidden" name="featured_image" id="img_input" value="<?= $post['featured_image'] ?? '' ?>">
                </div>

                <!-- SEO Analysis Indicator -->
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-dark">SEO Analysis</h6>
                        <span id="seo_score" class="badge bg-danger rounded-pill">Poor</span>
                    </div>
                    <div class="card-body p-3">
                        <ul class="list-unstyled small mb-0" id="seo_checklist">
                            <li class="d-flex align-items-center gap-2 mb-2 text-danger" id="check_title">
                                <i data-lucide="x-circle" style="width: 16px;"></i> Title length
                            </li>
                            <li class="d-flex align-items-center gap-2 mb-2 text-danger" id="check_desc">
                                <i data-lucide="x-circle" style="width: 16px;"></i> Meta description
                            </li>
                            <li class="d-flex align-items-center gap-2 mb-2 text-danger" id="check_keyword_title">
                                <i data-lucide="x-circle" style="width: 16px;"></i> Keyword in Title
                            </li>
                            <li class="d-flex align-items-center gap-2 mb-0 text-danger" id="check_content">
                                <i data-lucide="x-circle" style="width: 16px;"></i> Content length
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .bg-light-soft { background-color: #f8fafc; }
    .bg-light-primary { background-color: #eef2ff; }
    .bg-light-success { background-color: #ecfdf5; }
    .bg-light-warning { background-color: #fffbeb; }
    .nav-pills .nav-link { color: #64748b; }
    .nav-pills .nav-link.active { background-color: #153059; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        const postTitle = document.getElementById('post_title');
        const postSlug = document.getElementById('post_slug');
        const slugPreview = document.getElementById('slug_preview');
        const metaTitle = document.getElementById('meta_title');
        const metaDesc = document.getElementById('meta_desc');
        const focusKeyword = document.getElementById('focus_keyword');
        const editor = document.getElementById('editor');

        // 1. Initialize Summernote Editor
        $('#editor').summernote({
            placeholder: 'Start writing your amazing real estate insight...',
            tabsize: 2,
            height: 400,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'help']] // Removed codeview here as we have tabs
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    runSeoAnalysis();
                }
            }
        });

        // Editor Switching Logic
        window.switchEditor = function(mode) {
            const visualBtn = document.getElementById('btn-visual');
            const htmlBtn = document.getElementById('btn-html');
            const visualCont = document.getElementById('visual-container');
            const htmlCont = document.getElementById('html-container');
            const htmlEditor = document.getElementById('html-editor');

            if (mode === 'visual') {
                // Sync HTML back to Summernote
                $('#editor').summernote('code', htmlEditor.value);
                
                visualBtn.classList.add('active');
                visualBtn.classList.remove('text-muted');
                htmlBtn.classList.remove('active');
                htmlBtn.classList.add('text-muted');
                
                visualCont.style.display = 'block';
                htmlCont.style.display = 'none';
            } else {
                // Sync Summernote to HTML Textarea
                htmlEditor.value = $('#editor').summernote('code');
                
                htmlBtn.classList.add('active');
                htmlBtn.classList.remove('text-muted');
                visualBtn.classList.remove('active');
                visualBtn.classList.add('text-muted');
                
                visualCont.style.display = 'none';
                htmlCont.style.display = 'block';
            }
            runSeoAnalysis();
        };

        // Sync HTML changes back to SEO analysis
        document.getElementById('html-editor').addEventListener('input', runSeoAnalysis);

        // 2. Auto Slug Generation

        postTitle.addEventListener('input', (e) => {
            if (!<?= isset($post) ? 'true' : 'false' ?>) {
                const slug = e.target.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/(^-|-$)/g, '');
                postSlug.value = slug;
                slugPreview.innerText = '/' + slug;
            }
            runSeoAnalysis();
        });

        // 3. Real-time SEO Analysis
        function generateSchema() {
            const title = document.getElementById('post_title').value;
            const mTitle = document.getElementById('meta_title').value || title;
            const mDesc = document.getElementById('meta_desc').value;
            const publishDate = document.querySelector('input[name="published_at"]').value;
            const schemaTextarea = document.getElementById('schema_markup');

            if (!title) return;

            const schema = {
                "@context": "https://schema.org",
                "@type": "Article",
                "headline": title,
                "image": document.getElementById('img_input').value ? "<?= base_url('uploads/media/') ?>" + document.getElementById('img_input').value : "",
                "author": {
                    "@type": "Person",
                    "name": "Pulagam Admin"
                },
                "publisher": {
                    "@type": "Organization",
                    "name": "<?= get_setting('site_name', 'Pulagam Properties') ?>",
                    "logo": {
                        "@type": "ImageObject",
                        "url": "<?= base_url('assets/img/logo.png') ?>"
                    }
                },
                "datePublished": publishDate || new Date().toISOString(),
                "description": mDesc || ""
            };

            schemaTextarea.value = '<script type="application/ld+json">\n' + JSON.stringify(schema, null, 2) + '\n<\/script>';
        }

        window.generateSchema = generateSchema;

        function runSeoAnalysis() {
            let score = 0;
            const title = document.getElementById('post_title').value;
            
            // Auto generate schema if it's currently empty
            if (title && !document.getElementById('schema_markup').value) {
                generateSchema();
            }
            const mTitle = document.getElementById('meta_title').value || title;
            const mDesc = document.getElementById('meta_desc').value;
            const focusKeyword = document.getElementById('focus_keyword').value.toLowerCase();
            
            // Get content from active editor mode
            const isHtmlMode = document.getElementById('html-container').style.display === 'block';
            const content = isHtmlMode ? document.getElementById('html-editor').value : $('#editor').summernote('code');
            const plainText = $('<div>').html(content).text(); // Get text without HTML


            // Title Length Check
            const titleCount = document.getElementById('title_count');
            const titleProgress = document.getElementById('title_progress');
            if (titleCount && titleProgress) {
                titleCount.innerText = mTitle.length;
                if (mTitle.length >= 50 && mTitle.length <= 60) {
                    titleProgress.className = 'progress-bar bg-success';
                    titleProgress.style.width = '100%';
                    updateCheck('check_title', true);
                    score += 25;
                } else {
                    titleProgress.className = 'progress-bar bg-warning';
                    titleProgress.style.width = (Math.min(mTitle.length, 100)) + '%';
                    updateCheck('check_title', false);
                }
            }

            // Description Length Check
            const descCount = document.getElementById('desc_count');
            const descProgress = document.getElementById('desc_progress');
            if (descCount && descProgress) {
                descCount.innerText = mDesc.length;
                if (mDesc.length >= 120 && mDesc.length <= 160) {
                    descProgress.className = 'progress-bar bg-success';
                    descProgress.style.width = '100%';
                    updateCheck('check_desc', true);
                    score += 25;
                } else {
                    descProgress.className = 'progress-bar bg-warning';
                    descProgress.style.width = (Math.min(mDesc.length, 160) / 1.6) + '%';
                    updateCheck('check_desc', false);
                }
            }

            // Keyword in Title
            if (focusKeyword && title.toLowerCase().includes(focusKeyword)) {
                updateCheck('check_keyword_title', true);
                score += 25;
            } else {
                updateCheck('check_keyword_title', false);
            }

            // Content Length
            const wordCount = plainText.split(/\s+/).filter(w => w.length > 0).length;

            if (wordCount > 300) {
                updateCheck('check_content', true);
                score += 25;
            } else {
                updateCheck('check_content', false);
            }

            // Update Total Score Badge
            const scoreBadge = document.getElementById('seo_score');
            if (scoreBadge) {
                if (score >= 75) {
                    scoreBadge.innerText = 'Excellent';
                    scoreBadge.className = 'badge bg-success rounded-pill';
                } else if (score >= 50) {
                    scoreBadge.innerText = 'Good';
                    scoreBadge.className = 'badge bg-warning rounded-pill';
                } else {
                    scoreBadge.innerText = 'Poor';
                    scoreBadge.className = 'badge bg-danger rounded-pill';
                }
            }
        }

        function updateCheck(id, passed) {
            const el = document.getElementById(id);
            if (!el) return;
            if (passed) {
                el.className = 'd-flex align-items-center gap-2 mb-2 text-success';
                el.innerHTML = '<i data-lucide="check-circle" style="width: 16px;"></i> ' + el.innerText;
            } else {
                el.className = 'd-flex align-items-center gap-2 mb-2 text-danger';
                el.innerHTML = '<i data-lucide="x-circle" style="width: 16px;"></i> ' + el.innerText;
            }
            try { if (window.lucide) window.lucide.createIcons(); } catch(e) {}
        }

        [postTitle, metaTitle, metaDesc, focusKeyword].forEach(el => {
            if (el) el.addEventListener('input', runSeoAnalysis);
        });
        runSeoAnalysis();

        // 4. AI Generation
        const btnAiBlog = document.getElementById('btnAiBlog');
        const btnAiSeoBlog = document.getElementById('btnAiSeoBlog');

        if (btnAiBlog) {
            btnAiBlog.addEventListener('click', async function() {
                const title = postTitle.value;
                const keywords = focusKeyword.value;

                if (!title) {
                    alert('Please enter a blog title first.');
                    return;
                }

                btnAiBlog.disabled = true;
                btnAiBlog.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Writing...';

                try {
                    const response = await fetch('<?= base_url('admin/ai/generate-blog') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body: `title=${encodeURIComponent(title)}&keywords=${encodeURIComponent(keywords)}`
                    });
                    const data = await response.json();
                    if (data.content) {
                        $('#editor').summernote('code', data.content);
                        runSeoAnalysis();
                    } else {
                        alert(data.error || 'Failed to generate blog content.');
                    }
                } catch (e) {
                    alert('Error connecting to AI service.');
                } finally {
                    btnAiBlog.disabled = false;
                    btnAiBlog.innerHTML = '<i data-lucide="sparkles" style="width: 12px;"></i> Write with AI';
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }

        if (btnAiSeoBlog) {
            btnAiSeoBlog.addEventListener('click', async function() {
                const title = postTitle.value;
                const content = $('#editor').summernote('code');

                if (!title) {
                    alert('Please enter a blog title first.');
                    return;
                }

                btnAiSeoBlog.disabled = true;
                btnAiSeoBlog.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Optimizing...';

                try {
                    const response = await fetch('<?= base_url('admin/ai/generate-seo') ?>', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                        body: `title=${encodeURIComponent(title)}&description=${encodeURIComponent(content.substring(0, 500))}`
                    });
                    const data = await response.json();
                    
                    if (data.meta_title) {
                        metaTitle.value = data.meta_title;
                        metaDesc.value = data.meta_description;
                        document.querySelector('input[name="og_title"]').value = data.og_title;
                        document.querySelector('textarea[name="og_description"]').value = data.og_description;
                        runSeoAnalysis();
                    } else {
                        alert(data.error || 'AI returned unexpected format. Try again.');
                        console.error('AI Raw Response:', data.raw_content);
                    }
                } catch (e) {
                    alert('Error connecting to AI service.');
                } finally {
                    btnAiSeoBlog.disabled = false;
                    btnAiSeoBlog.innerHTML = '<i data-lucide="sparkles" style="width: 12px;"></i> AI SEO';
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }

        // 5. Initialize Media Selectors
        initMediaSelector('btnSelectFeatured', 'img_input', 'featured-preview-container', {
            callback: (selected) => {
                const container = document.getElementById('featured-preview-container');
                container.innerHTML = `<img src="${selected.url}" class="img-fluid rounded mb-3 shadow-sm border" id="img_preview">`;
            }
        });
        initMediaSelector('btnSelectOg', 'og-input', 'og-preview-container', {
            callback: (selected) => {
                const container = document.getElementById('og-preview-container');
                container.innerHTML = `<img src="${selected.url}" class="mt-2 rounded" style="max-width: 200px;">`;
            }
        });

        // 6. Form Validation and HTML Sync on Submit
        const blogForm = document.querySelector('.needs-validation');
        if (blogForm) {
            blogForm.addEventListener('submit', function(event) {
                // Sync HTML editor back to Summernote if it's currently visible
                if (document.getElementById('html-container').style.display === 'block') {
                    const htmlContent = document.getElementById('html-editor').value;
                    $('#editor').summernote('code', htmlContent);
                }

                if (!blogForm.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                blogForm.classList.add('was-validated');
            });
        }
    });
</script>

<?= $this->endSection() ?>

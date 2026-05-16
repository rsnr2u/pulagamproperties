<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-12">
        <!-- Page Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Schemas</h5>
                <p class="text-muted small mb-0">Manage structured data for your pages to improve rich results.</p>
            </div>
            <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#schemaGeneratorModal">
                <i data-lucide="plus" class="me-1" style="width: 18px;"></i> Add New Schema
            </button>
        </div>

        <!-- Schema Table -->
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3" style="width: 40px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox">
                                    </div>
                                </th>
                                <th class="py-3 fw-bold small text-dark">Title</th>
                                <th class="py-3 fw-bold small text-dark">Type</th>
                                <th class="py-3 fw-bold small text-dark">Code</th>
                                <th class="py-3 fw-bold small text-dark">Date</th>
                                <th class="py-3 text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Mock Data / Empty State -->
                            <tr>
                                <td colspan="6" class="py-5 text-center">
                                    <div class="text-muted">
                                        <i data-lucide="info" class="mb-2" style="width: 32px; height: 32px;"></i>
                                        <p class="mb-0">No schema found. Click "Add New Schema" to get started.</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Schema Generator Modal -->
<div class="modal fade" id="schemaGeneratorModal" tabindex="-1" aria-labelledby="schemaGeneratorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4 py-3">
                <h5 class="modal-title fw-bold text-dark" id="schemaGeneratorModalLabel">Schema Generator</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Modal Tabs -->
                <ul class="nav nav-tabs border-bottom px-4 pt-2 bg-light" id="schemaTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold border-0 bg-transparent py-3" id="templates-tab" data-bs-toggle="tab" data-bs-target="#templates" type="button" role="tab">
                            <i data-lucide="layout-template" class="me-2" style="width: 18px;"></i> Schema Templates
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold border-0 bg-transparent py-3" id="import-tab" data-bs-toggle="tab" data-bs-target="#import" type="button" role="tab">
                            <i data-lucide="download" class="me-2" style="width: 18px;"></i> Import
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold border-0 bg-transparent py-3" id="custom-tab" data-bs-toggle="tab" data-bs-target="#custom" type="button" role="tab">
                            <i data-lucide="plus-circle" class="me-2" style="width: 18px;"></i> Custom Schema
                        </button>
                    </li>
                </ul>

                <div class="tab-content p-4" id="schemaTabContent">
                    <!-- 1. Templates Tab -->
                    <div class="tab-pane fade show active" id="templates" role="tabpanel">
                        <div id="schema-selection-grid">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold text-dark mb-0">Available Schema Types</h6>
                                <div class="input-group" style="max-width: 250px;">
                                    <span class="input-group-text bg-white border-end-0"><i data-lucide="search" style="width: 16px;"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" placeholder="Search...">
                                </div>
                            </div>

                            <div class="row g-3">
                                <?php 
                                $schemaTypes = [
                                    ['icon' => 'file-text', 'name' => 'Article'],
                                    ['icon' => 'book', 'name' => 'Book'],
                                    ['icon' => 'image', 'name' => 'Carousel'],
                                    ['icon' => 'graduation-cap', 'name' => 'Course'],
                                    ['icon' => 'database', 'name' => 'Dataset'],
                                    ['icon' => 'calendar', 'name' => 'Event'],
                                    ['icon' => 'help-circle', 'name' => 'FAQ'],
                                    ['icon' => 'check-square', 'name' => 'FactCheck'],
                                    ['icon' => 'wrench', 'name' => 'HowTo'],
                                    ['icon' => 'briefcase', 'name' => 'Job Posting'],
                                    ['icon' => 'film', 'name' => 'Movie'],
                                    ['icon' => 'music', 'name' => 'Music'],
                                    ['icon' => 'user', 'name' => 'Person'],
                                    ['icon' => 'shopping-bag', 'name' => 'Product'],
                                    ['icon' => 'utensils', 'name' => 'Restaurant'],
                                    ['icon' => 'cpu', 'name' => 'Software']
                                ];
                                foreach ($schemaTypes as $type) : ?>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between hover-bg-light cursor-pointer schema-type-card" data-name="<?= $type['name'] ?>" data-icon="<?= $type['icon'] ?>">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="p-2 bg-light rounded text-primary">
                                                <i data-lucide="<?= $type['icon'] ?>" style="width: 20px; height: 20px;"></i>
                                            </div>
                                            <span class="fw-bold text-dark"><?= $type['name'] ?></span>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-3 btn-use-schema">
                                            <i data-lucide="plus" class="me-1" style="width: 14px;"></i> Use
                                        </button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Dynamic Config Form (Hidden by default) -->
                        <div id="schema-config-form" style="display: none;">
                            <div class="d-flex align-items-center gap-2 mb-4">
                                <button type="button" class="btn btn-sm btn-light border" id="btn-back-to-templates">
                                    <i data-lucide="arrow-left" style="width: 16px;"></i>
                                </button>
                                <h6 class="fw-bold text-dark mb-0"><span id="selected-schema-name"></span></h6>
                            </div>
                            
                            <form id="save-schema-form">
                                <!-- 1. Headline -->
                                <div class="card border-0 shadow-sm rounded-3 mb-3 bg-light-soft border-start border-4 border-primary">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Headline <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control border-0 shadow-none bg-white" placeholder="%seo_title%">
                                    </div>
                                </div>

                                <!-- 2. Description -->
                                <div class="card border-0 shadow-sm rounded-3 mb-3">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Description</label>
                                        <textarea class="form-control border-0 shadow-none bg-white" rows="4" placeholder="%seo_description%"></textarea>
                                    </div>
                                </div>

                                <!-- 3. Keywords -->
                                <div class="card border-0 shadow-sm rounded-3 mb-3">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Keywords <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control border-0 shadow-none bg-white" placeholder="%keywords%">
                                    </div>
                                </div>

                                <!-- 4. Enable Speakable -->
                                <div class="card border-0 shadow-sm rounded-3 mb-3">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Enable Speakable</label>
                                        <select class="form-select border-0 shadow-none bg-white">
                                            <option value="0">Disable</option>
                                            <option value="1">Enable</option>
                                        </select>
                                        <p class="text-muted small mt-2 mb-0">Add speakable attributes to Article Schema.</p>
                                    </div>
                                </div>

                                <!-- 5. Article Type -->
                                <div class="card border-0 shadow-sm rounded-3 mb-3">
                                    <div class="card-body p-3">
                                        <label class="form-label small fw-bold text-muted text-uppercase mb-2">Article Type <span class="text-danger">*</span></label>
                                        <div class="d-flex flex-column gap-2 mt-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="article_type" id="type_article" value="Article" checked>
                                                <label class="form-check-label text-dark fw-medium" for="type_article">Article</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="article_type" id="type_blog" value="BlogPost">
                                                <label class="form-check-label text-dark fw-medium" for="type_blog">Blog Post</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="article_type" id="type_news" value="NewsArticle">
                                                <label class="form-check-label text-dark fw-medium" for="type_news">News Article</label>
                                            </div>
                                        </div>
                                        
                                        <!-- Warning Box -->
                                        <div class="mt-4 p-3 rounded-3 border-start border-4 border-warning" style="background-color: #fff9eb;">
                                            <p class="small text-dark mb-0">
                                                Google does not allow Person as the Publisher for articles. Organization will be used instead.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end pt-2">
                                    <button type="button" class="btn btn-primary fw-bold px-5 py-2 shadow-sm" onclick="alert('Schema saved successfully!')">Save Schema</button>
                                </div>
                            </form>
                        </div>
                    </div>



                    <!-- 2. Import Tab (Placeholder) -->
                    <div class="tab-pane fade" id="import" role="tabpanel">
                        <div class="text-center py-5">
                            <i data-lucide="upload-cloud" class="text-muted mb-3" style="width: 48px; height: 48px;"></i>
                            <h6 class="fw-bold">Import Schema from URL</h6>
                            <p class="text-muted small px-lg-5">Enter a URL to fetch and import existing schema markup from any webpage.</p>
                            <div class="input-group mb-3 mx-auto" style="max-width: 400px;">
                                <input type="url" class="form-control" placeholder="https://example.com/page">
                                <button class="btn btn-primary px-4 fw-bold">Import</button>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Custom Tab (Placeholder) -->
                    <div class="tab-pane fade" id="custom" role="tabpanel">
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Custom Schema Code (JSON-LD)</label>
                            <textarea class="form-control font-monospace small" rows="10" placeholder='{ "@context": "https://schema.org", "@type": "Thing", ... }'></textarea>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-primary fw-bold px-4">Save Custom Schema</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link {
        color: #64748b;
        border: none !important;
        position: relative;
    }
    .nav-tabs .nav-link.active {
        color: #153059 !important;
    }
    .nav-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background-color: #153059;
        border-radius: 3px 3px 0 0;
    }
    .hover-bg-light:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1 !important;
    }
    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        const selectionGrid = document.getElementById('schema-selection-grid');
        const configForm = document.getElementById('schema-config-form');
        const schemaNameDisplay = document.getElementById('selected-schema-name');
        const backBtn = document.getElementById('btn-back-to-templates');

        // Handle Schema Template Selection
        document.querySelectorAll('.schema-type-card').forEach(card => {
            card.addEventListener('click', function() {
                const name = this.getAttribute('data-name');
                const icon = this.getAttribute('data-icon');
                
                // Switch Views
                selectionGrid.style.display = 'none';
                configForm.style.display = 'block';
                
                // Update UI
                schemaNameDisplay.innerText = name;
                document.getElementById('schema-title').value = name + ' Schema';
            });
        });

        // Handle Back Button
        if (backBtn) {
            backBtn.addEventListener('click', () => {
                selectionGrid.style.display = 'block';
                configForm.style.display = 'none';
            });
        }
    });
</script>


<?= $this->endSection() ?>

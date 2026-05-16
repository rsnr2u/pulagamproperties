<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="<?= base_url('admin/latest-updates') ?>" class="d-inline-flex align-items-center g-1 text-secondary hover:text-primary small transition mb-2">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Updates
        </a>
        <h1 class="fs-4 fw-bold text-dark"><?= $title ?></h1>
    </div>

<form action="<?= isset($update) ? base_url('admin/latest-updates/update/' . $update['id']) : base_url('admin/latest-updates/store') ?>" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Update Title</label>
                        <input type="text" name="title" class="form-control form-control-lg border-2 border-light bg-light bg-opacity-50" value="<?= old('title', $update['title'] ?? '') ?>" placeholder="e.g. Major milestone achieved at Kaza Toll Plaza project" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Content / Description</label>
                        <textarea name="content" id="editor" class="form-control"><?= old('content', $update['content'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary d-block mb-3">Project Images</label>
                        <button type="button" class="btn btn-outline-primary d-flex align-items-center gap-2 mb-3" id="btnSelectImages">
                            <i data-lucide="images" style="width: 18px;"></i> Select from Media Library
                        </button>
                        <input type="hidden" name="images_lib" id="images_input">
                        <div id="previewGrid" class="row g-2 mt-3">
                            <!-- Selected images will appear here -->
                        </div>
                    </div>

                    <!-- Existing Images -->
                    <?php if (isset($images) && !empty($images)) : ?>
                        <div class="mt-4 pt-4 border-top">
                            <label class="form-label fw-bold small text-secondary mb-3">Current Images</label>
                            <div class="row g-2">
                                <?php foreach ($images as $img) : ?>
                                    <div class="col-auto">
                                        <div class="position-relative rounded-3 overflow-hidden border" style="width: 100px; height: 100px;">
                                            <img src="<?= base_url('uploads/media/' . $img['image_path']) ?>" class="w-100 h-100 object-cover">
                                            <a href="<?= base_url('admin/latest-updates/delete-image/' . $img['id']) ?>" class="position-absolute top-0 end-0 m-1 bg-danger text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 22px; height: 22px; cursor: pointer;" onclick="return confirm('Remove image?')">
                                                <i data-lucide="x" style="width: 14px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 p-4 pb-0">
                    <h6 class="fw-bold text-dark mb-0">Search Engine Optimization (SEO)</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Meta Title</label>
                        <input type="text" name="meta_title" id="meta_title" class="form-control bg-light bg-opacity-50" value="<?= old('meta_title', $update['meta_title'] ?? '') ?>">
                        <p class="text-muted x-small mt-1 mb-0">Character count: <span id="title_count">0</span>/60</p>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Meta Description</label>
                        <textarea name="meta_description" id="meta_desc" class="form-control bg-light bg-opacity-50" rows="3"><?= old('meta_description', $update['meta_description'] ?? '') ?></textarea>
                        <p class="text-muted x-small mt-1 mb-0">Character count: <span id="desc_count">0</span>/160</p>
                    </div>

                    <div class="pt-3 border-top mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold small text-secondary mb-0">Schema Markup (JSON-LD)</label>
                            <button type="button" class="btn btn-xs btn-outline-primary d-flex align-items-center gap-1 py-1 px-2" onclick="generateSchema()">
                                <i data-lucide="sparkles" style="width: 12px;"></i> Auto Generate
                            </button>
                        </div>
                        <textarea name="schema_markup" id="schema_markup" class="form-control font-monospace bg-dark text-success small" rows="8" placeholder='<script type="application/ld+json">...</script>'><?= old('schema_markup', $update['schema_markup'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 sticky-top" style="top: 100px;">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Status</label>
                        <select name="status" class="form-select border-2 border-light fw-bold">
                            <option value="published" <?= old('status', $update['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                            <option value="draft" <?= old('status', $update['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Link to Project (Optional)</label>
                        <select name="project_id" class="form-select border-2 border-light">
                            <option value="">-- None (General Update) --</option>
                            <?php foreach ($projects as $p) : ?>
                                <option value="<?= $p['id'] ?>" <?= old('project_id', $update['project_id'] ?? '') == $p['id'] ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-secondary">Hashtags</label>
                        <input type="text" name="hashtags" class="form-control border-2 border-light" value="<?= old('hashtags', $update['hashtags'] ?? '') ?>" placeholder="e.g. #construction #realestate #progress">
                        <p class="text-[10px] text-muted mt-1 italic">Comma separated without # (or with #)</p>
                    </div>



                    <div class="pt-2 border-top">
                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold rounded-3 shadow-sm">
                            <i data-lucide="save" class="w-4 h-4 me-1"></i>
                            <?= isset($update) ? 'Update Post' : 'Publish Update' ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
</div>

<!-- Include CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>

<style>
    .ck-editor__editable { min-height: 250px; }
    .upload-area { transition: all 0.3s ease; }
    .upload-area:hover { background: rgba(var(--bs-primary-rgb), 0.05) !important; border-color: var(--bs-primary) !important; }
    .preview-thumbnail { width: 100%; height: 80px; object-fit: cover; border-radius: 8px; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        let editor;
        // Initialize CKEditor
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(newEditor => {
                editor = newEditor;
            })
            .catch(error => { console.error(error); });

        // Initialize Media Selector
        initMediaSelector('btnSelectImages', 'images_input', 'previewGrid', { multiple: true });

        // SEO Helpers
        const metaTitle = document.getElementById('meta_title');
        const metaDesc = document.getElementById('meta_desc');
        const titleInput = document.querySelector('input[name="title"]');

        const updateCounts = () => {
            document.getElementById('title_count').innerText = metaTitle.value.length;
            document.getElementById('desc_count').innerText = metaDesc.value.length;
        };

        [metaTitle, metaDesc].forEach(el => el.addEventListener('input', updateCounts));
        updateCounts();

        // Schema Generation
        window.generateSchema = function() {
            const title = titleInput.value;
            const mTitle = metaTitle.value || title;
            const mDesc = metaDesc.value;
            const schemaTextarea = document.getElementById('schema_markup');

            if (!title) {
                alert('Please enter a title first.');
                return;
            }

            const schema = {
                "@context": "https://schema.org",
                "@type": "BlogPosting",
                "headline": title,
                "author": {
                    "@type": "Organization",
                    "name": "<?= get_setting('site_name', 'Pulagam') ?>"
                },
                "publisher": {
                    "@type": "Organization",
                    "name": "<?= get_setting('site_name', 'Pulagam') ?>",
                    "logo": {
                        "@type": "ImageObject",
                        "url": "<?= base_url('assets/img/logo.png') ?>"
                    }
                },
                "datePublished": new Date().toISOString(),
                "description": mDesc || ""
            };

            schemaTextarea.value = '<script type="application/ld+json">\n' + JSON.stringify(schema, null, 2) + '\n<\/script>';
        };

        // Auto trigger first time title is entered
        titleInput.addEventListener('blur', () => {
            if (titleInput.value && !document.getElementById('schema_markup').value) {
                generateSchema();
            }
        });
    });
</script>
<?= $this->endSection() ?>

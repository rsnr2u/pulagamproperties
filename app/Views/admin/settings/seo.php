<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <form action="<?= base_url('admin/settings/seo/update') ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="seoForm">
        <?= csrf_field() ?>

        <!-- Page Header -->
        <div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <h4 class="mb-0 fw-bold text-dark">SEO Settings</h4>
                <p class="text-muted small mb-0">Manage global search engine optimization and social sharing configuration.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="window.location.reload()">
                    <i data-lucide="refresh-ccw" class="me-1" style="width: 16px; height: 16px;"></i> Reset
                </button>
                <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">
                    <i data-lucide="save" class="me-1" style="width: 16px; height: 16px;"></i> Save SEO
                </button>
            </div>
        </div>

        <!-- Notifications -->
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i data-lucide="check-circle" class="me-2 text-success"></i>
                    <div><?= session()->getFlashdata('success') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i data-lucide="alert-circle" class="me-2 text-danger"></i>
                    <div><?= session()->getFlashdata('error') ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left Column: Meta & Technical -->
            <div class="col-lg-7">
                <!-- 1. Default SEO Meta -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Default SEO Meta</h5>
                        <p class="text-muted small mb-0">Primary metadata used for the homepage and as fallback for other pages.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Default Meta Title <span class="text-danger">*</span></label>
                                <input type="text" name="meta_title" class="form-control" value="<?= esc($settings['meta_title'] ?? '') ?>" required maxlength="100">
                                <div class="invalid-feedback">Meta title is required.</div>
                                <p class="help-text">Recommended: Under 60 characters to avoid truncation in search results.</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Default Meta Description <span class="text-danger">*</span></label>
                                <textarea name="meta_description" class="form-control" rows="4" required><?= esc($settings['meta_description'] ?? '') ?></textarea>
                                <div class="invalid-feedback">Meta description is required.</div>
                                <p class="help-text">Recommended: Under 160 characters for optimal search engine display.</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Meta Keywords</label>
                                <input type="text" name="meta_keywords" class="form-control" value="<?= esc($settings['meta_keywords'] ?? '') ?>" placeholder="real estate, plots, luxury villas, ...">
                                <p class="help-text">Separate keywords with commas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Technical SEO -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Technical SEO</h5>
                        <p class="text-muted small mb-0">Advanced settings for crawlers and canonical URLs.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Robots Meta</label>
                                <select name="robots_meta" class="form-select">
                                    <option value="index, follow" <?= ($settings['robots_meta'] ?? '') === 'index, follow' ? 'selected' : '' ?>>index, follow (Default)</option>
                                    <option value="noindex, follow" <?= ($settings['robots_meta'] ?? '') === 'noindex, follow' ? 'selected' : '' ?>>noindex, follow</option>
                                    <option value="index, nofollow" <?= ($settings['robots_meta'] ?? '') === 'index, nofollow' ? 'selected' : '' ?>>index, nofollow</option>
                                    <option value="noindex, nofollow" <?= ($settings['robots_meta'] ?? '') === 'noindex, nofollow' ? 'selected' : '' ?>>noindex, nofollow</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Canonical URL</label>
                                <input type="url" name="canonical_url" class="form-control" value="<?= esc($settings['canonical_url'] ?? '') ?>" placeholder="<?= base_url() ?>">
                                <p class="help-text">Specify the preferred URL for indexing.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Social & Indexing -->
            <div class="col-lg-5">
                <!-- 2. Open Graph (Social Sharing) -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Social Sharing (OG)</h5>
                        <p class="text-muted small mb-0">Controls how your site appears when shared on social media.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">OG Title</label>
                                <input type="text" name="og_title" class="form-control" value="<?= esc($settings['og_title'] ?? '') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label">OG Description</label>
                                <textarea name="og_description" class="form-control" rows="2"><?= esc($settings['og_description'] ?? '') ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">OG Image Upload</label>
                                <div class="image-upload-wrapper" onclick="document.getElementById('og-input').click()">
                                    <div class="image-preview-box" id="og-container" style="height: 180px;">
                                        <img id="og-preview" src="<?= base_url($settings['og_image'] ?? 'https://via.placeholder.com/1200x630?text=Social+Share+Image') ?>">
                                        <div class="upload-overlay">
                                            <div class="text-center">
                                                <i data-lucide="upload-cloud" class="mb-1"></i>
                                                <div class="small fw-bold">Change OG Image</div>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="file" id="og-input" name="og_image" class="d-none" accept="image/*" onchange="previewImage(this, 'og-preview')">
                                </div>
                                <p class="help-text text-center mt-2">Recommended: 1200x630px (JPG/PNG)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Indexing Control -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Indexing Control</h5>
                        <p class="text-muted small mb-0">Global switch to allow or block search engine bots.</p>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light">
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Enable Search Engine Indexing</p>
                                <p class="help-text mb-0">Switching this OFF will set 'noindex' across the platform.</p>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="enable_indexing" value="1" <?= ($settings['enable_indexing'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Footer -->
        <div class="settings-action-bar rounded-3 d-flex justify-content-end gap-3 px-4 shadow-sm mb-4">
            <button type="button" class="btn btn-outline-secondary px-4 fw-medium" onclick="window.location.reload()">
                <i data-lucide="refresh-ccw" class="me-1" style="width: 18px; height: 18px;"></i> Reset
            </button>
            <button type="submit" class="btn btn-primary px-5 fw-bold">
                <i data-lucide="save" class="me-1" style="width: 18px; height: 18px;"></i> Save SEO Changes
            </button>
        </div>
    </form>
</div>

<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    (() => {
        'use strict'
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });
</script>

<?= $this->endSection() ?>

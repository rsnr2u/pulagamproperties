<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Image SEO</h5>
                        <p class="text-muted small mb-0">Automatically optimize image attributes for better search visibility.</p>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                </div>
                <div class="card-body p-4">
                    
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <!-- Automation Toggle -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div>
                                <h6 class="fw-bold text-dark mb-1">Auto-Attribute Optimization</h6>
                                <p class="text-muted small mb-0">Automatically add ALT and Title tags to images if they are missing.</p>
                            </div>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" name="enable_image_seo" value="1" <?= ($settings['enable_image_seo'] ?? '0') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Alt Tag Settings -->
                    <div class="mb-5">
                        <h6 class="fw-bold text-dark mb-3">Alt Tag Settings</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Default Alt Attribute Template</label>
                                <input type="text" name="image_alt_template" class="form-control" value="<?= esc($settings['image_alt_template'] ?? '{title} | {site_name}') ?>" placeholder="{title} | {site_name}">
                                <div class="mt-2">
                                    <span class="badge bg-light text-muted border py-1 px-2 me-1 small cursor-pointer" onclick="insertTag('image_alt_template', '{title}')">{title}</span>
                                    <span class="badge bg-light text-muted border py-1 px-2 me-1 small cursor-pointer" onclick="insertTag('image_alt_template', '{site_name}')">{site_name}</span>
                                    <span class="badge bg-light text-muted border py-1 px-2 me-1 small cursor-pointer" onclick="insertTag('image_alt_template', '{category}')">{category}</span>
                                </div>
                                <p class="help-text mt-2 small text-muted">Use variables to dynamically generate alt text based on the page content.</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Title Tag Settings -->
                    <div class="mb-0">
                        <h6 class="fw-bold text-dark mb-3">Title Attribute Settings</h6>
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Default Title Attribute Template</label>
                                <input type="text" name="image_title_template" class="form-control" value="<?= esc($settings['image_title_template'] ?? '{title}') ?>" placeholder="{title}">
                                <p class="help-text mt-2 small text-muted">The title attribute appears when users hover over an image.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm rounded-3 mt-4 bg-light">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-2"><i data-lucide="info" class="me-2 text-primary" style="width: 18px;"></i> Pro Tip</h6>
                <p class="small text-muted mb-0">Search engines use ALT tags to understand the context of your images. Optimized ALT tags can help your properties appear in Google Image Search results, driving more organic traffic to your ventures.</p>
            </div>
        </div>
    </div>
</div>

<script>
    function insertTag(inputId, tag) {
        const input = document.querySelector(`input[name="${inputId}"]`);
        const start = input.selectionStart;
        const end = input.selectionEnd;
        const text = input.value;
        input.value = text.substring(0, start) + tag + text.substring(end);
        input.focus();
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

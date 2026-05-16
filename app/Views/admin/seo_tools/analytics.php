<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Analytics & Tracking</h5>
                        <p class="text-muted small mb-0">Integrate third-party tracking tools for site performance and marketing data.</p>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                </div>
                <div class="card-body p-4">
                    <!-- Notifications -->
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <!-- Google Analytics (GA4) -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold text-dark mb-0">Google Analytics (GA4)</h6>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" name="enable_ga" value="1" <?= ($settings['enable_ga'] ?? '0') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Measurement ID</label>
                                <input type="text" name="ga_measurement_id" class="form-control" value="<?= esc($settings['ga_measurement_id'] ?? '') ?>" placeholder="G-XXXXXXXXXX">
                                <p class="help-text">Track traffic and user interactions using GA4.</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Google Tag Manager (GTM) -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold text-dark mb-0">Google Tag Manager (GTM)</h6>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" name="enable_gtm" value="1" <?= ($settings['enable_gtm'] ?? '0') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">GTM ID</label>
                                <input type="text" name="gtm_id" class="form-control" value="<?= esc($settings['gtm_id'] ?? '') ?>" placeholder="GTM-XXXXXXX">
                                <p class="help-text">Manage all your tags in a single container.</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Meta (Facebook) Pixel -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold text-dark mb-0">Meta (Facebook) Pixel</h6>
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input" type="checkbox" name="enable_meta_pixel" value="1" <?= ($settings['enable_meta_pixel'] ?? '0') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold">Pixel ID</label>
                                <input type="text" name="meta_pixel_id" class="form-control" value="<?= esc($settings['meta_pixel_id'] ?? '') ?>" placeholder="123456789012345">
                                <p class="help-text">Track conversions and optimize your Facebook ad campaigns.</p>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Custom Scripts -->
                    <div>
                        <h6 class="fw-bold text-dark mb-3"><i data-lucide="code" class="me-2" style="width: 18px;"></i> Custom Tracking Scripts</h6>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold">Header Scripts</label>
                                <textarea name="header_scripts" class="form-control font-monospace small" rows="5" placeholder="<!-- Paste script here -->"><?= esc($settings['header_scripts'] ?? '') ?></textarea>
                                <p class="help-text">Scripts added here will be placed in the <code>&lt;head&gt;</code> section.</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Footer Scripts</label>
                                <textarea name="footer_scripts" class="form-control font-monospace small" rows="5" placeholder="<!-- Paste script here -->"><?= esc($settings['footer_scripts'] ?? '') ?></textarea>
                                <p class="help-text">Scripts added here will be placed before the closing <code>&lt;/body&gt;</code> tag.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

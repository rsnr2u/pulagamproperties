<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Local SEO & Business Info</h5>
                        <p class="text-muted small mb-0">Provide detailed business information to improve your local search rankings and Google Maps visibility.</p>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Local SEO</button>
                </div>
                <div class="card-body p-4">
                    <!-- Notifications -->
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <!-- Business Identity -->
                    <div class="mb-5">
                        <h6 class="fw-bold text-dark mb-3"><i data-lucide="building" class="me-2" style="width: 18px;"></i> Business Identity</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Business Type</label>
                                <select name="business_type" class="form-select bg-light">
                                    <option value="RealEstateAgent" <?= ($settings['business_type'] ?? '') === 'RealEstateAgent' ? 'selected' : '' ?>>Real Estate Agent</option>
                                    <option value="RealEstateListingService" <?= ($settings['business_type'] ?? '') === 'RealEstateListingService' ? 'selected' : '' ?>>Real Estate Listing Service</option>
                                    <option value="LocalBusiness" <?= ($settings['business_type'] ?? '') === 'LocalBusiness' ? 'selected' : '' ?>>Local Business</option>
                                    <option value="Organization" <?= ($settings['business_type'] ?? '') === 'Organization' ? 'selected' : '' ?>>Organization</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Business Name</label>
                                <input type="text" name="business_name" class="form-control" value="<?= esc($settings['business_name'] ?? $settings['site_name'] ?? '') ?>" placeholder="Your Agency Name">
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">



                    <hr class="my-4 opacity-10">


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

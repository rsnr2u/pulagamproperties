<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-5 text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                        <i data-lucide="construction" class="text-warning" style="width: 40px; height: 40px;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-2"><?= $title ?> is Coming Soon!</h4>
                    <p class="text-muted mb-4 px-lg-5">We are currently building this module to give you deeper control over your site's search engine optimization. Stay tuned for updates!</p>
                    <a href="<?= base_url('admin/seo-tools') ?>" class="btn btn-primary fw-bold px-4">
                        <i data-lucide="arrow-left" class="me-2" style="width: 18px;"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

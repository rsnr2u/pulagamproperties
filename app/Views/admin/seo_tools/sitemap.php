<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Sitemap Settings</h5>
                            <p class="text-muted small mb-0">Configure how search engines discover your pages.</p>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                    <div class="card-body p-4">
                        <!-- Notifications -->
                        <?php if (session()->getFlashdata('success')) : ?>
                            <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark">Live Sitemap URL</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-light" value="<?= $sitemapUrl ?>" readonly>
                                <a href="<?= $sitemapUrl ?>" target="_blank" class="btn btn-outline-secondary">
                                    <i data-lucide="external-link" style="width: 16px;"></i>
                                </a>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded-3 mb-4 d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-0 small text-muted">Last Generated</p>
                                <p class="mb-0 fw-bold text-dark"><?= $lastGenerated ?></p>
                            </div>
                            <a href="<?= base_url('admin/seo-tools/generate-sitemap') ?>" class="btn btn-sm btn-dark px-3 fw-bold">
                                Regenerate Now
                            </a>
                        </div>

                        <hr class="my-4 opacity-10">

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="include_blog_in_sitemap" value="1" <?= ($settings['include_blog_in_sitemap'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold text-dark">Include Blog Pages</label>
                            <p class="text-muted small">Automatically add all blog posts to the sitemap.</p>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="include_projects_in_sitemap" value="1" <?= ($settings['include_projects_in_sitemap'] ?? '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold text-dark">Include Real Estate Projects</label>
                            <p class="text-muted small">Automatically add all property projects to the sitemap.</p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

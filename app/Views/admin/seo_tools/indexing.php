<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Indexing Configuration</h5>
                            <p class="text-muted small mb-0">Global visibility settings for search engines.</p>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                    <div class="card-body p-4">
                        <div class="bg-light p-4 rounded-3 mb-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">Search Engine Indexing</h6>
                                    <p class="text-muted small mb-0">Allow bots like Google and Bing to crawl and index your site.</p>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="enable_indexing" value="1" <?= ($settings['enable_indexing'] ?? '1') === '1' ? 'checked' : '' ?> style="width: 3.5em; height: 1.75em;">
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning border-0 small">
                            <i data-lucide="alert-triangle" class="me-2" style="width: 16px;"></i>
                            <strong>Important:</strong> Disabling indexing will add a <code>noindex</code> meta tag and update <code>robots.txt</code> to block all bots. This is useful for development or private sites.
                        </div>

                        <hr class="my-4 opacity-10">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark">Default Robots Meta Tag</label>
                            <select name="default_robots_meta" class="form-select bg-light" disabled>
                                <option value="index, follow" <?= ($settings['enable_indexing'] ?? '1') === '1' ? 'selected' : '' ?>>index, follow (Standard)</option>
                                <option value="noindex, nofollow" <?= ($settings['enable_indexing'] ?? '1') === '0' ? 'selected' : '' ?>>noindex, nofollow (Private)</option>
                            </select>
                            <p class="help-text mt-1">This value is automatically calculated based on the toggle above.</p>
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

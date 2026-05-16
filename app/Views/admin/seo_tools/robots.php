<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">Robots.txt Rules</h5>
                            <p class="text-muted small mb-0">Control how search engine bots crawl your website.</p>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold">Save Changes</button>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark">Current robots.txt Preview</label>
                            <pre class="p-3 bg-light rounded-3 small font-monospace border mb-0" style="height: 150px; overflow-y: auto;"><?= esc($robotsContent) ?></pre>
                            <div class="mt-2 text-end">
                                <a href="<?= base_url('robots.txt') ?>" target="_blank" class="small text-decoration-none">
                                    <i data-lucide="external-link" style="width: 14px;"></i> View live file
                                </a>
                            </div>
                        </div>

                        <hr class="my-4 opacity-10">

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" name="enable_custom_robots" id="custom-robots-toggle" value="1" <?= ($settings['enable_custom_robots'] ?? '0') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label small fw-bold text-dark">Enable Custom Disallow Rules</label>
                            <p class="text-muted small">Add your own paths to block specific bots or folders.</p>
                        </div>

                        <div id="custom-rules-container" style="display: <?= ($settings['enable_custom_robots'] ?? '0') === '1' ? 'block' : 'none' ?>;">
                            <label class="form-label small fw-bold text-dark">Additional Disallow Paths</label>
                            <textarea name="custom_disallow_paths" class="form-control font-monospace small" rows="5" placeholder="/private-folder/
/temp-files/"><?= esc($settings['custom_disallow_paths'] ?? '') ?></textarea>
                            <p class="help-text">One path per line. Example: <code>/secret-folder/</code></p>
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

        const customToggle = document.getElementById('custom-robots-toggle');
        const customContainer = document.getElementById('custom-rules-container');
        
        if (customToggle) {
            customToggle.addEventListener('change', function() {
                customContainer.style.display = this.checked ? 'block' : 'none';
            });
        }
    });
</script>

<?= $this->endSection() ?>

<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <!-- Module Tabs -->
        <ul class="nav nav-tabs border-0 mb-4 bg-white rounded-3 p-1 shadow-sm" id="indexingTabs" role="tablist">
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link w-100 fw-bold border-0 active py-2" id="console-tab" data-bs-toggle="tab" data-bs-target="#console" type="button" role="tab">Console</button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link w-100 fw-bold border-0 py-2" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab">Settings</button>
            </li>
            <li class="nav-item flex-fill" role="presentation">
                <button class="nav-link w-100 fw-bold border-0 py-2" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">History</button>
            </li>
        </ul>

        <div class="tab-content" id="indexingTabContent">
            <!-- 1. Console Tab -->
            <div class="tab-pane fade show active" id="console" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="card-header bg-white border-bottom pt-4 px-4">
                        <h5 class="fw-bold mb-1 text-dark">URL Submission</h5>
                        <p class="text-muted small mb-0">Submit your property or blog URLs to search engines for fast indexing.</p>
                    </div>
                    <div class="card-body p-4">
                        <!-- Notifications -->
                        <?php if (session()->getFlashdata('success')) : ?>
                            <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')) : ?>
                            <div class="alert alert-danger py-2 small mb-4"><?= session()->getFlashdata('error') ?></div>
                        <?php endif; ?>

                        <form action="<?= base_url('admin/seo-tools/submit-indexing') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-dark">URLs to Submit (One per line)</label>
                                <textarea name="urls" class="form-control font-monospace small" rows="8" placeholder="https://yourdomain.com/project/luxury-villa-1..."></textarea>
                                <p class="help-text mt-2 small text-muted">You can submit up to 100 URLs at once.</p>
                            </div>

                            <div class="row g-3 align-items-center">
                                <div class="col-md-6">
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="action" id="action_update" value="URL_UPDATED" checked>
                                            <label class="form-check-label small fw-medium" for="action_update">Publish / Update</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="action" id="action_delete" value="URL_DELETED">
                                            <label class="form-check-label small fw-medium" for="action_delete">Remove URL</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <button type="submit" class="btn btn-primary fw-bold px-4 py-2">
                                        <i data-lucide="zap" class="me-1" style="width: 18px;"></i> Submit for Indexing
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2. Settings Tab -->
            <div class="tab-pane fade" id="settings" role="tabpanel">
                <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="seo_mod_instant_indexing" value="1">
                    
                    <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                        <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1 text-dark">Indexing API Setup</h5>
                                <p class="text-muted small mb-0">Configure your Google and Bing API keys.</p>
                            </div>
                            <button type="submit" class="btn btn-primary fw-bold">Save API Settings</button>
                        </div>
                        <div class="card-body p-4">
                            <!-- Google Indexing API -->
                            <div class="mb-5">
                                <h6 class="fw-bold text-dark mb-3">Google Indexing API</h6>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold">JSON Key Content</label>
                                    <textarea name="google_indexing_json" class="form-control font-monospace small" rows="5" placeholder="{ ... service account key ... }"><?= esc($settings['google_indexing_json'] ?? '') ?></textarea>
                                    <p class="help-text">Paste your Google Service Account JSON key here. <a href="#" class="text-decoration-none">How to get this?</a></p>
                                </div>
                            </div>

                            <hr class="my-4 opacity-10">

                            <!-- IndexNow (Bing / Yandex) -->
                            <div>
                                <h6 class="fw-bold text-dark mb-3">IndexNow (Bing / Yandex)</h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label small fw-bold">IndexNow API Key</label>
                                        <input type="text" name="indexnow_key" class="form-control" value="<?= esc($settings['indexnow_key'] ?? '') ?>" placeholder="Paste your IndexNow key">
                                        <p class="help-text">Generate your key at <a href="https://www.bing.com/webmaster/indexnow" target="_blank" class="text-decoration-none">Bing Webmaster Tools</a>.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- 3. History Tab -->
            <div class="tab-pane fade" id="history" role="tabpanel">
                <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                    <div class="card-body p-5 text-center">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 64px; height: 64px;">
                            <i data-lucide="history" class="text-muted" style="width: 32px; height: 32px;"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1">No Submission History</h6>
                        <p class="text-muted small mb-0">Your recent indexing submissions will appear here.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    #indexingTabs .nav-link {
        color: #64748b;
        transition: all 0.2s ease;
    }
    #indexingTabs .nav-link:hover {
        background-color: #f8fafc;
        color: #153059;
    }
    #indexingTabs .nav-link.active {
        background-color: #153059;
        color: #fff;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

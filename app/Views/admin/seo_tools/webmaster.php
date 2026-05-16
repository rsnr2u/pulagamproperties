<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <form action="<?= base_url('admin/seo-tools/update-settings') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom pt-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Webmaster Tools</h5>
                        <p class="text-muted small mb-0">Enter verification codes for third-party webmaster tools. <a href="#" class="text-primary text-decoration-none">Learn more</a>.</p>
                    </div>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Save Changes</button>
                </div>
                <div class="card-body p-4">
                    <!-- Notifications -->
                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success py-2 small mb-4"><?= session()->getFlashdata('success') ?></div>
                    <?php endif; ?>

                    <!-- Google Search Console -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Google Search Console</label>
                        <input type="text" name="google_site_verification" class="form-control" value="<?= esc($settings['google_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Google Search Console verification HTML code or ID. Learn how to get it: <a href="https://search.google.com/search-console/welcome" target="_blank" class="text-decoration-none">Search Console Verification Page</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="google-site-verification" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Bing Webmaster Tools -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Bing Webmaster Tools</label>
                        <input type="text" name="bing_site_verification" class="form-control" value="<?= esc($settings['bing_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Bing Webmaster Tools verification HTML code or ID. Get it here: <a href="https://www.bing.com/webmasters/about" target="_blank" class="text-decoration-none">Bing Webmaster Verification Page</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="msvalidate.01" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Baidu Webmaster Tools -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Baidu Webmaster Tools</label>
                        <input type="text" name="baidu_site_verification" class="form-control" value="<?= esc($settings['baidu_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Baidu Webmaster Tools verification HTML code or ID. Learn how to get it: <a href="https://ziyuan.baidu.com/" target="_blank" class="text-decoration-none">Baidu Webmaster Tools</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="baidu-site-verification" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Yandex Verification -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Yandex Verification ID</label>
                        <input type="text" name="yandex_site_verification" class="form-control" value="<?= esc($settings['yandex_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Yandex verification HTML code or ID. Learn how to get it: <a href="https://webmaster.yandex.com/" target="_blank" class="text-decoration-none">Yandex Webmaster Page</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="yandex-verification" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Pinterest Verification -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Pinterest Verification ID</label>
                        <input type="text" name="pinterest_site_verification" class="form-control" value="<?= esc($settings['pinterest_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Pinterest verification HTML code or ID. Learn how to get it: <a href="https://help.pinterest.com/en/business/article/claim-your-website" target="_blank" class="text-decoration-none">Pinterest Account</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="p:domain_verify" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Norton Safe Web -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark mb-1">Norton Safe Web Verification ID</label>
                        <input type="text" name="norton_site_verification" class="form-control" value="<?= esc($settings['norton_site_verification'] ?? '') ?>" placeholder="">
                        <div class="help-text mt-2 small text-muted">
                            Enter your Norton Safe Web verification HTML code or ID. Learn how to get it: <a href="https://safeweb.norton.com/help/site_owners" target="_blank" class="text-decoration-none">Norton Ownership Verification Page</a>
                            <code class="d-block mt-1 bg-light p-1 rounded text-dark">&lt;meta name="norton-safeweb-site-verification" content="your-id" /&gt;</code>
                        </div>
                    </div>

                    <hr class="my-4 opacity-10">

                    <!-- Custom Webmaster Tags -->
                    <div>
                        <label class="form-label fw-bold text-dark mb-1">Custom Webmaster Tags</label>
                        <textarea name="custom_webmaster_tags" class="form-control font-monospace small" rows="5" placeholder=""><?= esc($settings['custom_webmaster_tags'] ?? '') ?></textarea>
                        <p class="help-text mt-2 small text-muted">Enter your custom webmaster tags. Only <code>&lt;meta&gt;</code> tags are allowed.</p>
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

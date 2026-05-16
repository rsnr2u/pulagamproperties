<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <form action="<?= base_url('admin/settings/update') ?>" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="settingsForm">
        <?= csrf_field() ?>

        <!-- Page Header -->
        <div class="bg-white p-3 rounded-3 mb-4 border shadow-sm">
            <h4 class="mb-0 fw-bold text-dark">System Settings</h4>
            <p class="text-muted small mb-0">Full control over your platform's configuration and preferences.</p>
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
            <!-- Sidebar Navigation (Left) -->
            <div class="col-lg-3">
                <div class="card-settings p-2 sticky-top" style="top: 80px; z-index: 10;">
                    <div class="nav flex-column nav-pills settings-sidebar-nav" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-general" type="button" role="tab">
                            <i data-lucide="globe" style="width: 18px; height: 18px;"></i> General
                        </button>
                        <button class="nav-link d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-seo" type="button" role="tab">
                            <i data-lucide="search" style="width: 18px; height: 18px;"></i> SEO & Meta
                        </button>
                        <button class="nav-link d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-social" type="button" role="tab">
                            <i data-lucide="share-2" style="width: 18px; height: 18px;"></i> Social Media
                        </button>
                        <button class="nav-link d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-email" type="button" role="tab">
                            <i data-lucide="mail" style="width: 18px; height: 18px;"></i> Email Config
                        </button>
                        <button class="nav-link d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-behavior" type="button" role="tab">
                            <i data-lucide="zap" style="width: 18px; height: 18px;"></i> Behavior
                        </button>
                        <button class="nav-link d-flex align-items-center gap-2" data-bs-toggle="pill" data-bs-target="#nav-ai" type="button" role="tab">
                            <i data-lucide="sparkles" style="width: 18px; height: 18px;"></i> AI & Automation
                        </button>
                    </div>
                </div>
            </div>

            <!-- Content Area (Right) -->
            <div class="col-lg-9">
                <div class="tab-content" id="v-pills-tabContent">
                    
                    <!-- 1. General Settings -->
                    <div class="tab-pane fade show active" id="nav-general" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">Site Identity</h5>
                                <p class="text-muted small mb-0">Basic system information</p>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Site Name <span class="text-danger">*</span></label>
                                        <input type="text" name="site_name" class="form-control" value="<?= esc($settings['site_name'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Site URL <span class="text-danger">*</span></label>
                                        <input type="url" name="site_url" class="form-control" value="<?= esc($settings['site_url'] ?? base_url()) ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">System Email <span class="text-danger">*</span></label>
                                        <input type="email" name="admin_email" class="form-control" value="<?= esc($settings['admin_email'] ?? '') ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">Company Information</h5>
                                <p class="text-muted small mb-0">Used in footer and contact pages</p>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Company Name</label>
                                        <input type="text" name="company_name" class="form-control" value="<?= esc($settings['company_name'] ?? '') ?>" placeholder="e.g. Pulagam Properties">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company Tagline</label>
                                        <input type="text" name="company_tagline" class="form-control" value="<?= esc($settings['company_tagline'] ?? '') ?>" placeholder="e.g. Building Dreams into Reality">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Contact Phone</label>
                                        <input type="text" name="company_phone" class="form-control" value="<?= esc($settings['company_phone'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">WhatsApp Number</label>
                                        <input type="text" name="whatsapp_number" class="form-control" value="<?= esc($settings['whatsapp_number'] ?? '') ?>" placeholder="e.g. +91 98765 43210">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Contact Email</label>
                                        <input type="email" name="company_email" class="form-control" value="<?= esc($settings['company_email'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Physical Address</label>
                                        <textarea name="company_address" class="form-control" rows="2"><?= esc($settings['company_address'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Google Map Iframe Code</label>
                                        <textarea name="google_map_iframe" class="form-control" rows="3" placeholder="Paste <iframe ...> here"><?= esc($settings['google_map_iframe'] ?? '') ?></textarea>
                                        <div class="form-text x-small mt-1">Go to Google Maps > Share > Embed a map and paste the HTML here.</div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Footer Credits (Developed By)</label>
                                        <input type="text" name="footer_credits" class="form-control" value="<?= esc($settings['footer_credits'] ?? 'Designed for Excellence.') ?>" placeholder="e.g. Developed by Pulagam">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">Branding</h5>
                                <p class="text-muted small mb-0">Logos and Icons</p>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Logo</label>
                                        <div class="image-upload-wrapper">
                                            <div class="image-preview-box" id="logo-container">
                                                <img id="logo-preview" src="<?= base_url($settings['logo'] ?? 'https://ui-avatars.com/api/?name=Logo&background=153059&color=fff') ?>">
                                                <div class="upload-overlay" id="btnSelectLogo">
                                                    <div class="text-center">
                                                        <i data-lucide="image" class="mb-1"></i>
                                                        <div class="small fw-bold">Select Logo</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="logo" id="logo-input" value="<?= $settings['logo'] ?? '' ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Favicon</label>
                                        <div class="image-upload-wrapper">
                                            <div class="image-preview-box" id="favicon-container">
                                                <img id="favicon-preview" src="<?= base_url($settings['favicon'] ?? 'https://ui-avatars.com/api/?name=F&background=facc3d&color=000') ?>" style="width: 48px; height: 48px;">
                                                <div class="upload-overlay" id="btnSelectFavicon">
                                                    <div class="text-center">
                                                        <i data-lucide="image" class="mb-1"></i>
                                                        <div class="small fw-bold">Select</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="favicon" id="favicon-input" value="<?= $settings['favicon'] ?? '' ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. SEO & Meta -->
                    <div class="tab-pane fade" id="nav-seo" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">Default SEO Meta</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Global Meta Title</label>
                                        <input type="text" name="meta_title" class="form-control" value="<?= esc($settings['meta_title'] ?? '') ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Global Meta Description</label>
                                        <textarea name="meta_description" class="form-control" rows="3"><?= esc($settings['meta_description'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Social Share Image (OG Image)</label>
                                        <div class="image-upload-wrapper">
                                            <div class="image-preview-box" id="og-container" style="height: 200px;">
                                                <img id="og-preview" src="<?= base_url($settings['og_image'] ?? '') ?>">
                                                <div class="upload-overlay" id="btnSelectOg">
                                                    <div class="text-center"><i data-lucide="image"></i></div>
                                                </div>
                                            </div>
                                            <input type="hidden" name="og_image" id="og-input" value="<?= $settings['og_image'] ?? '' ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Social Media -->
                    <div class="tab-pane fade" id="nav-social" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1 fw-bold">Social Media Channels</h5>
                                    <p class="text-muted small mb-0">Manage your social presence and icons.</p>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill" onclick="addSocialRow()">
                                    <i data-lucide="plus-circle" class="me-1" style="width:16px;"></i> Add Channel
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="socialLinksContainer" class="row g-3">
                                    <!-- Dynamic rows will be injected here -->
                                </div>
                                <input type="hidden" name="social_links_json" id="social_links_json">
                                
                                <div class="mt-4 p-3 bg-light rounded-3 border">
                                    <div class="d-flex gap-2 align-items-center mb-2">
                                        <i data-lucide="info" class="text-primary" style="width: 18px;"></i>
                                        <h6 class="mb-0 fw-bold small">Icon Guide</h6>
                                    </div>
                                    <p class="text-muted x-small mb-0">Use <a href="https://lucide.dev/icons" target="_blank" class="fw-bold">Lucide Icon Names</a> (e.g., <code>facebook</code>, <code>instagram</code>, <code>youtube</code>, <code>twitter</code>, <code>linkedin</code>, <code>message-circle</code> for WhatsApp).</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Email Config -->
                    <div class="tab-pane fade" id="nav-email" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">SMTP Configuration</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-8"><label class="form-label">SMTP Host</label><input type="text" name="smtp_host" class="form-control" value="<?= esc($settings['smtp_host'] ?? '') ?>"></div>
                                    <div class="col-md-4"><label class="form-label">SMTP Port</label><input type="number" name="smtp_port" class="form-control" value="<?= esc($settings['smtp_port'] ?? '587') ?>"></div>
                                    <div class="col-md-6"><label class="form-label">SMTP User</label><input type="text" name="smtp_user" class="form-control" value="<?= esc($settings['smtp_user'] ?? '') ?>"></div>
                                    <div class="col-md-6">
                                        <label class="form-label">SMTP Password</label>
                                        <input type="password" name="smtp_pass" id="smtp_pass" class="form-control" value="<?= esc($settings['smtp_pass'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6"><label class="form-label">From Email</label><input type="email" name="smtp_from_email" class="form-control" value="<?= esc($settings['smtp_from_email'] ?? '') ?>"></div>
                                    <div class="col-md-6"><label class="form-label">From Name</label><input type="text" name="smtp_from_name" class="form-control" value="<?= esc($settings['smtp_from_name'] ?? '') ?>"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Behavior -->
                    <div class="tab-pane fade" id="nav-behavior" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">System Behavior</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-check form-switch p-3 border rounded-3 bg-light">
                                            <input class="form-check-input ms-0" type="checkbox" name="enable_enquiry_form" value="1" <?= ($settings['enable_enquiry_form'] ?? '1') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label ms-2 fw-bold">Enable Enquiry Form</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-check form-switch p-3 border rounded-3 bg-light">
                                            <input class="form-check-input ms-0" type="checkbox" name="enable_whatsapp_button" value="1" <?= ($settings['enable_whatsapp_button'] ?? '0') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label ms-2 fw-bold">Enable WhatsApp Button</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="nav-ai" role="tabpanel">
                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-1 fw-bold">Primary AI Provider</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Active Provider</label>
                                        <select name="ai_provider" class="form-select">
                                            <option value="gemini" <?= ($settings['ai_provider'] ?? 'gemini') === 'gemini' ? 'selected' : '' ?>>Google Gemini</option>
                                            <option value="openai" <?= ($settings['ai_provider'] ?? '') === 'openai' ? 'selected' : '' ?>>OpenAI (ChatGPT)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-0 fw-bold">Google Gemini Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">Gemini API Key</label>
                                        <input type="password" name="gemini_api_key" id="gemini_api_key" class="form-control" value="<?= esc($settings['gemini_api_key'] ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-settings mb-4">
                            <div class="card-header">
                                <h5 class="mb-0 fw-bold">OpenAI Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label">OpenAI API Key</label>
                                        <input type="password" name="openai_api_key" id="openai_api_key" class="form-control" value="<?= esc($settings['openai_api_key'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Default Model</label>
                                        <select name="openai_model" class="form-select">
                                            <option value="gpt-4o" <?= ($settings['openai_model'] ?? 'gpt-4o') === 'gpt-4o' ? 'selected' : '' ?>>GPT-4o</option>
                                            <option value="gpt-3.5-turbo" <?= ($settings['openai_model'] ?? '') === 'gpt-3.5-turbo' ? 'selected' : '' ?>>GPT-3.5 Turbo</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div> <!-- End tab-content -->

                <!-- Action Footer -->
                <div class="bg-white p-3 border rounded-3 d-flex justify-content-end gap-3 shadow-sm">
                    <button type="submit" class="btn btn-primary px-5 fw-bold">
                        <i data-lucide="save" class="me-1" style="width: 18px; height: 18px;"></i> Save Changes
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    const initialSocialLinks = <?= $settings['social_links_json'] ?? '[]' ?>;

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        // Initialize Social Links
        if (initialSocialLinks.length > 0) {
            initialSocialLinks.forEach(item => addSocialRow(item.name, item.icon, item.url));
        } else {
            // Default platforms if none exist
            const defaults = [
                {name: 'Facebook', icon: 'facebook', url: ''},
                {name: 'Instagram', icon: 'instagram', url: ''},
                {name: 'LinkedIn', icon: 'linkedin', url: ''},
                {name: 'Twitter', icon: 'twitter', url: ''},
                {name: 'YouTube', icon: 'youtube', url: ''}
            ];
            defaults.forEach(item => addSocialRow(item.name, item.icon, item.url));
        }

        // Form Sync before submit
        document.getElementById('settingsForm').addEventListener('submit', function() {
            syncSocialJson();
        });

        // Initialize Media Selectors
        initMediaSelector('btnSelectLogo', 'logo-input', 'logo-preview', {
            callback: (selected) => { document.getElementById('logo-input').value = 'uploads/media/' + selected.url.split('/').pop(); }
        });
        initMediaSelector('btnSelectFavicon', 'favicon-input', 'favicon-preview', {
            callback: (selected) => { document.getElementById('favicon-input').value = 'uploads/media/' + selected.url.split('/').pop(); }
        });
        initMediaSelector('btnSelectOg', 'og-input', 'og-preview', {
            callback: (selected) => { document.getElementById('og-input').value = 'uploads/media/' + selected.url.split('/').pop(); }
        });
    });

    function addSocialRow(name = '', icon = '', url = '') {
        const container = document.getElementById('socialLinksContainer');
        const div = document.createElement('div');
        div.className = 'col-12 social-link-block';
        div.innerHTML = `
            <div class="card border p-3 rounded-3 bg-light shadow-xs position-relative">
                <button type="button" class="btn btn-link text-danger p-1 position-absolute top-0 end-0 mt-2 me-2" onclick="this.closest('.social-link-block').remove()">
                    <i data-lucide="trash-2" style="width:18px;"></i>
                </button>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="x-small fw-bold text-secondary mb-1">Platform Name</label>
                        <input type="text" class="form-control form-control-sm social-name-input" value="${name}" placeholder="e.g. Facebook">
                    </div>
                    <div class="col-md-3">
                        <label class="x-small fw-bold text-secondary mb-1">Lucide Icon</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i data-lucide="${icon || 'link'}" style="width:14px;"></i></span>
                            <input type="text" class="form-control social-icon-input" value="${icon}" placeholder="e.g. facebook" oninput="updateRowIcon(this)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="x-small fw-bold text-secondary mb-1">Channel URL</label>
                        <input type="url" class="form-control form-control-sm social-url-input" value="${url}" placeholder="https://...">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(div);
        if (window.lucide) lucide.createIcons();
    }

    function updateRowIcon(input) {
        const iconContainer = input.parentElement.querySelector('.input-group-text');
        const iconName = input.value.trim() || 'link';
        iconContainer.innerHTML = `<i data-lucide="${iconName}" style="width:14px;"></i>`;
        if (window.lucide) lucide.createIcons();
    }

    function syncSocialJson() {
        const items = [];
        document.querySelectorAll('.social-link-block').forEach(block => {
            const name = block.querySelector('.social-name-input').value;
            const icon = block.querySelector('.social-icon-input').value;
            const url = block.querySelector('.social-url-input').value;
            if (name.trim() || url.trim()) {
                items.push({ name, icon, url });
            }
        });
        document.getElementById('social_links_json').value = JSON.stringify(items);
    }
</script>

<?= $this->endSection() ?>

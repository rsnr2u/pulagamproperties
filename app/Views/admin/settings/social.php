<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <form action="<?= base_url('admin/settings/social/update') ?>" method="POST" class="needs-validation" novalidate id="socialForm">
        <?= csrf_field() ?>

        <!-- Page Header -->
        <div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Social & Contact Settings</h4>
                <p class="text-muted small mb-0">Manage your brand's social presence, contact details, and lead generation tools.</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="window.location.reload()">
                    <i data-lucide="refresh-ccw" class="me-1" style="width: 16px; height: 16px;"></i> Reset
                </button>
                <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">
                    <i data-lucide="save" class="me-1" style="width: 16px; height: 16px;"></i> Save Settings
                </button>
            </div>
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
            <!-- Left Column -->
            <div class="col-lg-7">
                <!-- 1. Social Media Links -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Social Media Links</h5>
                        <p class="text-muted small mb-0">Connect your profiles to enhance brand visibility.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Facebook URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i data-lucide="facebook" class="text-primary" style="width: 18px;"></i></span>
                                    <input type="url" name="facebook_url" class="form-control border-start-0" value="<?= esc($settings['facebook_url'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Instagram URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i data-lucide="instagram" class="text-danger" style="width: 18px;"></i></span>
                                    <input type="url" name="instagram_url" class="form-control border-start-0" value="<?= esc($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/yourprofile">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Twitter (X) URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i data-lucide="twitter" class="text-info" style="width: 18px;"></i></span>
                                    <input type="url" name="twitter_url" class="form-control border-start-0" value="<?= esc($settings['twitter_url'] ?? '') ?>" placeholder="https://x.com/yourhandle">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">LinkedIn URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i data-lucide="linkedin" class="text-primary" style="width: 18px;"></i></span>
                                    <input type="url" name="linkedin_url" class="form-control border-start-0" value="<?= esc($settings['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/company/yourpage">
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">YouTube URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i data-lucide="youtube" class="text-danger" style="width: 18px;"></i></span>
                                    <input type="url" name="youtube_url" class="form-control border-start-0" value="<?= esc($settings['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/c/yourchannel">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Website Footer Links -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">Website Footer Links</h5>
                        <p class="text-muted small mb-0">Legal and policy links for your website footer.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Privacy Policy URL</label>
                                <input type="url" name="privacy_policy_url" class="form-control" value="<?= esc($settings['privacy_policy_url'] ?? '') ?>" placeholder="<?= base_url('privacy-policy') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Terms & Conditions URL</label>
                                <input type="url" name="terms_url" class="form-control" value="<?= esc($settings['terms_url'] ?? '') ?>" placeholder="<?= base_url('terms') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-lg-5">
                <!-- 2. WhatsApp Integration -->
                <div class="card-settings">
                    <div class="card-header">
                        <h5 class="mb-1 fw-bold">WhatsApp Integration</h5>
                        <p class="text-muted small mb-0">Direct chat tool for instant lead generation.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light mb-3">
                                    <div>
                                        <p class="mb-0 fw-bold small text-dark">Enable WhatsApp Button</p>
                                        <p class="help-text mb-0">Show WhatsApp floating button on website.</p>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="enable_whatsapp_button" value="1" <?= ($settings['enable_whatsapp_button'] ?? '0') === '1' ? 'checked' : '' ?> style="width: 2.5em; height: 1.25em;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">WhatsApp Number <span class="text-danger" id="wa-required-star" style="display: <?= ($settings['enable_whatsapp_button'] ?? '0') === '1' ? 'inline' : 'none' ?>;">*</span></label>
                                <input type="text" name="whatsapp_number" class="form-control" value="<?= esc($settings['whatsapp_number'] ?? '') ?>" placeholder="919876543210">
                                <p class="help-text">Include country code without '+' (e.g., 91xxxxxxxxxx)</p>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Default Message</label>
                                <textarea name="whatsapp_message" class="form-control" rows="3" placeholder="Hello, I am interested in your project..."><?= esc($settings['whatsapp_message'] ?? '') ?></textarea>
                                <p class="help-text">The message pre-filled when a user clicks the button.</p>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <!-- Action Footer -->
        <div class="settings-action-bar rounded-3 d-flex justify-content-end gap-3 px-4 shadow-sm mb-4">
            <button type="button" class="btn btn-outline-secondary px-4 fw-medium" onclick="window.location.reload()">
                <i data-lucide="refresh-ccw" class="me-1" style="width: 18px; height: 18px;"></i> Reset
            </button>
            <button type="submit" class="btn btn-primary px-5 fw-bold">
                <i data-lucide="save" class="me-1" style="width: 18px; height: 18px;"></i> Save Changes
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Handle WhatsApp Toggle
        const waToggle = document.querySelector('input[name="enable_whatsapp_button"]');
        const waInput = document.querySelector('input[name="whatsapp_number"]');
        const waStar = document.getElementById('wa-required-star');

        waToggle.addEventListener('change', function() {
            if (this.checked) {
                waInput.setAttribute('required', 'required');
                waStar.style.display = 'inline';
            } else {
                waInput.removeAttribute('required');
                waStar.style.display = 'none';
            }
        });

        // Bootstrap Validation
        const forms = document.querySelectorAll('.needs-validation')
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })

        // Lucide Icons
        if (window.lucide) {
            window.lucide.createIcons();
        }
    });
</script>

<?= $this->endSection() ?>

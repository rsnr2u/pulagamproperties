<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <form action="<?= base_url('admin/cms/home/update') ?>" method="POST" id="cmsForm">
        <?= csrf_field() ?>

        <!-- Page Header -->
        <div class="bg-white p-4 rounded-4 mb-4 border shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold text-dark">Manage Homepage</h4>
                <p class="text-muted small mb-0">Customize your website's main landing page content and hero section.</p>
            </div>
            <button type="submit" class="btn btn-primary px-4 fw-bold rounded-3 shadow-sm">
                <i data-lucide="save" class="me-1" style="width: 18px; height: 18px;"></i> Save Changes
            </button>
        </div>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Hero Content Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Hero Section Content</h5>
                        <p class="text-muted small mb-0">Main text displayed on the homepage landing area.</p>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Hero Label (Badge)</label>
                                <input type="text" name="hero_label" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['hero_label'] ?? '') ?>" placeholder="e.g. Premium Open Plots & Ventures">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Hero Title (H1)</label>
                                <input type="text" name="hero_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['hero_title'] ?? '') ?>" placeholder="Invest in Your Future with Confidence">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Hero Description</label>
                                <textarea name="hero_description" class="form-control bg-light border-0" rows="4" placeholder="Enter hero description..."><?= esc($settings['hero_description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <hr class="my-4 border-light">
                        <h6 class="fw-bold mb-3">Call to Action Buttons</h6>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Button 1 Text</label>
                                <input type="text" name="hero_btn1_text" class="form-control bg-light border-0 py-2" value="<?= esc($settings['hero_btn1_text'] ?? '') ?>" placeholder="View All Projects">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Button 1 Link</label>
                                <input type="text" name="hero_btn1_link" class="form-control bg-light border-0 py-2" value="<?= esc($settings['hero_btn1_link'] ?? '') ?>" placeholder="projects">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Button 2 Text</label>
                                <input type="text" name="hero_btn2_text" class="form-control bg-light border-0 py-2" value="<?= esc($settings['hero_btn2_text'] ?? '') ?>" placeholder="Contact Us">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Button 2 Link</label>
                                <input type="text" name="hero_btn2_link" class="form-control bg-light border-0 py-2" value="<?= esc($settings['hero_btn2_link'] ?? '') ?>" placeholder="contact">
                            </div>
                        </div>

                        <hr class="my-4 border-light">
                        <h6 class="fw-bold mb-3">Hero Points (Below Buttons)</h6>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 1 Text</label>
                                <input type="text" name="hero_pt1_text" class="form-control bg-light border-0" value="<?= esc($settings['hero_pt1_text'] ?? 'CRDA Approved') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 2 Text</label>
                                <input type="text" name="hero_pt2_text" class="form-control bg-light border-0" value="<?= esc($settings['hero_pt2_text'] ?? 'Prime Locations') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 3 Text</label>
                                <input type="text" name="hero_pt3_text" class="form-control bg-light border-0" value="<?= esc($settings['hero_pt3_text'] ?? 'Bank Loan Available') ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Home About Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">About Section (Home)</h5>
                        <p class="text-muted small mb-0">Manage the trust-building section on the homepage.</p>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Section Title</label>
                                <input type="text" name="home_about_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['home_about_title'] ?? 'Trusted. Transparent. Growing with You.') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Section Description</label>
                                <textarea name="home_about_description" class="form-control bg-light border-0" rows="5"><?= esc($settings['home_about_description'] ?? '') ?></textarea>
                            </div>
                        </div>

                        <hr class="my-4 border-light">
                        <h6 class="fw-bold mb-3">Bullet Points</h6>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 1 Title</label>
                                <input type="text" name="home_about_pt1_title" class="form-control bg-light border-0 mb-2" value="<?= esc($settings['home_about_pt1_title'] ?? 'Legal Clarity') ?>">
                                <textarea name="home_about_pt1_desc" class="form-control bg-light border-0 small" rows="4"><?= esc($settings['home_about_pt1_desc'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 2 Title</label>
                                <input type="text" name="home_about_pt2_title" class="form-control bg-light border-0 mb-2" value="<?= esc($settings['home_about_pt2_title'] ?? 'Quality Development') ?>">
                                <textarea name="home_about_pt2_desc" class="form-control bg-light border-0 small" rows="4"><?= esc($settings['home_about_pt2_desc'] ?? '') ?></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-secondary small">Point 3 Title</label>
                                <input type="text" name="home_about_pt3_title" class="form-control bg-light border-0 mb-2" value="<?= esc($settings['home_about_pt3_title'] ?? 'Prime Locations') ?>">
                                <textarea name="home_about_pt3_desc" class="form-control bg-light border-0 small" rows="4"><?= esc($settings['home_about_pt3_desc'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Hero Visuals -->
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Visual Settings</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="form-check form-switch p-3 border rounded-3 bg-light mb-4">
                            <input class="form-check-input ms-0" type="checkbox" name="hero_show_static" value="1" <?= ($settings['hero_show_static'] ?? '0') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label ms-2 fw-bold small">Use Static Hero Image</label>
                        </div>
                        
                        <label class="form-label fw-bold text-secondary small">Static Hero Image</label>
                        <div class="image-upload-wrapper mb-3">
                            <div class="image-preview-box rounded-4 overflow-hidden border" id="hero-static-container" style="height: 200px;">
                                <img id="hero-static-preview" src="<?= ($settings['hero_static_image'] ?? null) ? base_url($settings['hero_static_image']) : 'https://placehold.co/1200x600?text=Select+Hero+Image' ?>" class="w-100 h-100 object-fit-cover">
                                <div class="upload-overlay" id="btnSelectHeroStatic">
                                    <div class="text-center">
                                        <i data-lucide="image" class="mb-1"></i>
                                        <div class="small fw-bold">Change Image</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="hero_static_image" id="hero-static-input" value="<?= $settings['hero_static_image'] ?? '' ?>">
                        </div>
                        <p class="text-muted x-small italic mb-0">Recommended size: 1920x1080px. If disabled, the system will use a project slider.</p>
                    </div>
                </div>

                <!-- About Section Image -->
                <div class="card border-0 shadow-sm rounded-4 mt-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">About Section Image</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="image-upload-wrapper mb-3">
                            <div class="image-preview-box rounded-4 overflow-hidden border" id="home-about-container" style="height: 200px;">
                                <img id="home-about-preview" src="<?= ($settings['home_about_image'] ?? null) ? base_url($settings['home_about_image']) : 'https://placehold.co/800x600?text=Select+About+Image' ?>" class="w-100 h-100 object-fit-cover">
                                <div class="upload-overlay" id="btnSelectHomeAbout">
                                    <div class="text-center">
                                        <i data-lucide="image" class="mb-1"></i>
                                        <div class="small fw-bold">Change Image</div>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="home_about_image" id="home-about-input" value="<?= $settings['home_about_image'] ?? '' ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .image-preview-box { position: relative; background: #f8f9fa; display: flex; align-items: center; justify-content: center; }
    .upload-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); color: white; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; cursor: pointer; }
    .image-preview-box:hover .upload-overlay { opacity: 1; }
    .object-fit-cover { object-fit: cover; }
    .x-small { font-size: 0.75rem; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        // Initialize Media Selector
        initMediaSelector('btnSelectHeroStatic', 'hero-static-input', 'hero-static-preview', {
            callback: (selected) => { 
                // Ensure correct path format if needed
                let path = selected.url.includes('uploads/media/') ? 'uploads/media/' + selected.url.split('/').pop() : selected.url;
                document.getElementById('hero-static-input').value = path; 
            }
        });
        initMediaSelector('btnSelectHomeAbout', 'home-about-input', 'home-about-preview', {
            callback: (selected) => { 
                let path = selected.url.includes('uploads/media/') ? 'uploads/media/' + selected.url.split('/').pop() : selected.url;
                document.getElementById('home-about-input').value = path; 
            }
        });
    });
</script>

<?= $this->endSection() ?>

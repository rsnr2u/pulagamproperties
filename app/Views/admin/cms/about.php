<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <form action="<?= base_url('admin/cms/about/update') ?>" method="POST" id="aboutCmsForm">
        <?= csrf_field() ?>

        <!-- Page Header -->
        <div class="bg-white p-4 rounded-4 mb-4 border shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold text-dark">Manage About Us</h4>
                <p class="text-muted small mb-0">Customize the storytelling, company profile, and SEO metadata.</p>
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
                <!-- SEO & Meta Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">SEO & Metadata</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">SEO Meta Title</label>
                                <input type="text" name="about_seo_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_seo_title'] ?? '') ?>" placeholder="Search engine title...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Meta Keywords</label>
                                <input type="text" name="about_seo_keywords" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_seo_keywords'] ?? '') ?>" placeholder="Keyword 1, Keyword 2...">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Meta Description</label>
                                <textarea name="about_seo_desc" class="form-control bg-light border-0" rows="2" placeholder="Brief summary for search results..."><?= esc($settings['about_seo_desc'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="p-3 rounded-4 border bg-white">
                            <h6 class="fw-bold small text-dark mb-3">Open Graph (Social Sharing)</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold x-small text-secondary">OG Title</label>
                                    <input type="text" name="about_og_title" class="form-control form-control-sm" value="<?= esc($settings['about_og_title'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold x-small text-secondary">OG Description</label>
                                    <input type="text" name="about_og_desc" class="form-control form-control-sm" value="<?= esc($settings['about_og_desc'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- About Hero Content -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Hero Section</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">About Hero Title</label>
                                <input type="text" name="about_hero_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_hero_title'] ?? 'About Pulagam Properties') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">About Hero Subtitle</label>
                                <input type="text" name="about_hero_subtitle" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_hero_subtitle'] ?? 'Trusted. Transparent. Reliable.') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">About Hero Description</label>
                                <textarea name="about_hero_desc" class="form-control bg-light border-0" rows="3"><?= esc($settings['about_hero_desc'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Who We Are Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Introduction Section (Who We Are)</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Section Title</label>
                                <input type="text" name="about_who_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_who_title'] ?? 'Who We Are') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Section Description</label>
                                <textarea name="about_who_desc" class="form-control bg-light border-0" rows="6"><?= esc($settings['about_who_desc'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vision & Mission Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Vision & Mission</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Our Vision</label>
                                <textarea name="about_vision" class="form-control bg-light border-0" rows="3"><?= esc($settings['about_vision'] ?? 'To be the most trusted and transparent real estate brand, empowering every individual to own a secure and valuable piece of land.') ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-secondary small">Our Mission</label>
                                <textarea name="about_mission" class="form-control bg-light border-0" rows="3"><?= esc($settings['about_mission'] ?? 'To deliver high-quality, legally clear, and well-planned property solutions with a commitment to integrity and customer satisfaction.') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Why Choose Us Section (Dynamic Repeater) -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Why Choose Us Items</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill" onclick="addWhyItem()">
                            <i data-lucide="plus-circle" class="me-1" style="width:16px;"></i> Add New Item
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div id="whyItemsContainer" class="row g-3">
                            <!-- Items will be injected here by JS -->
                        </div>
                        <input type="hidden" name="about_why_json" id="about_why_json">
                    </div>
                </div>

                <!-- What We Offer Section (Dynamic Repeater) -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">What We Offer</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill" onclick="addOfferItem()">
                            <i data-lucide="plus-circle" class="me-1" style="width:16px;"></i> Add Offering
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div id="offerItemsContainer" class="row g-3">
                            <!-- Items will be injected here by JS -->
                        </div>
                        <input type="hidden" name="about_offer_json" id="about_offer_json">
                    </div>
                </div>

                <!-- Our Commitment Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Our Commitment</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Commitment Title</label>
                                <input type="text" name="about_commitment_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_commitment_title'] ?? 'Our Commitment') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">Commitment Description</label>
                                <textarea name="about_commitment_desc" class="form-control bg-light border-0" rows="4"><?= esc($settings['about_commitment_desc'] ?? 'At Pulagam Properties, we are not just selling plots — we are building trust, relationships, and future opportunities for our customers. Our goal is to create a smooth and dependable property-buying experience backed by transparency and genuine support.') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CTA Section -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Call to Action (Bottom)</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold text-secondary small">CTA Title</label>
                                <input type="text" name="about_cta_title" class="form-control bg-light border-0 py-2.5" value="<?= esc($settings['about_cta_title'] ?? 'Ready to Invest in the Right Plot?') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- About Visuals -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white p-4 border-bottom-0">
                        <h5 class="fw-bold mb-1">Page Images</h5>
                    </div>
                    <div class="card-body p-4 pt-0">
                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small">Hero Background Image</label>
                            <div class="image-upload-wrapper">
                                <div class="image-preview-box rounded-3 border" id="about-hero-container" style="height: 180px;">
                                    <img id="about-hero-preview" src="<?= ($settings['about_hero_image'] ?? null) ? base_url('uploads/media/' . $settings['about_hero_image']) : 'https://placehold.co/1200x600?text=Select+About+Hero+Image' ?>" class="w-100 h-100 object-fit-cover">
                                    <div class="upload-overlay" id="btnSelectAboutHero">
                                        <div class="text-center">
                                            <i data-lucide="image" class="mb-1"></i>
                                            <div class="small fw-bold">Select Hero Image</div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="about_hero_image" id="about-hero-input" value="<?= $settings['about_hero_image'] ?? '' ?>">
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-secondary small">Introduction Section Image</label>
                            <div class="image-upload-wrapper">
                                <div class="image-preview-box rounded-3 border" id="about-who-container" style="height: 180px;">
                                    <img id="about-who-preview" src="<?= ($settings['about_who_image'] ?? null) ? base_url('uploads/media/' . $settings['about_who_image']) : 'https://placehold.co/800x400?text=Select+Section+Image' ?>" class="w-100 h-100 object-fit-cover">
                                    <div class="upload-overlay" id="btnSelectAboutWho">
                                        <div class="text-center">
                                            <i data-lucide="image"></i>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="about_who_image" id="about-who-input" value="<?= $settings['about_who_image'] ?? '' ?>">
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-secondary small">What We Offer Image</label>
                            <div class="image-upload-wrapper">
                                <div class="image-preview-box rounded-3 border" id="about-offer-container" style="height: 180px;">
                                    <img id="about-offer-preview" src="<?= ($settings['about_offer_image'] ?? null) ? base_url('uploads/media/' . $settings['about_offer_image']) : 'https://placehold.co/800x400?text=Select+Offer+Image' ?>" class="w-100 h-100 object-fit-cover">
                                    <div class="upload-overlay" id="btnSelectAboutOffer">
                                        <div class="text-center">
                                            <i data-lucide="image"></i>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="about_offer_image" id="about-offer-input" value="<?= $settings['about_offer_image'] ?? '' ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .image-preview-box { position: relative; background: #f8f9fa; display: flex; align-items: center; justify-content: center; overflow: hidden; }
    .upload-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.4); color: white; display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; cursor: pointer; }
    .image-preview-box:hover .upload-overlay { opacity: 1; }
    .object-fit-cover { object-fit: cover; }
    .why-item-card, .offer-item-card { transition: all 0.2s; }
    .why-item-card:hover, .offer-item-card:hover { border-color: var(--bs-primary) !important; }
</style>

<script>
    const initialWhyItems = <?= $settings['about_why_json'] ?? '[]' ?>;
    const initialOfferItems = <?= $settings['about_offer_json'] ?? '[]' ?>;
    
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        // Initialize Why Items
        if (initialWhyItems.length > 0) {
            initialWhyItems.forEach(item => addWhyItem(item.title, item.desc));
        } else {
            const defaults = [
                {title: 'Transparent Dealings', desc: 'We maintain clear communication throughout the buying journey.'},
                {title: 'Strategic Locations', desc: 'Our projects are located in high-growth developing areas.'}
            ];
            defaults.forEach(item => addWhyItem(item.title, item.desc));
        }

        // Initialize Offer Items
        if (initialOfferItems.length > 0) {
            initialOfferItems.forEach(item => addOfferItem(item.title));
        } else {
            const offerDefaults = [
                'Residential Open Plots', 'Investment-Focused Ventures', 'Future Growth Locations', 
                'Site Visit Assistance', 'Plot Booking Support', 'Customer Guidance & Support',
                'Latest Development Updates', 'NRI Investment Assistance'
            ];
            offerDefaults.forEach(title => addOfferItem(title));
        }

        // Form Sync before submit
        document.getElementById('aboutCmsForm').addEventListener('submit', function() {
            syncWhyJson();
            syncOfferJson();
        });

        // Initialize Media Selectors
        initMediaSelector('btnSelectAboutHero', 'about-hero-input', 'about-hero-preview');
        initMediaSelector('btnSelectAboutWho', 'about-who-input', 'about-who-preview');
        initMediaSelector('btnSelectAboutOffer', 'about-offer-input', 'about-offer-preview');
    });

    function addWhyItem(title = '', desc = '') {
        const container = document.getElementById('whyItemsContainer');
        const div = document.createElement('div');
        div.className = 'col-md-6 why-item-block';
        div.innerHTML = `
            <div class="card why-item-card border p-3 rounded-4 bg-light position-relative">
                <button type="button" class="btn btn-link text-danger p-1 position-absolute top-0 end-0 mt-2 me-2" onclick="this.closest('.why-item-block').remove()">
                    <i data-lucide="trash-2" style="width:18px;"></i>
                </button>
                <div class="mb-2">
                    <label class="x-small fw-bold text-secondary mb-1">Title</label>
                    <input type="text" class="form-control form-control-sm why-title-input" value="${title}" placeholder="Item title...">
                </div>
                <div class="mb-0">
                    <label class="x-small fw-bold text-secondary mb-1">Description</label>
                    <textarea class="form-control form-control-sm why-desc-input" rows="2" placeholder="Item description...">${desc}</textarea>
                </div>
            </div>
        `;
        container.appendChild(div);
        if (window.lucide) lucide.createIcons();
    }

    function addOfferItem(title = '') {
        const container = document.getElementById('offerItemsContainer');
        const div = document.createElement('div');
        div.className = 'col-md-6 offer-item-block';
        div.innerHTML = `
            <div class="card offer-item-card border p-2 rounded-3 bg-light position-relative">
                <div class="d-flex align-items-center gap-2">
                    <input type="text" class="form-control form-control-sm offer-title-input border-0 bg-transparent" value="${title}" placeholder="Offering name...">
                    <button type="button" class="btn btn-link text-danger p-1" onclick="this.closest('.offer-item-block').remove()">
                        <i data-lucide="trash-2" style="width:16px;"></i>
                    </button>
                </div>
            </div>
        `;
        container.appendChild(div);
        if (window.lucide) lucide.createIcons();
    }

    function syncWhyJson() {
        const items = [];
        document.querySelectorAll('.why-item-block').forEach(block => {
            const title = block.querySelector('.why-title-input').value;
            const desc = block.querySelector('.why-desc-input').value;
            if (title.trim()) items.push({ title, desc });
        });
        document.getElementById('about_why_json').value = JSON.stringify(items);
    }

    function syncOfferJson() {
        const items = [];
        document.querySelectorAll('.offer-item-block').forEach(block => {
            const title = block.querySelector('.offer-title-input').value;
            if (title.trim()) items.push({ title });
        });
        document.getElementById('about_offer_json').value = JSON.stringify(items);
    }
</script>

<?= $this->endSection() ?>

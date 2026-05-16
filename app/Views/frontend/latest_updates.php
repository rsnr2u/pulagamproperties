<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<section class="py-5 mt-5 bg-light min-vh-100">
    <div class="container" style="max-width: 1140px;">
        <div class="row g-4">
            <!-- Left Column: Updates Feed (col-lg-8) -->
            <div class="col-lg-8">
                <div class="mb-4">
                    <h1 class="h2 fw-bold text-primary mb-1">Latest Updates</h1>
                    <p class="text-muted small">Real-time progress, announcements, and milestones from our projects.</p>
                </div>

                <div class="updates-feed d-flex flex-column gap-4">
                    <?php if (empty($updates)) : ?>
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                            <div class="text-muted opacity-50 mb-3">
                                <i data-lucide="inbox" size="48"></i>
                            </div>
                            <h5 class="fw-bold text-dark">No updates yet</h5>
                            <p class="text-muted small mb-0">Check back later for the latest news from our ventures.</p>
                        </div>
                    <?php else : ?>
                        <?php foreach ($updates as $update) : ?>
                            <article class="card border-0 shadow-sm rounded-4 mt-2 overflow-hidden">
                                <!-- 1. Header: Logo, Company, Time -->
                                <div class="card-header bg-white border-0 p-3 d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm border" style="width: 42px; height: 42px; overflow: hidden;">
                                            <img src="<?= base_url(get_setting('favicon', 'favicon.png')) ?>" alt="Logo" loading="lazy" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-0"><?= get_setting('site_name', 'Pulagam') ?></h6>
                                            <div class="text-muted x-small d-flex align-items-center gap-1">
                                                <i data-lucide="clock" size="10"></i>
                                                <?= time_ago($update['created_at']) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php if ($update['project_title']) : ?>
                                        <span class="badge bg-light text-primary border rounded-pill px-3 py-1.5 x-small fw-bold">
                                            <i data-lucide="building" size="10" class="me-1"></i>
                                            <?= esc($update['project_title']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <!-- 2. Image: Large image or slider -->
                                <?php if (!empty($update['images'])) : ?>
                                    <div class="post-media position-relative">
                                        <?php if (count($update['images']) > 1) : ?>
                                            <div id="carousel-<?= $update['id'] ?>" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-indicators">
                                                    <?php foreach ($update['images'] as $idx => $img) : ?>
                                                        <button type="button" data-bs-target="#carousel-<?= $update['id'] ?>" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-current="true"></button>
                                                    <?php endforeach; ?>
                                                </div>
                                                <div class="carousel-inner">
                                                    <?php foreach ($update['images'] as $idx => $img) : ?>
                                                        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                                            <img src="<?= base_url('uploads/media/' . $img['image_path']) ?>" class="d-block w-100 h-auto" alt="Update Image" loading="lazy">
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-<?= $update['id'] ?>" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#carousel-<?= $update['id'] ?>" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        <?php else : ?>
                                            <img src="<?= base_url('uploads/media/' . $update['images'][0]['image_path']) ?>" class="w-100 h-auto" alt="Update Image" loading="lazy">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- 3. Content: Short description -->
                                <div class="card-body p-4">
                                    <h5 class="fw-bold text-dark mb-3">
                                        <a href="<?= base_url('latest-updates/' . $update['slug']) ?>" class="text-decoration-none text-dark hover-text-primary">
                                            <?= esc($update['title']) ?>
                                        </a>
                                    </h5>
                                    <div class="text-muted mb-4 update-content line-clamp-3">
                                        <?= strip_tags($update['content']) ?>
                                    </div>

                                    <div class="mb-4 mt-n3">
                                        <a href="<?= base_url('latest-updates/' . $update['slug']) ?>" class="text-primary fw-bold small text-decoration-none d-flex align-items-center gap-1 hover-gap">
                                            Read Full Story <i data-lucide="chevron-right" size="14"></i>
                                        </a>
                                    </div>

                                    <!-- 4. Hashtags -->
                                    <?php if ($update['hashtags']) : ?>
                                        <div class="mb-3">
                                            <?php 
                                            $tags = explode(',', $update['hashtags']);
                                            foreach ($tags as $tag) : 
                                                $tag = trim($tag);
                                                if (!$tag) continue;
                                                if (strpos($tag, '#') !== 0) $tag = '#' . $tag;
                                            ?>
                                                <span class="text-primary fw-bold me-2 small"><?= $tag ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- 5. Links (optional) -->
                                    <?php if ($update['google_maps_link'] || $update['external_link']) : ?>
                                        <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                                            <?php if ($update['google_maps_link']) : ?>
                                                <a href="<?= $update['google_maps_link'] ?>" target="_blank" class="btn btn-light btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
                                                    <i data-lucide="map-pin" size="14"></i>
                                                    <span class="fw-bold">View Location</span>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($update['external_link']) : ?>
                                                <a href="<?= $update['external_link'] ?>" target="_blank" class="btn btn-light btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-2">
                                                    <i data-lucide="external-link" size="14"></i>
                                                    <span class="fw-bold">Learn More</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <!-- 6. Footer: Date -->
                                <div class="card-footer bg-light bg-opacity-50 border-0 px-4 py-3 text-muted x-small fw-bold text-uppercase tracking-wider">
                                    Published on <?= date('F d, Y', strtotime($update['created_at'])) ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Column: Enquiry Form (col-lg-4, sticky) -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 100px;">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <h4 class="fw-bold text-primary mb-1">Enquire Now</h4>
                            <p class="text-muted small mb-4">Interested in our projects? Get in touch with us.</p>

                            <form action="<?= base_url('contact/submit') ?>" method="POST" id="enquiryForm">
                                <?= csrf_field() ?>
                                <input type="hidden" name="subject" value="Inquiry from Latest Updates Page">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">Full Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i data-lucide="user" size="16"></i></span>
                                        <input type="text" name="name" class="form-control bg-light border-0 py-2.5" placeholder="Your Name" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">Phone Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i data-lucide="phone" size="16"></i></span>
                                        <input type="tel" name="phone" class="form-control bg-light border-0 py-2.5" placeholder="Your Number" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-secondary">Interested Project</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0"><i data-lucide="building" size="16"></i></span>
                                        <select name="subject" class="form-select bg-light border-0 py-2.5" required>
                                            <option value="">-- Select Project --</option>
                                            <?php foreach ($projects as $p) : ?>
                                                <option value="Project Inquiry: <?= esc($p['title']) ?>"><?= esc($p['title']) ?></option>
                                            <?php endforeach; ?>
                                            <option value="General Inquiry">General Inquiry</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-bold small text-secondary">Message (Optional)</label>
                                    <textarea name="message" class="form-control bg-light border-0" rows="3" placeholder="Tell us more..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm mb-3 hover-lift">
                                    Submit Enquiry
                                </button>

                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" class="btn btn-outline-success w-100 py-2.5 small fw-bold d-flex align-items-center justify-content-center gap-2">
                                            <i data-lucide="message-circle" size="16"></i> WhatsApp
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="tel:<?= get_setting('company_phone') ?>" class="btn btn-outline-primary w-100 py-2.5 small fw-bold d-flex align-items-center justify-content-center gap-2">
                                            <i data-lucide="phone" size="16"></i> Call Now
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Additional Context (Optional) -->
                    <div class="mt-4 p-4 rounded-4 bg-primary text-white shadow-sm">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-white bg-opacity-20 rounded p-2">
                                <i data-lucide="shield-check" size="24"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1 text-white">Expert Guidance</h6>
                                <p class="small mb-0 opacity-75">Connect with our consultants for free site visits and transparent dealings.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .x-small { font-size: 0.7rem; }
    .update-content p:last-child { margin-bottom: 0; }
    .object-fit-cover { object-fit: cover; }
    .carousel-indicators [data-bs-target] { width: 8px; height: 8px; border-radius: 50%; margin: 0 4px; }
    .hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
    
    @media (max-width: 991.98px) {
        .sticky-top { position: relative !important; top: 0 !important; margin-top: 2rem; }
    }
</style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Home",
    "item": "<?= base_url() ?>"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "Latest Updates",
    "item": "<?= current_url() ?>"
  }]
}
</script>

<?= $this->endSection() ?>

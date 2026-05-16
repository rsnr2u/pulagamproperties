<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<style>
    :root {
        --brand-primary: #153059;
        --brand-accent: #facc3d;
    }
    .hero-projects {
        background: #f8f9fa;
        padding: 60px 0;
    }
    .filter-btn {
        transition: all 0.3s ease;
        border-radius: 50px;
        padding: 8px 25px;
        font-weight: 600;
        border: 2px solid var(--brand-primary);
    }
    .filter-btn:hover {
        background: var(--brand-primary);
        color: #fff;
    }
    .project-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .project-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .status-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        z-index: 10;
        padding: 6px 15px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-ongoing { background: var(--brand-accent); color: var(--brand-primary); }
    .status-completed { background: #198754; color: #fff; }
    .status-upcoming { background: var(--brand-primary); color: #fff; }
    
    .card-img-wrapper {
        position: relative;
        padding-top: 66%; /* 3:2 ratio */
        overflow: hidden;
    }
    .card-img-wrapper img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .info-row {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
    }
    .info-item {
        text-align: center;
    }
    .info-item i {
        color: var(--brand-primary);
        margin-bottom: 4px;
    }
    .info-item span {
        display: block;
        font-size: 0.7rem;
        color: #6c757d;
        text-transform: uppercase;
        font-weight: 600;
    }
    .info-item strong {
        display: block;
        font-size: 0.85rem;
        color: var(--brand-primary);
    }
    .featured-horizontal-card {
        transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.4s ease;
    }
    .featured-horizontal-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12) !important;
    }
    @media (max-width: 991.98px) {
        .featured-horizontal-card .card-body {
            padding: 2rem !important;
        }
    }
</style>

<!-- Hero Section -->
<section class="bg-primary py-5 position-relative overflow-hidden">
    <div class="container position-relative z-index-1 pt-5 pb-4 text-center">
        <h1 class="display-4 fw-bold text-white mb-3">Our <span class="text-warning">Premium</span> Ventures</h1>
        <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 700px;">
            Explore our curated selection of RERA & DTCP approved open plots and gated community ventures across high-growth corridors.
        </p>
        
        <!-- Quick Filters -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
            <a href="<?= base_url('projects') ?>" class="btn <?= !isset($_GET['status']) ? 'btn-warning text-primary' : 'btn-outline-light' ?> rounded-pill px-4 fw-bold">All Status</a>
            <a href="<?= base_url('projects?status=ongoing') ?>" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'ongoing') ? 'btn-warning text-primary' : 'btn-outline-light' ?> rounded-pill px-4 fw-bold">Ongoing</a>
            <a href="<?= base_url('projects?status=upcoming') ?>" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'upcoming') ? 'btn-warning text-primary' : 'btn-outline-light' ?> rounded-pill px-4 fw-bold">Upcoming</a>
            <a href="<?= base_url('projects?status=completed') ?>" class="btn <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'btn-warning text-primary' : 'btn-outline-light' ?> rounded-pill px-4 fw-bold">Completed</a>
        </div>
    </div>
</section>

<!-- 3. PROJECT GRID -->
<section class="py-5">
    <div class="container">
        <?php if (!empty($projects)) : ?>
            <div class="row g-4">
                <?php foreach ($projects as $project) : ?>
                    <?php if ($project['is_featured'] == 1) : ?>
                        <!-- FEATURED PROJECT: FULL WIDTH -->
                        <div class="col-12 mb-2">
                            <article class="card project-card featured-horizontal-card shadow-sm overflow-hidden h-100 bg-light border-0">
                                <div class="row g-0 h-100">
                                    <div class="col-lg-7">
                                        <div class="position-relative h-100" style="min-height: 350px;">
                                            <img src="<?= base_url('uploads/media/' . ($project['featured_image'] ?: 'placeholder.jpg')) ?>" 
                                                 class="img-fluid w-100 h-100" 
                                                 alt="<?= esc($project['title']) ?>" 
                                                 loading="lazy"
                                                 style="object-fit: cover;">
                                            <span class="status-badge shadow-sm status-<?= esc($project['status']) ?>">
                                                <?= ucfirst(esc($project['status'])) ?>
                                            </span>
                                            <div class="position-absolute top-0 start-0 p-3">
                                                <span class="badge bg-warning text-primary px-3 py-2 fs-6 shadow-sm"><i data-lucide="star" width="14" class="me-1"></i> Featured Venture</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 d-flex align-items-center">
                                        <div class="card-body p-4 p-lg-5">
                                            <div class="mb-4">
                                                <h2 class="fw-bold text-primary mb-2"><?= esc($project['title']) ?></h2>
                                                <p class="fs-6 text-muted mb-0"><i data-lucide="map-pin" width="18" class="me-2 text-warning"></i> <?= esc($project['location']) ?></p>
                                            </div>

                                            <p class="text-muted mb-4">
                                                <?= esc($project['short_description'] ?: 'Experience premium living with our latest venture. Designed with modern amenities and situated in a prime location, this project offers the perfect blend of comfort and investment potential.') ?>
                                            </p>

                                            <!-- Info Row Integrated -->
                                            <div class="info-row d-flex justify-content-between mb-4 bg-white shadow-none border">
                                                <div class="info-item flex-fill">
                                                    <i data-lucide="check-circle" width="16"></i>
                                                    <span>Approved Type</span>
                                                    <strong><?= esc($project['approval_name']) ?: 'Clear Title' ?></strong>
                                                </div>
                                                <div class="vr mx-2 opacity-10"></div>
                                                <div class="info-item flex-fill">
                                                    <i data-lucide="building" width="16"></i>
                                                    <span>Property Type</span>
                                                    <strong><?= esc($project['property_type_name']) ?: 'Venture' ?></strong>
                                                </div>
                                                <div class="vr mx-2 opacity-10"></div>
                                                <div class="info-item flex-fill">
                                                    <i data-lucide="tag" width="16"></i>
                                                    <span>Starting</span>
                                                    <strong><?= esc($project['price_label']) ?: 'Enquiry' ?></strong>
                                                </div>
                                            </div>

                                            <div class="d-flex flex-wrap gap-3 mt-auto">
                                                <a href="<?= base_url('projects/' . $project['slug']) ?>" class="btn btn-primary px-4 py-3 shadow fw-bold rounded-3">Explore Details</a>
                                                <a href="<?= base_url('contact?project=' . $project['id']) ?>" class="btn btn-outline-primary px-4 py-3 fw-bold rounded-3">
                                                    Inquire Now
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php else : ?>
                        <!-- REGULAR PROJECT: GRID -->
                        <div class="col-lg-4 col-md-6 col-12">
                            <article class="card project-card shadow-sm h-100">
                                <!-- Image & Status -->
                                <div class="card-img-wrapper">
                                    <img src="<?= base_url('uploads/media/' . ($project['featured_image'] ?: 'placeholder.jpg')) ?>" alt="<?= esc($project['title']) ?>" loading="lazy">
                                    <span class="status-badge shadow-sm status-<?= esc($project['status']) ?>">
                                        <?= ucfirst(esc($project['status'])) ?>
                                    </span>
                                </div>

                                <div class="card-body p-4 d-flex flex-column">
                                    <!-- Title & Location -->
                                    <h4 class="h5 fw-bold text-primary mb-1"><?= esc($project['title']) ?></h4>
                                    <div class="d-flex align-items-center gap-2 text-muted small mb-3">
                                        <i data-lucide="map-pin" width="14"></i>
                                        <span><?= esc($project['location']) ?></span>
                                    </div>

                                    <!-- Short Description -->
                                    <p class="text-muted small mb-4 line-clamp-2"><?= esc($project['short_description']) ?></p>

                                    <!-- Info Row -->
                                    <div class="info-row d-flex justify-content-between mb-4">
                                        <div class="info-item flex-fill">
                                            <i data-lucide="check-circle" width="16"></i>
                                            <span>Approved Type</span>
                                            <strong><?= esc($project['approval_name']) ?: 'Clear Title' ?></strong>
                                        </div>
                                        <div class="vr mx-2 opacity-10"></div>
                                        <div class="info-item flex-fill">
                                            <i data-lucide="building" width="16"></i>
                                            <span>Property Type</span>
                                            <strong><?= esc($project['property_type_name']) ?: 'Venture' ?></strong>
                                        </div>
                                        <div class="vr mx-2 opacity-10"></div>
                                        <div class="info-item flex-fill">
                                            <i data-lucide="tag" width="16"></i>
                                            <span>Starting</span>
                                            <strong><?= esc($project['price_label']) ?: 'Enquiry' ?></strong>
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="mt-auto d-flex gap-2">
                                        <a href="<?= base_url('projects/' . $project['slug']) ?>" class="btn btn-primary flex-fill fw-bold rounded-3">View Details</a>
                                        <a href="<?= base_url('contact?project=' . $project['id']) ?>" class="btn btn-outline-primary fw-bold rounded-3 px-3">
                                            <i data-lucide="message-square" width="18"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="bg-light d-inline-flex p-4 rounded-circle mb-4">
                    <i data-lucide="search-x" width="64" class="text-muted"></i>
                </div>
                <h3 class="fw-bold text-dark">No Projects Found</h3>
                <p class="text-muted mb-4">We currently don't have any projects matching this criteria.<br>Please check back later or explore our other ventures.</p>
                <a href="<?= base_url('projects') ?>" class="btn btn-primary rounded-pill px-5 py-3 fw-bold">View All Projects</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Projects Listing Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "itemListElement": [
    <?php foreach ($projects as $index => $project) : ?>
    {
      "@type": "ListItem",
      "position": <?= $index + 1 ?>,
      "url": "<?= base_url('projects/' . $project['slug']) ?>",
      "name": "<?= esc($project['title']) ?>"
    }<?= ($index < count($projects) - 1) ? ',' : '' ?>
    <?php endforeach; ?>
  ]
}
</script>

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
    "name": "Projects",
    "item": "<?= current_url() ?>"
  }]
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>

<?= $this->endSection() ?>

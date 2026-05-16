<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- GLightbox CSS for Premium Gallery -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

<style>
    :root {
        --brand-primary: #153059;
        --brand-accent: #facc3d;
        --text-dark: #1e293b;
        --text-muted: #64748b;
    }

    body { background-color: #f8fafc !important; }

    /* Header Section */
    .update-header-section {
        background: linear-gradient(135deg, var(--brand-primary) 0%, #0f172a 100%);
        padding: 80px 0 60px;
        position: relative;
        overflow: hidden;
    }

    .update-header-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(250, 204, 61, 0.1) 0%, transparent 70%);
        border-radius: 50%;
        transform: translate(30%, -30%);
    }

    .breadcrumb-light .breadcrumb-item, 
    .breadcrumb-light .breadcrumb-item a { color: rgba(255, 255, 255, 0.6) !important; text-decoration: none; font-size: 0.85rem; }
    .breadcrumb-light .breadcrumb-item.active { color: var(--brand-accent) !important; font-weight: 600; }
    .breadcrumb-light .breadcrumb-item + .breadcrumb-item::before { color: rgba(255, 255, 255, 0.3); }

    /* Main Content */
    .content-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.05);
        margin-top: -40px;
        overflow: hidden;
    }

    .update-body {
        padding: 40px;
        color: var(--text-dark);
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .update-body p { margin-bottom: 1.5rem; }
    .update-body h2, .update-body h3 { font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: var(--brand-primary); }

    /* Gallery */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin: 40px 0;
    }

    .gallery-item {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        cursor: pointer;
        aspect-ratio: 4/3;
    }

    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover img { transform: scale(1.05); }

    /* Sidebar */
    .sticky-sidebar { position: sticky; top: 100px; }

    .enquiry-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.05);
        padding: 30px;
    }

    .project-mini-card {
        background: var(--brand-primary);
        border-radius: 16px;
        padding: 24px;
        color: white;
        margin-top: 24px;
        display: block;
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .project-mini-card:hover { transform: translateY(-5px); color: white; }

    .hashtag-pill {
        display: inline-block;
        padding: 4px 16px;
        background: #f1f5f9;
        color: var(--text-muted);
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-right: 8px;
        margin-bottom: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .hashtag-pill:hover { background: var(--brand-accent); color: var(--brand-primary); }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .update-header-section { padding: 60px 0 80px; }
        .update-body { padding: 25px; }
        .gallery-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="update-header-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Breadcrumbs -->
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-light mb-4">
                        <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('latest-updates') ?>">Latest Updates</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Post Details</li>
                    </ol>
                </nav>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-warning text-primary px-3 py-2 rounded-pill fw-bold small shadow-sm">
                        <i data-lucide="bell" class="me-1" style="width: 14px;"></i> LATEST UPDATE
                    </span>
                    <span class="text-white-50 small">•</span>
                    <span class="text-white-50 small fw-bold">
                        <i data-lucide="calendar" class="me-1" style="width: 14px;"></i> <?= date('M d, Y', strtotime($update['created_at'])) ?>
                    </span>
                </div>

                <h1 class="display-5 fw-bold text-white mb-0"><?= esc($update['title']) ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5 mt-4">
    <div class="row">
        <!-- Main Content Column -->
        <div class="col-lg-8">
            <div class="content-card mt-2">
                <div class="update-body">
                    <!-- Meta Header for Mobile (Shows author/org info) -->
                    <div class="d-flex align-items-center gap-3 mb-5 border-bottom pb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 54px; height: 54px; font-size: 1.2rem;">
                            <?= substr(get_setting('site_name', 'P'), 0, 1) ?>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark"><?= get_setting('site_name', 'Pulagam Properties') ?></h6>
                            <p class="text-muted small mb-0">Official Update • Verified Channel</p>
                        </div>
                        <div class="ms-auto d-none d-sm-flex gap-2">
                            <button onclick="shareLink()" class="btn btn-light rounded-circle p-2 text-primary border" title="Share">
                                <i data-lucide="share-2" style="width: 18px;"></i>
                            </button>
                            <button onclick="window.print()" class="btn btn-light rounded-circle p-2 text-secondary border" title="Print">
                                <i data-lucide="printer" style="width: 18px;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Article Content -->
                    <div class="article-content">
                        <?= $update['content'] ?>
                    </div>

                    <!-- Gallery Section -->
                    <?php if (!empty($images)) : ?>
                        <div class="gallery-grid">
                            <?php foreach ($images as $img) : ?>
                                <a href="<?= base_url('uploads/media/' . $img['image_path']) ?>" class="glightbox gallery-item shadow-sm">
                                    <img src="<?= base_url('uploads/media/' . $img['image_path']) ?>" alt="<?= esc($update['title']) ?>">
                                    <div class="position-absolute bottom-0 end-0 m-3">
                                        <div class="bg-white rounded-circle p-2 shadow-sm">
                                            <i data-lucide="maximize" class="text-primary" style="width: 14px;"></i>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Hashtags -->
                    <div class="pt-4 border-top">
                        <h6 class="fw-bold text-muted small text-uppercase mb-3">Associated Tags</h6>
                        <?php 
                        $tags = explode(',', $update['hashtags']);
                        foreach ($tags as $tag) : 
                            $tag = trim($tag);
                            if (!$tag) continue;
                            if (substr($tag, 0, 1) !== '#') $tag = '#' . $tag;
                        ?>
                            <a href="#" class="hashtag-pill"><?= esc($tag) ?></a>
                        <?php endforeach; ?>
                    </div>


                </div>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4 mt-4 mt-lg-0">
            <div class="sticky-sidebar">
                <!-- Enquiry Form -->
                <div class="enquiry-card">
                    <h5 class="fw-bold text-dark mb-1">Get Details</h5>
                    <p class="text-muted small mb-4">Request more information about this update or related projects.</p>

                    <form action="<?= base_url('contact/submit') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="subject" value="Inquiry for Update: <?= esc($update['title']) ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Full Name</label>
                            <input type="text" name="name" class="form-control bg-light border-0 py-2.5" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Phone Number</label>
                            <input type="tel" name="phone" class="form-control bg-light border-0 py-2.5" placeholder="Enter mobile number" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Your Message</label>
                            <textarea name="message" class="form-control bg-light border-0" rows="3" placeholder="I am interested in knowing more..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm hover-lift">
                            Submit Inquiry
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="d-flex flex-column gap-2">
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" class="btn btn-outline-success py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 fw-bold small">
                            <i data-lucide="message-circle" style="width: 18px;"></i> Chat on WhatsApp
                        </a>
                        <a href="tel:<?= get_setting('company_phone') ?>" class="btn btn-light py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 fw-bold small">
                            <i data-lucide="phone" style="width: 18px;"></i> Call Us Now
                        </a>
                    </div>
                </div>

                <!-- Linked Project Card -->
                <?php if ($update['project_id']) : ?>
                    <a href="<?= base_url('projects/' . $update['project_slug']) ?>" class="project-mini-card shadow-lg">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white bg-opacity-20 p-2 rounded-3 text-white">
                                <i data-lucide="building-2" style="width: 24px;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-white">Related Project</h6>
                                <p class="small mb-0 text-white-50"><?= esc($update['project_title']) ?></p>
                            </div>
                            <div class="ms-auto text-warning">
                                <i data-lucide="chevron-right"></i>
                            </div>
                        </div>
                    </a>
                <?php endif; ?>

                <!-- Back Link -->
                <div class="text-center mt-4">
                    <a href="<?= base_url('latest-updates') ?>" class="text-decoration-none text-muted small fw-bold d-inline-flex align-items-center gap-2">
                        <i data-lucide="arrow-left" style="width: 14px;"></i> BACK TO ALL UPDATES
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const lightbox = GLightbox({
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });

        if (window.lucide) {
            lucide.createIcons();
        }
    });

    function shareLink() {
        if (navigator.share) {
            navigator.share({
                title: '<?= esc($update['title']) ?>',
                url: '<?= current_url() ?>'
            }).catch(console.error);
        } else {
            navigator.clipboard.writeText('<?= current_url() ?>').then(() => {
                alert('Article link copied to clipboard!');
            });
        }
    }
</script>

<?= $this->endSection() ?>


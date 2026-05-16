<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
    <style>
        :root {
            --primary-color: #153059;
            --accent-color: #facc3d;
            --light-bg: #f8f9fa;
        }
        
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: var(--primary-color) !important;
            background-size: 50% !important;
            border-radius: 50% !important;
            width: 45px !important;
            height: 45px !important;
            border: 2px solid rgba(255,255,255,0.3) !important;
            transition: all 0.3s ease !important;
        }
        .carousel-control-prev-icon:hover,
        .carousel-control-next-icon:hover {
            background-color: var(--accent-color) !important;
            border-color: var(--accent-color) !important;
            transform: scale(1.1);
        }

        .section-title-corporate {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            position: relative;
            padding-bottom: 12px;
            margin-bottom: 25px;
        }
        .section-title-corporate::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background-color: var(--accent-color);
            border-radius: 2px;
        }

        .stat-card-premium {
            background: #fff;
            border: 1px solid #edf2f7;
            border-radius: 16px;
            padding: 20px;
            transition: all 0.3s ease;
            height: 100%;
        }
        .stat-card-premium .icon-box {
            width: 45px;
            height: 45px;
            background-color: rgba(21, 48, 89, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--primary-color);
        }
        .stat-card-premium:hover {
            box-shadow: 0 10px 20px rgba(21, 48, 89, 0.05);
            border-color: var(--accent-color);
        }

        .sidebar-card-premium {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        .form-control-premium {
            border: 2px solid #edf2f7;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-control-premium:focus {
            border-color: var(--primary-color);
            box-shadow: none;
            background-color: #fff;
        }

        .btn-premium {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-premium:hover {
            background-color: #0d1f3d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(21, 48, 89, 0.2);
            color: #fff;
        }

        .feature-tag {
            background: var(--light-bg);
            border-left: 4px solid var(--accent-color);
            padding: 15px;
            border-radius: 0 12px 12px 0;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform 0.2s;
        }
        .feature-tag:hover {
            transform: translateX(5px);
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .gallery-item-wrapper {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            aspect-ratio: 4/3;
        }
        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(21, 48, 89, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s ease;
        }
        .gallery-item-wrapper:hover .gallery-overlay {
            opacity: 1;
        }
    </style>

    <!-- GLightbox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <!-- Intl Tel Input CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/css/intlTelInput.css">
    <style>
        .iti { width: 100%; }
        .iti__flag-container { border-radius: 10px 0 0 10px; }
    </style>

    <?php 
        $sliderImages = array_filter($images, function($img) { return $img['type'] === 'slider'; });
        $galleryImages = array_filter($images, function($img) { return $img['type'] === 'gallery'; });
    ?>

    <!-- 1. Compact Hero Section -->
    <section class="py-5 position-relative overflow-hidden" style="background-color: var(--primary-color);">
        <div class="container position-relative z-1 pt-4">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-white-50 text-decoration-none small">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('projects') ?>" class="text-white-50 text-decoration-none small">Projects</a></li>
                    <li class="breadcrumb-item active text-white fw-bold small" aria-current="page"><?= esc($project['title']) ?></li>
                </ol>
            </nav>

            <?php if (isset($project['geo_region']) && $project['geo_region']) : ?>
                <meta name="geo.region" content="<?= esc($project['geo_region']) ?>">
                <meta name="geo.placename" content="<?= esc($project['geo_placename'] ?: 'Guntur') ?>">
            <?php endif; ?>

            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold text-white mb-3"><?= esc($project['title']) ?></h1>
                    <div class="d-flex flex-wrap align-items-center gap-4 text-white-50">
                        <div class="d-flex align-items-center gap-2">
                            <i data-lucide="map-pin" width="20" class="text-warning"></i>
                            <span class="fs-5"><?= esc($project['location'] ?: $project['address']) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 border-start border-white border-opacity-25 ps-4">
                            <span class="badge bg-warning text-primary px-3 py-2 fw-bold text-uppercase"><?= esc($project['status']) ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                    <div class="bg-white bg-opacity-10 backdrop-blur p-4 rounded-4 d-inline-block border border-white border-opacity-20 shadow-sm">
                        <p class="small text-white-50 mb-1 fw-bold text-uppercase tracking-wider">Starting Price</p>
                        <?php if ($project['total_price']) : ?>
                            <h2 class="fw-bold text-white mb-0">₹<?= esc($project['total_price']) ?></h2>
                        <?php elseif ($project['offer_price']) : ?>
                            <h2 class="fw-bold text-warning mb-0">₹<?= number_format($project['offer_price']) ?></h2>
                        <?php else : ?>
                            <h2 class="fw-bold text-white mb-0">₹<?= number_format($project['price_per_unit']) ?></h2>
                        <?php endif; ?>
                        <p class="small text-white-50 mb-0 mt-1">Per <?= esc($project['pricing_type']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Main Layout -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-5">
                
                <!-- Left Content (col-lg-8) -->
                <div class="col-lg-8">
                    
                    <!-- Project Slider -->
                    <div class="mb-5">
                        <?php if (!empty($sliderImages)) : ?>
                            <div id="projectDetailCarousel" class="carousel slide carousel-fade rounded-4 overflow-hidden shadow-lg border" data-bs-ride="carousel" data-bs-interval="4000">
                                <div class="carousel-inner">
                                    <?php $i = 0; foreach ($sliderImages as $slider) : ?>
                                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                                            <img src="<?= base_url('uploads/media/' . $slider['image']) ?>" class="d-block w-100 h-auto" <?= img_seo($project['title'], 'Project View') ?> loading="lazy" style="min-height: 400px; object-fit: cover;">
                                        </div>
                                    <?php $i++; endforeach; ?>
                                </div>
                                <?php if (count($sliderImages) > 1) : ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#projectDetailCarousel" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#projectDetailCarousel" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php else : ?>
                            <div class="rounded-4 overflow-hidden shadow-lg border">
                                <img src="<?= base_url('uploads/media/' . $project['featured_image']) ?>" <?= img_seo($project['title'], 'Featured Project Image') ?> class="w-100 h-auto" loading="lazy" style="min-height: 400px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- About Project -->
                    <div class="mb-5">
                        <h4 class="section-title-corporate">About This Venture</h4>
                        <div class="text-muted fs-6 lh-lg prose max-w-none">
                            <?= $project['description'] ?>
                        </div>
                    </div>

                    <!-- Downloads & Documents -->
                    <?php if (!empty($project['brochure']) || !empty($project['project_layout'])) : ?>
                    <div class="mb-5">
                        <h4 class="section-title-corporate">Downloads & Documentation</h4>
                        <div class="row g-4">
                            <?php if (!empty($project['brochure'])) : ?>
                                <div class="col-md-6">
                                    <div class="stat-card-premium border-primary border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                                        <div class="icon-box mb-0 flex-shrink-0" style="background: rgba(220, 38, 38, 0.1); color: #dc2626;">
                                            <i data-lucide="file-text" width="22"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold text-dark mb-1">Project Brochure</h6>
                                            <p class="small text-muted mb-0">PDF/Image Specification</p>
                                        </div>
                                        <a href="<?= base_url('uploads/media/' . $project['brochure']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 px-3 fw-bold">
                                            View
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($project['project_layout'])) : ?>
                                <div class="col-md-6">
                                    <div class="stat-card-premium border-primary border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                                        <div class="icon-box mb-0 flex-shrink-0" style="background: rgba(21, 48, 89, 0.1); color: var(--primary-color);">
                                            <i data-lucide="map-pin" width="22"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold text-dark mb-1">Project Layout</h6>
                                            <p class="small text-muted mb-0">Visual Map & Siting</p>
                                        </div>
                                        <a href="<?= base_url('uploads/media/' . $project['project_layout']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-3 px-3 fw-bold">
                                            View
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Features -->
                    <?php if (!empty($features)) : ?>
                    <div class="mb-5">
                        <h4 class="section-title-corporate">World Class Amenities</h4>
                        <div class="row g-4">
                            <?php foreach ($features as $feature) : ?>
                                <div class="col-md-6">
                                    <div class="feature-tag border">
                                        <div class="bg-white p-2 rounded-circle shadow-sm">
                                            <i data-lucide="check" class="text-success" width="18"></i>
                                        </div>
                                        <span class="fw-bold text-dark"><?= esc($feature['feature']) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Highlights -->
                    <?php if (!empty($highlights)) : ?>
                    <div class="mb-5">
                        <h4 class="section-title-corporate">Strategic Location Highlights</h4>
                        <div class="row g-3">
                            <?php foreach ($highlights as $highlight) : ?>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-3 bg-light p-3 rounded-4 border-0">
                                        <div class="text-warning"><i data-lucide="navigation" width="18"></i></div>
                                        <span class="fw-medium text-secondary small"><?= esc($highlight['highlight']) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Gallery -->
                    <?php if (!empty($galleryImages)) : ?>
                    <div class="mb-5">
                        <h4 class="section-title-corporate">Project Gallery</h4>
                        <div class="row g-4">
                            <?php foreach ($galleryImages as $gallery) : ?>
                                <div class="col-md-4">
                                    <a href="<?= base_url('uploads/media/' . $gallery['image']) ?>" class="glightbox d-block gallery-item-wrapper shadow-sm border" data-gallery="project-gallery">
                                        <img src="<?= base_url('uploads/media/' . $gallery['image']) ?>" class="w-100 h-100 object-fit-cover" <?= img_seo($project['title'], 'Project Gallery') ?> loading="lazy">
                                        <div class="gallery-overlay">
                                            <div class="bg-white p-3 rounded-circle shadow">
                                                <i data-lucide="maximize-2" class="text-primary" width="24"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- FAQs Section -->
                    <?php if (!empty($faqs)) : ?>
                    <div class="mb-5">
                        <h4 class="section-title-corporate">Frequently Asked Questions</h4>
                        <div class="accordion accordion-flush border rounded-4 overflow-hidden" id="projectFaqAccordion">
                            <?php foreach ($faqs as $index => $faq) : ?>
                                <div class="accordion-item border-bottom">
                                    <h2 class="accordion-header" id="faqHeading<?= $index ?>">
                                        <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?> fw-bold text-primary py-3 px-4 bg-white shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse<?= $index ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="faqCollapse<?= $index ?>">
                                            <?= esc($faq['question']) ?>
                                        </button>
                                    </h2>
                                    <div id="faqCollapse<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="faqHeading<?= $index ?>" data-bs-parent="#projectFaqAccordion">
                                        <div class="accordion-body text-muted py-3 px-4">
                                            <?= nl2br(esc($faq['answer'])) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>



                </div>

                <!-- Right Sidebar (col-lg-4) -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 110px;">
                        
                        <!-- Premium Price Card -->
                        <div class="card sidebar-card-premium mb-4 bg-primary text-white p-4">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    <p class="small text-white-50 mb-1 fw-bold text-uppercase">Price Details</p>
                                    <?php if ($project['offer_price']) : ?>
                                        <h2 class="fw-bold mb-0 text-warning">₹<?= number_format($project['offer_price']) ?></h2>
                                        <p class="small text-white-50 mb-0"><del>₹<?= number_format($project['price_per_unit']) ?></del> Per <?= esc($project['pricing_type']) ?></p>
                                        <span class="badge bg-danger mt-2">LIMITED OFFER</span>
                                    <?php else : ?>
                                        <h2 class="fw-bold mb-0 text-warning">₹<?= number_format($project['price_per_unit']) ?></h2>
                                        <p class="small text-white-50 mb-0">Per <?= esc($project['pricing_type']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-white bg-opacity-10 p-2 rounded-3">
                                    <i data-lucide="trending-up" class="text-warning"></i>
                                </div>
                            </div>
                            
                            <div class="space-y-3 pt-3 border-top border-white border-opacity-10">
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Area Unit</span>
                                    <span class="text-white fw-bold"><?= esc($project['area_unit']) ?></span>
                                </div>
                                <?php if ($project['approval_name']): ?>
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Approval</span>
                                    <span class="text-white fw-bold"><?= esc($project['approval_name']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($project['approval_number']): ?>
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Approval No.</span>
                                    <span class="text-white fw-bold"><?= esc($project['approval_number']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($project['total_plots']): ?>
                                <div class="d-flex justify-content-between text-white-50 small mb-2">
                                    <span>Total Units</span>
                                    <span class="text-white fw-bold"><?= esc($project['total_plots']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($project['plot_sizes']): ?>
                                <div class="border-top border-white border-opacity-10 pt-2 mt-2">
                                    <p class="x-small text-white-50 mb-1 fw-bold">AVAILABLE SIZES</p>
                                    <p class="small text-white mb-0 fw-medium"><?= esc($project['plot_sizes']) ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Corporate Enquiry Form -->
                        <div class="card sidebar-card-premium mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-primary mb-1">Corporate Enquiry</h5>
                                <p class="text-muted small mb-4">Submit your details for a call back.</p>
                                
                                <?php if (session()->getFlashdata('success')) : ?>
                                    <div class="text-center py-4 px-3 rounded-4" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                            <i data-lucide="check-circle" width="32" height="32"></i>
                                        </div>
                                        <h5 class="fw-bold text-success mb-2">Thank You!</h5>
                                        <p class="text-success-emphasis small mb-0"><?= session()->getFlashdata('success') ?></p>
                                    </div>
                                <?php else: ?>
                                    <form action="<?= base_url('contact/submit') ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="subject" value="Project Enquiry: <?= esc($project['title']) ?>">
                                        <input type="hidden" name="message" value="Interested in <?= esc($project['title']) ?>. Please call back.">
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">Full Name</label>
                                            <input type="text" name="name" class="form-control form-control-premium" placeholder="John Doe" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold text-secondary">Mobile Number</label>
                                            <input type="tel" name="phone" id="phone" class="form-control form-control-premium" placeholder="9876543210" required>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label small fw-bold text-secondary">Email ID (Optional)</label>
                                            <input type="email" name="email" class="form-control form-control-premium" placeholder="john@example.com">
                                        </div>
                                        <button type="submit" class="btn btn-premium w-100">
                                            <span class="d-flex align-items-center justify-content-center gap-2">
                                                <i data-lucide="send" width="18"></i> Request Call Back
                                            </span>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Instant Actions -->
                        <div class="row g-3">
                            <div class="col-12">
                                <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" target="_blank" class="btn btn-success w-100 py-3 rounded-4 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                    <i data-lucide="message-circle" width="20"></i> WhatsApp Chat
                                </a>
                            </div>
                            <div class="col-12">
                                <a href="tel:<?= get_setting('company_phone') ?>" class="btn btn-outline-primary w-100 py-3 rounded-4 fw-bold d-flex align-items-center justify-content-center gap-2 shadow-sm">
                                    <i data-lucide="phone" width="20"></i> Call Sales Team
                                </a>
                            </div>
                        </div>
                        
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Related Projects -->
    <?php if (!empty($related)) : ?>
    <section class="py-5 bg-light border-top">
        <div class="container">
            <h4 class="section-title-corporate text-center mb-5 mx-auto" style="width:fit-content">Explore Similar Ventures</h4>
            <div class="row g-4">
                <?php foreach ($related as $rel) : ?>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="card h-100 border-0 shadow-sm hover-lift overflow-hidden bg-white rounded-4">
                            <div class="position-relative" style="padding-top: 65%;">
                                <img src="<?= base_url('uploads/media/' . $rel['featured_image']) ?>" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" alt="<?= esc($rel['title']) ?>" loading="lazy">
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge bg-primary px-2 py-1 small fw-bold shadow-sm"><?= esc(ucfirst($rel['status'])) ?></span>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <h6 class="fw-bold text-primary mb-2 text-truncate"><?= esc($rel['title']) ?></h6>
                                <p class="text-muted small mb-3 d-flex align-items-center gap-1">
                                    <i data-lucide="map-pin" width="14" class="text-warning"></i> <?= esc($rel['location']) ?>
                                </p>
                                <a href="<?= base_url('projects/' . $rel['slug']) ?>" class="btn btn-sm btn-outline-primary w-100 fw-bold rounded-3 py-2">View Venture</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>
    <!-- Intl Tel Input JS -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/intlTelInput.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const lightbox = GLightbox({
                selector: '.glightbox',
                touchNavigation: true,
                loop: true,
                autoplayVideos: true
            });

            const input = document.querySelector("#phone");
            window.intlTelInput(input, {
                initialCountry: "in",
                separateDialCode: true,
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/utils.js",
            });
        });
    </script>
    <!-- Breadcrumb Schema -->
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
        "item": "<?= base_url('projects') ?>"
      },{
        "@type": "ListItem",
        "position": 3,
        "name": "<?= esc($project['title']) ?>",
        "item": "<?= current_url() ?>"
      }]
    }
    </script>
<?= $this->endSection() ?>

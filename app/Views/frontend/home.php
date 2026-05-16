<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

    <!-- Hero Section -->
    <section class="bg-primary py-5 position-relative overflow-hidden">
        <!-- Optional Background Pattern/Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: url('frontend/images/cartographer.png');"></div>
        
        <div class="container pt-lg-5 position-relative z-1">
            <div class="row align-items-center g-5">
                <!-- Left Side: Content -->
                <div class="col-lg-6">
                    <span class="hero-label bg-white text-primary border-0"><?= get_setting('hero_label', 'Premium Open Plots & Ventures') ?></span>
                    <h1 class="display-4 fw-bold text-white mb-3">
                        <?= get_setting('hero_title', 'Invest in Your Future with Confidence') ?>
                    </h1>
                    <p class="fs-5 text-white-50 mb-4 pe-lg-5">
                        <?= get_setting('hero_description', 'Discover prime real estate opportunities in the most sought-after locations. Transparent, trusted, and tailored to your needs.') ?>
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3 mb-5">
                        <a href="<?= base_url(get_setting('hero_btn1_link', 'projects')) ?>" class="btn btn-warning px-4 py-3 shadow"><?= get_setting('hero_btn1_text', 'View All Projects') ?></a>
                        <a href="<?= base_url(get_setting('hero_btn2_link', 'contact')) ?>" class="btn btn-outline-light px-4 py-3"><?= get_setting('hero_btn2_text', 'Contact Us') ?></a>
                    </div>

                    <!-- Feature Icons Row -->
                    <div class="row g-4 pt-2">
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-white bg-opacity-10 p-2 rounded shadow-sm border border-white border-opacity-10">
                                    <i data-lucide="check-circle" class="text-warning" width="20"></i>
                                </div>
                                <span class="small fw-bold text-white-50"><?= get_setting('hero_pt1_text', 'CRDA Approved') ?></span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-white bg-opacity-10 p-2 rounded shadow-sm border border-white border-opacity-10">
                                    <i data-lucide="map-pin" class="text-warning" width="20"></i>
                                </div>
                                <span class="small fw-bold text-white-50"><?= get_setting('hero_pt2_text', 'Prime Locations') ?></span>
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-white bg-opacity-10 p-2 rounded shadow-sm border border-white border-opacity-10">
                                    <i data-lucide="banknote" class="text-warning" width="20"></i>
                                </div>
                                <span class="small fw-bold text-white-50"><?= get_setting('hero_pt3_text', 'Bank Loan Available') ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Slider or Static Image (Dynamic) -->
                <div class="col-lg-6">
                    <?php if (get_setting('hero_show_static', '0') === '1') : ?>
                        <!-- Static Image Mode -->
                        <img src="<?= base_url(get_setting('hero_static_image', 'https://images.unsplash.com/photo-1582407947304-fd86f028f716?w=1200&q=80')) ?>" 
                             class="img-fluid rounded-3 shadow-lg border border-white border-opacity-10" 
                             alt="Hero" 
                             loading="lazy"
                             style="width: 100%; height: auto;">
                    <?php else : ?>
                        <!-- Slider Mode -->
                        <?php if (!empty($banners)) : ?>
                            <!-- Custom CMS Banners Slider -->
                            <div id="heroSlider" class="carousel slide hero-slider border border-white border-opacity-10 shadow-lg" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($banners as $index => $banner) : ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <img src="<?= base_url($banner['image']) ?>" class="d-block w-100 rounded-3" alt="<?= esc($banner['title']) ?>" loading="lazy" style="width: 100%; height: auto;">
                                        <?php if ($banner['title'] || $banner['subtitle']) : ?>
                                        <div class="hero-card-overlay shadow-sm">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-primary"><?= esc($banner['title']) ?></h6>
                                                    <p class="small text-muted mb-0"><?= esc($banner['subtitle']) ?></p>
                                                </div>
                                                <?php if ($banner['link']) : ?>
                                                    <a href="<?= base_url($banner['link']) ?>" class="btn btn-warning btn-sm py-1 px-3 fw-bold rounded-pill" style="font-size: 0.7rem;">Details</a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($banners) > 1) : ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php elseif (!empty($featuredProjects)) : ?>
                            <!-- Fallback to Featured Projects Slider -->
                            <div id="heroSlider" class="carousel slide hero-slider border border-white border-opacity-10 shadow-lg" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <?php foreach ($featuredProjects as $index => $project) : 
                                        $bannerImg = $project['homepage_banner'] ?: $project['featured_image'];
                                    ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <img src="<?= $bannerImg ? base_url('uploads/media/' . $bannerImg) : 'https://placehold.co/1200x800?text=' . urlencode($project['title']) ?>" class="d-block w-100 rounded-3" <?= img_seo($project['title'], 'Featured Venture') ?> loading="lazy" style="width: 100%; height: auto;">
                                        <div class="hero-card-overlay shadow-sm">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-primary"><?= esc($project['title']) ?></h6>
                                                    <p class="small text-muted mb-0"><?= esc($project['location']) ?></p>
                                                </div>
                                                <span class="badge bg-warning text-primary">Featured</span>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <?php if (count($featuredProjects) > 1) : ?>
                                <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                                <?php endif; ?>
                            </div>
                        <?php else : ?>
                            <img src="https://images.unsplash.com/photo-1582407947304-fd86f028f716?w=1200&q=80" class="img-fluid rounded-3 shadow-lg border border-white border-opacity-10" alt="Default Hero" loading="lazy" style="width: 100%; height: auto;">
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Feature Strip -->
    <section class="py-4 border-bottom">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card shadow-sm hover-lift">
                        <i data-lucide="building-2" class="text-primary mb-3" width="32"></i>
                        <h6 class="fw-bold mb-1">Infrastructure</h6>
                        <p class="small text-muted mb-0">Fully developed layouts</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card shadow-sm hover-lift">
                        <i data-lucide="shield-check" class="text-primary mb-3" width="32"></i>
                        <h6 class="fw-bold mb-1">Secure Investment</h6>
                        <p class="small text-muted mb-0">100% Clear titles</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card shadow-sm hover-lift">
                        <i data-lucide="compass" class="text-primary mb-3" width="32"></i>
                        <h6 class="fw-bold mb-1">Prime Locations</h6>
                        <p class="small text-muted mb-0">High appreciation areas</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="feature-card shadow-sm hover-lift">
                        <i data-lucide="landmark" class="text-primary mb-3" width="32"></i>
                        <h6 class="fw-bold mb-1">Easy Loans</h6>
                        <p class="small text-muted mb-0">Major bank approvals</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Ventures Section (Dynamic) -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">Featured Ventures</h2>
                    <p class="text-muted mb-0">Explore our most successful and upcoming real estate projects.</p>
                </div>
                <a href="<?= base_url('projects') ?>" class="text-primary fw-bold text-decoration-none small">
                    View All Projects <i data-lucide="arrow-right" width="16"></i>
                </a>
            </div>

            <?php if (!empty($allProjects)) : ?>
                <?php if (count($allProjects) === 1) : ?>
                    <?php $project = $allProjects[0]; ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm overflow-hidden hover-lift bg-light">
                                <div class="row g-0">
                                    <div class="col-lg-7">
                                        <div class="position-relative h-100" style="min-height: 400px;">
                                            <img src="<?= $project['featured_image'] ? base_url('uploads/media/' . $project['featured_image']) : 'https://placehold.co/1200x800?text=' . urlencode($project['title']) ?>" 
                                                 class="img-fluid w-100 h-100" 
                                                 <?= img_seo($project['title'], 'Real Estate Venture') ?> 
                                                 loading="lazy"
                                                 style="object-fit: cover;">
                                            <div class="position-absolute top-0 end-0 p-3">
                                                <span class="badge bg-warning text-primary px-3 py-2 fs-6 shadow">Featured Venture</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-5 d-flex align-items-center">
                                        <div class="card-body p-4 p-lg-5">
                                            <div class="mb-4">
                                                <h2 class="fw-bold text-primary mb-3"><?= esc($project['title']) ?></h2>
                                                <p class="fs-5 text-muted mb-0"><i data-lucide="map-pin" width="20" class="me-2 text-warning"></i> <?= esc($project['location']) ?></p>
                                            </div>

                                            <div class="row g-3 mb-4">
                                                <div class="col-md-4">
                                                    <div class="bg-white p-3 rounded shadow-sm border-bottom border-primary border-3 h-100">
                                                        <span class="d-block text-muted small text-uppercase mb-1 fw-bold">Approved Type</span>
                                                        <span class="fw-bold text-dark"><?= esc($project['approval_name']) ?: 'Clear Title' ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="bg-white p-3 rounded shadow-sm border-bottom border-info border-3 h-100">
                                                        <span class="d-block text-muted small text-uppercase mb-1 fw-bold">Property Type</span>
                                                        <span class="fw-bold text-dark"><?= esc($project['property_type_name']) ?: 'Venture' ?></span>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="bg-white p-3 rounded shadow-sm border-bottom border-warning border-3 h-100">
                                                        <span class="d-block text-muted small text-uppercase mb-1 fw-bold">Starting Price</span>
                                                        <span class="fw-bold text-dark">
                                                            <?php 
                                                                $priceSuffix = '';
                                                                if ($project['pricing_type'] === 'sqyd') $priceSuffix = ' / Sq.Yd';
                                                                elseif ($project['pricing_type'] === 'sqft') $priceSuffix = ' / Sq.Ft';
                                                                
                                                                if ($project['offer_price']) {
                                                                    echo '₹ ' . number_format($project['offer_price']) . $priceSuffix;
                                                                } elseif ($project['price_per_unit']) {
                                                                    echo '₹ ' . number_format($project['price_per_unit']) . $priceSuffix;
                                                                } else {
                                                                    echo 'TBA';
                                                                }
                                                            ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <p class="text-muted mb-5 line-clamp-3">
                                                <?= esc($project['short_description'] ?: 'Experience premium living with our latest venture. Designed with modern amenities and situated in a prime location, this project offers the perfect blend of comfort and investment potential.') ?>
                                            </p>

                                            <div class="d-flex flex-wrap gap-3">
                                                <a href="<?= base_url('projects/' . $project['slug']) ?>" class="btn btn-primary px-4 py-3 shadow">Explore Details</a>
                                                <a href="<?= base_url('contact') ?>" class="btn btn-outline-primary px-4 py-3">Inquire Now</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <!-- Featured Ventures Slider -->
                    <div class="swiper venturesSwiper pb-5">
                        <div class="swiper-wrapper">
                            <?php foreach ($allProjects as $project) : ?>
                            <div class="swiper-slide h-auto">
                                <div class="card h-100 border-0 shadow-sm overflow-hidden hover-lift">
                                    <div class="position-relative">
                                        <img src="<?= $project['featured_image'] ? base_url('uploads/media/' . $project['featured_image']) : 'https://placehold.co/800x600?text=' . urlencode($project['title']) ?>" class="card-img-top" <?= img_seo($project['title'], 'Featured Venture') ?> loading="lazy" style="height: 200px; object-fit: cover;">
                                        <div class="position-absolute top-0 end-0 p-2">
                                            <span class="badge bg-warning text-primary">New</span>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                        <h5 class="fw-bold text-primary mb-1 text-truncate"><?= esc($project['title']) ?></h5>
                                        <p class="small text-muted mb-3"><i data-lucide="map-pin" width="12" class="me-1"></i> <?= esc($project['location']) ?></p>
                                        
                                        <div class="row g-1 mb-4">
                                            <div class="col-6">
                                                <div class="bg-light p-2 rounded text-center h-100">
                                                    <span class="d-block small text-muted" style="font-size: 0.65rem;">Approved</span>
                                                    <span class="fw-bold small" style="font-size: 0.75rem;"><?= esc($project['approval_name']) ?: 'Clear' ?></span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="bg-light p-2 rounded text-center h-100">
                                                    <span class="d-block small text-muted" style="font-size: 0.65rem;">Type</span>
                                                    <span class="fw-bold small" style="font-size: 0.75rem; text-truncate d-block"><?= esc($project['property_type_name']) ?: 'Venture' ?></span>
                                                </div>
                                            </div>
                                            <div class="col-12 mt-1">
                                                <div class="bg-light p-2 rounded text-center">
                                                    <span class="d-block small text-muted" style="font-size: 0.65rem;">Starting Price</span>
                                                    <span class="fw-bold small" style="font-size: 0.8rem;">
                                                        <?php 
                                                            if ($project['offer_price']) {
                                                                echo '₹' . number_format($project['offer_price']);
                                                            } elseif ($project['price_per_unit']) {
                                                                echo '₹' . number_format($project['price_per_unit']);
                                                            } else {
                                                                echo 'TBA';
                                                            }
                                                        ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="<?= base_url('projects/' . $project['slug']) ?>" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Pagination & Navigation -->
                        <div class="swiper-pagination"></div>
                        <div class="swiper-button-next text-primary"></div>
                        <div class="swiper-button-prev text-primary"></div>
                    </div>
                <?php endif; ?>
            <?php else : ?>
                <div class="text-center py-5 w-100">
                    <p class="text-muted">No ventures found at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Swiper Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (document.querySelector('.venturesSwiper')) {
                new Swiper('.venturesSwiper', {
                    slidesPerView: 1,
                    spaceBetween: 30,
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false,
                    },
                    pagination: {
                        el: '.swiper-pagination',
                        clickable: true,
                    },
                    navigation: {
                        nextEl: '.swiper-button-next',
                        prevEl: '.swiper-button-prev',
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2,
                        },
                        1024: {
                            slidesPerView: 4,
                        },
                    }
                });
            }
        });
    </script>

    <!-- Stats Section -->
    <section class="stats-section">
    <div class="container text-center">
        <div class="row g-4">

            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h5 class="fw-bold text-white">Clear Documentation</h5>
                    <p>All projects with proper legal verification and clear titles.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h5 class="fw-bold text-white">Planned Layouts</h5>
                    <p class="text-white">Designed with proper roads, drainage, and accessibility.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h5 class="fw-bold text-white">Prime Locations</h5>
                    <p class="text-white">Projects in fast-developing and high-potential areas.</p>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="stat-item">
                    <h5 class="fw-bold text-white">Customer Support</h5>
                    <p class="text-white">Guiding you at every step of your investment journey.</p>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="fw-bold text-primary mb-3"><?= get_setting('home_about_title', 'Trusted. Transparent. Growing with You.') ?></h2>
                    <div class="text-muted mb-4">
                        <?= nl2br(get_setting('home_about_description', 'At Pulagam Properties, we are committed to helping you find the right plot with complete transparency and clear documentation. We focus on delivering well-planned layouts, reliable infrastructure, and legally verified properties, ensuring a safe and smart investment for your future.')) ?>
                    </div>
                    
                    <div class="d-flex flex-column gap-4 mb-5">
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <i data-lucide="shield-check" class="text-white" width="24"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary mb-1"><?= get_setting('home_about_pt1_title', 'Legal Clarity') ?></h6>
                                <p class="small text-muted mb-0"><?= get_setting('home_about_pt1_desc', 'All our projects follow proper documentation with clear titles and approvals, ensuring safe and secure investments.') ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <i data-lucide="layout-template" class="text-white" width="24"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary mb-1"><?= get_setting('home_about_pt2_title', 'Quality Development') ?></h6>
                                <p class="small text-muted mb-0"><?= get_setting('home_about_pt2_desc', 'From internal roads to drainage and layout planning, we focus on delivering practical and usable infrastructure.') ?></p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <i data-lucide="map-pin" class="text-white" width="24"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-primary mb-1"><?= get_setting('home_about_pt3_title', 'Prime Locations') ?></h6>
                                <p class="small text-muted mb-0"><?= get_setting('home_about_pt3_desc', 'Our projects are strategically located near developing areas with strong growth potential.') ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <a href="<?= base_url('projects') ?>" class="btn btn-primary px-5 py-3 shadow-lg rounded-3 fw-bold">Explore Our Projects</a>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative">
                        <?php $homeAboutImg = get_setting('home_about_image'); ?>
                        <img src="<?= $homeAboutImg ? base_url($homeAboutImg) : base_url('uploads/media/1777893537_0460bf463ac1fba59884.png') ?>" 
                             class="img-fluid rounded-4 shadow-lg border border-light" 
                             alt="About Pulagam Properties"
                             loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Latest from Blog (Dynamic) -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-primary mb-2">Latest Insights & News</h2>
                <p class="text-muted">Stay updated with the latest real estate trends and corporate news.</p>
            </div>

            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php if (!empty($latestBlogs)) : ?>
                    <?php foreach ($latestBlogs as $blog) : ?>
                    <div class="col">
                        <div class="card h-100 border-0 shadow-sm hover-lift bg-white">
                            <img src="<?= $blog['featured_image'] ? base_url('uploads/media/' . $blog['featured_image']) : 'https://placehold.co/800x600?text=' . urlencode($blog['title']) ?>" class="card-img-top" <?= img_seo($blog['title'], 'Blog Post') ?> loading="lazy" style="height: auto;">
                            <div class="card-body">
                                <h5 class="fw-bold text-primary mb-2 line-clamp-2"><?= esc($blog['title']) ?></h5>
                                <p class="text-muted small mb-3"><?= date('M d, Y', strtotime($blog['created_at'])) ?></p>
                                <a href="<?= base_url('blog/' . $blog['slug']) ?>" class="text-primary fw-bold text-decoration-none small">Read More <i data-lucide="arrow-right" width="14"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No blog posts available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>



    <!-- CTA Section -->
    <section class="py-4">
        <div class="container">
            <div class="bg-primary p-4 p-lg-5 rounded-4 position-relative overflow-hidden shadow-lg">
                <div class="position-absolute top-0 end-0 opacity-10 mt-n5 me-n5">
                    <i data-lucide="message-circle" style="width: 200px; height: 200px;"></i>
                </div>
                <div class="row align-items-center position-relative">
                    <div class="col-lg-8 text-center text-lg-start mb-4 mb-lg-0">
                        <h2 class="text-white fw-bold mb-2">Have Questions? We’re Here to Help!</h2>
                        <p class="text-white-50 mb-0">Our experts are available to guide you through your investment journey.</p>
                    </div>
                    <div class="col-lg-4 text-center text-lg-end">
                        <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-3">
                            <a href="tel:<?= get_setting('company_phone') ?>" class="btn btn-warning px-4 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="phone" width="20"></i>
                                Call Now
                            </a>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" class="btn btn-outline-light px-4 py-3 d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="message-circle" width="20"></i>
                                WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Home Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "url": "<?= base_url() ?>",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "<?= base_url('projects') ?>?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "RealEstateAgent",
      "name": "<?= get_setting('company_name', get_setting('site_name')) ?>",
      "image": "<?= base_url(get_setting('logo', 'frontend/images/logo.png')) ?>",
      "@id": "<?= base_url() ?>",
      "url": "<?= base_url() ?>",
      "telephone": "<?= get_setting('company_phone') ?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= get_setting('company_address') ?>",
        "addressLocality": "Guntur",
        "addressRegion": "AP",
        "postalCode": "522001",
        "addressCountry": "IN"
      },
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": 16.3067,
        "longitude": 80.4365
      },
      "openingHoursSpecification": {
        "@type": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:00",
        "closes": "18:00"
      },
      "sameAs": [
        "<?= get_setting('facebook_url') ?>",
        "<?= get_setting('instagram_url') ?>",
        "<?= get_setting('linkedin_url') ?>",
        "<?= get_setting('twitter_url') ?>"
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
      }]
    }
    </script>
<?= $this->endSection() ?>

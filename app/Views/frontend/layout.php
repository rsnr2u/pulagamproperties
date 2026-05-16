<!-- APP_LAYOUT_VERSION_2 -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Performance Optimization -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com">
    
    <!-- Dynamic SEO -->
    <title><?= $seo['title'] ?? ($title ?? get_setting('meta_title', get_setting('site_name', 'Real Estate CRM'))) ?></title>
    <meta name="description" content="<?= $seo['desc'] ?? get_setting('meta_description', 'Premium Real Estate Solutions and Investment Opportunities.') ?>">
    <meta name="keywords" content="<?= $seo['keywords'] ?? get_setting('meta_keywords', 'real estate, property, luxury homes') ?>">
    <link rel="canonical" href="<?= $seo['canonical'] ?? current_url() ?>">
    <meta name="robots" content="<?= $seo['robots'] ?? 'index, follow' ?>">
    <meta name="geo.region" content="IN-AP">
    <meta name="geo.placename" content="Guntur">
    <meta name="geo.position" content="16.3067;80.4365">
    <meta name="ICBM" content="16.3067, 80.4365">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:site_name" content="<?= get_setting('site_name', 'PULAGAM') ?>">
    <meta property="og:title" content="<?= $seo['og_title'] ?? ($seo['title'] ?? get_setting('meta_title', get_setting('site_name'))) ?>">
    <meta property="og:description" content="<?= $seo['og_description'] ?? ($seo['desc'] ?? get_setting('meta_description')) ?>">
    <meta property="og:image" content="<?= $seo['og_image'] ?? base_url(get_setting('og_image', 'og-image.jpg')) ?>">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $seo['og_title'] ?? ($seo['title'] ?? get_setting('meta_title', get_setting('site_name'))) ?>">
    <meta name="twitter:description" content="<?= $seo['og_description'] ?? ($seo['desc'] ?? get_setting('meta_description')) ?>">
    <meta name="twitter:image" content="<?= $seo['og_image'] ?? base_url(get_setting('og_image', 'og-image.jpg')) ?>">
    <?php if ($twitter_handle = get_setting('twitter_handle')) : ?>
    <meta name="twitter:site" content="@<?= ltrim($twitter_handle, '@') ?>">
    <?php endif; ?>

    <!-- JSON-LD Schema (Organization) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "<?= get_setting('company_name', get_setting('site_name')) ?>",
      "url": "<?= base_url() ?>",
      "logo": "<?= base_url(get_setting('logo', 'frontend/images/logo.png')) ?>",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= get_setting('company_phone') ?>",
        "contactType": "customer service",
        "areaServed": "IN",
        "availableLanguage": "en"
      },
      "sameAs": [
        "<?= get_setting('facebook_url') ?>",
        "<?= get_setting('instagram_url') ?>",
        "<?= get_setting('linkedin_url') ?>",
        "<?= get_setting('twitter_url') ?>"
      ]
    }
    </script>
    <?php if (!empty($seo['schema'])) : ?>
        <?php if (strpos(trim($seo['schema']), '<script') === 0) : ?>
            <?= $seo['schema'] ?>
        <?php else : ?>
            <script type="application/ld+json">
                <?= $seo['schema'] ?>
            </script>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Favicon & App Icons -->
    <?php $favicon = get_setting('favicon', 'favicon.png'); ?>
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url($favicon) ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url($favicon) ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url($favicon) ?>">
    <link rel="icon" type="image/x-icon" href="<?= base_url($favicon) ?>">

    <!-- Google Tag Manager -->
    <?php if ($gtm_id = get_setting('gtm_id')) : ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','<?= $gtm_id ?>');</script>
    <?php endif; ?>

    <!-- Google Analytics (GA4) -->
    <?php if (get_setting('enable_ga') === '1' && $ga_id = get_setting('ga_measurement_id')) : ?>
        <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $ga_id ?>"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= $ga_id ?>');
        </script>
    <?php endif; ?>

    <!-- Meta Pixel -->
    <?php if (get_setting('enable_meta_pixel') === '1' && $pixel_id = get_setting('meta_pixel_id')) : ?>
        <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '<?= $pixel_id ?>');
        fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=<?= $pixel_id ?>&ev=PageView&noscript=1"/></noscript>
    <?php endif; ?>

    <!-- Custom Header Scripts -->
    <?= get_setting('header_scripts') ?>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Frontend CSS -->
    <link rel="stylesheet" href="<?= base_url('frontend/css/app.css') ?>">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@0.321.0"></script>
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js" defer></script>
    
    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            z-index: 1000;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .whatsapp-float:hover {
            transform: scale(1.1);
            color: #fff;
            background-color: #128c7e;
        }
    </style>
</head>
<body>
    <!-- GTM (noscript) -->
    <?php if ($gtm_id = get_setting('gtm_id')) : ?>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= $gtm_id ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <?php endif; ?>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top py-2" id="mainNav">
        <div class="container">
            
            <!-- Company Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url() ?>">
                <img src="<?= base_url('frontend/images/logo.png') ?>" alt="<?= get_setting('site_name', 'PULAGAM') ?>" style="height: 50px;" loading="lazy">
                <!--<span class="fs-5 fw-bold tracking-tight text-primary mb-0 font-heading text-uppercase d-none d-sm-inline"><?= get_setting('site_name', 'PULAGAM') ?></span>-->
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Links (Centered) -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-2 gap-lg-4 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('/') ? 'active' : '' ?>" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('about') ? 'active' : '' ?>" href="<?= base_url('about') ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('projects*') ? 'active' : '' ?>" href="<?= base_url('projects') ?>">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('latest-updates*') ? 'active' : '' ?>" href="<?= base_url('latest-updates') ?>">Latest Updates</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('blog*') ? 'active' : '' ?>" href="<?= base_url('blog') ?>">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium <?= url_is('contact') ? 'active' : '' ?>" href="<?= base_url('contact') ?>">Contact</a>
                    </li>
                </ul>
                
                <!-- Action Buttons (Right) -->
                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" class="btn btn-outline-success d-flex align-items-center gap-2 py-2 px-3" target="_blank">
                        <i data-lucide="message-circle" width="18"></i>
                        <span class="d-lg-none d-xl-inline">WhatsApp</span>
                    </a>
                    <a href="<?= base_url('contact') ?>" class="btn btn-primary py-2 px-4 shadow-sm">Enquire Now</a>
                </div>
            </div>
            
        </div>
    </nav>

    <!-- Content -->
    <main style="min-height: 600px;">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- WhatsApp Floating Button (Optional) -->
    <?php if (get_setting('enable_whatsapp_button') == '1' && $wa = get_setting('whatsapp_number')) : ?>
        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $wa) ?>" class="whatsapp-float" target="_blank" title="Chat with us on WhatsApp">
            <i data-lucide="message-circle" style="width: 32px; height: 32px;"></i>
        </a>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-light border-top pt-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-5">
                
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        <img src="<?= base_url('frontend/images/logo.png') ?>" alt="<?= get_setting('site_name') ?>" style="height: 60px;" loading="lazy">
                    </div>
                    <p class="text-muted small mb-4 pe-lg-4"><?= get_setting('company_tagline', 'Real Estate Developers specialized in premium open plots and ventures.') ?></p>
                    <div class="d-flex gap-2">
                        <?php 
                        $social_json = get_setting('social_links_json');
                        $social_items = $social_json ? json_decode($social_json, true) : [];
                        
                        if (empty($social_items)) {
                            // Fallback to static settings if JSON is empty
                            $fallbacks = [
                                'facebook' => 'facebook',
                                'instagram' => 'instagram',
                                'linkedin' => 'linkedin',
                                'twitter' => 'twitter',
                                'youtube' => 'youtube'
                            ];
                            foreach ($fallbacks as $key => $icon) {
                                if ($url = get_setting($key . '_url')) {
                                    $social_items[] = ['name' => ucfirst($key), 'icon' => $icon, 'url' => $url];
                                }
                            }
                        }

                        foreach ($social_items as $item) : 
                            if (!empty($item['url'])) : ?>
                                <a href="<?= $item['url'] ?>" target="_blank" class="btn bg-white border shadow-sm rounded-circle p-0 d-flex align-items-center justify-content-center text-primary hover-lift" style="width: 38px; height: 38px;" title="<?= esc($item['name']) ?>">
                                    <i data-lucide="<?= esc($item['icon'] ?: 'link') ?>" width="18" height="18" class="text-primary"></i>
                                </a>
                            <?php endif; 
                        endforeach; ?>
                    </div>
                    <script>if(typeof lucide !== 'undefined') { lucide.createIcons(); }</script>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-primary fw-bold mb-4">Quick Links</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?= base_url() ?>" class="text-muted text-decoration-none small">Home</a></li>
                        <li><a href="<?= base_url('about') ?>" class="text-muted text-decoration-none small">About Us</a></li>
                        <li><a href="<?= base_url('projects') ?>" class="text-muted text-decoration-none small">Projects</a></li>
                        <li><a href="<?= base_url('latest-updates') ?>" class="text-muted text-decoration-none small">Latest Updates</a></li>
                        <li><a href="<?= base_url('become-a-partner') ?>" class="text-muted text-decoration-none small">Become a Partner</a></li>
                        <li><a href="<?= base_url('contact') ?>" class="text-muted text-decoration-none small">Contact</a></li>
                    </ul>
                </div>

                <!-- Legal Information -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="text-primary fw-bold mb-4">Legal Info</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="<?= base_url('page/privacy-policy') ?>" class="text-muted text-decoration-none small">Privacy Policy</a></li>
                        <li><a href="<?= base_url('page/terms-and-conditions') ?>" class="text-muted text-decoration-none small">Terms & Conditions</a></li>
                        <li><a href="<?= base_url('page/disclaimer') ?>" class="text-muted text-decoration-none small">Disclaimer</a></li>
                        <li><a href="<?= base_url('page/refund-policy') ?>" class="text-muted text-decoration-none small">Refund Policy</a></li>
                    </ul>
                </div>

                <!-- Contact Details -->
                <div class="col-lg-4 col-md-6">
                    <h6 class="text-primary fw-bold mb-4">Contact Details</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 small">
                        <li class="d-flex text-muted gap-3">
                            <i data-lucide="map-pin" class="text-warning flex-shrink-0" width="18"></i>
                            <span><?= nl2br(esc(get_setting('company_address'))) ?></span>
                        </li>
                        <li class="d-flex text-muted gap-3">
                            <i data-lucide="phone" class="text-warning flex-shrink-0" width="18"></i>
                            <a href="tel:<?= get_setting('company_phone') ?>" class="text-muted text-decoration-none"><?= get_setting('company_phone') ?></a>
                        </li>
                        <li class="d-flex text-muted gap-3">
                            <i data-lucide="mail" class="text-warning flex-shrink-0" width="18"></i>
                            <a href="mailto:<?= get_setting('company_email') ?>" class="text-muted text-decoration-none"><?= get_setting('company_email') ?></a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Bottom Footer -->
            <div class="border-top pt-4 text-center">
                <p class="text-muted small mb-0">
                    &copy; <?= date('Y') ?> <?= get_setting('company_name', get_setting('site_name')) ?>. All rights reserved. 
                    <span class="mx-2">|</span> 
                    <?= get_setting('footer_credits', 'Designed for Excellence.') ?>
                </p>
            </div>
            
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize icons as soon as possible
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Re-run for any dynamically added content
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Navbar Scroll Effect
            const nav = document.getElementById('mainNav');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    nav.classList.add('scrolled');
                } else {
                    nav.classList.remove('scrolled');
                }
            });
        });
    </script>
    <!-- Custom Footer Scripts -->
    <?= get_setting('footer_scripts') ?>
</body>
</html>

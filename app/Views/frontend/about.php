<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<style>
    :root {
        --brand-primary: #153059;
        --brand-accent: #facc3d;
        --section-spacing: 60px;
    }
    
    section {
        padding: var(--section-spacing) 0;
    }

    .about-hero {
        background: var(--brand-primary);
        padding-top: 80px;
        padding-bottom: 60px;
    }

    .section-title {
        color: var(--brand-primary);
        font-weight: 800;
        margin-bottom: 1.25rem;
        position: relative;
    }

    .card-feature {
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        transition: all 0.3s ease;
        padding: 30px;
        height: 100%;
        background: #fff;
    }

    .card-feature:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.05);
    }

    .icon-wrapper {
        width: 54px;
        height: 54px;
        background: rgba(21, 48, 89, 0.05);
        color: var(--brand-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        margin-bottom: 1.5rem;
    }

    .card-horizontal {
        background: #fff;
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.3s ease;
    }

    .card-horizontal:hover {
        box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    }

    .cta-section {
        background-color: var(--brand-primary);
        color: #fff;
        border-radius: 20px;
        padding: 60px;
        margin-bottom: var(--section-spacing);
    }

    .img-premium {
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        object-fit: cover;
    }

    .list-approach li {
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #555;
    }

    .list-approach li i {
        color: var(--brand-accent);
        flex-shrink: 0;
    }
</style>

<!-- 1. HERO SECTION -->
<section class="about-hero bg-primary position-relative overflow-hidden">
    <div class="container position-relative pt-5 pb-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill mb-3 fw-bold border border-white border-opacity-20">ABOUT US</span>
                <h1 class="display-4 fw-bold text-white mb-3"><?= get_setting('about_hero_title', 'About Pulagam Properties') ?></h1>
                <p class="fs-4 text-warning fw-semibold mb-4"><?= get_setting('about_hero_subtitle', 'Trusted. Transparent. Reliable.') ?></p>
                <p class="text-white-50 mb-5 pe-lg-5">
                    <?= get_setting('about_hero_desc', 'We are dedicated to simplifying real estate investments. Our mission is to provide high-quality open plots and ventures with complete legal clarity and professional guidance.') ?>
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= base_url('projects') ?>" class="btn btn-warning px-5 py-3 rounded-pill fw-bold shadow-sm text-primary">View Projects</a>
                    <a href="<?= base_url('contact') ?>" class="btn btn-outline-light px-5 py-3 rounded-pill fw-bold">Enquire Now</a>
                </div>
            </div>
            <div class="col-lg-6">
                <?php $heroImg = get_setting('about_hero_image'); ?>
                <img src="<?= $heroImg ? base_url('uploads/media/' . $heroImg) : base_url('uploads/media/1777893537_0460bf463ac1fba59884.png') ?>" class="img-fluid img-premium w-100 h-auto" alt="Premium Real Estate Ventures and Open Plots by Pulagam Properties" title="Pulagam Properties - Trusted Real Estate Development" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- 2. INTRO + IMAGE SECTION -->
<section class="bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <h2 class="section-title"><?= get_setting('about_who_title', 'Who We Are') ?></h2>
                <p class="text-muted fs-5 lh-base mb-4">
                    <?= get_setting('about_who_desc', 'Pulagam Properties is a growing real estate firm focused on delivering sustainable value through meticulously planned ventures. We prioritize honesty and documentation clarity over complex corporate structures.') ?>
                </p>
                <p class="text-muted small">Building a legacy of trust, one plot at a time.</p>
            </div>
            <div class="col-lg-6 order-lg-1">
                <?php $whoImg = get_setting('about_who_image'); ?>
                <img src="<?= $whoImg ? base_url('uploads/media/' . $whoImg) : 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=800&q=80' ?>" class="img-fluid img-premium w-100 h-auto" alt="Expert Real Estate Team at Pulagam Properties Guntur" title="Who We Are - Pulagam Properties Real Estate Excellence" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- 3. WHAT WE OFFER SECTION -->
<section class="bg-white">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <?php $offerImg = get_setting('about_offer_image'); ?>
                <img src="<?= $offerImg ? base_url('uploads/media/' . $offerImg) : 'https://images.unsplash.com/photo-1460472178825-e51f73ad8f90?w=800&q=80' ?>" class="img-fluid img-premium w-100 h-auto" alt="Real Estate Services by Pulagam Properties" title="What We Offer - Comprehensive Property Solutions" loading="lazy">
            </div>
            <div class="col-lg-6">
                <h2 class="section-title">What We Offer</h2>
                <div class="row g-3 mt-2">
                    <?php 
                    $offer_json = get_setting('about_offer_json');
                    $offer_items = $offer_json ? json_decode($offer_json, true) : [];
                    if (empty($offer_items)) {
                        $offer_items = [
                            ['title' => 'Residential Open Plots'], ['title' => 'Investment-Focused Ventures'], 
                            ['title' => 'Future Growth Locations'], ['title' => 'Site Visit Assistance'],
                            ['title' => 'Plot Booking Support'], ['title' => 'Customer Guidance & Support'],
                            ['title' => 'Latest Development Updates'], ['title' => 'NRI Investment Assistance']
                        ];
                    }
                    foreach($offer_items as $offer): 
                    ?>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-light border-start border-primary border-4">
                            <i data-lucide="check" class="text-primary" width="18"></i>
                            <span class="small fw-bold text-dark"><?= esc($offer['title']) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR COMMITMENT SECTION -->
<section class="bg-light">
    <div class="container">
        <div class="p-5 bg-white rounded-4 shadow-sm border-start border-warning border-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold text-primary mb-3"><?= get_setting('about_commitment_title', 'Our Commitment') ?></h2>
                    <p class="text-muted fs-5 lh-base mb-0">
                        <?= get_setting('about_commitment_desc', 'At Pulagam Properties, we are not just selling plots — we are building trust, relationships, and future opportunities for our customers. Our goal is to create a smooth and dependable property-buying experience backed by transparency and genuine support.') ?>
                    </p>
                </div>
                <div class="col-md-4 text-center mt-4 mt-md-0">
                    <div class="bg-primary bg-opacity-10 p-4 rounded-circle d-inline-block">
                        <i data-lucide="award" class="text-primary" width="60" height="60"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. OUR APPROACH -->
<section class="bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title">Our Approach</h2>
                <p class="text-muted mb-4">We simplify the real estate journey through a customer-centric and transparent process.</p>
                <ul class="list-unstyled list-approach">
                    <li><i data-lucide="check-circle-2" width="20"></i> Identifying high-growth potential locations</li>
                    <li><i data-lucide="check-circle-2" width="20"></i> Ensuring 100% legal compliance and approvals</li>
                    <li><i data-lucide="check-circle-2" width="20"></i> Implementing quality infrastructure development</li>
                    <li><i data-lucide="check-circle-2" width="20"></i> Providing transparent pricing and honest deals</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="p-4 bg-white rounded-4 border shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-white">
                            <i data-lucide="shield" width="30"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Safety First</h6>
                            <p class="x-small text-muted mb-0">Your investment is secured with legal backing.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-white">
                            <i data-lucide="trending-up" width="30"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">Value Growth</h6>
                            <p class="x-small text-muted mb-0">We focus on appreciation and long-term returns.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. WHY CHOOSE US -->
<section class="bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Why Choose Pulagam Properties?</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Experience a seamless real estate journey with a partner that prioritizes your investment security.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php 
            $why_json = get_setting('about_why_json');
            $why_items = $why_json ? json_decode($why_json, true) : [];
            
            // Fallback to defaults if empty
            if (empty($why_items)) {
                $why_items = [
                    ['title' => 'Transparent Dealings', 'desc' => 'We maintain clear communication and straightforward processes throughout the buying journey.'],
                    ['title' => 'Strategic Locations', 'desc' => 'Our projects are located in developing areas with excellent future growth opportunities and connectivity advantages.'],
                    ['title' => 'Customer-Focused Approach', 'desc' => 'From enquiry to registration, we assist customers with dedicated support and timely updates.'],
                    ['title' => 'Legal Documentation Guidance', 'desc' => 'We prioritize proper documentation processes and provide guidance for smooth transactions.'],
                    ['title' => 'Long-Term Investment Vision', 'desc' => 'We focus on ventures that offer future appreciation potential and value-driven investment opportunities.']
                ];
            }

            foreach($why_items as $item): 
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="card-feature h-100 p-4 border rounded-4 shadow-sm">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="bg-warning bg-opacity-10 text-primary p-2 rounded-circle">
                            <i data-lucide="check-circle" width="24"></i>
                        </div>
                        <h5 class="fw-bold mb-0" style="font-size: 1.1rem;"><?= esc($item['title']) ?></h5>
                    </div>
                    <p class="text-muted small mb-0 lh-base"><?= esc($item['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. VISION & MISSION -->
<section class="bg-light">
    <div class="container">
        <div class="row g-0 rounded-4 overflow-hidden shadow-sm">
            <div class="col-md-6 bg-white p-5 border-end">
                <h3 class="fw-bold text-primary mb-3">Our Vision</h3>
                <p class="text-muted mb-0"><?= get_setting('about_vision', 'To be the most trusted and transparent real estate brand, empowering every individual to own a secure and valuable piece of land.') ?></p>
            </div>
            <div class="col-md-6 bg-white p-5">
                <h3 class="fw-bold text-primary mb-3">Our Mission</h3>
                <p class="text-muted mb-0"><?= get_setting('about_mission', 'To deliver high-quality, legally clear, and well-planned property solutions with a commitment to integrity and customer satisfaction.') ?></p>
            </div>
        </div>
    </div>
</section>

<!-- 7. CTA SECTION -->
<div class="container">
    <section class="cta-section text-center">
        <h2 class="display-6 fw-bold mb-4 text-white"><?= get_setting('about_cta_title', 'Ready to Invest in the Right Plot?') ?></h2>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= base_url('projects') ?>" class="btn btn-warning btn-lg px-5 py-3 fw-bold rounded-pill shadow-sm text-primary">View Projects</a>
            <a href="<?= base_url('contact') ?>" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold rounded-pill">Contact Us</a>
        </div>
    </section>
</div>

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
    "name": "About Us",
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

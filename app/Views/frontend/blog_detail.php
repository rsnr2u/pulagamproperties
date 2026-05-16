<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Blog Detail Content -->
<article class="py-5 container">
    <div class="row justify-content-center g-5">
        <div class="col-lg-8">
            <!-- Breadcrumbs -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-muted text-decoration-none small fw-medium">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>" class="text-muted text-decoration-none small fw-medium">Blog</a></li>
                    <li class="breadcrumb-item active text-primary small fw-bold" aria-current="page"><?= esc(substr($post['title'], 0, 30)) ?>...</li>
                </ol>
            </nav>

            <!-- Title & Meta -->
            <header class="mb-5">
                <h1 class="display-5 fw-bold text-primary mb-4 leading-tight"><?= esc($post['title']) ?></h1>
                <div class="d-flex flex-wrap align-items-center gap-4 py-3 border-top border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-warning bg-opacity-10 p-2 rounded-circle">
                            <i data-lucide="calendar" class="text-warning" width="18" height="18"></i>
                        </div>
                        <div class="small">
                            <p class="text-muted mb-0 x-small fw-bold text-uppercase">Published On</p>
                            <p class="text-dark mb-0 fw-bold"><?= date('F d, Y', strtotime($post['created_at'])) ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-circle">
                            <i data-lucide="user" class="text-primary" width="18" height="18"></i>
                        </div>
                        <div class="small">
                            <p class="text-muted mb-0 x-small fw-bold text-uppercase">Written By</p>
                            <p class="text-dark mb-0 fw-bold">Pulagam Admin</p>
                        </div>
                    </div>
                    <div class="ms-auto d-flex gap-2">
                        <a href="https://facebook.com/sharer/sharer.php?u=<?= current_url() ?>" target="_blank" class="btn btn-light btn-sm rounded-circle p-2 border shadow-sm">
                            <i data-lucide="facebook" width="16" height="16"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?= current_url() ?>" target="_blank" class="btn btn-light btn-sm rounded-circle p-2 border shadow-sm">
                            <i data-lucide="twitter" width="16" height="16"></i>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Featured Image -->
            <?php if ($post['featured_image']) : ?>
                <div class="rounded-4 overflow-hidden mb-5 shadow-sm border">
                    <img src="<?= base_url('uploads/media/' . $post['featured_image']) ?>" <?= img_seo($post['title'], $post['category_name'] ?? '') ?> class="w-100 h-auto">
                </div>
            <?php endif; ?>

            <!-- Post Content -->
            <div class="blog-post-content mb-5">
                <?= $post['content'] ?>
            </div>

            <!-- Category & Tags Footer -->
            <div class="pt-5 border-top mb-5">
                <div class="row align-items-center g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 p-2 rounded-3">
                                <i data-lucide="layers" class="text-primary" width="20" height="20"></i>
                            </div>
                            <div>
                                <p class="text-muted x-small fw-bold text-uppercase mb-0">Filed Under</p>
                                <a href="<?= base_url('blog/category/' . ($post['category_slug'] ?? '')) ?>" class="text-dark fw-bold text-decoration-none hover-text-primary">
                                    <?= esc($post['category_name'] ?? 'Real Estate') ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($tags)) : ?>
                        <div class="col-md-6">
                            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                                <?php foreach ($tags as $tag) : ?>
                                    <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-medium transition-all hover-bg-primary hover-text-white cursor-pointer">
                                        #<?= esc($tag['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="sticky-top" style="top: 100px;">
                
                <!-- Recent Insights -->
                <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-3 border-0">
                        <h6 class="fw-bold mb-0">Recent Insights</h6>
                    </div>
                    <div class="card-body p-3">
                        <?php if(!empty($recent_posts)): ?>
                            <?php foreach ($recent_posts as $recent) : ?>
                                <a href="<?= base_url('blog/' . $recent['slug']) ?>" class="d-flex gap-3 mb-3 text-decoration-none group border-bottom pb-3 last:border-0">
                                    <div class="flex-shrink-0" style="width: 80px; height: 60px;">
                                        <img src="<?= $recent['featured_image'] ? base_url('uploads/media/' . $recent['featured_image']) : 'https://placehold.co/200x150' ?>" class="w-100 h-100 rounded-3 object-fit-cover shadow-sm">
                                    </div>
                                    <div>
                                        <h6 class="text-dark fw-bold mb-1 small line-clamp-2 hover-text-primary"><?= esc($recent['title']) ?></h6>
                                        <span class="text-muted x-small"><?= date('M d, Y', strtotime($recent['created_at'])) ?></span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small mb-0 p-2 italic text-center">More articles coming soon...</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tag Cloud -->
                <?php if (!empty($all_tags)) : ?>
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white py-3 border-0">
                            <h6 class="fw-bold mb-0 text-dark">Explore Topics</h6>
                        </div>
                        <div class="card-body p-3">
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($all_tags as $t) : ?>
                                    <span class="badge bg-light text-muted border px-2 py-1.5 rounded-3 x-small fw-medium hover-lift transition-all">
                                        <?= esc($t['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Newsletter Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-primary text-white overflow-hidden">
                    <div class="card-body p-4 text-center position-relative">
                        <div class="bg-warning p-3 rounded-circle d-inline-block mb-3 shadow-lg">
                            <i data-lucide="mail" class="text-primary" width="32" height="32"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Subscribe to Insights</h5>
                        <p class="text-white-50 small mb-4">Stay updated with the latest trends in luxury real estate and investment tips.</p>
                        <form class="mb-0">
                            <input type="email" class="form-control rounded-pill border-0 py-3 px-4 mb-3 shadow-sm" placeholder="Your email address">
                            <button class="btn btn-warning w-100 rounded-pill py-3 fw-bold text-primary shadow-sm hover-lift">Get Updates</button>
                        </form>
                    </div>
                </div>

                <!-- Contact CTA -->
                <div class="mt-4 p-4 border border-primary border-dashed rounded-4 text-center">
                    <p class="small text-muted mb-3">Interested in these developments?</p>
                    <a href="<?= base_url('contact') ?>" class="btn btn-outline-primary btn-sm fw-bold px-4 rounded-pill">Talk to our Experts</a>
                </div>

            </div>
        </div>
    </div>
</article>
<!-- Article Schema (JSON-LD) -->
<?php if (empty($post['schema_markup'])) : ?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "<?= current_url() ?>"
  },
  "headline": "<?= esc($post['title']) ?>",
  "image": "<?= $post['featured_image'] ? base_url('uploads/media/' . $post['featured_image']) : base_url('assets/img/blog-banner.jpg') ?>",
  "author": {
    "@type": "Organization",
    "name": "Pulagam Admin"
  },
  "publisher": {
    "@type": "Organization",
    "name": "<?= get_setting('site_name', 'Pulagam Properties') ?>",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= base_url('assets/img/logo.png') ?>"
    }
  },
  "datePublished": "<?= date('c', strtotime($post['created_at'])) ?>",
  "dateModified": "<?= date('c', strtotime($post['updated_at'])) ?>",
  "description": "<?= esc($post['meta_description'] ?: substr(strip_tags($post['content']), 0, 160)) ?>",
  "keywords": "<?= esc($post['meta_keywords'] ?: $post['focus_keyword']) ?>"
}
</script>
<?php endif; ?>

<style>
    .blog-post-content {
        color: #475569;
        font-size: 1.15rem;
        line-height: 1.8;
    }
    .blog-post-content h2, 
    .blog-post-content h3 { 
        color: #153059; 
        font-weight: 800; 
        margin-top: 2.5rem; 
        margin-bottom: 1.25rem; 
        letter-spacing: -0.02em;
    }
    .blog-post-content p { margin-bottom: 1.5rem; }
    .blog-post-content img { 
        max-width: 100%; 
        border-radius: 1rem; 
        margin: 2rem 0; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
    }
    .blog-post-content ul, 
    .blog-post-content ol { 
        margin-bottom: 1.5rem; 
        padding-left: 1.5rem;
    }
    .blog-post-content li { margin-bottom: 0.5rem; }
    
    .x-small { font-size: 0.7rem; }
    .last\:border-0:last-child { border-bottom: 0 !important; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .hover-text-primary:hover { color: #153059 !important; }
</style>

<?= $this->endSection() ?>

<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="bg-primary py-3 position-relative overflow-hidden">
    <div class="container position-relative z-index-1 pt-5 pb-4">
        <div class="row">
            <div class="col-lg-7">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-white-50 text-decoration-none small">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('blog') ?>" class="text-white-50 text-decoration-none small">Insights</a></li>
                        <?php if (isset($category)) : ?>
                            <li class="breadcrumb-item active text-warning small fw-bold" aria-current="page"><?= esc($category['name']) ?></li>
                        <?php endif; ?>
                    </ol>
                </nav>
                <h1 class="display-4 fw-bold text-white mb-3">
                    <?php if (isset($category)) : ?>
                        <?= esc($category['name']) ?> <span class="text-warning">Insights</span>
                    <?php else : ?>
                        Market Insights <span class="text-warning">&</span> News
                    <?php endif; ?>
                </h1>
                <p class="lead text-white-50 mb-0">
                    <?php if (isset($category)) : ?>
                        Exploring the latest trends and updates in <?= strtolower(esc($category['name'])) ?>.
                    <?php else : ?>
                        Discover the latest trends in luxury real estate, investment strategies, and regional developments.
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Bar -->
<div class="bg-white border-bottom sticky-top shadow-sm" style="top: 65px; z-index: 1000;">
    <div class="container py-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-muted small fw-bold text-uppercase tracking-wider me-2"><i data-lucide="filter" width="14" class="me-1"></i> Topics:</span>
            <a href="<?= base_url('blog') ?>" class="btn <?= !isset($category) ? 'btn-primary' : 'btn-light border' ?> btn-sm rounded-pill px-4 fw-bold">All Insights</a>
            <?php if (!empty($categories)) : ?>
                <?php foreach ($categories as $cat) : ?>
                    <a href="<?= base_url('blog/category/' . $cat['slug']) ?>" class="btn <?= (isset($category) && $category['id'] == $cat['id']) ? 'btn-primary' : 'btn-light border' ?> btn-sm rounded-pill px-4 fw-bold">
                        <?= esc($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Blog Content -->
<section class="py-5 bg-light-soft">
    <div class="container">
        <?php if (!empty($blogs)) : ?>
            <?php $featured = $blogs[0]; ?>
            
            <!-- Featured Post -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-lg overflow-hidden rounded-4 bg-white featured-card">
                        <div class="row g-0">
                            <div class="col-lg-7 col-xl-8 position-relative">
                                <img src="<?= $featured['featured_image'] ? base_url('uploads/media/' . $featured['featured_image']) : 'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=1200' ?>" class="img-fluid w-100 h-100 object-fit-cover" <?= img_seo($featured['title'], $featured['category_name'] ?? 'Real Estate') ?> loading="lazy" style="min-height: 450px;">
                                <div class="position-absolute top-0 start-0 m-4">
                                    <span class="badge bg-warning text-primary px-3 py-2 rounded-pill fw-bold shadow-sm">FEATURED ARTICLE</span>
                                </div>
                            </div>
                            <div class="col-lg-5 col-xl-4 bg-navy-900 text-white p-4 p-lg-5 d-flex flex-column justify-content-center">
                                <div class="mb-3 d-flex align-items-center gap-2 text-white-50 small fw-bold">
                                    <i data-lucide="calendar" width="14"></i>
                                    <span><?= date('M d, Y', strtotime($featured['created_at'])) ?></span>
                                </div>
                                <h2 class="fw-bold mb-3 display-6 text-white"><?= esc($featured['title']) ?></h2>
                                <p class="text-white-50 mb-4 fs-5"><?= substr(strip_tags($featured['content']), 0, 180) ?>...</p>
                                <a href="<?= base_url('blog/' . $featured['slug']) ?>" class="btn btn-warning fw-bold align-self-start px-5 py-3 rounded-pill shadow hover-lift">
                                    Read Article <i data-lucide="arrow-right" width="18" class="ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Secondary Posts Grid -->
            <div class="row g-4">
                <?php foreach (array_slice($blogs, 1) as $blog) : ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="card h-100 border-0 shadow-sm hover-lift overflow-hidden bg-white rounded-4">
                            <div class="position-relative">
                                <img src="<?= $blog['featured_image'] ? base_url('uploads/media/' . $blog['featured_image']) : 'https://placehold.co/800x600?text=' . urlencode($blog['title']) ?>" class="card-img-top" <?= img_seo($blog['title'], $blog['category_name'] ?? 'Real Estate') ?> loading="lazy" style="height: 240px; object-fit: cover;">
                                <div class="position-absolute bottom-0 start-0 m-3">
                                    <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold shadow-sm">
                                        <?= esc($blog['category_name'] ?? 'Real Estate') ?>
                                    </span>
                                </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex align-items-center gap-2 mb-3 text-muted small fw-bold">
                                    <i data-lucide="calendar" width="14" class="text-warning"></i>
                                    <span><?= date('M d, Y', strtotime($blog['created_at'])) ?></span>
                                </div>
                                <h3 class="h5 fw-bold text-primary mb-3 leading-tight"><?= esc($blog['title']) ?></h3>
                                <p class="text-muted small mb-3 line-clamp-3"><?= substr(strip_tags($blog['content']), 0, 120) ?>...</p>
                                
                                <?php if (!empty($blog['tags'])) : ?>
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <?php foreach ($blog['tags'] as $tag) : ?>
                                            <span class="x-small text-muted fw-medium">#<?= esc($tag['name']) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <a href="<?= base_url('blog/' . $blog['slug']) ?>" class="mt-auto text-primary fw-bold text-decoration-none d-flex align-items-center gap-2 hover-gap transition-all">
                                    Read Full Insight <i data-lucide="chevron-right" width="16"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if (count($blogs) > 12) : ?>
            <nav class="mt-5 pt-4">
                <ul class="pagination justify-content-center gap-2">
                    <li class="page-item disabled"><a class="page-link rounded-circle border-0 bg-light shadow-sm" href="#"><i data-lucide="chevron-left" width="18"></i></a></li>
                    <li class="page-item active"><a class="page-link rounded-circle border-0 shadow-sm px-3" href="#">1</a></li>
                    <li class="page-item"><a class="page-link rounded-circle border-0 shadow-sm px-3 text-primary" href="#">2</a></li>
                    <li class="page-item"><a class="page-link rounded-circle border-0 bg-light shadow-sm" href="#"><i data-lucide="chevron-right" width="18"></i></a></li>
                </ul>
            </nav>
            <?php endif; ?>

        <?php else : ?>
            <div class="text-center py-5">
                <div class="bg-white p-5 rounded-4 shadow-sm inline-block">
                    <i data-lucide="book-open" class="text-muted mb-4" style="width: 64px; height: 64px;"></i>
                    <h4 class="fw-bold">No articles yet</h4>
                    <p class="text-muted">We're currently preparing some amazing insights for you. Please check back soon!</p>
                    <a href="<?= base_url('/') ?>" class="btn btn-primary rounded-pill px-4 mt-3">Back to Home</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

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
    "name": "Blog",
    "item": "<?= current_url() ?>"
  }]
}
</script>

<style>
    .bg-light-soft { background-color: #f8fafc; }
    .bg-navy-900 { background-color: #153059; }
    .text-white-50 { color: rgba(255, 255, 255, 0.6) !important; }
    
    .featured-card {
        transition: transform 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
    }
    
    .hover-gap:hover i {
        transform: translateX(5px);
    }
    .transition-all { transition: all 0.3s ease; }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .pagination .page-link {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }
    
    .leading-tight { line-height: 1.25; }
</style>

<?= $this->endSection() ?>

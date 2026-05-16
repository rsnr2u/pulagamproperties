<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/seo-tools') ?>" class="text-decoration-none">SEO Tools</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= $title ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- SEO Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush seo-sidebar-nav">
                        <a href="<?= base_url('admin/seo-tools') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= (uri_string() === 'admin/seo-tools') ? 'active' : '' ?>">
                            <i data-lucide="layout-grid" style="width: 18px;"></i>
                            <span class="fw-medium">Dashboard</span>
                        </a>

                        <a href="<?= base_url('admin/seo-tools/sitemap') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'sitemap') ? 'active' : '' ?>">
                            <i data-lucide="map" style="width: 18px;"></i>
                            <span class="fw-medium">Sitemap</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/robots') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'robots') ? 'active' : '' ?>">
                            <i data-lucide="bot" style="width: 18px;"></i>
                            <span class="fw-medium">Robots.txt</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/indexing') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'indexing') ? 'active' : '' ?>">
                            <i data-lucide="shield-check" style="width: 18px;"></i>
                            <span class="fw-medium">Indexing Control</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/analytics') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'analytics') ? 'active' : '' ?>">
                            <i data-lucide="line-chart" style="width: 18px;"></i>
                            <span class="fw-medium">Analytics & Tracking</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/local-seo') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'local-seo') ? 'active' : '' ?>">
                            <i data-lucide="map-pin" style="width: 18px;"></i>
                            <span class="fw-medium">Local SEO</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/image-seo') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'image-seo') ? 'active' : '' ?>">
                            <i data-lucide="image" style="width: 18px;"></i>
                            <span class="fw-medium">Image SEO</span>
                        </a>


                        <a href="<?= base_url('admin/seo-tools/schema') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'schema') ? 'active' : '' ?>">
                            <i data-lucide="code" style="width: 18px;"></i>
                            <span class="fw-medium">Schema</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/webmaster') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'webmaster') ? 'active' : '' ?>">
                            <i data-lucide="globe" style="width: 18px;"></i>
                            <span class="fw-medium">Webmaster Tools</span>
                        </a>
                        <a href="<?= base_url('admin/seo-tools/instant-indexing') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-2 <?= str_contains(current_url(), 'instant-indexing') ? 'active' : '' ?>">
                            <i data-lucide="zap" style="width: 18px;"></i>
                            <span class="fw-medium">Instant Indexing</span>
                        </a>


                    </div>
                </div>
            </div>

            <!-- SEO Tip Card -->
            <div class="card border-0 shadow-sm rounded-3 mt-4 bg-primary text-white">
                <div class="card-body p-3">
                    <div class="d-flex gap-2">
                        <i data-lucide="lightbulb" class="text-warning mt-1" style="width: 20px;"></i>
                        <div>
                            <p class="small fw-bold mb-1">SEO Tip</p>
                            <p class="small mb-0 opacity-75">Keep your meta titles under 60 characters for best results.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Module Content -->
        <div class="col-lg-9">
            <?= $this->renderSection('module_content') ?>
        </div>
    </div>
</div>

<style>
    .seo-sidebar-nav .list-group-item {
        color: #64748b;
        transition: all 0.2s ease;
    }
    .seo-sidebar-nav .list-group-item:hover {
        background-color: #f8fafc;
        color: #153059;
    }
    .seo-sidebar-nav .list-group-item.active {
        background-color: #f1f5f9;
        color: #153059;
        border-left: 3px solid #153059 !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

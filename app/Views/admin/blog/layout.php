<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row g-4">
        <!-- Blog Sidebar -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden sticky-top" style="top: 100px; z-index: 10;">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark">Blog Management</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="<?= base_url('admin/blog/posts') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-3 <?= str_contains(current_url(), 'admin/blog/posts') ? 'active bg-primary text-white shadow-sm' : 'text-muted' ?>">
                            <i data-lucide="file-text" style="width: 18px;"></i>
                            <span class="fw-medium">Blog Posts</span>
                        </a>
                        <a href="<?= base_url('admin/blog/categories') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-3 <?= str_contains(current_url(), 'admin/blog/categories') ? 'active bg-primary text-white shadow-sm' : 'text-muted' ?>">
                            <i data-lucide="layers" style="width: 18px;"></i>
                            <span class="fw-medium">Categories</span>
                        </a>
                        <a href="<?= base_url('admin/blog/tags') ?>" class="list-group-item list-group-item-action py-3 border-0 d-flex align-items-center gap-3 <?= str_contains(current_url(), 'admin/blog/tags') ? 'active bg-primary text-white shadow-sm' : 'text-muted' ?>">
                            <i data-lucide="tag" style="width: 18px;"></i>
                            <span class="fw-medium">Tags</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Blog Stats Summary -->
            <div class="card border-0 shadow-sm rounded-3 mt-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <i data-lucide="trending-up" class="position-absolute opacity-10" style="width: 80px; height: 80px; right: -10px; bottom: -10px;"></i>
                    <h6 class="fw-bold mb-2">Content Strategy</h6>
                    <p class="small mb-0 opacity-75">Consistency is key for SEO. Aim for at least 2 posts per week.</p>
                </div>
            </div>
        </div>

        <!-- Blog Main Content -->
        <div class="col-md-9">
            <?= $this->renderSection('blog_content') ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>

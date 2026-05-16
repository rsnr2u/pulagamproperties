<?= $this->extend('admin/blog/layout') ?>

<?= $this->section('blog_content') ?>

<div class="container-fluid py-2">
    <!-- Page Header -->
    <div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Blog Management</h4>
            <p class="text-muted small mb-0">Manage your website articles and SEO content.</p>
        </div>
        <a href="<?= base_url('admin/blog/posts/create') ?>" class="btn btn-primary fw-bold">
            <i data-lucide="plus" class="me-1" style="width: 18px;"></i> Add New Post
        </a>
    </div>

    <!-- Stats Overview -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="p-2 bg-light-primary rounded-circle text-primary">
                        <i data-lucide="file-text" style="width: 24px;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Total Posts</p>
                        <h4 class="mb-0 fw-bold"><?= count($posts) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="p-2 bg-light-success rounded-circle text-success">
                        <i data-lucide="check-circle" style="width: 24px;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Published</p>
                        <h4 class="mb-0 fw-bold"><?php 
                            $published = array_filter($posts, function($p) { return $p['status'] === 'published'; });
                            echo count($published);
                        ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="p-2 bg-light-warning rounded-circle text-warning">
                        <i data-lucide="edit-3" style="width: 24px;"></i>
                    </div>
                    <div>
                        <p class="text-muted small mb-0">Drafts</p>
                        <h4 class="mb-0 fw-bold"><?php 
                            $drafts = array_filter($posts, function($p) { return $p['status'] === 'draft'; });
                            echo count($drafts);
                        ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 fw-bold small text-dark">Post Title</th>
                            <th class="py-3 fw-bold small text-dark">Category</th>
                            <th class="py-3 fw-bold small text-dark">Status</th>
                            <th class="py-3 fw-bold small text-dark">Date</th>
                            <th class="py-3 text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($posts)) : ?>
                            <tr>
                                <td colspan="5" class="py-5 text-center text-muted small">No blog posts found.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($posts as $post) : ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <?php if ($post['featured_image']) : ?>
                                                <img src="<?= base_url('uploads/media/' . $post['featured_image']) ?>" class="rounded-2" style="width: 48px; height: 32px; object-fit: cover;">
                                            <?php else : ?>
                                                <div class="bg-light rounded-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 32px;">
                                                    <i data-lucide="image" class="text-muted" style="width: 16px;"></i>
                                                </div>
                                            <?php endif; ?>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark small"><?= esc($post['title']) ?></h6>
                                                <p class="text-muted small mb-0">/<?= esc($post['slug']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-primary border border-primary-subtle rounded-pill small">
                                            <?= esc($post['category_name'] ?? 'Uncategorized') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill small <?= $post['status'] === 'published' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle' ?>">
                                            <?= ucfirst($post['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-muted small">
                                        <?= date('M d, Y', strtotime($post['created_at'])) ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group shadow-sm">
                                            <a href="<?= base_url('admin/blog/posts/edit/' . $post['id']) ?>" class="btn btn-white btn-sm px-2" title="Edit">
                                                <i data-lucide="edit-2" style="width: 14px;"></i>
                                            </a>
                                            <a href="<?= base_url('blog/' . $post['slug']) ?>" target="_blank" class="btn btn-white btn-sm px-2" title="View">
                                                <i data-lucide="external-link" style="width: 14px;"></i>
                                            </a>
                                            <a href="<?= base_url('admin/blog/posts/delete/' . $post['id']) ?>" class="btn btn-white btn-sm px-2 text-danger" onclick="return confirm('Delete this post?')" title="Delete">
                                                <i data-lucide="trash-2" style="width: 14px;"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });
</script>

<?= $this->endSection() ?>


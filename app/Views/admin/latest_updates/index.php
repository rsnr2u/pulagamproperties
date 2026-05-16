<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <!-- Premium Header -->
    <div class="row align-items-center mb-4">
        <div class="col">
            <h1 class="h3 fw-bold text-dark mb-1">Latest Updates</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 x-small fw-bold text-uppercase tracking-wider">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>" class="text-decoration-none">CMS</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Marketing Feed</li>
                </ol>
            </nav>
        </div>
        <div class="col-auto">
            <a href="<?= base_url('admin/latest-updates/create') ?>" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2.5 rounded-3 fw-bold shadow-sm transition">
                <i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i>
                Create New Post
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3 py-3 px-4">
            <div class="bg-success text-white p-2 rounded-circle">
                <i data-lucide="check" style="width: 16px; height: 16px;"></i>
            </div>
            <span class="small fw-bold"><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <!-- High-End Table Card -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="text-[10px] text-uppercase fw-bold text-secondary tracking-widest border-bottom">
                            <th class="px-4 py-3">Content Preview</th>
                            <th class="px-4 py-3">Project Link</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3">Engagement</th>
                            <th class="px-4 py-3 text-end">Management</th>
                        </tr>
                    </thead>
                    <tbody class="border-top-0">
                        <?php if (empty($updates)) : ?>
                            <tr>
                                <td colspan="5" class="py-5 text-center">
                                    <div class="opacity-25 mb-3"><i data-lucide="inbox" style="width: 48px; height: 48px;"></i></div>
                                    <h6 class="text-secondary fw-bold">Your feed is empty</h6>
                                    <p class="text-muted small">Start publishing project milestones and updates.</p>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($updates as $up) : ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <!-- Media Thumbnail -->
                                            <div class="flex-shrink-0 position-relative">
                                                <div class="rounded-3 overflow-hidden bg-light border" style="width: 60px; height: 60px;">
                                                    <?php if ($up['thumbnail']) : ?>
                                                        <img src="<?= base_url('uploads/media/' . $up['thumbnail']['image_path']) ?>" class="w-100 h-100 object-fit-cover">
                                                    <?php else : ?>
                                                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                            <i data-lucide="image" style="width: 20px;"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-white text-dark shadow-sm x-small border" style="font-size: 8px;">
                                                    <?= date('M d', strtotime($up['created_at'])) ?>
                                                </span>
                                            </div>
                                            <!-- Title & Snippet -->
                                            <div>
                                                <div class="fw-bold text-dark mb-0 fs-6"><?= esc($up['title']) ?></div>
                                                <div class="text-muted x-small text-truncate" style="max-width: 280px;"><?= strip_tags($up['content']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php if ($up['project_title']) : ?>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="bg-primary bg-opacity-10 text-primary p-1 rounded">
                                                    <i data-lucide="building" style="width: 12px; height: 12px;"></i>
                                                </div>
                                                <span class="small fw-bold text-secondary"><?= esc($up['project_title']) ?></span>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-muted x-small italic">General Update</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="badge rounded-pill px-3 py-1.5 x-small fw-bold <?= $up['status'] === 'published' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>">
                                            <?= strtoupper($up['status']) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-3 text-secondary">
                                            <div class="d-flex align-items-center gap-1" title="Tags">
                                                <i data-lucide="tag" style="width: 12px;"></i>
                                                <span class="x-small fw-bold"><?= count(array_filter(explode(',', $up['hashtags']))) ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="<?= base_url('latest-updates/' . $up['slug']) ?>" target="_blank" class="btn btn-light btn-sm rounded-3 p-2 hover:bg-info-subtle transition" title="Preview on Frontend">
                                                <i data-lucide="eye" style="width: 16px;"></i>
                                            </a>
                                            <a href="<?= base_url('admin/latest-updates/edit/' . $up['id']) ?>" class="btn btn-light btn-sm rounded-3 p-2 hover:bg-primary-subtle transition" title="Edit Post">
                                                <i data-lucide="edit-3" style="width: 16px;"></i>
                                            </a>
                                            <a href="<?= base_url('admin/latest-updates/delete/' . $up['id']) ?>" onclick="return confirm('Archive this post?')" class="btn btn-light btn-sm rounded-3 p-2 hover:bg-danger-subtle transition" title="Delete Post">
                                                <i data-lucide="trash-2" style="width: 16px;"></i>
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

<style>
    .x-small { font-size: 0.65rem; }
    .bg-success-subtle { background-color: #ecfdf5 !important; color: #059669 !important; }
    .bg-warning-subtle { background-color: #fffbeb !important; color: #d97706 !important; }
    .table-hover tbody tr:hover { background-color: #fcfdfe; }
    .transition { transition: all 0.2s ease; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
<?= $this->endSection() ?>

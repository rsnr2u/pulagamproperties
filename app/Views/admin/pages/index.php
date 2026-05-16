<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fs-4 fw-bold text-dark mb-1">Static Pages</h1>
            <p class="text-muted small mb-0">Manage legal and informational pages (Privacy, Terms, etc.)</p>
        </div>
        <a href="<?= base_url('admin/pages/create') ?>" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-3 shadow-sm">
            <i data-lucide="plus-circle" style="width: 18px;"></i>
            Create New Page
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-secondary small fw-bold text-uppercase tracking-wider">Title & Slug</th>
                        <th class="py-3 text-secondary small fw-bold text-uppercase tracking-wider">Status</th>
                        <th class="py-3 text-secondary small fw-bold text-uppercase tracking-wider">Last Updated</th>
                        <th class="pe-4 py-3 text-end text-secondary small fw-bold text-uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php if (!empty($pages)) : ?>
                        <?php foreach ($pages as $p) : ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="fw-bold text-dark"><?= esc($p['title']) ?></div>
                                    <div class="text-muted x-small"><?= esc($p['slug']) ?></div>
                                </td>
                                <td class="py-3">
                                    <?php if ($p['status'] === 'published') : ?>
                                        <span class="badge bg-success-subtle text-success border border-success border-opacity-10 px-3 py-1.5 rounded-pill">Published</span>
                                    <?php else : ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-10 px-3 py-1.5 rounded-pill">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3">
                                    <div class="text-dark small fw-medium"><?= date('M d, Y', strtotime($p['updated_at'])) ?></div>
                                    <div class="text-muted x-small"><?= date('h:i A', strtotime($p['updated_at'])) ?></div>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url('page/' . $p['slug']) ?>" target="_blank" class="btn btn-icon btn-light" title="View Page">
                                            <i data-lucide="external-link" class="icon-sm"></i>
                                        </a>
                                        <a href="<?= base_url('admin/pages/edit/' . $p['id']) ?>" class="btn btn-icon btn-light" title="Edit">
                                            <i data-lucide="edit-3" class="icon-sm"></i>
                                        </a>
                                        <a href="<?= base_url('admin/pages/delete/' . $p['id']) ?>" class="btn btn-icon btn-light text-danger" title="Delete" onclick="return confirm('Delete this page?')">
                                            <i data-lucide="trash-2" class="icon-sm"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted mb-3"><i data-lucide="file-text" style="width: 48px; height: 48px; opacity: 0.2;"></i></div>
                                <h6 class="text-muted fw-bold">No pages found</h6>
                                <p class="text-muted small mb-0">Start by creating your first static page.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

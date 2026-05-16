<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Roles & Permissions</h1>
            <p class="text-muted small">Define system access levels and assign specific module permissions.</p>
        </div>
        <a href="<?= base_url('admin/roles/create') ?>" class="btn btn-primary rounded-4 px-4 py-2 fw-bold shadow-sm">
            <i data-lucide="plus-circle" width="18" class="me-2"></i> Create New Role
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 p-3">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($roles as $role) : ?>
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                <i data-lucide="shield" width="24"></i>
                            </div>
                            <?php if ($role['name'] !== 'Admin') : ?>
                                <a href="<?= base_url('admin/roles/delete/' . $role['id']) ?>" onclick="return confirm('Delete this role?')" class="text-danger opacity-50 hover-opacity-100">
                                    <i data-lucide="trash-2" width="18"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                        <h5 class="fw-bold text-dark mb-1"><?= esc($role['name']) ?> Role</h5>
                        <p class="text-muted small mb-4"><?= esc($role['description']) ?></p>
                        
                        <div class="mt-auto">
                            <hr class="opacity-10 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-light text-primary px-3 py-2 border rounded-pill small">
                                    Active Access
                                </span>
                                <a href="<?= base_url('admin/roles/edit/' . $role['id']) ?>" class="btn btn-sm btn-link text-primary text-decoration-none fw-bold p-0">
                                    Edit Permissions <i data-lucide="chevron-right" width="14"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>

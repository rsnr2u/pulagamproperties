<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('admin/roles') ?>" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="arrow-left" width="20"></i>
                </a>
                <div>
                    <h1 class="h3 fw-bold text-primary mb-1">Edit Access Role</h1>
                    <p class="text-muted small mb-0">Modify the role name or reassign permissions for the **<?= esc($role['name']) ?>** role.</p>
                </div>
            </div>

            <form action="<?= base_url('admin/roles/update/' . $role['id']) ?>" method="POST" class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                <?= csrf_field() ?>
                
                <div class="row g-4 mb-5 pb-4 border-bottom">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Role Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" placeholder="e.g. Sales Manager" required value="<?= esc($role['name']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Description</label>
                        <input type="text" name="description" class="form-control rounded-3" placeholder="Describe what this role does" value="<?= esc($role['description']) ?>">
                    </div>
                </div>

                <h5 class="fw-bold text-primary mb-4">Module Permissions</h5>
                
                <?php 
                    $modules = [];
                    foreach ($permissions as $p) {
                        $modules[$p['module']][] = $p;
                    }
                ?>

                <div class="row g-4">
                    <?php foreach ($modules as $moduleName => $modulePermissions) : ?>
                        <div class="col-md-6">
                            <div class="card border border-light-subtle rounded-4 h-100">
                                <div class="card-header bg-light border-0 py-3 rounded-top-4">
                                    <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                                        <i data-lucide="package" width="18" class="text-primary"></i> <?= $moduleName ?> Module
                                    </h6>
                                </div>
                                <div class="card-body p-4">
                                    <?php foreach ($modulePermissions as $perm) : ?>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input border-secondary-subtle" type="checkbox" name="permissions[]" value="<?= $perm['id'] ?>" id="perm_<?= $perm['id'] ?>" <?= in_array($perm['id'], $rolePermissions) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="perm_<?= $perm['id'] ?>">
                                                <div class="fw-bold text-dark small"><?= esc($perm['description']) ?></div>
                                                <div class="text-muted" style="font-size: 0.75rem;"><?= esc($perm['name']) ?></div>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-5 pt-4 border-top">
                    <a href="<?= base_url('admin/roles') ?>" class="btn btn-light px-4 py-2 rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 fw-bold shadow-sm">
                        Update Role & Permissions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }
    .form-check-label { cursor: pointer; }
    .card-header { border-bottom: 1px solid #edf2f7 !important; }
</style>
<?= $this->endSection() ?>

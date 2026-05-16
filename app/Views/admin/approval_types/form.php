<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="<?= base_url('admin/approval-types') ?>" class="text-decoration-none text-secondary small fw-medium d-flex align-items-center gap-1 mb-1 hover:text-primary">
                <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Return to List
            </a>
            <h1 class="h4 fw-bold text-dark mb-0"><?= esc($title) ?></h1>
        </div>
    </div>

    <form action="<?= isset($approval) ? base_url('admin/approval-types/update/' . $approval['id']) : base_url('admin/approval-types/store') ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card-crm p-0 overflow-hidden">
                    <div class="card-crm-header bg-light px-3 py-2 border-bottom">
                        <i data-lucide="info" style="width: 18px; height: 18px;"></i> Approval Body Information
                    </div>
                    <div class="p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold small text-secondary">Approval Body Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="name" value="<?= old('name', $approval['name'] ?? '') ?>" placeholder="Ex: HMDA, DTCP, RERA" required>
                                <?php if (isset(session('errors')['name'])): ?>
                                    <div class="text-danger small mt-1"><?= session('errors')['name'] ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="slug" class="form-label fw-bold small text-secondary">URL Slug</label>
                                <input type="text" class="form-control bg-light" name="slug" id="slug" value="<?= old('slug', $approval['slug'] ?? '') ?>" placeholder="auto-generated-slug" readonly>
                                <p class="help-text">Unique identifier used for regulatory classification pages.</p>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label fw-bold small text-secondary">Notes / Description</label>
                                <textarea class="form-control" name="description" id="description" rows="3" placeholder="Details about this approval type..."><?= old('description', $approval['description'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card-crm p-0 overflow-hidden mb-4">
                    <div class="card-crm-header bg-light px-3 py-2 border-bottom">
                        <i data-lucide="settings-2" style="width: 18px; height: 18px;"></i> Configuration
                    </div>
                    <div class="p-3">
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold small text-secondary">Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="active" <?= old('status', $approval['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= old('status', $approval['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                        
                        <hr class="my-3 opacity-50">
                        
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                            <i data-lucide="save" style="width: 18px; height: 18px;"></i>
                            <?= isset($approval) ? 'Update Approval' : 'Create Approval' ?>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        if (nameInput && slugInput) {
            nameInput.addEventListener('input', () => {
                const name = nameInput.value;
                const slug = name.toLowerCase()
                                 .trim()
                                 .replace(/[^a-z0-9\s-]/g, '')
                                 .replace(/[\s-]+/g, '-');
                slugInput.value = slug;
            });
        }
    });
</script>
<?= $this->endSection() ?>

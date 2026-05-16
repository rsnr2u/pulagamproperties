<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="<?= base_url('admin/cities') ?>" class="text-decoration-none text-secondary small fw-medium d-flex align-items-center gap-1 mb-1 hover:text-primary">
                <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i> Return to Cities
            </a>
            <h1 class="h4 fw-bold text-dark mb-0"><?= esc($title) ?></h1>
        </div>
    </div>

    <form action="<?= isset($city) ? base_url('admin/cities/update/' . $city['id']) : base_url('admin/cities/store') ?>" method="POST">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card-crm p-0 overflow-hidden">
                    <div class="card-crm-header bg-light px-3 py-2 border-bottom">
                        <i data-lucide="info" style="width: 18px; height: 18px;"></i> Location Details
                    </div>
                    <div class="p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-bold small text-secondary">City Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" id="name" value="<?= old('name', $city['name'] ?? '') ?>" placeholder="Ex: Vizag, Hyderabad" required>
                                <?php if (isset(session('errors')['name'])): ?>
                                    <div class="text-danger small mt-1"><?= session('errors')['name'] ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label fw-bold small text-secondary">State / Region</label>
                                <input type="text" class="form-control" name="state" id="state" value="<?= old('state', $city['state'] ?? '') ?>" placeholder="Ex: Andhra Pradesh">
                                <?php if (isset(session('errors')['state'])): ?>
                                    <div class="text-danger small mt-1"><?= session('errors')['state'] ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-12">
                                <label for="slug" class="form-label fw-bold small text-secondary">URL Slug</label>
                                <input type="text" class="form-control bg-light" name="slug" id="slug" value="<?= old('slug', $city['slug'] ?? '') ?>" placeholder="auto-generated-slug" readonly>
                                <p class="help-text">Unique identifier used for location-based landing pages.</p>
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
                            <label for="status" class="form-label fw-bold small text-secondary">Location Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="active" <?= old('status', $city['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active / Navigable</option>
                                <option value="inactive" <?= old('status', $city['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive / Hidden</option>
                            </select>
                        </div>
                        
                        <hr class="my-3 opacity-50">
                        
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 py-2">
                            <i data-lucide="save" style="width: 18px; height: 18px;"></i>
                            <?= isset($city) ? 'Update Location' : 'Save Location' ?>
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

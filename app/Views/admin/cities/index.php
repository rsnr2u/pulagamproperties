<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    
    <!-- TOP SECTION -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold text-dark mb-0">Cities / Locations</h1>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/cities/create') ?>" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add New City
            </a>
        </div>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
            <i data-lucide="check-circle" class="me-2" style="width: 16px; height: 16px; display: inline-block; vertical-align: text-bottom;"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- CONTENT TABLE -->
    <div class="card-crm p-0 overflow-hidden">
        <div class="table-responsive mb-0">
            <table class="table table-hover table-bordered table-crm mb-0">
                <thead>
                    <tr>
                        <th>City Name</th>
                        <th>State / Region</th>
                        <th>URL Slug</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($cities)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i data-lucide="folder-search" style="width: 32px; height: 32px; opacity: 0.5" class="mb-2"></i>
                                    <p class="mb-2 fw-medium">No cities found</p>
                                    <a href="<?= base_url('admin/cities/create') ?>" class="btn btn-primary btn-sm">Add New City</a>
                                </div>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($cities as $city) : ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= esc($city['name']) ?></div>
                                </td>
                                <td>
                                    <span class="text-muted small fw-medium"><?= esc($city['state']) ?></span>
                                </td>
                                <td>
                                    <div class="text-muted" style="font-size: 0.75rem; font-family: monospace;"><?= esc($city['slug']) ?></div>
                                </td>
                                <td class="text-center">
                                    <?php
                                        $statusClass = 'bg-light text-secondary border';
                                        if ($city['status'] === 'active') $statusClass = 'bg-success-subtle text-success fw-bold';
                                    ?>
                                    <span class="badge rounded-pill <?= $statusClass ?> px-2 py-1 text-uppercase" style="font-size: 0.65rem;">
                                        <?= esc($city['status'] ?? 'inactive') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('admin/cities/edit/' . $city['id']) ?>" class="btn btn-light border btn-sm text-secondary hover:text-primary transition" title="Edit">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="<?= base_url('admin/cities/delete/' . $city['id']) ?>" onclick="return confirm('Are you sure?')" class="btn btn-light border btn-sm text-secondary hover:text-danger transition" title="Delete">
                                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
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
<?= $this->endSection() ?>

<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    
    <!-- TOP SECTION -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold text-dark mb-0">Projects</h1>
        <div class="d-flex gap-2">
            <a href="#" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                <i data-lucide="download" style="width: 16px; height: 16px;"></i> Export
            </a>
            <a href="<?= base_url('admin/projects/create') ?>" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Add Project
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

    <!-- FILTER / SEARCH BAR -->
    <div class="card-crm mb-3 p-3" style="padding: 1rem !important;">
        <form method="GET" action="<?= base_url('admin/projects') ?>" class="row g-2 align-items-center">
            <!-- Search -->
            <div class="col-12 col-md-4">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search project name..." value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>">
                </div>
            </div>
            <!-- Status Filter -->
            <div class="col-12 col-md-3">
                <select name="status" class="form-select form-select-sm text-secondary">
                    <option value="">All Statuses</option>
                    <option value="upcoming" <?= (isset($_GET['status']) && $_GET['status'] == 'upcoming') ? 'selected' : '' ?>>Upcoming</option>
                    <option value="ongoing" <?= (isset($_GET['status']) && $_GET['status'] == 'ongoing') ? 'selected' : '' ?>>Ongoing</option>
                    <option value="completed" <?= (isset($_GET['status']) && $_GET['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                </select>
            </div>
            <!-- Location Filter -->
            <div class="col-12 col-md-3">
                <select name="location" class="form-select form-select-sm text-secondary">
                    <option value="">All Locations</option>
                    <!-- Typical locations could be passed dynamically; standardizing the filter UI here -->
                    <option value="vizag">Visakhapatnam</option>
                    <option value="hyderabad">Hyderabad</option>
                </select>
            </div>
            <!-- Actions -->
            <div class="col-12 col-md-2 text-md-end text-start">
                <button type="submit" class="btn btn-outline-primary btn-sm px-3 border-0 bg-light text-primary fw-medium me-1">Filter</button>
                <a href="<?= base_url('admin/projects') ?>" class="btn btn-link link-secondary btn-sm text-decoration-none">Reset</a>
            </div>
        </form>
    </div>

    <!-- PROJECTS TABLE -->
    <div class="card-crm p-0 overflow-hidden">
        <div class="table-responsive mb-0">
            <table class="table table-hover table-bordered table-crm mb-0">
                <thead>
                    <tr>
                        <th width="40"><input class="form-check-input" type="checkbox" id="selectAll"></th>
                        <th>Project Name</th>
                        <th>Location</th>
                        <th>Property Type</th>
                        <th class="text-center">Total Plots</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Featured</th>
                        <th>Created Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($projects)) : ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i data-lucide="folder-search" style="width: 32px; height: 32px; opacity: 0.5" class="mb-2"></i>
                                    <p class="mb-2 fw-medium">No projects found</p>
                                    <a href="<?= base_url('admin/projects/create') ?>" class="btn btn-primary btn-sm">Add Project</a>
                                </div>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($projects as $project) : ?>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" value="<?= $project['id'] ?>"></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= $project['featured_image'] ? base_url('uploads/media/' . $project['featured_image']) : 'https://placehold.co/100x100?text=Property' ?>" class="rounded border" style="width: 36px; height: 36px; object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-dark" style="font-size: 0.85rem;"><?= esc($project['title']) ?></div>
                                            <div class="text-muted" style="font-size: 0.7rem; font-family: monospace;"><?= esc($project['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted small fw-medium">
                                        <i data-lucide="map-pin" style="width: 12px; height: 12px; display: inline-block; vertical-align: text-bottom;" class="me-1"></i>
                                        <?= esc($project['city_name'] ?: ($project['location'] ?? 'Unknown')) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-medium px-2 py-1">
                                        <?= esc($project['property_type_name'] ?? 'Plot') ?>
                                    </span>
                                </td>
                                <td class="text-center"><span class="fw-bold"><?= esc($project['total_plots'] ?? 0) ?></span></td>
                                <td class="text-center">
                                    <?php
                                        $statusClass = 'bg-light text-secondary border';
                                        if ($project['status'] === 'active' || $project['status'] === 'ongoing') $statusClass = 'bg-success-subtle text-success fw-bold';
                                        elseif ($project['status'] === 'upcoming') $statusClass = 'bg-primary-subtle text-primary fw-bold';
                                        elseif ($project['status'] === 'completed') $statusClass = 'bg-secondary text-white fw-bold';
                                    ?>
                                    <span class="badge rounded-pill <?= $statusClass ?> px-2 py-1 text-uppercase" style="font-size: 0.65rem;">
                                        <?= esc($project['status'] ?? 'Unknown') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <!-- Quick toggle for featured -->
                                    <div class="form-check form-switch d-flex justify-content-center m-0">
                                        <input class="form-check-input" type="checkbox" role="switch" <?= $project['is_featured'] ? 'checked' : '' ?> onchange="window.location.href='<?= base_url('admin/projects/toggle_featured/' . $project['id']) ?>'">
                                    </div>
                                </td>
                                <td>
                                    <div class="text-muted small fw-medium">
                                        <?= date('M d, Y', strtotime($project['created_at'])) ?>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-light border btn-sm text-secondary hover:text-primary transition" title="View Property">
                                            <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                                        </button>
                                        <a href="<?= base_url('admin/projects/edit/' . $project['id']) ?>" class="btn btn-light border btn-sm text-secondary hover:text-primary transition" title="Edit">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </a>
                                        <a href="<?= base_url('admin/projects/delete/' . $project['id']) ?>" onclick="return confirm('Delete this project? This action cannot be undone.')" class="btn btn-light border btn-sm text-secondary hover:text-danger transition" title="Delete">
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
        
        <!-- PAGINATION -->
        <?php if (!empty($projects) && isset($pager)) : ?>
        <div class="p-3 border-top d-flex justify-content-between align-items-center bg-light bg-opacity-50">
            <div class="text-muted small">Showing records</div>
            <div>
                <?= $pager->links('default', 'bootstrap_full') ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });
    }
});
</script>

<?= $this->endSection() ?>

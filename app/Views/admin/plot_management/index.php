<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    
    <!-- TOP SECTION -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1"><?= esc($title) ?></h1>
            <p class="text-secondary small mb-0">Manage and track your project units, availability, and pricing.</p>
        </div>
        <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#plotModal">
            <i data-lucide="plus" style="width: 18px; height: 18px;"></i>
            Add Plot / Unit
        </button>
    </div>

    <!-- FLASH MESSAGES -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm mb-3 py-2 small">
            <i data-lucide="check-circle" class="me-2" style="width: 14px; height: 14px;"></i>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-3 py-2 small">
            <i data-lucide="alert-circle" class="me-2" style="width: 14px; height: 14px;"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger border-0 shadow-sm mb-3 py-2 small">
            <ul class="mb-0">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- FILTER / SEARCH BAR -->
    <div class="card-crm mb-3 p-3">
        <form action="<?= base_url('admin/plot-management') ?>" method="GET" class="row g-2 align-items-center">
            
            <!-- Project Selector (Primary Filter) -->
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1 d-none d-md-block">Select Project</label>
                <select class="form-select border-primary bg-primary-subtle bg-opacity-10 text-primary fw-medium" name="project_id" onchange="this.form.submit()">
                    <option value="">All Projects</option>
                    <?php if (isset($projects)): foreach($projects as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($selectedProject) && $selectedProject == $p['id']) ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                    <?php endforeach; endif; ?>
                </select>
            </div>

            <!-- Status Filter -->
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold text-secondary mb-1 d-none d-md-block">Status</label>
                <select name="status" class="form-select text-secondary" onchange="this.form.submit()">
                    <option value="">All Statuses</option>
                    <option value="available" <?= (isset($_GET['status']) && $_GET['status'] == 'available') ? 'selected' : '' ?>>Available</option>
                    <option value="booked" <?= (isset($_GET['status']) && $_GET['status'] == 'booked') ? 'selected' : '' ?>>Booked</option>
                    <option value="allotted" <?= (isset($_GET['status']) && $_GET['status'] == 'allotted') ? 'selected' : '' ?>>Allotted</option>
                </select>
            </div>

            <!-- Facing Filter -->
            <div class="col-12 col-md-2">
                <label class="form-label small fw-bold text-secondary mb-1 d-none d-md-block">Facing</label>
                <select name="facing" class="form-select text-secondary" onchange="this.form.submit()">
                    <option value="">All Facings</option>
                    <option value="east" <?= (isset($_GET['facing']) && $_GET['facing'] == 'east') ? 'selected' : '' ?>>East</option>
                    <option value="west" <?= (isset($_GET['facing']) && $_GET['facing'] == 'west') ? 'selected' : '' ?>>West</option>
                    <option value="north" <?= (isset($_GET['facing']) && $_GET['facing'] == 'north') ? 'selected' : '' ?>>North</option>
                    <option value="south" <?= (isset($_GET['facing']) && $_GET['facing'] == 'south') ? 'selected' : '' ?>>South</option>
                    <option value="northeast" <?= (isset($_GET['facing']) && $_GET['facing'] == 'northeast') ? 'selected' : '' ?>>North-East</option>
                    <option value="northwest" <?= (isset($_GET['facing']) && $_GET['facing'] == 'northwest') ? 'selected' : '' ?>>North-West</option>
                    <option value="southeast" <?= (isset($_GET['facing']) && $_GET['facing'] == 'southeast') ? 'selected' : '' ?>>South-East</option>
                    <option value="southwest" <?= (isset($_GET['facing']) && $_GET['facing'] == 'southwest') ? 'selected' : '' ?>>South-West</option>
                </select>
            </div>

            <!-- Search Bar -->
            <div class="col-12 col-md-3">
                <label class="form-label small fw-bold text-secondary mb-1 d-none d-md-block">Search Unit</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted border-end-0"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Plot / Unit No..." value="<?= isset($_GET['search']) ? esc($_GET['search']) : '' ?>">
                </div>
            </div>

            <!-- Actions -->
            <div class="col-12 col-md-2 text-md-end text-start mt-md-4 pt-md-2">
                <button type="submit" class="btn btn-outline-primary px-3 shadow-sm border-0 bg-light text-primary fw-medium me-1">Filter</button>
                <a href="<?= base_url('admin/plot-management') ?>" class="btn btn-link link-secondary text-decoration-none px-0">Reset</a>
            </div>
        </form>
    </div>

    <!-- PLOTS TABLE -->
    <div class="card-crm p-0 overflow-hidden">
        <div class="table-responsive mb-0">
            <table class="table table-hover table-bordered table-crm mb-0 align-middle">
                <thead>
                    <tr>
                        <th width="40"><input class="form-check-input" type="checkbox" id="selectAllPlots"></th>
                        <th>Project</th>
                        <th>Plot / Unit No.</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Facing</th>
                        <th class="text-center">Status</th>
                        <th>Customer</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($plots)) : ?>
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="text-muted d-flex flex-column align-items-center">
                                    <i data-lucide="layers" style="width: 32px; height: 32px; opacity: 0.5" class="mb-2"></i>
                                    <p class="mb-2 fw-medium">No plots found for this criteria.</p>
                                    <button class="btn btn-primary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#plotModal">Add Plot / Unit</button>
                                </div>
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($plots as $plot) : ?>
                            <tr>
                                <td><input class="form-check-input" type="checkbox" value="<?= $plot['id'] ?>"></td>
                                <td class="fw-medium text-dark small">
                                    <?= esc($plot['project_title'] ?? 'Unknown Project') ?>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">#<?= esc($plot['plot_number']) ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border fw-medium">
                                        <?= esc($plot['property_type'] ?? 'Plot') ?>
                                    </span>
                                </td>
                                <td class="small fw-medium">
                                    <?= esc($plot['plot_size']) ?> <?= esc($plot['size_unit']) ?>
                                </td>
                                <td class="small text-muted">
                                    <div class="d-flex align-items-center gap-1">
                                        <i data-lucide="compass" style="width:12px;height:12px;" class="text-secondary"></i>
                                        <span class="<?= empty($plot['facing']) ? 'fst-italic opacity-50' : 'fw-medium text-dark' ?>">
                                            <?php 
                                                $facingText = $plot['facing'] ?? '';
                                                if (!empty($facingText)) {
                                                    // Handle common ENUM formats without hyphens
                                                    $facingText = str_replace(['northeast', 'northwest', 'southeast', 'southwest'], ['North-East', 'North-West', 'South-East', 'South-West'], $facingText);
                                                    echo esc(ucfirst($facingText));
                                                } else {
                                                    echo 'N/A';
                                                }
                                            ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $badgeClass = 'bg-light text-secondary border';
                                        $statusText = strtolower($plot['status'] ?? 'available');
                                        if ($statusText === 'available') {
                                            $badgeClass = 'bg-success-subtle text-success border border-success border-opacity-25';
                                        } elseif ($statusText === 'booked') {
                                            $badgeClass = 'bg-warning-subtle text-warning border border-warning border-opacity-25';
                                        } elseif ($statusText === 'allotted') {
                                            $badgeClass = 'bg-danger-subtle text-danger border border-danger border-opacity-25';
                                        }
                                    ?>
                                    <span class="badge rounded-pill <?= $badgeClass ?> px-2 py-1 text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                        <?= esc($plot['status'] ?? 'Available') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($statusText === 'allotted'): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-secondary border" style="width:24px;height:24px;">
                                                <i data-lucide="user" style="width:12px;height:12px;"></i>
                                            </div>
                                            <span class="small fw-medium text-dark"><?= esc($plot['customer_name'] ?? 'Assigned') ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="small text-muted fst-italic">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-light border btn-sm text-secondary hover:text-primary transition" 
                                            title="Edit Plot" 
                                            onclick="editPlot(<?= htmlspecialchars(json_encode($plot)) ?>)">
                                            <i data-lucide="edit-2" style="width: 14px; height: 14px;"></i>
                                        </button>
                                        <a href="<?= base_url('admin/plot-management/delete/' . $plot['id']) ?>" onclick="return confirm('Delete this plot? This cannot be undone.')" class="btn btn-light border btn-sm text-secondary hover:text-danger transition" title="Delete">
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
        <?php if (!empty($plots) && isset($pager)) : ?>
        <div class="p-3 border-top d-flex justify-content-between align-items-center bg-light bg-opacity-50">
            <div class="text-muted small">Showing assigned records</div>
            <div>
                <?= $pager->links('default', 'bootstrap_full') ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

</div>

<!-- ADD / EDIT PLOT MODAL -->
<div class="modal fade" id="plotModal" tabindex="-1" aria-labelledby="plotModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title h6 fw-bold text-dark" id="plotModalLabel">Add New Plot / Unit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/plot-management/store') ?>" method="POST" id="plotForm">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-secondary">Target Project <span class="text-danger">*</span></label>
                        <select class="form-select" name="project_id" id="plot_project_id" required>
                            <option value="">Select Project</option>
                            <?php if (isset($projects)): foreach($projects as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (isset($selectedProject) && $selectedProject == $p['id']) ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Unit / Plot Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="plot_number" id="plot_number" required placeholder="e.g. A-101 or 45">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Property Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="property_type" id="plot_property_type" required>
                                <option value="plot">Plot</option>
                                <option value="flat">Flat / Villa</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-secondary">Total Size <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" class="form-control" name="plot_size" id="plot_size" required placeholder="Size numeric value">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-secondary">Unit <span class="text-danger">*</span></label>
                            <select class="form-select" name="size_unit" id="plot_size_unit" required>
                                <option value="Sqyd">Sq.Yd</option>
                                <option value="Sqft">Sq.Ft</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Facing</label>
                            <select class="form-select" name="facing" id="plot_facing">
                                <option value="">Select Facing</option>
                                <option value="east">East</option>
                                <option value="west">West</option>
                                <option value="north">North</option>
                                <option value="south">South</option>
                                <option value="northeast">North-East</option>
                                <option value="northwest">North-West</option>
                                <option value="southeast">South-East</option>
                                <option value="southwest">South-West</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Current Status <span class="text-danger">*</span></label>
                            <select class="form-select border-success bg-success-subtle bg-opacity-10 text-success fw-medium" name="status" id="plot_status" required>
                                <option value="available">Available (Default)</option>
                                <option value="booked">Booked</option>
                                <option value="allotted">Allotted</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2" id="savePlotBtn"><i data-lucide="save" style="width:16px;height:16px;"></i> Save Plot</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Select All Checkbox Logic
    const selectAll = document.getElementById('selectAllPlots');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = selectAll.checked);
        });
    }

    // Reset modal on close
    const plotModal = document.getElementById('plotModal');
    plotModal.addEventListener('hidden.bs.modal', function () {
        document.getElementById('plotForm').action = "<?= base_url('admin/plot-management/store') ?>";
        document.getElementById('plotModalLabel').innerText = "Add New Plot / Unit";
        document.getElementById('plotForm').reset();
    });
});

function editPlot(plot) {
    const form = document.getElementById('plotForm');
    form.action = "<?= base_url('admin/plot-management/update') ?>/" + plot.id;
    document.getElementById('plotModalLabel').innerText = "Edit Plot / Unit #" + plot.plot_number;
    
    document.getElementById('plot_project_id').value = plot.project_id;
    document.getElementById('plot_number').value = plot.plot_number;
    document.getElementById('plot_property_type').value = plot.property_type || 'plot';
    document.getElementById('plot_size').value = plot.plot_size;
    document.getElementById('plot_size_unit').value = plot.size_unit;
    document.getElementById('plot_facing').value = plot.facing || '';
    document.getElementById('plot_status').value = plot.status;

    const modal = new bootstrap.Modal(document.getElementById('plotModal'));
    modal.show();
}
</script>

<?= $this->endSection() ?>

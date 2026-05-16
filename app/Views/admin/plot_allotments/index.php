<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Plot Allotments</h1>
            <p class="text-muted small mb-0">Assign plots to booked customers and manage their status.</p>
        </div>
        <div>
            <a href="<?= base_url('admin/plot-allotments/create') ?>" class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold">
                <i data-lucide="plus" width="18" class="me-1"></i> New Allotment
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Total Plots</p>
                <h4 class="fw-bold mb-0 text-primary"><?= $total_plots ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Available Plots</p>
                <h4 class="fw-bold mb-0 text-success"><?= $available_plots ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Allotted Plots</p>
                <h4 class="fw-bold mb-0 text-info"><?= $allotted_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Registered / Sold</p>
                <h4 class="fw-bold mb-0 text-warning"><?= $registered_count ?></h4>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="<?= base_url('admin/plot-allotments') ?>" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Customer</label>
                    <input type="text" name="customer" class="form-control form-control-sm border-light bg-light" placeholder="Name..." value="<?= esc($filters['customer']) ?>">
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Plot No.</label>
                    <input type="text" name="plot_number" class="form-control form-control-sm border-light bg-light" placeholder="Plot #..." value="<?= esc($filters['plot_number']) ?>">
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm border-light bg-light">
                        <option value="">All Status</option>
                        <option value="allotted" <?= $filters['status'] == 'allotted' ? 'selected' : '' ?>>Allotted</option>
                        <option value="registered" <?= $filters['status'] == 'registered' ? 'selected' : '' ?>>Registered</option>
                        <option value="cancelled" <?= $filters['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Project</label>
                    <select name="project_id" class="form-select form-select-sm border-light bg-light">
                        <option value="">All Projects</option>
                        <?php foreach($projects as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= $filters['project_id'] == $p['id'] ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Date Range</label>
                    <input type="text" name="date_range" class="form-control form-control-sm border-light bg-light" placeholder="Select dates..." value="<?= esc($filters['date_range']) ?>">
                </div>
                <div class="col-lg-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-bold">Filter</button>
                    <a href="<?= base_url('admin/plot-allotments') ?>" class="btn btn-light btn-sm border fw-bold text-muted px-3">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Allotments Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Customer</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Project & Plot</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Size & Facing</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Total Price</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Date</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allotments)) : ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No allotment records found.</td></tr>
                    <?php else : ?>
                        <?php foreach ($allotments as $a) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= esc($a['customer_name']) ?></div>
                                    <div class="x-small text-muted"><?= esc($a['customer_phone']) ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-primary"><?= esc($a['project_name']) ?></div>
                                    <div class="x-small text-muted">Plot: <span class="fw-bold text-dark"><?= esc($a['plot_number']) ?></span></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold"><?= esc($a['plot_size']) ?> Sq.Yds</div>
                                    <div class="x-small text-muted"><?= esc($a['facing']) ?> Facing</div>
                                </td>
                                <td class="px-4 py-3 text-end fw-bold text-dark">
                                    ₹<?= number_format($a['total_price'], 2) ?>
                                </td>
                                <td class="px-4 py-3 text-center small text-muted">
                                    <?= date('d M, Y', strtotime($a['allotment_date'])) ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php 
                                        $st_class = [
                                            'allotted' => 'bg-info-subtle text-info-emphasis',
                                            'registered' => 'bg-success-subtle text-success-emphasis',
                                            'cancelled' => 'bg-danger-subtle text-danger-emphasis'
                                        ];
                                        $badge_class = $st_class[$a['booking_status']] ?? 'bg-secondary-subtle text-secondary-emphasis';
                                    ?>
                                    <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2 border x-small">
                                        <?= strtoupper($a['booking_status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border shadow-sm" type="button" data-bs-toggle="dropdown">
                                            <i data-lucide="more-vertical" width="16"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                            <li><a class="dropdown-item rounded-3 py-2 fw-bold text-primary" href="<?= base_url('admin/customers/view/' . $a['customer_id']) ?>"><i data-lucide="eye" width="16" class="me-2"></i> View Details</a></li>
                                            <?php if($a['booking_status'] == 'allotted'): ?>
                                                <li><button class="dropdown-item rounded-3 py-2 text-info fw-bold" data-bs-toggle="modal" data-bs-target="#changePlotModal<?= $a['id'] ?>" onclick="loadPlotsForChange(<?= $a['project_id'] ?>, <?= $a['id'] ?>)"><i data-lucide="refresh-cw" width="16" class="me-2"></i> Change Plot</button></li>
                                                <li><a class="dropdown-item rounded-3 py-2 text-success fw-bold" href="<?= base_url('admin/plot-allotments/update_status/' . $a['id'] . '/registered') ?>"><i data-lucide="check-circle" width="16" class="me-2"></i> Mark Registered</a></li>
                                                <li><a class="dropdown-item rounded-3 py-2 text-danger fw-bold" href="<?= base_url('admin/plot-allotments/update_status/' . $a['id'] . '/cancelled') ?>" onclick="return confirm('Cancel this allotment?')"><i data-lucide="x-circle" width="16" class="me-2"></i> Cancel Allotment</a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>

                                    <!-- Change Plot Modal -->
                                    <div class="modal fade" id="changePlotModal<?= $a['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                                                <form action="<?= base_url('admin/plot-allotments/change_plot/' . $a['id']) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                                                        <h6 class="fw-bold mb-0">Change Plot - <?= esc($a['customer_name']) ?></h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="x-small text-muted fw-bold text-uppercase d-block mb-2">Current Plot: #<?= esc($a['plot_number']) ?> (<?= esc($a['project_name']) ?>)</label>
                                                            <label class="form-label small fw-bold">Select New Plot</label>
                                                            <select name="new_plot_id" class="form-select border-light bg-light" required id="change_plot_select_<?= $a['id'] ?>">
                                                                <option value="">Loading available plots...</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-0">
                                                            <label class="form-label small fw-bold">Revised Total Price (₹)</label>
                                                            <input type="number" name="total_price" class="form-control border-light bg-light fw-bold" value="<?= $a['total_price'] ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0 px-4 pb-4">
                                                        <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold shadow-sm">Confirm Change</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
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

<script>
    function loadPlotsForChange(projectId, allotmentId) {
        const select = document.getElementById('change_plot_select_' + allotmentId);
        fetch('<?= base_url('admin/plot-allotments/get_available_plots') ?>/' + projectId)
            .then(response => response.json())
            .then(data => {
                select.innerHTML = '<option value="">Choose New Plot...</option>';
                data.forEach(plot => {
                    select.innerHTML += `<option value="${plot.id}">Plot #${plot.plot_number} (${plot.plot_size} ${plot.size_unit})</option>`;
                });
            });
    }
</script>

<style>
    .x-small { font-size: 0.75rem; }
    .shadow-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1)!important; }
    .table thead th { font-weight: 700; letter-spacing: 0.5px; }
    .badge { font-weight: 600; }
</style>

<?= $this->endSection() ?>

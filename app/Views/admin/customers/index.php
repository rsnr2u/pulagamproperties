<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Customer Relationship Management</h1>
            <p class="text-muted small mb-0">Manage full lifecycle from booking to registration.</p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Total Customers</p>
                <h4 class="fw-bold mb-0 text-primary"><?= $total_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Booked</p>
                <h4 class="fw-bold mb-0 text-warning"><?= $booked_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Allotted</p>
                <h4 class="fw-bold mb-0 text-info"><?= $allotted_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Registered</p>
                <h4 class="fw-bold mb-0 text-success"><?= $registered_count ?></h4>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="<?= base_url('admin/customers') ?>" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label small fw-bold text-muted mb-1">Search Customer</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-light"><i data-lucide="search" width="14"></i></span>
                        <input type="text" name="search" class="form-control border-light bg-light" placeholder="Name or phone..." value="<?= esc($search ?? '') ?>">
                    </div>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm border-light bg-light">
                        <option value="">All Status</option>
                        <option value="booked" <?= ($status_filter ?? '') == 'booked' ? 'selected' : '' ?>>Booked</option>
                        <option value="allotted" <?= ($status_filter ?? '') == 'allotted' ? 'selected' : '' ?>>Allotted</option>
                        <option value="registered" <?= ($status_filter ?? '') == 'registered' ? 'selected' : '' ?>>Registered</option>
                    </select>
                </div>
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted mb-1">Project</label>
                    <select name="project_id" class="form-select form-select-sm border-light bg-light">
                        <option value="">All Projects</option>
                        <?php foreach($projects as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($project_filter ?? '') == $p['id'] ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-3 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-bold">Apply Filters</button>
                    <a href="<?= base_url('admin/customers') ?>" class="btn btn-light btn-sm border fw-bold text-muted px-3">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Customer Details</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Project & Plot</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Total Price</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Paid Amount</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Balance</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($customers)) : ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No customers found.</td></tr>
                    <?php else : ?>
                        <?php foreach ($customers as $c) : 
                            $balance = ($c['total_price'] ?? 0) - ($c['total_paid'] ?? 0);
                        ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= esc($c['name']) ?></div>
                                    <div class="x-small text-muted"><?= esc($c['phone']) ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <?php if($c['project_name']): ?>
                                        <div class="small fw-bold text-primary"><?= esc($c['project_name']) ?></div>
                                        <div class="x-small text-muted">Plot: <span class="fw-bold text-dark"><?= esc($c['plot_number']) ?></span></div>
                                    <?php else: ?>
                                        <span class="x-small text-muted italic">Not Allotted</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-end fw-bold text-dark small">
                                    ₹<?= number_format($c['total_price'] ?? 0, 2) ?>
                                </td>
                                <td class="px-4 py-3 text-end fw-bold text-success small">
                                    ₹<?= number_format($c['total_paid'] ?? 0, 2) ?>
                                </td>
                                <td class="px-4 py-3 text-end fw-bold <?= $balance > 0 ? 'text-danger' : 'text-success' ?> small">
                                    ₹<?= number_format($balance, 2) ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php 
                                        $st_class = [
                                            'booked' => 'bg-warning-subtle text-warning-emphasis',
                                            'allotted' => 'bg-info-subtle text-info-emphasis',
                                            'registered' => 'bg-success-subtle text-success-emphasis'
                                        ];
                                        $badge_class = $st_class[$c['status']] ?? 'bg-secondary-subtle text-secondary-emphasis';
                                    ?>
                                    <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2 border x-small">
                                        <?= strtoupper($c['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border shadow-sm" type="button" data-bs-toggle="dropdown">
                                            <i data-lucide="more-vertical" width="16"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                            <li><a class="dropdown-item rounded-3 py-2 fw-bold text-primary" href="<?= base_url('admin/customers/view/' . $c['id']) ?>"><i data-lucide="user" width="16" class="me-2"></i> View Profile</a></li>
                                            <?php if($c['status'] == 'booked'): ?>
                                                <li><button class="dropdown-item rounded-3 py-2 text-info fw-bold" data-bs-toggle="modal" data-bs-target="#allotModal<?= $c['id'] ?>"><i data-lucide="map-pin" width="16" class="me-2"></i> Allot Plot</button></li>
                                            <?php endif; ?>
                                            <li><button class="dropdown-item rounded-3 py-2 text-success fw-bold" data-bs-toggle="modal" data-bs-target="#paymentModal<?= $c['id'] ?>"><i data-lucide="plus-circle" width="16" class="me-2"></i> Add Payment</button></li>
                                            <li><hr class="dropdown-divider opacity-50"></li>
                                            <li><a class="dropdown-item rounded-3 py-2 text-danger" href="<?= base_url('admin/customers/delete/' . $c['id']) ?>" onclick="return confirm('Delete Customer?')"><i data-lucide="trash-2" width="16" class="me-2"></i> Delete</a></li>
                                        </ul>
                                    </div>

                                    <!-- Allotment Modal (Simplified) -->
                                    <div class="modal fade" id="allotModal<?= $c['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                                                <form action="<?= base_url('admin/customers/allot_plot/' . $c['id']) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header border-0 pb-0">
                                                        <h6 class="fw-bold">Allot Plot - <?= esc($c['name']) ?></h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Select Project</label>
                                                            <select name="project_id" class="form-select border-light bg-light" required id="project_select_<?= $c['id'] ?>" onchange="loadPlots(this.value, <?= $c['id'] ?>)">
                                                                <option value="">Choose Project...</option>
                                                                <?php foreach($projects as $p): ?>
                                                                    <option value="<?= $p['id'] ?>"><?= esc($p['title']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label small fw-bold">Select Plot</label>
                                                            <select name="plot_id" class="form-select border-light bg-light" required id="plot_select_<?= $c['id'] ?>">
                                                                <option value="">Choose Plot...</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-0">
                                                            <label class="form-label small fw-bold">Total Final Price (₹)</label>
                                                            <input type="number" name="total_price" class="form-control border-light bg-light fw-bold text-primary" required placeholder="0.00">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">Confirm Allotment</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Quick Payment Modal -->
                                    <div class="modal fade" id="paymentModal<?= $c['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                                                <form action="<?= base_url('admin/customers/add_payment/' . $c['id']) ?>" method="POST">
                                                    <?= csrf_field() ?>
                                                    <div class="modal-header border-0 pb-0">
                                                        <h6 class="fw-bold">Add Payment - <?= esc($c['name']) ?></h6>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label small fw-bold">Amount (₹)</label>
                                                                <input type="number" name="amount" class="form-control border-light bg-light fw-bold" required placeholder="0.00">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label small fw-bold">Date</label>
                                                                <input type="date" name="payment_date" class="form-control border-light bg-light" required value="<?= date('Y-m-d') ?>">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label small fw-bold">Payment Mode</label>
                                                                <select name="payment_mode" class="form-select border-light bg-light" required>
                                                                    <option value="Cash">Cash</option>
                                                                    <option value="UPI">UPI</option>
                                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                                    <option value="Cheque">Cheque</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label small fw-bold">Reference ID</label>
                                                                <input type="text" name="reference_id" class="form-control border-light bg-light" placeholder="TXN/Cheque No">
                                                            </div>
                                                            <div class="col-12">
                                                                <label class="form-label small fw-bold">Notes</label>
                                                                <textarea name="notes" class="form-control border-light bg-light" rows="2"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-0 pt-0">
                                                        <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-success rounded-3 px-4 fw-bold shadow-sm">Save Payment</button>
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
    function loadPlots(projectId, customerId) {
        if (!projectId) return;
        const plotSelect = document.getElementById('plot_select_' + customerId);
        plotSelect.innerHTML = '<option value="">Loading...</option>';

        fetch('<?= base_url('admin/customers/get_available_plots') ?>/' + projectId)
            .then(response => response.json())
            .then(data => {
                plotSelect.innerHTML = '<option value="">Choose Plot...</option>';
                data.forEach(plot => {
                    plotSelect.innerHTML += `<option value="${plot.id}">${plot.plot_number} (${plot.plot_size} ${plot.size_unit})</option>`;
                });
            });
    }
</script>

<style>
    .x-small { font-size: 0.75rem; }
    .shadow-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1)!important; }
    .table thead th { font-weight: 700; letter-spacing: 0.5px; }
    .badge { font-weight: 600; }
    .italic { font-style: italic; }
</style>

<?= $this->endSection() ?>

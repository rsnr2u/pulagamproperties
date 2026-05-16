<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Bookings</h1>
            <p class="text-muted small mb-0">Manage token payments and convert leads to customers.</p>
        </div>
        <div>
            <a href="<?= base_url('admin/enquiries') ?>" class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold">
                <i data-lucide="plus" width="18" class="me-1"></i> Add Booking
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-primary border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Total Bookings</p>
                <h4 class="fw-bold mb-0 text-primary"><?= $total_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Today Bookings</p>
                <h4 class="fw-bold mb-0 text-warning"><?= $today_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Converted</p>
                <h4 class="fw-bold mb-0 text-success"><?= $converted_count ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4 shadow-hover">
                <p class="small text-muted mb-1 fw-bold text-uppercase">Pending Conversion</p>
                <h4 class="fw-bold mb-0 text-info"><?= $pending_count ?></h4>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="<?= base_url('admin/bookings') ?>" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label small fw-bold text-muted mb-1">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm border-light bg-light" placeholder="Lead name or phone..." value="<?= esc($search ?? '') ?>">
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm border-light bg-light">
                        <option value="">All Status</option>
                        <option value="pending" <?= ($status_filter ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="converted" <?= ($status_filter ?? '') == 'converted' ? 'selected' : '' ?>>Converted</option>
                        <option value="cancelled" <?= ($status_filter ?? '') == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm border-light bg-light" value="<?= esc($fromDate ?? '') ?>">
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm border-light bg-light" value="<?= esc($toDate ?? '') ?>">
                </div>
                <div class="col-lg-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-bold">Filter</button>
                    <a href="<?= base_url('admin/bookings') ?>" class="btn btn-light btn-sm border fw-bold text-muted">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Lead Details</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Project</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Amount Paid</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Payment</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Date</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Assigned To</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)) : ?>
                        <tr><td colspan="8" class="text-center py-5 text-muted">No bookings found matching filters.</td></tr>
                    <?php else : ?>
                        <?php foreach ($bookings as $b) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= esc($b['lead_name']) ?></div>
                                    <div class="x-small text-muted"><?= esc($b['lead_phone']) ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-muted"><?= esc($b['project_name'] ?: 'General') ?></div>
                                </td>
                                <td class="px-4 py-3 text-center fw-bold text-primary">
                                    ₹<?= number_format($b['booking_amount'], 2) ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="small fw-bold"><?= esc($b['payment_mode']) ?></div>
                                    <div class="x-small text-muted"><?= esc($b['reference_id'] ?: 'N/A') ?></div>
                                </td>
                                <td class="px-4 py-3 text-center small text-muted">
                                    <?= date('d M, Y', strtotime($b['booking_date'])) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-dark"><?= esc($b['assigned_name'] ?: 'System') ?></div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <?php 
                                        $st_class = [
                                            'pending' => 'bg-warning-subtle text-warning-emphasis',
                                            'converted' => 'bg-success-subtle text-success-emphasis',
                                            'cancelled' => 'bg-danger-subtle text-danger-emphasis'
                                        ];
                                        $badge_class = $st_class[$b['status']] ?? 'bg-secondary-subtle text-secondary-emphasis';
                                    ?>
                                    <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2 border x-small">
                                        <?= strtoupper($b['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border shadow-sm" type="button" data-bs-toggle="dropdown">
                                            <i data-lucide="more-vertical" width="16"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                            <?php if($b['status'] == 'pending'): ?>
                                                <li><a class="dropdown-item rounded-3 py-2 fw-bold text-success" href="<?= base_url('admin/bookings/convert/' . $b['id']) ?>"><i data-lucide="user-plus" width="16" class="me-2"></i> Convert to Customer</a></li>
                                                <li><a class="dropdown-item rounded-3 py-2 text-danger" href="<?= base_url('admin/bookings/cancel/' . $b['id']) ?>" onclick="return confirm('Cancel this booking?')"><i data-lucide="x-circle" width="16" class="me-2"></i> Cancel Booking</a></li>
                                            <?php elseif($b['status'] == 'converted' && $b['linked_customer_id']): ?>
                                                <li><a class="dropdown-item rounded-3 py-2 fw-bold text-primary" href="<?= base_url('admin/customers/view/' . $b['linked_customer_id']) ?>"><i data-lucide="user" width="16" class="me-2"></i> View Customer</a></li>
                                            <?php endif; ?>
                                            <li><hr class="dropdown-divider opacity-50"></li>
                                            <li><button class="dropdown-item rounded-3 py-2" data-bs-toggle="modal" data-bs-target="#viewBookingModal<?= $b['id'] ?>"><i data-lucide="eye" width="16" class="me-2 text-muted"></i> View Details</button></li>
                                        </ul>
                                    </div>

                                    <!-- View Booking Modal (Simple) -->
                                    <div class="modal fade" id="viewBookingModal<?= $b['id'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow-lg rounded-4 text-start">
                                                <div class="modal-header border-0 pb-0">
                                                    <h6 class="fw-bold">Booking Details - <?= esc($b['lead_name']) ?></h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="row g-3">
                                                        <div class="col-6">
                                                            <label class="x-small text-muted fw-bold text-uppercase">Amount</label>
                                                            <div class="fw-bold h5">₹<?= number_format($b['booking_amount'], 2) ?></div>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="x-small text-muted fw-bold text-uppercase">Payment Mode</label>
                                                            <div class="fw-bold"><?= esc($b['payment_mode']) ?></div>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="x-small text-muted fw-bold text-uppercase">Reference ID</label>
                                                            <div class="p-2 bg-light rounded small"><?= esc($b['reference_id'] ?: 'N/A') ?></div>
                                                        </div>
                                                        <div class="col-12">
                                                            <label class="x-small text-muted fw-bold text-uppercase">Notes</label>
                                                            <div class="small text-muted"><?= nl2br(esc($b['notes'] ?: 'No notes provided.')) ?></div>
                                                        </div>
                                                    </div>
                                                </div>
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

<style>
    .x-small { font-size: 0.75rem; }
    .shadow-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1)!important; }
    .table thead th { font-weight: 700; letter-spacing: 0.5px; }
    .badge { font-weight: 600; }
</style>

<?= $this->endSection() ?>

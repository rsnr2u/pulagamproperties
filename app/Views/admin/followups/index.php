<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Sales Action Dashboard</h1>
            <p class="text-muted small mb-0">Manage daily follow-ups and convert leads faster.</p>
        </div>
        <div>
            <button class="btn btn-primary rounded-3 px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#addFollowupModal">
                <i data-lucide="plus" width="18" class="me-1"></i> New Follow-up
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-warning border-4 shadow-hover">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-2 rounded-3 text-warning">
                        <i data-lucide="calendar" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold text-uppercase">Today's Tasks</p>
                        <h4 class="fw-bold mb-0 text-dark"><?= $today_count ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-danger border-4 shadow-hover">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 p-2 rounded-3 text-danger">
                        <i data-lucide="alert-circle" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold text-uppercase">Overdue</p>
                        <h4 class="fw-bold mb-0 text-danger"><?= $overdue_count ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-info border-4 shadow-hover">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-info bg-opacity-10 p-2 rounded-3 text-info">
                        <i data-lucide="clock" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold text-uppercase">Upcoming</p>
                        <h4 class="fw-bold mb-0 text-info"><?= $upcoming_count ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-success border-4 shadow-hover">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-2 rounded-3 text-success">
                        <i data-lucide="check-circle" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold text-uppercase">Done Today</p>
                        <h4 class="fw-bold mb-0 text-success"><?= $completed_today_count ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form action="<?= base_url('admin/followups') ?>" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted mb-1">Search Client</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0"><i data-lucide="search" width="14"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-0" placeholder="Name or Phone..." value="<?= esc($search ?? '') ?>">
                    </div>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Status</label>
                    <select name="status" class="form-select form-select-sm bg-light border-0">
                        <option value="pending" <?= ($status_filter ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="completed" <?= ($status_filter ?? '') == 'completed' ? 'selected' : '' ?>>Completed</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Priority</label>
                    <select name="priority" class="form-select form-select-sm bg-light border-0">
                        <option value="">All Priorities</option>
                        <option value="hot" <?= ($priority_filter ?? '') == 'hot' ? 'selected' : '' ?>>Hot</option>
                        <option value="warm" <?= ($priority_filter ?? '') == 'warm' ? 'selected' : '' ?>>Warm</option>
                        <option value="cold" <?= ($priority_filter ?? '') == 'cold' ? 'selected' : '' ?>>Cold</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Assigned Sales</label>
                    <select name="assigned_to" class="form-select form-select-sm bg-light border-0">
                        <option value="">All Users</option>
                        <?php foreach($sales_users as $user): ?>
                            <option value="<?= $user['id'] ?>" <?= ($assigned_filter ?? '') == $user['id'] ? 'selected' : '' ?>><?= esc($user['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label class="form-label small fw-bold text-muted mb-1">Date Range</label>
                    <input type="date" name="date_range" class="form-control form-control-sm bg-light border-0" value="<?= esc($date_range ?? '') ?>">
                </div>
                <div class="col-lg-1 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1"><i data-lucide="filter" width="16"></i></button>
                    <a href="<?= base_url('admin/followups') ?>" class="btn btn-light btn-sm border"><i data-lucide="refresh-cw" width="16"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Follow-ups Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Client</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Project</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0">Assigned To</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Next Follow-up</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Priority</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase x-small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($followups)) : ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No actions pending for these filters.</td></tr>
                    <?php else : ?>
                        <?php foreach ($followups as $f) : ?>
                            <?php 
                                $isToday = $f['follow_up_date'] == date('Y-m-d');
                                $isOverdue = $f['follow_up_date'] < date('Y-m-d') && $f['status'] == 'pending';
                                $p_color = ($f['lead_priority'] == 'hot') ? 'danger' : (($f['lead_priority'] == 'warm') ? 'warning text-dark' : 'secondary');
                            ?>
                            <tr class="<?= $isToday ? 'bg-warning bg-opacity-5' : ($isOverdue ? 'bg-danger bg-opacity-5' : '') ?>">
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark mb-1"><?= esc($f['customer_name']) ?></div>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="tel:<?= esc($f['customer_phone']) ?>" class="x-small text-primary text-decoration-none fw-bold">
                                            <i data-lucide="phone" width="12" class="me-1"></i> <?= esc($f['customer_phone']) ?>
                                        </a>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $f['customer_phone']) ?>" target="_blank" class="text-success">
                                            <i data-lucide="message-circle" width="12"></i>
                                        </a>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-muted"><?= esc($f['project_name'] ?: 'General Inquiry') ?></div>
                                    <div class="x-small text-muted opacity-75">Main Project Site</div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-dark"><?= esc($f['assigned_name'] ?: 'Unassigned') ?></div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="fw-bold small <?= $isOverdue ? 'text-danger' : ($isToday ? 'text-warning' : 'text-dark') ?>">
                                        <?= date('d M, Y', strtotime($f['follow_up_date'])) ?>
                                    </div>
                                    <?php if($isToday): ?><span class="badge bg-warning text-dark x-small py-0">TODAY</span><?php endif; ?>
                                    <?php if($isOverdue): ?><span class="badge bg-danger x-small py-0">OVERDUE</span><?php endif; ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="badge bg-<?= $p_color ?> bg-opacity-10 text-<?= $p_color ?> border border-<?= $p_color ?> border-opacity-25 px-3 py-1 rounded-pill x-small">
                                        <?= strtoupper($f['lead_priority'] ?: 'COLD') ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="badge rounded-pill <?= $f['status'] == 'pending' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-success-subtle text-success-emphasis' ?> px-3 py-2 border x-small">
                                        <?= strtoupper($f['status']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-flex justify-content-end gap-1">
                                        <?php if($f['status'] == 'pending'): ?>
                                            <a href="<?= base_url('admin/followups/complete/' . $f['id']) ?>" class="btn btn-sm btn-success rounded-3 py-1 px-2 shadow-sm" title="Mark Done">
                                                <i data-lucide="check" width="14"></i>
                                            </a>
                                            <button class="btn btn-sm btn-light border rounded-3 py-1 px-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#rescheduleModal<?= $f['id'] ?>" title="Reschedule">
                                                <i data-lucide="calendar" width="14"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn btn-sm btn-light border rounded-3 py-1 px-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#noteModal<?= $f['id'] ?>" title="Add Note">
                                            <i data-lucide="file-text" width="14"></i>
                                        </button>
                                        <a href="<?= base_url('admin/enquiries/view/' . $f['enquiry_id']) ?>" class="btn btn-sm btn-light border rounded-3 py-1 px-2 shadow-sm" title="View Lead">
                                            <i data-lucide="eye" width="14"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>

                            <!-- Reschedule Modal -->
                            <div class="modal fade" id="rescheduleModal<?= $f['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold">Reschedule Interaction</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?= base_url('admin/followups/reschedule/' . $f['id']) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="modal-body p-3">
                                                <label class="form-label small fw-bold">New Date</label>
                                                <input type="date" name="follow_up_date" class="form-control" required value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                                            </div>
                                            <div class="modal-footer border-0 p-3 pt-0">
                                                <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold shadow-sm">Save New Date</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Note Modal -->
                            <div class="modal fade" id="noteModal<?= $f['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header border-0 pb-0">
                                            <h6 class="fw-bold">Add Interaction Note</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="<?= base_url('admin/followups/add-note/' . $f['id']) ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <div class="modal-body p-3">
                                                <div class="bg-light p-2 rounded-3 small text-muted mb-3 italic">
                                                    "<?= esc($f['notes']) ?>"
                                                </div>
                                                <textarea name="note" class="form-control" rows="3" placeholder="What happened in the last call?" required></textarea>
                                            </div>
                                            <div class="modal-footer border-0 p-3 pt-0">
                                                <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold shadow-sm">Append Note</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Global Add Followup Modal -->
<div class="modal fade" id="addFollowupModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-primary">Schedule New Follow-up</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/followups/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Link to Enquiry</label>
                        <select name="enquiry_id" class="form-select" required>
                            <option value="">-- Select Lead --</option>
                            <!-- This would be populated dynamically in a real app, adding dummy for UI -->
                            <option value="1">John Doe - Project X</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Customer ID</label>
                            <input type="number" name="customer_id" class="form-control" required placeholder="Ex: 101">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold">Date</label>
                            <input type="date" name="follow_up_date" class="form-control" required value="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Initial Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Agenda for this follow-up..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4 shadow-sm">Create Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    .shadow-hover:hover { transform: translateY(-3px); transition: all 0.3s ease; box-shadow: 0 .5rem 1.5rem rgba(0,0,0,.1)!important; cursor: pointer; }
    .italic { font-style: italic; }
    .table thead th { font-weight: 700; letter-spacing: 0.5px; }
    .badge { font-weight: 600; }
    .btn-sm i { vertical-align: middle; }
    .card { transition: all 0.3s ease; }
</style>

<?= $this->endSection() ?>

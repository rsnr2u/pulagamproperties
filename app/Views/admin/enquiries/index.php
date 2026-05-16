<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Customer Enquiries</h1>
            <p class="text-muted small mb-0">View and manage messages from website visitors</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#addEnquiryModal">
                <i data-lucide="plus" width="16" class="me-1"></i> Add Enquiry
            </button>
            <div class="dropdown">
                <button class="btn btn-outline-primary btn-sm rounded-pill px-3 dropdown-toggle fw-bold shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i data-lucide="download" width="16" class="me-1"></i> Export Leads
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/enquiries/export/csv') . '?' . $_SERVER['QUERY_STRING'] ?>"><i data-lucide="file-text" class="me-2 text-info" width="16"></i> Export to CSV</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/enquiries/export/xlsx') . '?' . $_SERVER['QUERY_STRING'] ?>"><i data-lucide="file-spreadsheet" class="me-2 text-success" width="16"></i> Export to Excel (.xlsx)</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('admin/enquiries/export/vcf') . '?' . $_SERVER['QUERY_STRING'] ?>"><i data-lucide="contact" class="me-2 text-warning" width="16"></i> Export to vCard (.vcf)</a></li>
                </ul>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
            <i data-lucide="check-circle" class="me-2" width="20"></i>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
            <ul class="mb-0 small">
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
            <form action="<?= base_url('admin/enquiries') ?>" method="GET" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label class="form-label small fw-bold text-muted mb-1">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm border-light bg-light" placeholder="Name, Phone, Email, Subject..." value="<?= esc($search ?? '') ?>">
                </div>
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted mb-1">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm border-light bg-light" value="<?= esc($fromDate ?? '') ?>">
                </div>
                <div class="col-lg-3">
                    <label class="form-label small fw-bold text-muted mb-1">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm border-light bg-light" value="<?= esc($toDate ?? '') ?>">
                </div>
                <div class="col-lg-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1 fw-bold"><i data-lucide="search" width="14" class="me-1"></i> Search</button>
                    <a href="<?= base_url('admin/enquiries') ?>" class="btn btn-light btn-sm border fw-bold text-muted"><i data-lucide="refresh-cw" width="14"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Enquiries Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0" style="width: 20%;">Client Details</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0" style="width: 15%;">Project / Priority</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0" style="width: 15%;">Source</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Message</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-center" style="width: 15%;">Date</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-end" style="width: 10%;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enquiries)) : ?>
                        <tr><td colspan="5" class="text-center py-5 text-muted">No enquiries found.</td></tr>
                    <?php else : ?>
                        <?php foreach ($enquiries as $e) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark mb-1"><?= esc($e['name']) ?></div>
                                    <div class="x-small text-muted mb-1">
                                        <i data-lucide="phone" width="12" class="me-1"></i> <?= esc($e['phone']) ?>
                                    </div>
                                    <div class="x-small text-muted">
                                        <i data-lucide="mail" width="12" class="me-1"></i> <?= esc($e['email']) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 mb-1 d-block" style="width: fit-content;">
                                        <?= esc($e['subject'] ?: 'General Inquiry') ?>
                                    </span>
                                    <?php 
                                        $type = $e['lead_type'] ?? 'cold';
                                        if ($type === 'hot') : 
                                    ?>
                                        <span class="badge bg-danger rounded-pill x-small"><i data-lucide="flame" width="10" class="me-1"></i> HOT LEAD</span>
                                    <?php elseif ($type === 'warm') : ?>
                                        <span class="badge bg-warning text-dark rounded-pill x-small">WARM LEAD</span>
                                    <?php else : ?>
                                        <span class="badge bg-info rounded-pill x-small">COLD LEAD</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small fw-bold text-dark text-capitalize">
                                        <?php 
                                            $source = $e['lead_source'] ?? 'website';
                                            $icon = 'globe';
                                            if ($source === 'walk_in') $icon = 'user-check';
                                            if ($source === 'social_media') $icon = 'share-2';
                                            if ($source === 'google') $icon = 'search';
                                            if ($source === 'referral') $icon = 'users';
                                        ?>
                                        <i data-lucide="<?= $icon ?>" width="14" class="me-1 text-muted"></i>
                                        <?= str_replace('_', ' ', $source) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small text-muted text-wrap" style="max-width: 400px; min-width: 200px;">
                                        <?= nl2br(esc($e['message'])) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="small fw-bold text-dark"><?= date('d M, Y', strtotime($e['created_at'])) ?></div>
                                    <div class="x-small text-muted"><?= date('h:i A', strtotime($e['created_at'])) ?></div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="<?= base_url('admin/enquiries/delete/'.$e['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger border-0 rounded-circle shadow-sm" 
                                       onclick="return confirm('Are you sure you want to delete this enquiry?')"
                                       title="Delete">
                                        <i data-lucide="trash-2" width="16"></i>
                                    </a>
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
    .table-hover tbody tr:hover { background-color: rgba(var(--bs-primary-rgb), 0.02); }
</style>

<!-- Add Enquiry Modal -->
<div class="modal fade" id="addEnquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 p-4 pb-0">
                <h5 class="fw-bold mb-0 text-primary">Manual Lead Entry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('admin/enquiries/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary small">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control bg-light border-0" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control bg-light border-0" placeholder="e.g. 9876543210" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Email Address</label>
                            <input type="email" name="email" class="form-control bg-light border-0" placeholder="e.g. john@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Subject / Project Interest</label>
                            <input type="text" name="subject" class="form-control bg-light border-0" placeholder="e.g. Residential Plot Enquiry">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Lead Type</label>
                            <select name="lead_type" class="form-select bg-light border-0">
                                <option value="cold">Cold Lead</option>
                                <option value="warm">Warm Lead</option>
                                <option value="hot">Hot Lead 🔥</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Lead Source</label>
                            <select name="lead_source" class="form-select bg-light border-0">
                                <option value="walk_in">Walk-in</option>
                                <option value="social_media">Social Media</option>
                                <option value="google">Google Search</option>
                                <option value="website">Website Inquiry</option>
                                <option value="referral">Referral</option>
                                <option value="other">Other Source</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary small">Message / Requirements <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control bg-light border-0" rows="4" placeholder="Enter enquiry details..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 p-4 pt-0 justify-content-between">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">Save Enquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

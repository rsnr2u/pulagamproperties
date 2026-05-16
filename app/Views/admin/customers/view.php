<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-2">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item small"><a href="<?= base_url('admin/customers') ?>">Customers</a></li>
                    <li class="breadcrumb-item active small" aria-current="page"><?= esc($customer['name']) ?></li>
                </ol>
            </nav>
            <div class="d-flex align-items-center gap-3">
                <h1 class="h3 fw-bold text-primary mb-0"><?= esc($customer['name']) ?></h1>
                <?php 
                    $st_class = [
                        'booked' => 'bg-warning-subtle text-warning-emphasis',
                        'allotted' => 'bg-info-subtle text-info-emphasis',
                        'registered' => 'bg-success-subtle text-success-emphasis'
                    ];
                    $badge_class = $st_class[$customer['status']] ?? 'bg-secondary-subtle text-secondary-emphasis';
                ?>
                <span class="badge rounded-pill <?= $badge_class ?> px-3 py-2 border small">
                    <?= strtoupper($customer['status']) ?>
                </span>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="tel:<?= esc($customer['phone']) ?>" class="btn btn-outline-primary fw-bold rounded-3 px-4">
                <i data-lucide="phone" width="18" class="me-1"></i> Call
            </a>
            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $customer['phone']) ?>" target="_blank" class="btn btn-outline-success fw-bold rounded-3 px-4">
                <i data-lucide="message-circle" width="18" class="me-1"></i> WhatsApp
            </a>
            <button class="btn btn-primary fw-bold rounded-3 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#paymentModal">
                <i data-lucide="plus" width="18" class="me-1"></i> Add Payment
            </button>
        </div>
    </div>

    <div class="row g-4">
        <!-- Sidebar: Info & Plot -->
        <div class="col-lg-4">
            <!-- SECTION 1: CUSTOMER INFO -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0">Customer Information</h6>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Full Name</label>
                        <div class="fw-bold text-dark"><?= esc($customer['name']) ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Phone Number</label>
                        <div class="fw-bold text-dark"><?= esc($customer['phone']) ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Email Address</label>
                        <div class="fw-bold text-dark"><?= esc($customer['email'] ?: 'Not Provided') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Home Address</label>
                        <div class="small text-muted"><?= esc($customer['address'] ?: 'Not Provided') ?></div>
                    </div>
                    <div class="mb-0">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Source</label>
                        <div class="small fw-bold text-secondary"><?= esc($customer['source'] ?: 'Manual') ?></div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: PLOT ALLOTMENT -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Plot Allotment</h6>
                    <?php if(!$allotment): ?>
                        <button class="btn btn-sm btn-link text-primary fw-bold p-0 text-decoration-none" data-bs-toggle="modal" data-bs-target="#allotModal">+ Allot Plot</button>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <?php if($allotment): ?>
                        <div class="mb-3">
                            <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Project Name</label>
                            <div class="fw-bold text-primary h6 mb-0"><?= esc($allotment['project_title']) ?></div>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Plot No.</label>
                                <div class="fw-bold text-dark">#<?= esc($allotment['plot_number']) ?></div>
                            </div>
                            <div class="col-6">
                                <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Size</label>
                                <div class="fw-bold text-dark"><?= esc($allotment['plot_size']) ?> Sq.Yds</div>
                            </div>
                            <div class="col-6">
                                <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Facing</label>
                                <div class="fw-bold text-dark"><?= esc($allotment['facing']) ?></div>
                            </div>
                            <div class="col-6">
                                <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Allotted On</label>
                                <div class="small text-muted"><?= date('d M, Y', strtotime($allotment['allotment_date'])) ?></div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i data-lucide="map" width="40" class="text-muted opacity-25 mb-2"></i>
                            <p class="small text-muted">No plot allotted to this customer yet.</p>
                            <button class="btn btn-sm btn-outline-primary fw-bold rounded-3" data-bs-toggle="modal" data-bs-target="#allotModal">Allot Plot Now</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content: Financials & History -->
        <div class="col-lg-8">
            <!-- SECTION 3: PAYMENT SUMMARY -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="row text-center g-4">
                        <div class="col-md-4 border-end">
                            <p class="x-small text-muted fw-bold text-uppercase mb-1">Total Final Price</p>
                            <h4 class="fw-bold mb-0">₹<?= number_format($allotment['total_price'] ?? 0, 2) ?></h4>
                        </div>
                        <div class="col-md-4 border-end">
                            <p class="x-small text-muted fw-bold text-uppercase mb-1">Total Paid</p>
                            <h4 class="fw-bold mb-0 text-success">₹<?= number_format($total_paid, 2) ?></h4>
                        </div>
                        <div class="col-md-4">
                            <p class="x-small text-muted fw-bold text-uppercase mb-1">Outstanding Balance</p>
                            <?php $balance = ($allotment['total_price'] ?? 0) - $total_paid; ?>
                            <h4 class="fw-bold mb-0 <?= $balance > 0 ? 'text-danger' : 'text-success' ?>">₹<?= number_format($balance, 2) ?></h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs for History, Documents, Timeline -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white p-0 border-bottom">
                    <ul class="nav nav-pills nav-fill px-2 py-2" id="customerTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold small rounded-3" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment" type="button" role="tab">Payment History</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold small rounded-3" id="docs-tab" data-bs-toggle="tab" data-bs-target="#docs" type="button" role="tab">Documents</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold small rounded-3" id="timeline-tab" data-bs-toggle="tab" data-bs-target="#timeline" type="button" role="tab">Timeline</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="customerTabsContent">
                        <!-- SECTION 4: PAYMENT HISTORY -->
                        <div class="tab-pane fade show active" id="payment" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="px-4 py-3 x-small fw-bold text-muted border-0">Date</th>
                                            <th class="px-4 py-3 x-small fw-bold text-muted border-0">Amount</th>
                                            <th class="px-4 py-3 x-small fw-bold text-muted border-0">Mode</th>
                                            <th class="px-4 py-3 x-small fw-bold text-muted border-0">Reference</th>
                                            <th class="px-4 py-3 x-small fw-bold text-muted border-0">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(empty($payments)): ?>
                                            <tr><td colspan="5" class="text-center py-5 text-muted">No payment records found.</td></tr>
                                        <?php else: ?>
                                            <?php foreach($payments as $pm): ?>
                                                <tr>
                                                    <td class="px-4 py-3 small"><?= date('d M, Y', strtotime($pm['payment_date'])) ?></td>
                                                    <td class="px-4 py-3 fw-bold text-success">₹<?= number_format($pm['amount'], 2) ?></td>
                                                    <td class="px-4 py-3 small fw-bold"><?= esc($pm['payment_mode']) ?></td>
                                                    <td class="px-4 py-3 small text-muted"><?= esc($pm['reference_id'] ?: 'N/A') ?></td>
                                                    <td class="px-4 py-3 x-small text-muted"><?= esc($pm['notes']) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- SECTION 5: DOCUMENTS -->
                        <div class="tab-pane fade" id="docs" role="tabpanel">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h6 class="fw-bold mb-0">Uploaded Documents</h6>
                                    <button class="btn btn-sm btn-primary fw-bold px-3 rounded-3" data-bs-toggle="modal" data-bs-target="#uploadDocModal">
                                        <i data-lucide="upload" width="14" class="me-1"></i> Upload
                                    </button>
                                </div>
                                <div class="row g-3">
                                    <?php if(empty($documents)): ?>
                                        <div class="col-12 text-center py-5 text-muted">No documents uploaded.</div>
                                    <?php else: ?>
                                        <?php foreach($documents as $doc): ?>
                                            <div class="col-md-6">
                                                <div class="d-flex align-items-center p-3 border rounded-4 bg-light shadow-sm-hover">
                                                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-3 me-3">
                                                        <i data-lucide="file-text"></i>
                                                    </div>
                                                    <div class="flex-grow-1 overflow-hidden">
                                                        <div class="fw-bold text-truncate small mb-0"><?= esc($doc['title']) ?></div>
                                                        <div class="x-small text-muted"><?= date('d M, Y', strtotime($doc['created_at'])) ?></div>
                                                    </div>
                                                    <a href="<?= base_url('uploads/documents/' . $doc['file_path']) ?>" target="_blank" class="btn btn-sm btn-light border rounded-circle ms-2">
                                                        <i data-lucide="download" width="14"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 6: TIMELINE (Simplified) -->
                        <div class="tab-pane fade" id="timeline" role="tabpanel">
                            <div class="p-4">
                                <div class="timeline-container position-relative ps-4">
                                    <div class="timeline-line position-absolute h-100 bg-light border-start border-2 start-0 ms-2"></div>
                                    
                                    <!-- Status Update Sample -->
                                    <div class="timeline-item position-relative mb-4">
                                        <div class="timeline-dot position-absolute bg-primary rounded-circle start-0 translate-middle-x ms-n2 border border-white border-3" style="width: 14px; height: 14px; margin-left: -14px; top: 10px;"></div>
                                        <div class="fw-bold small mb-1">Status Updated to <?= strtoupper($customer['status']) ?></div>
                                        <div class="x-small text-muted mb-2"><?= date('d M, Y H:i') ?></div>
                                        <div class="p-3 bg-light rounded-4 small border">The customer record has been successfully managed and reached its current status.</div>
                                    </div>

                                    <!-- Payment Sample -->
                                    <?php if(!empty($payments)): ?>
                                        <div class="timeline-item position-relative mb-4">
                                            <div class="timeline-dot position-absolute bg-success rounded-circle start-0 translate-middle-x ms-n2 border border-white border-3" style="width: 14px; height: 14px; margin-left: -14px; top: 10px;"></div>
                                            <div class="fw-bold small mb-1">New Payment Recorded</div>
                                            <div class="x-small text-muted mb-2"><?= date('d M, Y', strtotime($payments[0]['payment_date'])) ?></div>
                                            <div class="p-3 bg-success bg-opacity-5 rounded-4 small border border-success border-opacity-10 text-success">A payment of ₹<?= number_format($payments[0]['amount'], 2) ?> was received via <?= esc($payments[0]['payment_mode']) ?>.</div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Allotment Modal -->
<div class="modal fade" id="allotModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/customers/allot_plot/' . $customer['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h6 class="fw-bold mb-0">Allot Plot to <?= esc($customer['name']) ?></h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Project</label>
                        <select name="project_id" class="form-select border-light bg-light" required onchange="loadPlotsView(this.value)">
                            <option value="">Choose Project...</option>
                            <?php foreach($projects as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Available Plot</label>
                        <select name="plot_id" class="form-select border-light bg-light" required id="plot_select_view">
                            <option value="">Choose Plot...</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Total Agreed Price (₹)</label>
                        <input type="number" name="total_price" class="form-control border-light bg-light fw-bold text-primary" required placeholder="Ex: 1500000">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold shadow-sm">Confirm & Allot</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/customers/add_payment/' . $customer['id']) ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h6 class="fw-bold mb-0">Record Payment - <?= esc($customer['name']) ?></h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Amount (₹)</label>
                            <input type="number" name="amount" class="form-control border-light bg-light fw-bold text-success" required placeholder="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Payment Date</label>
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
                            <textarea name="notes" class="form-control border-light bg-light" rows="2" placeholder="Mention part payment or balance details..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success rounded-3 px-4 fw-bold shadow-sm">Save Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Upload Doc Modal -->
<div class="modal fade" id="uploadDocModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/customers/upload_document/' . $customer['id']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h6 class="fw-bold mb-0">Upload Document</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Document Title</label>
                        <input type="text" name="title" class="form-control border-light bg-light" required placeholder="Ex: Sale Agreement / ID Proof">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Select File</label>
                        <input type="file" name="document" class="form-control border-light bg-light" required>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-light rounded-3 px-4 fw-bold border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold">Upload File</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function loadPlotsView(projectId) {
        if (!projectId) return;
        const plotSelect = document.getElementById('plot_select_view');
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
    .x-small { font-size: 0.7rem; }
    .nav-pills .nav-link.active { background-color: #153059 !important; }
    .nav-pills .nav-link { color: #6c757d; }
    .shadow-sm-hover:hover { box-shadow: 0 .25rem .75rem rgba(0,0,0,.05)!important; transition: all 0.2s ease; }
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; line-height: 1; vertical-align: middle; }
</style>

<?= $this->endSection() ?>

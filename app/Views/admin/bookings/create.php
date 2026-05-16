<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container py-2">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item small"><a href="<?= base_url('admin/enquiries') ?>">Enquiries</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">New Booking</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold text-primary mb-1">Create Booking</h1>
            <p class="text-muted small mb-0">Record token payment and convert lead to customer.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Section 1: Lead Details (Read-only) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold mb-0">Lead Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary fw-bold rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; font-size: 1.5rem;">
                            <?= strtoupper(substr($enquiry['name'], 0, 1)) ?>
                        </div>
                        <h5 class="fw-bold mb-1"><?= esc($enquiry['name']) ?></h5>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill small"><?= strtoupper($enquiry['status']) ?></span>
                    </div>

                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Phone Number</label>
                        <a href="tel:<?= esc($enquiry['phone']) ?>" class="fw-bold text-dark text-decoration-none h6"><?= esc($enquiry['phone']) ?></a>
                    </div>

                    <div class="mb-3">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Project Interest</label>
                        <div class="fw-bold text-primary"><?= esc($enquiry['subject'] ?: 'General') ?></div>
                    </div>

                    <div class="mb-4">
                        <label class="x-small text-muted fw-bold text-uppercase d-block mb-1">Assigned Sales</label>
                        <div class="small fw-bold text-dark"><?= esc($enquiry['assigned_name'] ?: 'Unassigned') ?></div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="tel:<?= esc($enquiry['phone']) ?>" class="btn btn-outline-primary fw-bold rounded-3 py-2">
                            <i data-lucide="phone" width="16" class="me-2"></i> Call Lead
                        </a>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $enquiry['phone']) ?>" target="_blank" class="btn btn-outline-success fw-bold rounded-3 py-2">
                            <i data-lucide="message-circle" width="16" class="me-2"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2 & 3: Booking Form & Actions -->
        <div class="col-lg-8">
            <form action="<?= base_url('admin/bookings/store') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="enquiry_id" value="<?= $enquiry['id'] ?>">

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold mb-0">Booking Information</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Booking Amount (₹) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light fw-bold text-muted">₹</span>
                                    <input type="number" name="booking_amount" class="form-control border-light bg-light fw-bold" required placeholder="Ex: 50000">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Booking Date <span class="text-danger">*</span></label>
                                <input type="date" name="booking_date" class="form-control border-light bg-light" required value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Payment Mode <span class="text-danger">*</span></label>
                                <select name="payment_mode" class="form-select border-light bg-light" required>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Cheque">Cheque</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Reference ID / Cheque No.</label>
                                <input type="text" name="reference_id" class="form-control border-light bg-light" placeholder="Ex: TXN123456">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Booking Notes</label>
                                <textarea name="notes" class="form-control border-light bg-light" rows="3" placeholder="Additional details about the payment or allotment..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="convert_to_customer" id="convertSwitch" checked value="1">
                                <label class="form-check-label small fw-bold" for="convertSwitch">Convert to Customer automatically</label>
                                <div class="x-small text-muted">Creates a permanent customer profile linked to this lead.</div>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?= base_url('admin/enquiries') ?>" class="btn btn-light fw-bold px-4 rounded-3 border">Cancel</a>
                                <button type="submit" name="action" value="save_only" class="btn btn-outline-primary fw-bold px-4 rounded-3">Save Only</button>
                                <button type="submit" name="action" value="save_convert" class="btn btn-primary fw-bold px-4 rounded-3 shadow-sm">Save Booking & Convert</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.7rem; }
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; line-height: 1; vertical-align: middle; }
    .form-control:focus, .form-select:focus { border-color: #facc3d !important; box-shadow: none !important; }
    .btn-primary { background-color: #153059 !important; border-color: #153059 !important; }
    .btn-primary:hover { background-color: #0d1f3b !important; border-color: #0d1f3b !important; }
    .text-primary { color: #153059 !important; }
    .bg-primary { background-color: #153059 !important; }
</style>

<?= $this->endSection() ?>

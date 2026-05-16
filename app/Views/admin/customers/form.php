<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/customers') ?>">Customers</a></li>
                <li class="breadcrumb-item active"><?= esc($title) ?></li>
            </ol>
        </nav>
        <h1 class="h3 mb-0 text-primary fw-bold"><?= esc($title) ?></h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-crm">
                <form action="<?= $customer ? base_url('admin/customers/update/' . $customer['id']) : base_url('admin/customers/store') ?>" method="POST">
                    <div class="card-crm-header">
                        <i data-lucide="user-plus" style="width: 20px;"></i> Customer Information
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="Full Name" value="<?= old('name', $customer['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control" placeholder="+91 XXXXXXXXXX" value="<?= old('phone', $customer['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@email.com" value="<?= old('email', $customer['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Lead Source</label>
                            <select name="source" class="form-select">
                                <option value="">Select Source</option>
                                <option value="website" <?= (old('source', $customer['source'] ?? '') == 'website') ? 'selected' : '' ?>>Website Enquiry</option>
                                <option value="call" <?= (old('source', $customer['source'] ?? '') == 'call') ? 'selected' : '' ?>>Direct Call</option>
                                <option value="walkin" <?= (old('source', $customer['source'] ?? '') == 'walkin') ? 'selected' : '' ?>>Walk-in</option>
                                <option value="referral" <?= (old('source', $customer['source'] ?? '') == 'referral') ? 'selected' : '' ?>>Referral</option>
                                <option value="social" <?= (old('source', $customer['source'] ?? '') == 'social') ? 'selected' : '' ?>>Social Media</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Address Details</label>
                            <textarea name="address" class="form-control" rows="2" placeholder="Street, City, State..."><?= old('address', $customer['address'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">CRM Status</label>
                            <select name="status" class="form-select" <?= isset($customer) && $customer['status'] == 'allotted' ? 'disabled' : '' ?>>
                                <option value="new" <?= (old('status', $customer['status'] ?? 'new') == 'new') ? 'selected' : '' ?>>New Lead</option>
                                <option value="contacted" <?= (old('status', $customer['status'] ?? 'new') == 'contacted') ? 'selected' : '' ?>>Contacted</option>
                                <option value="followup" <?= (old('status', $customer['status'] ?? 'new') == 'followup') ? 'selected' : '' ?>>Follow-up</option>
                                <option value="booked" <?= (old('status', $customer['status'] ?? 'new') == 'booked') ? 'selected' : '' ?>>Booked</option>
                                <option value="allotted" <?= (old('status', $customer['status'] ?? 'new') == 'allotted') ? 'selected' : '' ?>>Allotted</option>
                            </select>
                            <div class="form-text">Status updates automatically on allotment.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Internal Notes</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Additional details about customer requirements..."><?= old('notes', $customer['notes'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary px-4">Save Customer</button>
                        <a href="<?= base_url('admin/customers') ?>" class="btn btn-light border px-4 ms-2">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card card-crm border-accent">
                <div class="card-crm-header">
                    <i data-lucide="info" class="text-accent" style="width: 20px;"></i> Guidelines
                </div>
                <div class="small">
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li class="d-flex gap-2">
                            <i data-lucide="check-circle" class="text-success" style="width: 16px; flex-shrink: 0;"></i>
                            <span>Use <strong>Contacted</strong> for leads that answered the first call.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i data-lucide="check-circle" class="text-success" style="width: 16px; flex-shrink: 0;"></i>
                            <span>Move to <strong>Follow-up</strong> if a site visit is promised.</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i data-lucide="alert-circle" class="text-warning" style="width: 16px; flex-shrink: 0;"></i>
                            <span>Ensure the <strong>Phone Number</strong> is unique and valid.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

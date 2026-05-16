<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="arrow-left" width="20"></i>
                </a>
                <div>
                    <h1 class="h3 fw-bold text-primary mb-1">Register New User</h1>
                    <p class="text-muted small mb-0">Create a new system user for your team or staff.</p>
                </div>
            </div>

            <form action="<?= base_url('admin/users/store') ?>" method="POST" class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                <?= csrf_field() ?>
                
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Account Information</h5>
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Username <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i data-lucide="user" width="16"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="e.g. john_staff" required value="<?= old('username') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Email Address <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i data-lucide="mail" width="16"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="john@example.com" required value="<?= old('email') ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i data-lucide="lock" width="16"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">User Role <span class="text-danger">*</span></label>
                        <select name="role" class="form-select" required>
                            <option value="staff">Staff (Limited Access)</option>
                            <option value="admin">Administrator (Full Access)</option>
                        </select>
                    </div>
                </div>

                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Personal Details</h5>
                <div class="row g-4 mb-5">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" placeholder="John Doe" required value="<?= old('full_name') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Mobile Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="+91 98765 43210" value="<?= old('phone') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-bold">Residential Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="Enter full address..."><?= old('address') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4">
                    <a href="<?= base_url('admin/users') ?>" class="btn btn-light px-4 py-2 rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 fw-bold shadow-sm">
                        Create System User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-label { margin-bottom: 0.4rem; }
    .form-control, .form-select {
        padding: 0.75rem 1rem;
        border-color: #e2e8f0;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 0.2rem rgba(21, 48, 89, 0.05);
    }
    .input-group-text {
        border: 1px solid #e2e8f0;
        border-right: none;
    }
    .input-group .form-control {
        border-left: none;
    }
</style>
<?= $this->endSection() ?>

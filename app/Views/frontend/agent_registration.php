<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Inner Hero -->
<section class="inner-hero">
    <div class="container text-center">
        <h1 class="display-5">Channel Partner Registration</h1>
        <p class="lead">Partner with us and grow together</p>
    </div>
</section>

<!-- Introduction Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h3 class="fw-bold mb-4">Why Partner With Us?</h3>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 h-100">
                            <div class="icon-box bg-primary text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i data-lucide="percent" width="24" height="24"></i>
                            </div>
                            <h6 class="fw-bold">Attractive Commissions</h6>
                            <p class="small text-muted mb-0">Best-in-class payouts for every successful referral.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 h-100">
                            <div class="icon-box bg-primary text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i data-lucide="shield-check" width="24" height="24"></i>
                            </div>
                            <h6 class="fw-bold">Trusted Projects</h6>
                            <p class="small text-muted mb-0">Approved and legally verified premium ventures.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 h-100">
                            <div class="icon-box bg-primary text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i data-lucide="file-text" width="24" height="24"></i>
                            </div>
                            <h6 class="fw-bold">Transparent Process</h6>
                            <p class="small text-muted mb-0">Hassle-free documentation and clear communication.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form -->
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-8">
                <div class="registration-form-card p-4 p-md-5 border rounded-4 bg-white shadow-sm">
                    <h4 class="fw-bold mb-4 text-center">Registration Form</h4>

                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success border-0 shadow-sm mb-4 text-center">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger border-0 shadow-sm mb-4">
                            <ul class="mb-0 small">
                                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('become-a-partner/submit') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <!-- Basic Info -->
                        <div class="row g-3 mb-4">
                            <div class="col-12"><h6 class="text-primary fw-bold border-bottom pb-2">Basic Information</h6></div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" placeholder="Your full name" required value="<?= old('full_name') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted text-uppercase">Phone Number *</label>
                                <input type="tel" name="phone" class="form-control" placeholder="Mobile number" required value="<?= old('phone') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
                                <input type="email" name="email" class="form-control" placeholder="Email address" value="<?= old('email') ?>">
                            </div>
                        </div>

                        <!-- Professional Info -->
                        <div class="row g-3 mb-4">
                            <div class="col-12"><h6 class="text-primary fw-bold border-bottom pb-2">Professional Details</h6></div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">City *</label>
                                <input type="text" name="city" class="form-control" placeholder="Current city" required value="<?= old('city') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Experience *</label>
                                <select name="experience" class="form-select" required>
                                    <option value="" disabled selected>Select Experience</option>
                                    <option value="0-1 Years" <?= old('experience') == '0-1 Years' ? 'selected' : '' ?>>0-1 Years</option>
                                    <option value="1-3 Years" <?= old('experience') == '1-3 Years' ? 'selected' : '' ?>>1-3 Years</option>
                                    <option value="3-5 Years" <?= old('experience') == '3-5 Years' ? 'selected' : '' ?>>3-5 Years</option>
                                    <option value="5+ Years" <?= old('experience') == '5+ Years' ? 'selected' : '' ?>>5+ Years</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Working in Real Estate?</label>
                                <select name="in_real_estate" class="form-select">
                                    <option value="Yes" <?= old('in_real_estate') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                    <option value="No" <?= old('in_real_estate') == 'No' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Business Info -->
                        <div class="row g-3 mb-4">
                            <div class="col-12"><h6 class="text-primary fw-bold border-bottom pb-2">Business Details (Optional)</h6></div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold text-muted text-uppercase">Agency Name</label>
                                <input type="text" name="agency_name" class="form-control" placeholder="Company or Agency Name" value="<?= old('agency_name') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-muted text-uppercase">Existing Clients?</label>
                                <select name="has_clients" class="form-select">
                                    <option value="Yes" <?= old('has_clients') == 'Yes' ? 'selected' : '' ?>>Yes</option>
                                    <option value="No" <?= old('has_clients') == 'No' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Additional Info -->
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted text-uppercase">Message / Remarks</label>
                                <textarea name="message" class="form-control" rows="3" placeholder="Any additional information..."><?= old('message') ?></textarea>
                            </div>
                            <div class="col-12 mt-4 text-center">
                                <button type="submit" class="btn btn-primary px-5 py-3 fw-bold shadow-sm">Apply Now</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .form-control, .form-select {
        padding: 0.6rem 1rem;
        border-color: #e9ecef;
        font-size: 0.95rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand-accent);
        box-shadow: 0 0 0 0.25rem rgba(250, 204, 61, 0.1);
    }
    .registration-form-card {
        border-top: 5px solid var(--brand-primary) !important;
    }
</style>

<?= $this->endSection() ?>

<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>

<!-- Inner Hero -->
<section class="bg-primary py-5 position-relative overflow-hidden">
    <div class="container position-relative z-index-1 pt-5 pb-4 text-center">
        <h1 class="display-4 fw-bold text-white mb-2">Contact <span class="text-warning">Us</span></h1>
        <p class="lead text-white-50">Get in touch with our team for expert real estate guidance</p>
    </div>
</section>

<!-- Main Contact Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row g-4 g-lg-5">
            
            <!-- Left Side: Contact Information -->
            <div class="col-lg-5">
                <div class="contact-info-card p-4 p-md-5 bg-light rounded-4 h-100">
                    <h3 class="fw-bold mb-4">Contact Details</h3>
                    
                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box bg-primary text-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                            <i data-lucide="map-pin"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Our Address</h6>
                            <p class="text-muted small mb-0"><?= nl2br(esc(get_setting('company_address'))) ?></p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box bg-primary text-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                            <i data-lucide="phone"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Call Us</h6>
                            <p class="text-muted small mb-0"><?= esc(get_setting('company_phone')) ?></p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box bg-primary text-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                            <i data-lucide="mail"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email Us</h6>
                            <p class="text-muted small mb-0"><?= esc(get_setting('company_email')) ?></p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="icon-box bg-primary text-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                            <i data-lucide="clock"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Working Hours</h6>
                            <p class="text-muted small mb-0">Mon - Sat: 9:00 AM - 6:00 PM<br>Sunday: Closed</p>
                        </div>
                    </div>

                    <!-- Quick Contact Buttons -->
                    <div class="mt-5 pt-4 border-top">
                        <h6 class="fw-bold mb-3">Quick Connect</h6>
                        <div class="d-grid gap-2">
                            <a href="tel:<?= get_setting('company_phone') ?>" class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="phone-call" width="18"></i> Call Now
                            </a>
                            <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', get_setting('whatsapp_number')) ?>" class="btn btn-success d-flex align-items-center justify-content-center gap-2" target="_blank">
                                <i data-lucide="message-circle" width="18"></i> WhatsApp
                            </a>
                            <a href="mailto:<?= get_setting('company_email') ?>" class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="mail" width="18"></i> Email Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Enquiry Form -->
            <div class="col-lg-7">
                <div class="enquiry-form-card p-4 p-md-5 border rounded-4 bg-white shadow-sm h-100">
                    <h3 class="fw-bold mb-2">Send Enquiry</h3>
                    <p class="text-muted mb-4">Fill out the form below and we'll get back to you shortly.</p>

                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success border-0 shadow-sm mb-4">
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

                    <form action="<?= base_url('contact/submit') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="subject" value="General Contact Page Enquiry">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Full Name</label>
                                <input type="text" name="name" class="form-control" placeholder="Enter your name" required value="<?= old('name') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-muted">Phone Number</label>
                                <input type="tel" name="phone" id="phone" class="form-control" placeholder="Enter phone number" required value="<?= old('phone') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-muted">Email Address (Optional)</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter email address" value="<?= old('email') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-uppercase text-muted">Message</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="How can we help you?" required><?= old('message') ?></textarea>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">Send Enquiry</button>
                            </div>
                        </div>
                    </form>

    <!-- Intl Tel Input JS & CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/intlTelInput.min.js"></script>
    <style>
        .iti { width: 100%; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.querySelector("#phone");
            window.intlTelInput(input, {
                initialCountry: "in",
                separateDialCode: true,
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/utils.js",
            });
        });
    </script>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Google Map Section -->
<section class="p-0">
    <div class="container-fluid p-0">
        <div class="map-container overflow-hidden" style="height: 450px;">
            <?php 
                $map_html = get_setting('google_map_iframe');
                if ($map_html): 
                    echo $map_html; 
                else: 
            ?>
            <!-- Default Placeholder if no map is set -->
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3821.4646!2d80.4365!3d16.3067!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTbCsDE4JzI0LjEiTiA4MMKwMjYnMTEuNCJF!5e0!3m2!1sen!2sin!4v1651234567890!5m2!1sen!2sin" 
                width="100%" height="450" style="border:0; filter: grayscale(1); opacity: 0.8;" allowfullscreen="" loading="lazy"></iframe>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    .form-control {
        padding: 0.75rem 1rem;
        border-color: #eee;
    }
    .form-control:focus {
        border-color: var(--brand-accent);
        box-shadow: 0 0 0 0.25rem rgba(250, 204, 61, 0.1);
    }
    .btn-success {
        background-color: #25d366;
        border-color: #25d366;
    }
    .btn-success:hover {
        background-color: #128c7e;
        border-color: #128c7e;
    }
</style>

<?= $this->endSection() ?>

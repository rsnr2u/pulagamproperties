<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="<?= base_url('admin/payments') ?>" class="btn btn-outline-primary rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="arrow-left" width="20"></i>
                </a>
                <div>
                    <h1 class="h3 fw-bold text-primary mb-1">Record Payment</h1>
                    <p class="text-muted small mb-0">Enter a new financial transaction for an allotted plot.</p>
                </div>
            </div>

            <form action="<?= base_url('admin/payments/store') ?>" method="POST" class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
                <?= csrf_field() ?>
                
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <label class="form-label small fw-bold">Select Allotment <span class="text-danger">*</span></label>
                        <select name="allotment_data" class="form-select form-select-lg border-primary border-opacity-25" id="allotment_select" required>
                            <option value="">-- Choose Customer / Plot --</option>
                            <?php foreach ($allotments as $a) : ?>
                                <option value="<?= $a['customer_id'] ?>|<?= $a['project_id'] ?>|<?= $a['plot_id'] ?>">
                                    <?= esc($a['customer_name']) ?> - <?= esc($a['project_title']) ?> (Plot #<?= esc($a['plot_number']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="customer_id" id="h_customer_id">
                        <input type="hidden" name="project_id" id="h_project_id">
                        <input type="hidden" name="plot_id" id="h_plot_id">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Amount Paid (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control form-control-lg fw-bold text-primary" placeholder="0.00" required step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control form-control-lg" required value="<?= date('Y-m-d') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Payment Mode <span class="text-danger">*</span></label>
                        <select name="payment_mode" class="form-select form-select-lg" required>
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI / Digital</option>
                            <option value="Bank Transfer">Bank Transfer (NEFT/RTGS)</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Reference ID / Transaction #</label>
                        <input type="text" name="reference_id" class="form-control form-control-lg" placeholder="UTR / Ref No.">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Notes / Remarks</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Enter any additional details..."></textarea>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 pt-3">
                    <a href="<?= base_url('admin/payments') ?>" class="btn btn-light px-4 py-2 rounded-3">Cancel</a>
                    <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 fw-bold shadow-sm">
                        Confirm & Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('allotment_select').addEventListener('change', function() {
        const val = this.value;
        if (val) {
            const parts = val.split('|');
            document.getElementById('h_customer_id').value = parts[0];
            document.getElementById('h_project_id').value = parts[1];
            document.getElementById('h_plot_id').value = parts[2];
        }
    });
</script>
<?= $this->endSection() ?>

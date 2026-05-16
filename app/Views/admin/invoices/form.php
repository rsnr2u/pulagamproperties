<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/invoices') ?>" class="d-inline-flex align-items-center g-1.5 text-secondary hover:text-primary small fw-medium transition mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Wait to Finances
    </a>
    <h1 class="fs-3 fw-bold text-dark tracking-tight"><?= $title ?></h1>
    <p class="text-secondary small mt-1">Manage payment collection and adjust financial balances for Plot #<?= esc($invoice['id']) ?>.</p>
</div>

<form action="<?= base_url('admin/invoices/update/' . $invoice['id']) ?>" method="POST" class="max-w-2xl">
    <?= csrf_field() ?>

    <div class="bg-white rounded-4 shadow-sm border border-slate-100 p-2 space-y-8">
        
        <div class="bg-primary-subtle/50 rounded-4 border border-indigo-100 p-2 flex justify-content-between align-items-center">
            <div>
                <p class="text-[10px] fw-bolder text-primary text-uppercase tracking-widest leading-none mb-1">Invoice Number</p>
                <p class="fs-4 fw-bolder text-dark"><?= esc($invoice['invoice_number'] ?: 'Draft #'.$invoice['id']) ?></p>
            </div>
            <div class="text-end">
                 <p class="text-[10px] fw-bolder text-primary text-uppercase tracking-widest leading-none mb-1">Issue Date</p>
                 <p class="small fw-bold text-secondary"><?= date('d F, Y', strtotime($invoice['invoice_date'])) ?></p>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div>
                <label for="total_amount" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Negotiated Total (₹)</label>
                <input class="form-control" type="number" name="total_amount" id="total_amount" value="<?= old('total_amount', $invoice['total_amount'] ?? '0.00') ?>" step="0.01" oninput="recalc()"
                    class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none fw-bold text-dark" placeholder="0.00">
            </div>
            <div>
                <label for="paid_amount" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Amount Collected (₹)</label>
                <input class="form-control" type="number" name="paid_amount" id="paid_amount" value="<?= old('paid_amount', $invoice['paid_amount'] ?? '0.00') ?>" step="0.01" oninput="recalc()"
                    class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none fw-bold text-success" placeholder="0.00">
            </div>
        </div>

        <div class="bg-light rounded-4 border border-slate-100 p-2 flex justify-content-between align-items-center shadow-inner">
            <div>
                <p class="small text-muted fw-bold text-secondary text-lowercase fst-italic">Remaining balance to collect</p>
                <p id="balanceDisplay" class="fs-4 fw-bolder text-rose-500 tracking-tighter">₹<?= number_format($invoice['balance_amount'], 2) ?></p>
            </div>
            <div class="w-40 text-end">
                <label for="payment_status" class="d-block text-[10px] fw-bold text-secondary text-uppercase tracking-widest mb-1">Payment Status</label>
                <select class="form-select" name="payment_status" id="payment_status" class="w-100 px-2 py-2 rounded border border-slate-200 small text-muted fw-bolder text-uppercase tracking-tight bg-white">
                    <option value="pending" <?= $invoice['payment_status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="partial" <?= $invoice['payment_status'] === 'partial' ? 'selected' : '' ?>>Partial</option>
                    <option value="paid" <?= $invoice['payment_status'] === 'paid' ? 'selected' : '' ?>>Fully Paid</option>
                </select>
            </div>
        </div>

        <button type="submit" class="w-100 bg-slate-900 text-white fw-bolder py-2 rounded-3 hover:bg-slate-800 transition shadow-xl shadow-slate-200 flex align-items-center justify-content-center g-2">
            <i data-lucide="refresh-ccw" class="w-5 h-5"></i>
            Synchronize Financial Record
        </button>
    </div>
</form>

<script>
    function recalc() {
        const total = parseFloat(document.getElementById('total_amount').value) || 0;
        const paid = parseFloat(document.getElementById('paid_amount').value) || 0;
        const balance = total - paid;
        document.getElementById('balanceDisplay').textContent = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' }).format(balance);
        
        const status = document.getElementById('payment_status');
        if (balance <= 0 && total > 0) status.value = 'paid';
        else if (paid > 0) status.value = 'partial';
        else status.value = 'pending';
    }
</script>
<?= $this->endSection() ?>

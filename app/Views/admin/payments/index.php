<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-primary mb-1">Payment Transactions</h1>
            <p class="text-muted small">Monitor financial collections and customer balances.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="<?= base_url('admin/payments/create') ?>" class="btn btn-primary rounded-4 px-4 py-2 fw-bold shadow-sm">
                <i data-lucide="plus" width="18" class="me-2"></i> Record Payment
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Customer & Plot</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Amount</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Date</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Method</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Reference</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No payment transactions found.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($payments as $p) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-primary"><?= esc($p['customer_name']) ?></div>
                                    <div class="small text-muted"><?= esc($p['project_title']) ?> - Plot #<?= esc($p['plot_number']) ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark">₹<?= number_format($p['amount'], 2) ?></div>
                                </td>
                                <td class="px-4 py-3 small fw-bold text-muted">
                                    <?= date('d M, Y', strtotime($p['payment_date'])) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-light text-dark border px-3 py-2"><?= $p['payment_mode'] ?></span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small text-muted"><?= esc($p['reference_id'] ?: 'N/A') ?></div>
                                    <div class="text-[10px] text-muted opacity-50"><?= esc($p['notes']) ?></div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column g-4 text-dark">
    <div class="flex justify-content-between align-items-end">
        <div>
            <h1 class="fs-4 fw-bolder tracking-tight text-dark">Financial Invoicing</h1>
            <p class="text-secondary small mt-1">Track payments, balances, and collection status for all property plots.</p>
        </div>
    </div>

    <div class="bg-white rounded-4 shadow-sm border border-slate-100 overflow-d-none">
        <div class="overflow-x-auto">
            <table class="w-100 text-start">
                <thead class="bg-light">
                    <tr class="text-[10px] text-uppercase fw-bold tracking-widest text-secondary border-bottom border-slate-100">
                        <th class="px-2 py-2">Invoice #</th>
                        <th class="px-2 py-2">Customer / Project</th>
                        <th class="px-2 py-2 text-end fw-bolder">Total (₹)</th>
                        <th class="px-2 py-2 text-end fw-bolder">Paid (₹)</th>
                        <th class="px-2 py-2 text-end fw-bolder">Balance (₹)</th>
                        <th class="px-2 py-2 text-center">Payment Status</th>
                        <th class="px-2 py-2 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 small fw-medium">
                    <?php if (empty($invoices)) : ?>
                        <tr><td colspan="7" class="px-2 py-12 text-center text-secondary fst-italic">No invoices generated yet.</td></tr>
                    <?php else : ?>
                        <?php foreach ($invoices as $inv) : ?>
                            <tr class="hover:bg-light group">
                                <td class="px-2 py-2">
                                    <div class="fw-bold text-slate-900"><?= esc($inv['invoice_number']) ?></div>
                                    <div class="text-[10px] text-secondary fw-bold"><?= date('d M, Y', strtotime($inv['invoice_date'])) ?></div>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="text-secondary fw-bold"><?= esc($inv['customer_name']) ?></div>
                                    <div class="text-[10px] text-primary text-uppercase fw-bolder tracking-widest"><?= esc($inv['project_name']) ?> (Plot #<?= esc($inv['plot_number']) ?>)</div>
                                </td>
                                <td class="px-2 py-2 text-end">₹<?= number_format($inv['total_amount'], 2) ?></td>
                                <td class="px-2 py-2 text-end text-success fw-bolder">₹<?= number_format($inv['paid_amount'], 2) ?></td>
                                <td class="px-2 py-2 text-end text-rose-500 fw-bolder">₹<?= number_format($inv['balance_amount'], 2) ?></td>
                                <td class="px-2 py-2 text-center">
                                    <?php 
                                        $statusClass = match($inv['payment_status']) {
                                            'paid'    => 'bg-success-subtle text-success border-emerald-100',
                                            'partial' => 'bg-warning-subtle text-warning border-amber-100 fw-bolder',
                                            'pending' => 'bg-light text-secondary border-slate-100',
                                        };
                                    ?>
                                    <span class="d-inline-flex px-2 py-1 rounded-circle text-[10px] fw-bolder text-uppercase tracking-tight border shadow-sm <?= $statusClass ?>">
                                        <?= $inv['payment_status'] ?>
                                    </span>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex align-items-center justify-content-end g-1 opacity-0 group-hover:opacity-100 transition">
                                        <a href="<?= base_url('admin/invoices/edit/' . $inv['id']) ?>" class="p-2.5 hover:bg-white text-primary rounded-3 transition shadow-sm border border-slate-100" title="Manage Payments">
                                            <i data-lucide="banknote" class="w-4 h-4"></i>
                                        </a>
                                        <a href="<?= base_url('admin/invoices/delete/' . $inv['id']) ?>" onclick="return confirm('Archive financial record?')" class="p-2.5 hover:bg-danger-subtle text-danger rounded-3 transition" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </a>
                                    </div>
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

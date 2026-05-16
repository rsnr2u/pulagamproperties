<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-primary mb-1">Property Registrations</h1>
            <p class="text-muted small">Final closure stage: Track registration dates and legal completion.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary rounded-4 px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#regModal">
                <i data-lucide="check-square" width="18" class="me-2"></i> Record Registration
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Customer</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Project & Plot</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-center">Reg. Date</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registrations)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No registrations recorded yet.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($registrations as $r) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-primary"><?= esc($r['customer_name']) ?></div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="fw-bold text-dark"><?= esc($r['project_title']) ?></div>
                                    <div class="small text-muted">Plot #<?= esc($r['plot_number']) ?></div>
                                </td>
                                <td class="px-4 py-3 text-center small fw-bold text-muted">
                                    <?= date('d M, Y', strtotime($r['registration_date'])) ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        COMPLETED
                                    </span>
                                </td>
                                <td class="px-4 py-3 small text-muted">
                                    <?= esc($r['notes']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Registration Modal -->
<div class="modal fade" id="regModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-primary">Record Property Registration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/registrations/store') ?>" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Allotted Customer</label>
                        <select name="customer_id" class="form-select" required id="customer_select">
                            <option value="">-- Choose Customer --</option>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Registration Date</label>
                        <input type="date" name="registration_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">Final Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Registration details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Confirm Registration</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

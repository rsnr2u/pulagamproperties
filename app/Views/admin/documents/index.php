<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 fw-bold text-primary mb-1">Document Management</h1>
            <p class="text-muted small">Securely store and manage property agreements, IDs, and receipts.</p>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary rounded-4 px-4 py-2 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i data-lucide="upload" width="18" class="me-2"></i> Upload Document
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Document Name</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Linked To</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Type</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Date</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($documents)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No documents uploaded yet.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($documents as $d) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-info bg-opacity-10 text-info p-2 rounded-3">
                                            <i data-lucide="file" width="20"></i>
                                        </div>
                                        <div class="fw-bold text-dark small text-truncate" style="max-width: 200px;"><?= esc($d['file_name']) ?></div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 small">
                                    <div class="text-primary fw-bold"><?= esc($d['customer_name']) ?></div>
                                    <?php if($d['plot_number']): ?>
                                        <div class="text-muted">Plot #<?= esc($d['plot_number']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis px-3 py-2"><?= esc($d['document_type']) ?></span>
                                </td>
                                <td class="px-4 py-3 small text-muted">
                                    <?= date('d M, Y', strtotime($d['uploaded_at'])) ?>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="<?= base_url($d['file_path']) ?>" target="_blank" class="btn btn-sm btn-outline-primary border-0 rounded-3 p-2">
                                            <i data-lucide="eye" width="18"></i>
                                        </a>
                                        <a href="<?= base_url('admin/documents/delete/' . $d['id']) ?>" onclick="return confirm('Delete this file?')" class="btn btn-sm btn-outline-danger border-0 rounded-3 p-2 text-danger">
                                            <i data-lucide="trash-2" width="18"></i>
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

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold text-primary">Upload Customer Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/documents/upload') ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Document Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Sales Agreement" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Select Customer</label>
                        <select name="customer_id" class="form-select" required>
                            <?php foreach($customers as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Linked Plot (Optional)</label>
                        <select name="plot_id" class="form-select">
                            <option value="">-- No Plot --</option>
                            <?php foreach($plots as $p): ?>
                                <option value="<?= $p['id'] ?>">Plot #<?= esc($p['plot_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Document Type</label>
                        <select name="document_type" class="form-select">
                            <option value="Agreement">Agreement</option>
                            <option value="ID Proof">ID Proof</option>
                            <option value="Receipt">Receipt</option>
                            <option value="Registration">Registration</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">File (PDF/JPG/PNG)</label>
                        <input type="file" name="document" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Upload File</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

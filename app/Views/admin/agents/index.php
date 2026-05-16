<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Channel Partners</h1>
            <p class="text-muted small">Manage your network of real estate agents and partners.</p>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                        <i data-lucide="handshake" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold">Total Partners</p>
                        <h4 class="fw-bold mb-0 text-primary"><?= count($agents) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                        <i data-lucide="user-plus" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold">New Applications</p>
                        <h4 class="fw-bold mb-0 text-dark"><?= count(array_filter($agents, fn($a) => $a['status'] === 'new')) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                        <i data-lucide="check-circle-2" width="24"></i>
                    </div>
                    <div>
                        <p class="small text-muted mb-0 fw-bold">Active Partners</p>
                        <h4 class="fw-bold mb-0 text-dark"><?= count(array_filter($agents, fn($a) => $a['status'] === 'active')) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center gap-3 p-3">
            <i data-lucide="check-circle" width="20"></i>
            <div class="fw-bold"><?= session()->getFlashdata('success') ?></div>
        </div>
    <?php endif; ?>

    <!-- Agents Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Partner Details</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Company/Experience</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-center">Status</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Joined On</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($agents)) : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No channel partners found.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($agents as $agent) : ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-primary bg-opacity-10 text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr($agent['full_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-primary mb-0"><?= esc($agent['full_name']) ?></div>
                                            <div class="text-muted small d-flex align-items-center gap-1">
                                                <i data-lucide="phone" width="12"></i> <?= esc($agent['phone']) ?>
                                            </div>
                                            <div class="text-muted small d-flex align-items-center gap-1">
                                                <i data-lucide="map-pin" width="12"></i> <?= esc($agent['city']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="fw-bold small text-dark"><?= esc($agent['agency_name'] ?: 'Independent') ?></div>
                                    <div class="text-muted small"><?= esc($agent['experience']) ?> Years Exp.</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <form action="<?= base_url('admin/agents/update-status/' . $agent['id']) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <select class="form-select form-select-sm fw-bold border-0 rounded-3 shadow-sm cursor-pointer" 
                                                name="status" onchange="this.form.submit()" 
                                                style="background-color: <?= $agent['status'] === 'new' ? '#fff3cd' : ($agent['status'] === 'active' ? '#d1e7dd' : '#f8d7da') ?>; 
                                                       color: <?= $agent['status'] === 'new' ? '#856404' : ($agent['status'] === 'active' ? '#0f5132' : '#842029') ?>;">
                                            <option value="new" <?= $agent['status'] === 'new' ? 'selected' : '' ?>>New</option>
                                            <option value="active" <?= $agent['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                            <option value="inactive" <?= $agent['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="small text-muted fw-bold"><?= date('d M, Y', strtotime($agent['created_at'])) ?></div>
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <a href="<?= base_url('admin/agents/delete/' . $agent['id']) ?>" onclick="return confirm('Remove this partner?')" class="btn btn-sm btn-outline-danger border-0 rounded-3 p-2">
                                        <i data-lucide="trash-2" width="18"></i>
                                    </a>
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

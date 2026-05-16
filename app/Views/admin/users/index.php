<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-primary mb-1">Admin & Staff Users</h1>
            <p class="text-muted small">Manage internal team members and their system access.</p>
        </div>
        <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary rounded-4 px-4 py-2 fw-bold shadow-sm">
            <i data-lucide="user-plus" width="18" class="me-2"></i> Register New User
        </a>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 p-3">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 p-3">
            <ul class="mb-0 small"><?php foreach (session()->getFlashdata('errors') as $error) : ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <!-- Users Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">User Info</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Email</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Role</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0">Created At</th>
                        <th class="px-4 py-3 text-uppercase small fw-bold text-muted border-0 text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) : ?>
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <?= strtoupper(substr($user['username'], 0, 1)) ?>
                                    </div>
                                    <div class="fw-bold text-primary"><?= esc($user['username']) ?></div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-muted small"><?= esc($user['email']) ?></td>
                            <td class="px-4 py-3">
                                <span class="badge rounded-pill <?= $user['role'] === 'admin' ? 'bg-primary' : 'bg-info' ?> px-3 py-2">
                                    <?= strtoupper($user['role']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 text-muted small"><?= date('d M, Y', strtotime($user['created_at'])) ?></td>
                            <td class="px-4 py-3 text-end">
                                <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" onclick="return confirm('Delete this user?')" class="btn btn-sm btn-outline-danger border-0 rounded-3 p-2">
                                    <i data-lucide="trash-2" width="18"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

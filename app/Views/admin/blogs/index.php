<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-column g-4">
    <div class="flex justify-content-between align-items-end">
        <div>
            <h1 class="fs-4 fw-bold text-dark tracking-tight">Blog Management</h1>
            <p class="text-secondary small mt-1">Create and manage your website's editorial content.</p>
        </div>
        <a href="<?= base_url('admin/blogs/create') ?>" class="bg-primary text-white text-white px-2 py-2.5 rounded-3 small fw-semibold hover:bg-indigo-700 transition shadow shadow-indigo-200 flex align-items-center g-2">
            <i data-lucide="plus" class="w-4 h-4"></i>
            New Post
        </a>
    </div>

    <!-- Stats Bar -->
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <div class="bg-white p-2 rounded-3 border border-slate-100 shadow-sm">
            <div class="text-[10px] fw-bold text-secondary text-uppercase tracking-widest mb-1">Total Posts</div>
            <div class="fs-5 fw-bold text-dark"><?= count($blogs) ?></div>
        </div>
        <div class="bg-white p-2 rounded-3 border border-slate-100 shadow-sm">
            <div class="text-[10px] fw-bold text-success text-uppercase tracking-widest mb-1">Published</div>
            <div class="fs-5 fw-bold text-dark"><?= count(array_filter($blogs, fn($b) => $b['status'] === 'published')) ?></div>
        </div>
        <div class="bg-white p-2 rounded-3 border border-slate-100 shadow-sm">
            <div class="text-[10px] fw-bold text-amber-500 text-uppercase tracking-widest mb-1">Drafts</div>
            <div class="fs-5 fw-bold text-dark"><?= count(array_filter($blogs, fn($b) => $b['status'] === 'draft')) ?></div>
        </div>
        <div class="bg-white p-2 rounded-3 border border-slate-100 shadow-sm">
            <div class="text-[10px] fw-bold text-secondary text-uppercase tracking-widest mb-1">Views (Total)</div>
            <div class="fs-5 fw-bold text-dark">1.2K</div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="p-2 bg-success-subtle text-emerald-700 small rounded-3 flex justify-content-between align-items-center border border-emerald-100 shadow-sm">
            <div class="flex align-items-center g-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <?= session()->getFlashdata('success') ?>
            </div>
            <button onclick="this.parentElement.remove()" class="hover:text-emerald-900 transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-4 shadow-sm border border-slate-100 overflow-d-none">
        <div class="overflow-x-auto text-dark">
            <table class="w-100 text-start">
                <thead class="bg-light">
                    <tr class="text-[10px] text-uppercase fw-bold tracking-widest text-secondary border-bottom border-slate-100">
                        <th class="px-2 py-2">Article Overview</th>
                        <th class="px-2 py-2">Author</th>
                        <th class="px-2 py-2 text-center">Status</th>
                        <th class="px-2 py-2">Published Date</th>
                        <th class="px-2 py-2 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($blogs)) : ?>
                        <tr>
                            <td colspan="5" class="px-2 py-12 text-center text-secondary fst-italic small">
                                No blog posts found.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($blogs as $blog) : ?>
                            <tr class="hover:bg-light transition group drop-shadow-sm">
                                <td class="px-2 py-2">
                                    <div class="flex align-items-center g-3">
                                        <div class="w-14 h-14 rounded-3 bg-light overflow-d-none border border-slate-100 shadow-inner">
                                            <img src="<?= $blog['image'] ? base_url('uploads/blogs/' . $blog['image']) : 'https://placehold.co/100x100?text=Blog' ?>" alt="" class="w-100 h-100 object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="max-w-[300px]">
                                            <div class="fw-bold text-dark truncate"><?= esc($blog['title']) ?></div>
                                            <div class="text-[10px] text-secondary fw-medium">/blog/<?= esc($blog['slug']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="small text-muted fw-semibold text-secondary"><?= esc($blog['author']) ?></div>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex justify-content-center">
                                        <span class="d-inline-flex px-2 py-1 rounded-circle text-[10px] fw-bold text-uppercase tracking-tight <?= $blog['status'] === 'published' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' ?>">
                                            <?= $blog['status'] ?>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-2 py-2 small text-muted text-secondary fw-medium">
                                    <?= date('M d, Y', strtotime($blog['created_at'])) ?>
                                </td>
                                <td class="px-2 py-2">
                                    <div class="flex align-items-center justify-content-end g-1">
                                        <a href="<?= base_url('admin/blogs/edit/' . $blog['id']) ?>" class="p-2.5 hover:bg-primary-subtle text-secondary hover:text-primary rounded-3 transition" title="Edit">
                                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                                        </a>
                                        <a href="<?= base_url('admin/blogs/delete/' . $blog['id']) ?>" onclick="return confirm('Are you sure you want to delete this post?')" class="p-2.5 hover:bg-danger-subtle text-secondary hover:text-danger rounded-3 transition" title="Delete">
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

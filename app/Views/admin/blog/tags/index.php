<?= $this->extend('admin/blog/layout') ?>

<?= $this->section('blog_content') ?>

<div class="container-fluid py-2">
    <!-- Page Header -->
    <div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
        <div>
            <h4 class="mb-0 fw-bold text-dark">Blog Tags</h4>
            <p class="text-muted small mb-0">Manage granular taxonomies for your articles.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Add/Edit Form -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold mb-0 text-dark" id="form-title">Add New Tag</h6>
                </div>
                <div class="card-body p-3">
                    <form action="<?= base_url('admin/blog/tags/save') ?>" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" id="tag_id">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tag Name</label>
                            <input type="text" name="name" id="tag_name" class="form-control" placeholder="e.g. Luxury" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Slug (Optional)</label>
                            <input type="text" name="slug" id="tag_slug" class="form-control" placeholder="auto-generated">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-bold flex-fill">Save Tag</button>
                            <button type="button" class="btn btn-light fw-bold" onclick="resetForm()" style="display: none;" id="btn-reset">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tag List -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 fw-bold small text-dark">Name</th>
                                    <th class="py-3 fw-bold small text-dark">Slug</th>
                                    <th class="py-3 text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($tags)) : ?>
                                    <tr>
                                        <td colspan="3" class="py-5 text-center text-muted small">No tags found.</td>
                                    </tr>
                                <?php else : ?>
                                    <?php foreach ($tags as $tag) : ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark small">
                                                <i data-lucide="hash" class="text-muted me-1" style="width: 14px;"></i>
                                                <?= esc($tag['name']) ?>
                                            </td>
                                            <td class="text-muted small">/<?= esc($tag['slug']) ?></td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group shadow-sm">
                                                    <button type="button" class="btn btn-white btn-sm px-2" onclick='editTag(<?= json_encode($tag) ?>)'>
                                                        <i data-lucide="edit-2" style="width: 14px;"></i>
                                                    </button>
                                                    <a href="<?= base_url('admin/blog/tags/delete/' . $tag['id']) ?>" class="btn btn-white btn-sm px-2 text-danger" onclick="return confirm('Delete tag?')">
                                                        <i data-lucide="trash-2" style="width: 14px;"></i>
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
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();
    });

    function editTag(tag) {
        document.getElementById('form-title').innerText = 'Edit Tag';
        document.getElementById('tag_id').value = tag.id;
        document.getElementById('tag_name').value = tag.name;
        document.getElementById('tag_slug').value = tag.slug;
        document.getElementById('btn-reset').style.display = 'block';
    }

    function resetForm() {
        document.getElementById('form-title').innerText = 'Add New Tag';
        document.getElementById('tag_id').value = '';
        document.getElementById('tag_name').value = '';
        document.getElementById('tag_slug').value = '';
        document.getElementById('btn-reset').style.display = 'none';
    }
</script>

<?= $this->endSection() ?>

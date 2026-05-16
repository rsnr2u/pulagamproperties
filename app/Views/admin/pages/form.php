<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="mb-4">
        <a href="<?= base_url('admin/pages') ?>" class="d-inline-flex align-items-center gap-1 text-secondary hover-text-primary small transition mb-2 text-decoration-none">
            <i data-lucide="arrow-left" style="width: 14px;"></i>
            Back to Pages
        </a>
        <h1 class="fs-4 fw-bold text-dark"><?= $title ?></h1>
    </div>

    <form action="<?= isset($page) ? base_url('admin/pages/update/' . $page['id']) : base_url('admin/pages/store') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Page Title</label>
                            <input type="text" name="title" class="form-control form-control-lg border-2 border-light bg-light bg-opacity-50" value="<?= old('title', $page['title'] ?? '') ?>" placeholder="e.g. Privacy Policy" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold small text-secondary">Page Content</label>
                            <textarea name="content" id="editor" class="form-control"><?= old('content', $page['content'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-0 p-4 pb-0">
                        <h6 class="fw-bold text-dark mb-0">Search Engine Optimization (SEO)</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-secondary">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control bg-light bg-opacity-50" value="<?= old('meta_title', $page['meta_title'] ?? '') ?>" placeholder="SEO Optimized Title">
                        </div>
                        <div>
                            <label class="form-label fw-bold small text-secondary">Meta Description</label>
                            <textarea name="meta_description" class="form-control bg-light bg-opacity-50" rows="3" placeholder="Brief summary for search engines..."><?= old('meta_description', $page['meta_description'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-secondary">Status</label>
                            <select name="status" class="form-select border-2 border-light fw-bold">
                                <option value="published" <?= old('status', $page['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                                <option value="draft" <?= old('status', $page['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            </select>
                            <p class="text-muted x-small mt-2 mb-0">Draft pages won't be visible to public users.</p>
                        </div>

                        <?php if (isset($page)) : ?>
                            <div class="mb-4 p-3 bg-light rounded-3">
                                <div class="small text-secondary mb-1">Live URL:</div>
                                <div class="x-small text-primary fw-bold text-break"><?= base_url('page/' . $page['slug']) ?></div>
                            </div>
                        <?php endif; ?>

                        <div class="pt-2">
                            <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="save" style="width: 18px;"></i>
                                <?= isset($page) ? 'Update Page' : 'Save Page' ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Include CKEditor -->
<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        ClassicEditor
            .create(document.querySelector('#editor'))
            .catch(error => { console.error(error); });
    });
</script>

<style>
    .ck-editor__editable { min-height: 400px; }
</style>
<?= $this->endSection() ?>

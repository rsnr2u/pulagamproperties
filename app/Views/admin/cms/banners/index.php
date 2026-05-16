<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-2">
    <!-- Page Header -->
    <div class="bg-white p-4 rounded-4 mb-4 border shadow-sm d-flex justify-content-between align-items-center">
        <div>
            <h4 class="mb-1 fw-bold text-dark">Home Page Banners</h4>
            <p class="text-muted small mb-0">Manage the slideshow banners displayed on the homepage hero section.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-primary px-4 fw-bold rounded-3 shadow-sm" id="btnUploadBanners">
                <i data-lucide="plus" class="me-1 icon-sm"></i> Add Banners
            </button>
            <button type="submit" form="bannersForm" class="btn btn-primary px-4 fw-bold rounded-3 shadow-sm">
                <i data-lucide="save" class="me-1 icon-sm"></i> Save All Changes
            </button>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/cms/banners/update') ?>" method="POST" id="bannersForm">
        <?= csrf_field() ?>
        
        <div class="row g-4" id="banners-container">
            <?php if (!empty($banners)) : ?>
                <?php foreach ($banners as $banner) : ?>
                    <div class="col-lg-12">
                        <div class="card border-0 shadow-sm rounded-4 banner-card overflow-hidden">
                            <div class="row g-0">
                                <div class="col-md-3">
                                    <div class="position-relative h-100" style="min-height: 180px;">
                                        <img src="<?= base_url($banner['image']) ?>" class="w-100 h-100 object-fit-cover">
                                        <div class="position-absolute top-0 start-0 p-2">
                                            <span class="badge bg-dark bg-opacity-50 text-white border-0">Banner #<?= $banner['id'] ?></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9 border-start">
                                    <div class="card-body p-4">
                                        <input type="hidden" name="ids[]" value="<?= $banner['id'] ?>">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-secondary small">Banner Title</label>
                                                <input type="text" name="titles[]" class="form-control bg-light border-0" value="<?= esc($banner['title']) ?>" placeholder="e.g. Premium Real Estate">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold text-secondary small">Banner Subtitle</label>
                                                <input type="text" name="subtitles[]" class="form-control bg-light border-0" value="<?= esc($banner['subtitle']) ?>" placeholder="e.g. Trusted by thousands">
                                            </div>
                                            <div class="col-md-8">
                                                <label class="form-label fw-bold text-secondary small">Link URL</label>
                                                <input type="text" name="links[]" class="form-control bg-light border-0" value="<?= esc($banner['link']) ?>" placeholder="e.g. projects/guntur-venture">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label fw-bold text-secondary small">Sort Order</label>
                                                <input type="number" name="sort_orders[]" class="form-control bg-light border-0" value="<?= $banner['sort_order'] ?>">
                                            </div>
                                            <div class="col-md-2 d-flex align-items-end justify-content-end">
                                                <a href="<?= base_url('admin/cms/banners/delete/' . $banner['id']) ?>" class="btn btn-outline-danger w-100 rounded-3" onclick="return confirm('Remove this banner?')">
                                                    <i data-lucide="trash-2" class="icon-sm"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12">
                    <div class="bg-white p-5 rounded-4 border text-center border-dashed">
                        <i data-lucide="image" class="text-muted mb-3" style="width: 48px; height: 48px;"></i>
                        <h5>No banners added yet</h5>
                        <p class="text-muted">Click the "Add Banners" button to select images for the homepage slider.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </form>

    <!-- Hidden form for adding new banners -->
    <form action="<?= base_url('admin/cms/banners/store') ?>" method="POST" id="addBannersForm" style="display:none;">
        <?= csrf_field() ?>
        <div id="new-banners-inputs"></div>
    </form>
</div>

<style>
    .banner-card { transition: transform 0.2s; }
    .banner-card:hover { transform: translateY(-2px); }
    .object-fit-cover { object-fit: cover; }
    .border-dashed { border-style: dashed !important; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) window.lucide.createIcons();

        // Initialize Media Selector for multiple uploads
        initMediaSelector('btnUploadBanners', null, null, {
            multiple: true,
            callback: (selectedFiles) => {
                const container = document.getElementById('new-banners-inputs');
                container.innerHTML = '';
                
                selectedFiles.forEach(file => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'banner_images[]';
                    
                    // Standardize path
                    let path = file.url.includes('uploads/media/') ? 'uploads/media/' + file.url.split('/').pop() : file.url;
                    input.value = path;
                    container.appendChild(input);
                });

                if (selectedFiles.length > 0) {
                    document.getElementById('addBannersForm').submit();
                }
            }
        });
    });
</script>

<?= $this->endSection() ?>

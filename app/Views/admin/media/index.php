<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Media Library</h4>
            <p class="text-muted small mb-0">Manage and reuse your images across the platform.</p>
        </div>
        <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i data-lucide="upload-cloud" style="width: 18px;"></i> Upload Images
        </button>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm mb-4"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger border-0 shadow-sm mb-4"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Sidebar: Folders -->
        <div class="col-lg-2">
            <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 100px;">
                <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">Folders</h6>
                    <button class="btn btn-xs btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newFolderModal">
                        <i data-lucide="plus" style="width: 12px;"></i>
                    </button>
                </div>
                <div class="card-body p-2 pt-0">
                    <div class="d-flex flex-column gap-1">
                        <a href="<?= base_url('admin/media?folder=All') ?>" class="nav-link-folder <?= $activeFolder === 'All' ? 'active' : '' ?>">
                            <i data-lucide="layout-grid" class="icon-sm"></i> All Files
                        </a>
                        <hr class="my-2 opacity-50">
                        <?php foreach ($folders as $folder) : ?>
                            <a href="<?= base_url('admin/media?folder=' . urlencode($folder)) ?>" class="nav-link-folder <?= $activeFolder === $folder ? 'active' : '' ?>">
                                <i data-lucide="folder" class="icon-sm"></i> <?= $folder ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Grid -->
        <div class="col-lg-10">
            <!-- Media Grid -->
            <div class="card border-0 shadow-sm overflow-hidden rounded-4">
                <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group input-group-sm" style="max-width: 250px;">
                            <span class="input-group-text bg-light border-end-0"><i data-lucide="search" style="width: 14px;"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="Search files..." id="mediaSearch">
                        </div>
                        <span class="badge bg-light text-dark fw-bold px-3 py-2 border rounded-pill">
                            Folder: <?= $activeFolder ?>
                        </span>
                    </div>
                    <div class="text-muted small">Total: <?= count($media) ?> items</div>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3" id="mediaGrid">
                        <?php if (empty($media)) : ?>
                            <div class="col-12 text-center py-5">
                                <div class="text-muted mb-3"><i data-lucide="image" style="width: 48px; height: 48px; opacity: 0.2;"></i></div>
                                <h5>No media found in <?= $activeFolder ?></h5>
                                <p class="text-muted small">Start by uploading some images to this folder.</p>
                            </div>
                        <?php else : ?>
                            <?php foreach ($media as $item) : ?>
                                <div class="col-6 col-md-4 col-lg-2 media-item" data-name="<?= strtolower($item['file_name']) ?>">
                                    <div class="card h-100 border bg-light overflow-hidden hover-shadow transition position-relative">
                                        <div class="aspect-ratio-square position-relative d-flex align-items-center justify-content-center bg-white">
                                            <?php if (str_contains($item['file_type'], 'pdf')) : ?>
                                                <div class="text-center">
                                                    <i data-lucide="file-text" class="text-danger" style="width: 48px; height: 48px;"></i>
                                                    <div class="x-small mt-1 text-danger fw-bold">PDF</div>
                                                </div>
                                            <?php else : ?>
                                                <img src="<?= base_url('uploads/media/' . $item['file_path']) ?>" class="w-100 h-100 object-fit-cover" alt="<?= $item['file_name'] ?>">
                                            <?php endif; ?>
                                        </div>
                                        <div class="p-2 border-top bg-white">
                                            <div class="text-truncate x-small fw-bold mb-0" title="<?= $item['file_name'] ?>"><?= $item['file_name'] ?></div>
                                            <div class="text-muted x-small"><?= date('M d, Y', strtotime($item['created_at'])) ?></div>
                                        </div>
                                        <div class="media-actions position-absolute top-0 end-0 p-1 opacity-0 transition d-flex gap-1">
                                            <a href="<?= base_url('uploads/media/' . $item['file_path']) ?>" target="_blank" class="btn btn-xs btn-light border shadow-sm" title="View File">
                                                <i data-lucide="external-link" style="width: 12px;"></i>
                                            </a>
                                            <a href="<?= base_url('admin/media/delete/' . $item['id']) ?>" class="btn btn-xs btn-danger shadow-sm" onclick="return confirm('Delete this file?')" title="Delete">
                                                <i data-lucide="trash-2" style="width: 12px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold">Upload Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/media/upload') ?>" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Destination Folder</label>
                        <select name="folder" class="form-select border-2 border-light fw-bold">
                            <?php foreach ($folders as $folder) : ?>
                                <option value="<?= $folder ?>" <?= $activeFolder === $folder ? 'selected' : '' ?>><?= $folder ?></option>
                            <?php endforeach; ?>
                            <option value="New Folder">+ Create New Folder...</option>
                        </select>
                    </div>

                    <div id="newFolderContainer" class="mb-3" style="display: none;">
                        <label class="form-label fw-bold small text-secondary">New Folder Name</label>
                        <input type="text" id="newFolderName" class="form-control border-2 border-light" placeholder="Enter folder name...">
                    </div>

                    <div class="upload-zone border-2 border-dashed rounded-3 p-5 text-center bg-light position-relative hover:bg-white transition">
                        <input type="file" name="images[]" multiple class="position-absolute w-100 h-100 top-0 start-0 opacity-0 cursor-pointer" id="fileInput" accept="image/*,application/pdf">
                        <div class="py-2">
                            <i data-lucide="upload-cloud" class="text-primary mb-3" style="width: 48px; height: 48px;"></i>
                            <h6 class="fw-bold">Drag & Drop files here</h6>
                            <p class="text-muted small mb-0">Images and PDF files are supported</p>
                        </div>
                    </div>
                    <div id="fileList" class="mt-3 small text-muted"></div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4">Upload Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- New Folder Modal -->
<div class="modal fade" id="newFolderModal" tabindex="-1">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold">Create Folder</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/media/create-folder') ?>" method="POST">
                <div class="modal-body p-3">
                    <label class="form-label fw-bold small text-secondary">Folder Name</label>
                    <input type="text" name="name" class="form-control border-2 border-light" placeholder="e.g. Brochures" required autofocus>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="submit" class="btn btn-primary w-100">Create Folder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .aspect-ratio-square { aspect-ratio: 1/1; }
    .media-item:hover .media-actions { opacity: 1 !important; }
    .hover-shadow:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateY(-2px); }
    .transition { transition: all 0.2s ease; }
    .cursor-pointer { cursor: pointer; }
    .btn-xs { padding: 0.1rem 0.3rem; font-size: 0.75rem; }
    .nav-link-folder { display: flex; align-items: center; gap: 10px; padding: 10px 15px; border-radius: 10px; text-decoration: none; color: #64748b; font-weight: 500; font-size: 0.9rem; transition: all 0.2s; }
    .nav-link-folder:hover { background: #f1f5f9; color: var(--brand-primary); }
    .nav-link-folder.active { background: var(--brand-primary); color: #fff; }
    .icon-sm { width: 16px; height: 16px; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Search Filter
        const searchInput = document.getElementById('mediaSearch');
        const mediaItems = document.querySelectorAll('.media-item');

        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                mediaItems.forEach(item => {
                    const name = item.getAttribute('data-name');
                    item.style.display = name.includes(term) ? 'block' : 'none';
                });
            });
        }

        // Folder logic in upload
        const folderSelect = document.querySelector('select[name="folder"]');
        const newFolderContainer = document.getElementById('newFolderContainer');
        const newFolderNameInput = document.getElementById('newFolderName');

        if (folderSelect) {
            folderSelect.addEventListener('change', function() {
                if (this.value === 'New Folder') {
                    newFolderContainer.style.display = 'block';
                    newFolderNameInput.name = 'folder'; // Override name
                    this.name = ''; // Remove name from select
                } else {
                    newFolderContainer.style.display = 'none';
                    newFolderNameInput.name = '';
                    this.name = 'folder';
                }
            });
        }

        // File Selection Preview
        const fileInput = document.getElementById('fileInput');
        const fileList = document.getElementById('fileList');

        if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                const files = e.target.files;
                if (files.length > 0) {
                    fileList.innerHTML = `<i data-lucide="check-circle" style="width: 14px;"></i> ${files.length} files selected`;
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>

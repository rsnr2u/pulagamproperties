<!-- Media Selector Modal -->
<div class="modal fade" id="mediaSelectorModal" tabindex="-1" style="z-index: 2050;">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom py-3 px-4 bg-white sticky-top">
                <div class="d-flex align-items-center gap-3 flex-grow-1">
                    <h5 class="modal-title fw-bold mb-0">Select Media</h5>
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <span class="input-group-text bg-light border-end-0"><i data-lucide="search" style="width: 14px;"></i></span>
                        <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="Search images..." id="selectorSearch">
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <input type="file" id="inputSelectorFiles" multiple accept="image/*,application/pdf" style="display: none;">
                    <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" id="btnUploadSelector">
                        <i data-lucide="upload" style="width: 14px;"></i> Upload
                    </button>
                    <div class="vr mx-1"></div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-sm btn-primary px-3" id="insertMediaBtn" disabled>Insert Selected</button>
                </div>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="row g-0 h-100" style="min-height: 500px;">
                    <!-- Folder Sidebar -->
                    <div class="col-md-3 col-lg-2 border-end bg-white py-3">
                        <div class="px-3 mb-3 d-flex justify-content-between align-items-center">
                            <span class="small fw-bold text-uppercase text-muted letter-spacing-1">Folders</span>
                            <a href="javascript:void(0)" class="text-primary" id="btnNewFolderSelector" title="New Folder">
                                <i data-lucide="plus-circle" style="width: 16px; height: 16px;"></i>
                            </a>
                        </div>
                        <div class="d-flex flex-column gap-1 px-2" id="selectorFolders">
                            <!-- Populated via JS -->
                        </div>
                    </div>
                    <!-- Grid Content -->
                    <div class="col-md-9 col-lg-10 position-relative">
                        <div id="selectorLoader" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2 text-muted small">Loading media library...</p>
                        </div>
                        <div class="row g-2 p-3" id="selectorGrid" style="display: none;">
                            <!-- Items populated via JS -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .selector-item-card { cursor: pointer; transition: all 0.2s ease; border: 2px solid transparent !important; }
    .selector-item-card:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .selector-item-card.selected { border-color: var(--primary-color) !important; background: rgba(21, 48, 89, 0.05) !important; }
    .selector-item-card.selected .check-badge { display: flex !important; }
    .check-badge { width: 24px; height: 24px; background: var(--primary-color); color: #fff; border-radius: 50%; display: none; align-items: center; justify-content: center; position: absolute; top: 5px; right: 5px; z-index: 5; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
    .nav-link-folder { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 8px; text-decoration: none; color: #64748b; font-weight: 500; font-size: 0.85rem; transition: all 0.2s; }
    .nav-link-folder:hover { background: #f8f9fa; color: var(--primary-color); }
    .nav-link-folder.active { background: var(--primary-color) !important; color: #fff !important; }
</style>

<!-- Include Lodash for debounce -->
<script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>

<script>
    let mediaSelectorOptions = {
        multiple: false,
        onSelect: null,
        selectedIds: [],
        activeFolder: 'All'
    };

    let mediaModal = null;

    // Attach to window to ensure global availability
    window.openMediaSelector = function(options = {}) {
        mediaSelectorOptions = {
            multiple: options.multiple || false,
            onSelect: options.onSelect || null,
            selectedIds: [],
            activeFolder: 'All'
        };
        
        const insertMediaBtn = document.getElementById('insertMediaBtn');
        if (insertMediaBtn) insertMediaBtn.disabled = true;

        if (mediaModal) {
            mediaModal.show();
        } else {
            const modalEl = document.getElementById('mediaSelectorModal');
            if (modalEl) {
                mediaModal = new bootstrap.Modal(modalEl);
                mediaModal.show();
            }
        }

        loadFolders();
        loadMediaFiles();
    };

    async function loadFolders() {
        try {
            const response = await fetch(`<?= base_url('admin/media/api-folders') ?>`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const folders = await response.json();
            renderFolders(folders);
        } catch (e) {
            console.error('Failed to load folders', e);
            renderFolders(['All', 'General', 'Projects', 'Blog', 'Latest Updates', 'Settings']);
        }
    }

    function renderFolders(folders) {
        const selectorFolders = document.getElementById('selectorFolders');
        if (!selectorFolders) return;

        selectorFolders.innerHTML = folders.map(f => `
            <a href="javascript:void(0)" class="nav-link-folder ${mediaSelectorOptions.activeFolder === f ? 'active' : ''}" data-folder="${f}">
                <i data-lucide="${f === 'All' ? 'layout-grid' : 'folder'}" style="width: 14px;"></i> ${f}
            </a>
        `).join('');
        
        if (window.lucide) window.lucide.createIcons();

        document.querySelectorAll('#selectorFolders .nav-link-folder').forEach(link => {
            link.addEventListener('click', function() {
                mediaSelectorOptions.activeFolder = this.dataset.folder;
                document.querySelectorAll('#selectorFolders .nav-link-folder').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                loadMediaFiles();
            });
        });
    }

    async function loadMediaFiles(term = '') {
        const selectorGrid = document.getElementById('selectorGrid');
        const selectorLoader = document.getElementById('selectorLoader');
        if (!selectorGrid || !selectorLoader) return;

        selectorGrid.style.display = 'none';
        selectorLoader.style.display = 'block';

        try {
            const folderParam = mediaSelectorOptions.activeFolder !== 'All' ? `&folder=${encodeURIComponent(mediaSelectorOptions.activeFolder)}` : '';
            const response = await fetch(`<?= base_url('admin/media/api-list') ?>?search=${encodeURIComponent(term)}${folderParam}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            renderSelectorGrid(data);
        } catch (e) {
            console.error('Failed to load media', e);
        } finally {
            selectorLoader.style.display = 'none';
            selectorGrid.style.display = 'flex';
        }
    }

    function renderSelectorGrid(items) {
        const selectorGrid = document.getElementById('selectorGrid');
        if (!selectorGrid) return;

        if (!items || items.length === 0) {
            selectorGrid.innerHTML = '<div class="col-12 text-center py-5 text-muted">No images found.</div>';
            return;
        }

        selectorGrid.innerHTML = items.map(item => {
            const isPdf = item.file_type && item.file_type.includes('pdf');
            const previewHtml = isPdf 
                ? `<div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-white">
                    <i data-lucide="file-text" class="text-danger" style="width: 32px; height: 32px;"></i>
                    <span class="x-small fw-bold text-danger">PDF</span>
                   </div>`
                : `<img src="${item.url}" class="w-100 h-100 object-fit-cover" alt="${item.file_name}">`;

            return `
                <div class="col-4 col-md-3 col-lg-2">
                    <div class="card h-100 selector-item-card overflow-hidden position-relative" data-id="${item.id}" data-url="${item.url}" data-name="${item.file_path}">
                        <div class="check-badge"><i data-lucide="check" style="width: 14px;"></i></div>
                        <div class="aspect-ratio-square position-relative">
                            ${previewHtml}
                        </div>
                        <div class="p-1 border-top bg-white">
                            <div class="text-truncate x-small fw-bold" title="${item.file_name}">${item.file_name}</div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        if (window.lucide) window.lucide.createIcons();

        // Add Click Events
        document.querySelectorAll('.selector-item-card').forEach(card => {
            card.addEventListener('click', function() {
                const id = this.dataset.id;
                const insertMediaBtn = document.getElementById('insertMediaBtn');
                
                if (mediaSelectorOptions.multiple) {
                    if (this.classList.contains('selected')) {
                        this.classList.remove('selected');
                        mediaSelectorOptions.selectedIds = mediaSelectorOptions.selectedIds.filter(sid => sid !== id);
                    } else {
                        this.classList.add('selected');
                        mediaSelectorOptions.selectedIds.push(id);
                    }
                } else {
                    document.querySelectorAll('.selector-item-card').forEach(c => c.classList.remove('selected'));
                    this.classList.add('selected');
                    mediaSelectorOptions.selectedIds = [id];
                }

                if (insertMediaBtn) insertMediaBtn.disabled = mediaSelectorOptions.selectedIds.length === 0;
            });
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('mediaSelectorModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            mediaModal = new bootstrap.Modal(modalEl);
        }

        const selectorSearch = document.getElementById('selectorSearch');
        if (selectorSearch) {
            selectorSearch.addEventListener('input', _.debounce((e) => {
                loadMediaFiles(e.target.value);
            }, 300));
        }

        const insertMediaBtn = document.getElementById('insertMediaBtn');
        if (insertMediaBtn) {
            insertMediaBtn.addEventListener('click', () => {
                const selectedElements = document.querySelectorAll('.selector-item-card.selected');
                const selectedData = Array.from(selectedElements).map(el => ({
                    id: el.dataset.id,
                    url: el.dataset.url,
                    name: el.dataset.name
                }));

                if (mediaSelectorOptions.onSelect) {
                    mediaSelectorOptions.onSelect(mediaSelectorOptions.multiple ? selectedData : selectedData[0]);
                }
                
                if (mediaModal) mediaModal.hide();
            });
        }

        // Initialize New Folder Button for Selector
        const btnNewFolder = document.getElementById('btnNewFolderSelector');
        if (btnNewFolder) {
            btnNewFolder.addEventListener('click', async () => {
                const name = prompt("Enter new folder name:");
                if (name && name.trim()) {
                    try {
                        const formData = new FormData();
                        formData.append('name', name.trim());
                        const response = await fetch(`<?= base_url('admin/media/create-folder') ?>`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        await loadFolders();
                        mediaSelectorOptions.activeFolder = name.trim();
                        loadMediaFiles();
                    } catch (e) {
                        console.error('Failed to create folder', e);
                    }
                }
            });
        }

        // Initialize Upload Button for Selector
        const btnUpload = document.getElementById('btnUploadSelector');
        const inputFiles = document.getElementById('inputSelectorFiles');
        
        if (btnUpload && inputFiles) {
            btnUpload.addEventListener('click', () => inputFiles.click());
            
            inputFiles.addEventListener('change', async () => {
                if (inputFiles.files.length > 0) {
                    btnUpload.disabled = true;
                    const originalHtml = btnUpload.innerHTML;
                    btnUpload.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
                    
                    try {
                        const formData = new FormData();
                        for (let i = 0; i < inputFiles.files.length; i++) {
                            formData.append('images[]', inputFiles.files[i]);
                        }
                        formData.append('folder', mediaSelectorOptions.activeFolder);
                        
                        const response = await fetch(`<?= base_url('admin/media/upload') ?>`, {
                            method: 'POST',
                            body: formData,
                            headers: { 'X-Requested-With': 'XMLHttpRequest' }
                        });

                        const result = await response.json();
                        
                        if (result.status === 'success') {
                            await loadMediaFiles();
                        } else {
                            alert('Upload failed: ' + (result.message || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error('Upload failed', e);
                        alert('An error occurred during upload.');
                    } finally {
                        btnUpload.disabled = false;
                        btnUpload.innerHTML = originalHtml;
                        if (window.lucide) window.lucide.createIcons();
                        inputFiles.value = '';
                    }
                }
            });
        }
    });
</script>

<?= $this->extend('admin/seo_tools/layout') ?>

<?= $this->section('module_content') ?>

<!-- Page Header (Simplified for Sidebar View) -->
<div class="bg-white p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center shadow-sm">
    <div>
        <h5 class="mb-0 fw-bold text-dark">SEO Dashboard</h5>
        <p class="text-muted small mb-0">Manage your site's search engine optimization modules.</p>
    </div>
</div>

    <!-- Module Grid -->
    <div class="row g-4">
        <?php foreach ($modules as $module) : ?>
            <?php $isActive = ($settings[$module['setting_key']] ?? '0') === '1'; ?>
            <div class="col-xl-4 col-md-6">
                <div class="card border-0 shadow-sm rounded-3 h-100 seo-module-card <?= $isActive ? '' : 'disabled-module' ?>">
                    <div class="card-body p-4 text-center">
                        <div class="seo-module-icon mb-3 mx-auto d-flex align-items-center justify-content-center rounded-circle bg-light text-primary" style="width: 64px; height: 64px;">
                            <i data-lucide="<?= $module['icon'] ?>" style="width: 32px; height: 32px;"></i>
                        </div>
                        
                        <h5 class="fw-bold mb-2 text-dark"><?= $module['title'] ?></h5>
                        <p class="text-muted small mb-4 px-2" style="min-height: 40px;"><?= $module['desc'] ?></p>
                        
                        <div class="d-flex align-items-center justify-content-between border-top pt-3 mt-auto">
                            <a href="<?= base_url($module['route']) ?>" class="btn btn-link btn-sm text-decoration-none text-primary fw-bold p-0">
                                <i data-lucide="settings" class="me-1" style="width: 14px;"></i> Settings
                            </a>
                            
                            <div class="form-check form-switch p-0 m-0">
                                <input class="form-check-input module-toggle" type="checkbox" 
                                       data-key="<?= $module['setting_key'] ?>" 
                                       <?= $isActive ? 'checked' : '' ?>
                                       style="width: 2.5em; height: 1.25em; cursor: pointer;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .seo-module-card {
        transition: transform 0.2s ease, border-color 0.2s ease;
        border: 1px solid transparent !important;
    }
    .seo-module-card:hover {
        transform: translateY(-5px);
        border-color: #e5e7eb !important;
    }
    .disabled-module {
        opacity: 0.7;
    }
    .disabled-module .seo-module-icon {
        background-color: #f1f5f9 !important;
        color: #94a3b8 !important;
    }
    .disabled-module .btn-link {
        color: #94a3b8 !important;
        pointer-events: none;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) {
            window.lucide.createIcons();
        }

        // Module Toggle Logic
        const toggles = document.querySelectorAll('.module-toggle');
        toggles.forEach(toggle => {
            toggle.addEventListener('change', async function() {
                const key = this.getAttribute('data-key');
                const value = this.checked ? '1' : '0';
                const card = this.closest('.seo-module-card');
                
                // Visual update
                if (this.checked) {
                    card.classList.remove('disabled-module');
                } else {
                    card.classList.add('disabled-module');
                }

                try {
                    const response = await fetch('<?= base_url('admin/seo-tools/toggle-module') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                        },
                        body: JSON.stringify({ key, value })
                    });
                    
                    const result = await response.json();
                    if (result.status !== 'success') {
                        alert('Failed to update module state.');
                        this.checked = !this.checked; // Revert
                    }
                } catch (error) {
                    alert('Error connecting to server.');
                    this.checked = !this.checked; // Revert
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>

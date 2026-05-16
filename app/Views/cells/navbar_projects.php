<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle fw-medium <?= url_is('projects*') ? 'active' : '' ?>" href="#" id="projectsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Projects
    </a>
    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg py-3 rounded-4" aria-labelledby="projectsDropdown" style="min-width: 220px;">
        <li><a class="dropdown-item py-2 px-3 fw-bold text-primary d-flex align-items-center gap-2" href="<?= base_url('projects') ?>">
            <i data-lucide="layout-grid" width="16"></i> All Projects
        </a></li>
        
        <?php if (!empty($types)) : ?>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li><h6 class="dropdown-header text-dark fw-bold small text-uppercase tracking-wider">Property Type</h6></li>
            <?php foreach ($types as $type) : ?>
                <li><a class="dropdown-item py-2 px-3 small d-flex align-items-center justify-content-between" href="<?= base_url('property-type/' . $type['slug']) ?>">
                    <?= esc($type['name']) ?>
                    <i data-lucide="chevron-right" width="12" class="text-muted opacity-50"></i>
                </a></li>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($cities)) : ?>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li><h6 class="dropdown-header text-dark fw-bold small text-uppercase tracking-wider">Locations</h6></li>
            <?php foreach ($cities as $city) : ?>
                <li><a class="dropdown-item py-2 px-3 small d-flex align-items-center justify-content-between" href="<?= base_url('location/' . $city['slug']) ?>">
                    <?= esc($city['name']) ?>
                    <i data-lucide="map-pin" width="12" class="text-muted opacity-50"></i>
                </a></li>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($approvals)) : ?>
            <li><hr class="dropdown-divider opacity-50"></li>
            <li><h6 class="dropdown-header text-dark fw-bold small text-uppercase tracking-wider">Approval Type</h6></li>
            <?php foreach ($approvals as $approval) : ?>
                <li><a class="dropdown-item py-2 px-3 small d-flex align-items-center justify-content-between" href="<?= base_url('approval/' . $approval['slug']) ?>">
                    <?= esc($approval['name']) ?>
                    <i data-lucide="check-circle-2" width="12" class="text-muted opacity-50"></i>
                </a></li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</li>

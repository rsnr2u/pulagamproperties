<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_setting('site_name', 'CRM Admin') ?> | Dashboard</title>
    
    <!-- jQuery (Required for Summernote and some CRM features) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Fonts & Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Chart.js (for dashboard metrics) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CRM CSS -->
    <link rel="stylesheet" href="<?= base_url('admin/css/admin.css') ?>">
</head>
<body>

    <!-- CRM Top Navbar -->
    <nav class="navbar navbar-expand-lg navbar-crm sticky-top shadow-sm">
        <div class="container-fluid px-lg-4">
            <!-- Left: Company Name -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('admin/dashboard') ?>">
                <div class="bg-accent rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                    <i data-lucide="building" class="text-dark" style="width: 18px; height: 18px;"></i>
                </div>
                <span><?= get_setting('site_name', 'RealEstate CRM') ?></span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none text-white" type="button" data-bs-toggle="collapse" data-bs-target="#crmNavbar" aria-controls="crmNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <i data-lucide="menu"></i>
            </button>


            <!-- Center: Menu -->
            <div class="collapse navbar-collapse" id="crmNavbar">
                <ul class="navbar-nav mx-auto gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is('admin/dashboard') ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (str_contains(current_url(), 'admin/projects') || str_contains(current_url(), 'plot') || str_contains(current_url(), 'admin/property-types') || str_contains(current_url(), 'admin/cities') || str_contains(current_url(), 'admin/approval-types')) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Projects
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/projects') ?>"><i data-lucide="layout-grid" class="me-2 icon-sm"></i> All Projects</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/plot-management') ?>"><i data-lucide="map" class="me-2 icon-sm"></i> Plot Management</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/property-types') ?>"><i data-lucide="home" class="me-2 icon-sm"></i> Property Type</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/approval-types') ?>"><i data-lucide="shield-check" class="me-2 icon-sm"></i> Approval Type</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/cities') ?>"><i data-lucide="map-pin" class="me-2 icon-sm"></i> Locations</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (str_contains(current_url(), 'admin/pages') || str_contains(current_url(), 'admin/media') || str_contains(current_url(), 'admin/cms')) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            CMS
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/cms/home') ?>"><i data-lucide="home" class="me-2 icon-sm"></i> Home Page</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/cms/banners') ?>"><i data-lucide="layout" class="me-2 icon-sm"></i> Home Banners</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/cms/about') ?>"><i data-lucide="info" class="me-2 icon-sm"></i> About Us</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/media') ?>"><i data-lucide="image" class="me-2 icon-sm"></i> Media</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/pages') ?>"><i data-lucide="file-text" class="me-2 icon-sm"></i> Pages</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= str_contains(current_url(), 'enquiries') ? 'active' : '' ?>" href="<?= base_url('admin/enquiries') ?>">Enquiries</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= (str_contains(current_url(), 'admin/users') || str_contains(current_url(), 'admin/agents')) ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Users
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/users') ?>"><i data-lucide="shield-check" class="me-2 icon-sm"></i> Admin & Staff</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/roles') ?>"><i data-lucide="key" class="me-2 icon-sm"></i> Roles & Permissions</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/agents') ?>"><i data-lucide="handshake" class="me-2 icon-sm"></i> Channel Partners</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains(current_url(), 'admin/blog') ? 'active' : '' ?>" href="<?= base_url('admin/blog/posts') ?>">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_contains(current_url(), 'admin/latest-updates') ? 'active' : '' ?>" href="<?= base_url('admin/latest-updates') ?>">Latest Updates</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= str_contains(current_url(), 'seo-tools') ? 'active' : '' ?>" href="<?= base_url('admin/seo-tools') ?>">SEO Tools</a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link <?= str_contains(current_url(), 'settings') ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">System Settings</a>
                    </li>



                </ul>

                <!-- Right side: Actions -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Notifications -->
                    <button class="btn btn-link link-light p-0 text-decoration-none position-relative">
                        <i data-lucide="bell" style="width: 20px; height: 20px;"></i>
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-accent border border-light rounded-circle"></span>
                    </button>

                    <!-- User Profile Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-link link-light text-decoration-none dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow:none;">
                            <img src="https://ui-avatars.com/api/?name=Admin&background=facc3d&color=07332F" class="rounded-circle" style="width: 32px; height: 32px; border: 2px solid rgba(255,255,255,0.2);" alt="Profile">
                            <span class="d-none d-md-inline small fw-semibold">Admin</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 8px;">
                            <li><h6 class="dropdown-header">Signed in as Admin</h6></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/settings') ?>"><i data-lucide="user" class="me-2" style="width: 16px; height: 16px;"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2 text-danger fw-medium" href="<?= base_url('admin/logout') ?>"><i data-lucide="log-out" class="me-2" style="width: 16px; height: 16px;"></i> Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <main class="px-lg-4 py-4">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Global Media Selector Modal -->
    <?= view('admin/media/selector') ?>

    <!-- Base Scripts -->
    <script src="<?= base_url('admin/js/media-connector.js') ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Lucide Icons globally
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>

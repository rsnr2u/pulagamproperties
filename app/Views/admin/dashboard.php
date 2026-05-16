<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid p-0">
    
    <!-- 1. Welcome Section -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Welcome back, Admin</h1>
            <p class="text-muted small mb-0">Overview of your real estate operations</p>
        </div>
        <div>
            <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                <i data-lucide="download" style="width: 16px; height: 16px;"></i> Export Report
            </button>
        </div>
    </div>

    <!-- 2. KPI Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Projects -->
        <div class="col-sm-6 col-lg-3">
            <div class="card-crm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="kpi-label text-uppercase">Total Projects</p>
                        <h3 class="kpi-value"><?= $stats['projects'] ?? 0 ?></h3>
                    </div>
                    <div class="kpi-icon">
                        <i data-lucide="building-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Plots -->
        <div class="col-sm-6 col-lg-3">
            <div class="card-crm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="kpi-label text-uppercase">Total Plots</p>
                        <h3 class="kpi-value"><?= $stats['plots'] ?? 0 ?></h3>
                    </div>
                    <div class="kpi-icon">
                        <i data-lucide="map"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-sm-6 col-lg-3">
            <div class="card-crm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="kpi-label text-uppercase">Total Customers</p>
                        <h3 class="kpi-value"><?= $stats['customers'] ?? 0 ?></h3>
                    </div>
                    <div class="kpi-icon">
                        <i data-lucide="users"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Enquiries -->
        <div class="col-sm-6 col-lg-3">
            <div class="card-crm border-0" style="background-color: var(--primary-color);">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="kpi-label text-uppercase text-white-50">New Enquiries</p>
                        <h3 class="kpi-value text-white"><?= $stats['enquiries'] ?? 0 ?></h3>
                    </div>
                    <div class="kpi-icon" style="background-color: rgba(255,255,255,0.1); color: var(--accent-color);">
                        <i data-lucide="message-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Quick Actions -->
    <div class="mb-4">
        <h6 class="fw-bold mb-3 text-muted text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">Quick Actions</h6>
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/projects/create') ?>" class="quick-action-box">
                    <i data-lucide="plus-circle"></i>
                    Add Project
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/plot-management/create') ?>" class="quick-action-box">
                    <i data-lucide="map-pin"></i>
                    Add Plot
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/customers/create') ?>" class="quick-action-box">
                    <i data-lucide="user-plus"></i>
                    Add Customer
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="<?= base_url('admin/invoices/create') ?>" class="quick-action-box">
                    <i data-lucide="file-text"></i>
                    Generate Invoice
                </a>
            </div>
        </div>
    </div>

    <!-- 4. Main Grid (Charts & Status) -->
    <div class="row g-4 mb-4">
        <!-- 70% Chart -->
        <div class="col-lg-8">
            <div class="card-crm d-flex flex-column">
                <div class="card-crm-header">
                    <i data-lucide="bar-chart-2" style="width: 20px; height: 20px;"></i> Enquiries Overview
                </div>
                <div class="flex-grow-1 position-relative" style="min-height: 300px;">
                    <canvas id="enquiriesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- 30% Plot Status -->
        <div class="col-lg-4">
            <div class="card-crm d-flex flex-column">
                <div class="card-crm-header">
                    <i data-lucide="pie-chart" style="width: 20px; height: 20px;"></i> Plot Status
                </div>
                <div class="flex-grow-1 d-flex flex-column justify-content-center pt-2">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-muted">Available</span>
                            <span class="small fw-bold text-success"><?= $plot_status['available'] ?? 0 ?></span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: <?= max((($plot_status['available'] ?? 0) / max(array_sum($plot_status), 1)) * 100, 5) ?>%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-muted">Booked</span>
                            <span class="small fw-bold text-warning"><?= $plot_status['booked'] ?? 0 ?></span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: <?= max((($plot_status['booked'] ?? 0) / max(array_sum($plot_status), 1)) * 100, 5) ?>%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small fw-semibold text-muted">Allotted</span>
                            <span class="small fw-bold text-primary"><?= $plot_status['allotted'] ?? 0 ?></span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" style="background-color: var(--primary-color); width: <?= max((($plot_status['allotted'] ?? 0) / max(array_sum($plot_status), 1)) * 100, 5) ?>%"></div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top text-center">
                        <p class="text-muted small mb-1">Total Monitored Plots</p>
                        <h4 class="fw-bold text-dark"><?= array_sum($plot_status) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Recent Activity -->
    <div class="card-crm p-0 overflow-hidden">
        <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold" style="color: var(--primary-color);"><i data-lucide="clock" class="me-2" style="width: 18px; height: 18px; display: inline-block;"></i> Latest Enquiries</h6>
            <a href="<?= base_url('admin/enquiries') ?>" class="text-muted small fw-medium text-decoration-none hover:text-primary">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table-crm">
                <thead>
                    <tr>
                        <th>Client Name</th>
                        <th>Phone</th>
                        <th>Project / Interest</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_enquiries)) : ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No recent leads found.</td></tr>
                    <?php else : ?>
                        <?php foreach ($recent_enquiries as $enquiry) : ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?= esc($enquiry['name']) ?></div>
                                <div class="small text-muted"><?= esc($enquiry['email']) ?></div>
                            </td>
                            <td class="fw-medium text-muted"><?= esc($enquiry['phone']) ?></td>
                            <td>
                                <span class="badge bg-light text-dark border fw-medium px-2 py-1"><?= esc($enquiry['subject'] ?? 'General Inquiry') ?></span>
                            </td>
                            <td class="text-center">
                                <?php if ($enquiry['status'] === 'new'): ?>
                                    <span class="badge rounded-pill" style="background-color: rgba(7, 51, 47, 0.1); color: var(--primary-color);">New</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-light text-muted border">Contacted</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Chart Serialization -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('enquiriesChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Inbound Leads',
                    data: <?= $monthly_enquiries ?? '[]' ?>,
                    backgroundColor: '#07332F',
                    borderRadius: 4,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [2, 4], color: '#e9ecef', drawBorder: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false }
                    }
                }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>


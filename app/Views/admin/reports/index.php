<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="h3 fw-bold text-primary mb-1">CRM Intelligence & Reports</h1>
            <p class="text-muted small">Analyze your sales performance, collection trends, and customer conversions.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="bg-white bg-opacity-25 p-2 rounded-3">
                        <i data-lucide="indian-rupee" width="20"></i>
                    </div>
                </div>
                <p class="small opacity-75 mb-0 fw-bold">Total Collections</p>
                <h3 class="fw-bold mb-0">₹<?= number_format($total_collection) ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Project Wise Sales -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Project Performance</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="text-muted small">
                                <tr>
                                    <th>Project Name</th>
                                    <th class="text-center">Plots Sold</th>
                                    <th class="text-end">Total Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($project_sales as $ps): ?>
                                    <tr>
                                        <td class="fw-bold text-primary"><?= esc($ps['project_title']) ?></td>
                                        <td class="text-center"><?= $ps['total_plots'] ?></td>
                                        <td class="text-end fw-bold">₹<?= number_format($ps['total_value']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Conversion Funnel -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white text-dark">
                <div class="card-header bg-transparent border-0 p-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Customer Conversion</h5>
                </div>
                <div class="card-body p-4">
                    <?php foreach($customer_stats as $stat): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small fw-bold text-uppercase opacity-75"><?= $stat['status'] ?></span>
                                <span class="small fw-bold"><?= $stat['count'] ?></span>
                            </div>
                            <div class="progress rounded-pill" style="height: 6px;">
                                <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: <?= min(100, $stat['count'] * 10) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

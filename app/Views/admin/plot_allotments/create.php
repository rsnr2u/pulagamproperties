<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="container py-2">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item small"><a href="<?= base_url('admin/plot-allotments') ?>">Allotments</a></li>
                    <li class="breadcrumb-item active small" aria-current="page">New Allotment</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold text-primary mb-1">Create Allotment</h1>
            <p class="text-muted small mb-0">Assign a plot to a booked customer and set final pricing.</p>
        </div>
    </div>

    <form action="<?= base_url('admin/plot-allotments/store') ?>" method="POST">
        <?= csrf_field() ?>
        <div class="row g-4">
            <!-- Left Column: Selection -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold mb-0">1. Customer & Project Selection</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Select Booked Customer <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-select border-light bg-light" required>
                                <option value="">Search and select customer...</option>
                                <?php foreach($customers as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone']) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <div class="x-small text-muted mt-1">Only customers with "Booked" status are displayed here.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Select Project <span class="text-danger">*</span></label>
                            <select name="project_id" class="form-select border-light bg-light" required id="project_select" onchange="loadAvailablePlots(this.value)">
                                <option value="">Choose Project...</option>
                                <?php foreach($projects as $p): ?>
                                    <option value="<?= $p['id'] ?>"><?= esc($p['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold">Select Available Plot <span class="text-danger">*</span></label>
                            <select name="plot_id" class="form-select border-light bg-light" required id="plot_select" onchange="updatePlotDetails(this)">
                                <option value="">First choose a project...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold mb-0">2. Allotment Details</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Allotment Date <span class="text-danger">*</span></label>
                                <input type="date" name="allotment_date" class="form-control border-light bg-light" required value="<?= date('Y-m-d') ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Notes / Comments</label>
                                <textarea name="notes" class="form-control border-light bg-light" rows="3" placeholder="Enter any specific terms or notes..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Pricing & Summary -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="fw-bold mb-0">3. Pricing Section</h6>
                    </div>
                    <div class="card-body p-4">
                        <div id="plot_info_card" class="mb-4 d-none">
                            <div class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary border-opacity-10 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-primary mb-0">Plot #<span id="display_plot_no"></span></h6>
                                    <span class="badge bg-primary rounded-pill small">Available</span>
                                </div>
                                <div class="row g-2 x-small text-muted">
                                    <div class="col-6">Size: <span class="fw-bold text-dark"><span id="display_plot_size"></span> Sq.Yds</span></div>
                                    <div class="col-6">Facing: <span class="fw-bold text-dark" id="display_plot_facing"></span></div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Base Price (Market Rate)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">₹</span>
                                <input type="number" id="base_price" class="form-control border-light bg-light fw-bold" readonly placeholder="0.00">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Offer / Discount (₹)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">₹</span>
                                <input type="number" name="discount" id="discount_amount" class="form-control border-light bg-light" placeholder="0.00" oninput="calculateFinal()">
                            </div>
                        </div>

                        <div class="mb-0 pt-3 border-top mt-3">
                            <label class="form-label small fw-bold text-primary">Final Agreed Price <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-primary text-white border-0">₹</span>
                                <input type="number" name="total_price" id="final_price" class="form-control border-primary border-opacity-25 bg-primary bg-opacity-10 fw-bold text-primary" required placeholder="0.00">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-3 shadow-sm py-3">
                                <i data-lucide="check-circle" width="20" class="me-2"></i> Allot Plot Now
                            </button>
                            <a href="<?= base_url('admin/plot-allotments') ?>" class="btn btn-light fw-bold rounded-3 py-2">Cancel</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function loadAvailablePlots(projectId) {
        if (!projectId) return;
        const plotSelect = document.getElementById('plot_select');
        plotSelect.innerHTML = '<option value="">Loading available plots...</option>';

        fetch('<?= base_url('admin/plot-allotments/get_available_plots') ?>/' + projectId)
            .then(response => response.json())
            .then(data => {
                plotSelect.innerHTML = '<option value="">Choose Plot...</option>';
                data.forEach(plot => {
                    const opt = document.createElement('option');
                    opt.value = plot.id;
                    opt.text = `Plot #${plot.plot_number} (${plot.plot_size} ${plot.size_unit})`;
                    // Store plot data in dataset for easy access
                    opt.dataset.size = plot.plot_size;
                    opt.dataset.facing = plot.facing;
                    opt.dataset.no = plot.plot_number;
                    plotSelect.add(opt);
                });
            });
    }

    function updatePlotDetails(select) {
        const opt = select.options[select.selectedIndex];
        if (!opt.value) {
            document.getElementById('plot_info_card').classList.add('d-none');
            return;
        }

        document.getElementById('plot_info_card').classList.remove('d-none');
        document.getElementById('display_plot_no').innerText = opt.dataset.no;
        document.getElementById('display_plot_size').innerText = opt.dataset.size;
        document.getElementById('display_plot_facing').innerText = opt.dataset.facing;
        
        // Assuming base price calculation if needed, otherwise user enters
        // For now, let's keep it manual or based on size
    }

    function calculateFinal() {
        const base = parseFloat(document.getElementById('base_price').value) || 0;
        const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
        document.getElementById('final_price').value = base - discount;
    }
</script>

<style>
    .x-small { font-size: 0.7rem; }
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; line-height: 1; vertical-align: middle; }
    .form-control:focus, .form-select:focus { border-color: #153059 !important; box-shadow: none !important; }
</style>

<?= $this->endSection() ?>

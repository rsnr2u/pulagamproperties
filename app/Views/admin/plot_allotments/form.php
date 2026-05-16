<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/plot-management') ?>" class="d-inline-flex align-items-center g-1.5 text-secondary hover:text-primary small fw-medium transition mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Return to Plot Inventory
    </a>
    <h1 class="fs-3 fw-bold text-dark tracking-tight"><?= $title ?></h1>
    <p class="text-secondary small mt-1">Legally link a customer profile to an available inventory plot.</p>
</div>

<form action="<?= base_url('admin/plot-allotments/store') ?>" method="POST" class="max-w-3xl">
    <?= csrf_field() ?>

    <div class="bg-white rounded-4 shadow-sm border border-slate-100 p-2 space-y-8">
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <!-- Project Selection -->
            <div>
                <label for="project_id" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Select Project</label>
                <select class="form-select" name="project_id" id="project_id" onchange="loadPlots(this.value)" class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none appearance-none bg-light fw-bold text-secondary bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                    <option value="">-- Choose Project --</option>
                    <?php foreach ($projects as $p) : ?>
                        <option value="<?= $p['id'] ?>" <?= (isset($selectedPlot) && $selectedPlot['project_id'] == $p['id']) ? 'selected' : '' ?>><?= esc($p['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Plot Selection -->
            <div>
                <label for="plot_id" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Select Available Plot</label>
                <select class="form-select" name="plot_id" id="plot_id" class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none appearance-none bg-primary-subtle/30 fw-bold text-primary bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                    <option value="">-- First Select Project --</option>
                    <?php if (isset($selectedPlot)): ?>
                        <option value="<?= $selectedPlot['id'] ?>" selected>Plot #<?= esc($selectedPlot['plot_number']) ?> (<?= esc($selectedPlot['plot_size']) ?>)</option>
                    <?php endif; ?>
                </select>
            </div>
        </div>

        <!-- Customer Selection -->
        <div>
            <label for="customer_id" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Allot to Customer</label>
            <select class="form-select" name="customer_id" id="customer_id" class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none appearance-none fw-bold text-dark bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                <option value="">-- Search Customer Profile --</option>
                <?php foreach ($customers as $c) : ?>
                    <option value="<?= $c['id'] ?>"><?= esc($c['name']) ?> (<?= esc($c['phone']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row row-cols-1 row-cols-md-2 g-4">
            <div>
                <label for="allotment_date" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Allocation Date</label>
                <input class="form-control" type="date" name="allotment_date" id="allotment_date" value="<?= date('Y-m-d') ?>" 
                    class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none fw-bold text-secondary">
            </div>
            <div>
                <label for="booking_status" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Booking Status</label>
                <select class="form-select" name="booking_status" id="booking_status" class="w-100 px-2 py-2 rounded-3 border border-slate-200 small fw-semibold outline-none bg-light focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                    <option value="booked">Booked (Reservation)</option>
                    <option value="confirmed">Confirmed (Allocation)</option>
                </select>
            </div>
        </div>

        <div>
            <label for="notes" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Transaction Notes</label>
            <textarea class="form-control w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none resize-none small placeholder-slate-300" placeholder="Special conditions, payment reminders, etc."></textarea>
        </div>

        <button type="submit" class="w-100 bg-primary text-white text-white fw-bolder py-2 rounded-4 hover:bg-indigo-700 transition shadow-xl shadow-indigo-100 flex align-items-center justify-content-center g-2">
            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            Confirm & Initialize Allotment
        </button>
    </div>
</form>

<script>
    async function loadPlots(projectId) {
        const plotSelect = document.getElementById('plot_id');
        if (!projectId) {
            plotSelect.innerHTML = '<option value="">-- First Select Project --</option>';
            return;
        }

        plotSelect.innerHTML = '<option value="">Loading plots...</option>';
        try {
            const response = await fetch(`<?= base_url('admin/plot-allotments/api-plots') ?>/${projectId}`);
            const plots = await response.json();
            
            plotSelect.innerHTML = '<option value="">-- Select Available Plot --</option>';
            plots.forEach(plot => {
                plotSelect.innerHTML += `<option value="${plot.id}">Plot #${plot.plot_number} (${plot.plot_size} ${plot.size_unit}) - ${plot.status}</option>`;
            });
        } catch (e) {
            console.error('Failed to load plots', e);
            plotSelect.innerHTML = '<option value="">Error loading plots</option>';
        }
    }
</script>
<?= $this->endSection() ?>

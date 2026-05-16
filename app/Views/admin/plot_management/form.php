<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="mb-3">
    <a href="<?= base_url('admin/plot-management') ?>" class="d-inline-flex align-items-center g-1.5 text-secondary hover:text-primary small fw-medium transition mb-2">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Wait to Inventory
    </a>
    <h1 class="fs-3 fw-bold text-dark tracking-tight"><?= $title ?></h1>
</div>

<form action="<?= base_url('admin/plot-management/store') ?>" method="POST" class="max-w-2xl">
    <?= csrf_field() ?>

    <div class="bg-white rounded-4 shadow-sm border border-slate-100 p-2 space-y-6">
        <div>
            <label for="project_id" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Parent Project</label>
            <select class="form-select" name="project_id" id="project_id" class="w-100 px-2 py-2 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                <option value="">-- Select Project --</option>
                <?php foreach($projects as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= esc($p['title']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row row-cols-2 g-3">
            <div>
                <label for="plot_number" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Plot Number</label>
                <input class="form-control w-100 px-2 py-2.5 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none" placeholder="Ex: 101, A-12">
            </div>
            <div>
                <label for="plot_size" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Size / Dimension</label>
                <div class="flex g-2">
                    <input class="form-control flex-fill px-2 py-2.5 rounded-3 border border-slate-200 focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 outline-none">
                    <select class="form-select" name="size_unit" class="w-24 px-2 py-2.5 rounded-3 border border-slate-200 bg-light">
                        <option value="sqyd">Sq.Yd</option>
                        <option value="sqft">Sq.Ft</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row row-cols-2 g-3">
            <div>
                <label for="facing" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Facing Direction</label>
                <select class="form-select" name="facing" class="w-100 px-2 py-2 rounded-3 border border-slate-200 appearance-none bg-no-repeat bg-[right_1rem_center]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%2224%22 height=%2224%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%2394a3b8%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22%3E%3Cpolyline points=%226 9 12 15 18 9%22%3E%3C/polyline%3E%3C/svg%3E')">
                    <option value="east">East</option>
                    <option value="west">West</option>
                    <option value="north">North</option>
                    <option value="south">South</option>
                    <option value="northeast">North-East</option>
                    <option value="northwest">North-West</option>
                    <option value="southeast">South-East</option>
                    <option value="southwest">South-West</option>
                </select>
            </div>
            <div>
                <label for="status" class="d-block text-[11px] fw-bold text-secondary text-uppercase tracking-widest mb-1.5 ml-1">Initial Status</label>
                <select class="form-select" name="status" class="w-100 px-2 py-2 rounded-3 border border-slate-200">
                    <option value="available">Available</option>
                    <option value="booked">Booked</option>
                </select>
            </div>
        </div>

        <button type="submit" class="w-100 bg-primary text-white text-white fw-bold py-2 rounded-3 hover:bg-indigo-700 transition shadow-lg flex align-items-center justify-content-center g-2">
            <i data-lucide="save" class="w-5 h-5"></i>
            Register Plot
        </button>
    </div>
</form>
<?= $this->endSection() ?>

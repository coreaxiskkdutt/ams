<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('parent/transport') ?>">Transport</a></li>
            <li class="breadcrumb-item active">Select Stop</li>
        </ol>
    </nav>
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-pencil fs-5 text-warning"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Select Transport Stop</h2>
            <p class="text-muted small mb-0">Choose a bus route and stop for <?= esc($child['first_name'] . ' ' . $child['last_name']) ?></p>
        </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <?php if ($currentAssignment): ?>
    <div class="alert alert-info d-flex align-items-center py-2 small mb-3">
        <i class="bi bi-info-circle me-2"></i>
        Currently assigned to <strong><?= esc($currentAssignment['route_name'] ?? 'N/A') ?></strong> — <strong><?= esc($currentAssignment['stop_name'] ?? 'N/A') ?></strong>.
        Select a new option below to change.
    </div>
    <?php endif; ?>

    <div class="card border shadow-sm">
        <div class="card-body p-4">
            <form method="post" action="<?= base_url('parent/transport/save/' . $child['id']) ?>">
                <?= csrf_field() ?>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bus Route</label>
                        <select name="route_id" id="routeSelect" class="form-select">
                            <option value="">— Select a route —</option>
                            <?php foreach ($routes as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= $currentAssignment && (int)$currentAssignment['route_id'] === (int)$r['id'] ? 'selected' : '' ?>><?= esc($r['route_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Bus Stop</label>
                        <select name="stop_id" id="stopSelect" class="form-select">
                            <option value="">— Select a route first —</option>
                        </select>
                    </div>
                </div>

                <div id="stopsPreview" class="mb-4" style="display:none;">
                    <div class="bg-light rounded-3 p-3">
                        <h6 class="fw-bold mb-2"><i class="bi bi-signpost-2 me-1"></i>Available Stops</h6>
                        <div id="stopsList" class="d-flex flex-column gap-2 small"></div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Transport Stop</button>
                    <a href="<?= base_url('parent/transport') ?>" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const stopsByRoute = <?= json_encode($stopsByRoute) ?>;
const currentStopId = <?= $currentAssignment ? (int)$currentAssignment['stop_id'] : 'null' ?>;

function updateStops() {
    const routeId = document.getElementById('routeSelect').value;
    const stopSelect = document.getElementById('stopSelect');
    const preview = document.getElementById('stopsPreview');
    const list = document.getElementById('stopsList');

    stopSelect.innerHTML = '<option value="">— Select a stop —</option>';
    preview.style.display = 'none';

    if (!routeId || !stopsByRoute[routeId]) return;

    const stops = stopsByRoute[routeId];
    let hasSelected = false;

    stops.forEach(function(s) {
        const opt = document.createElement('option');
        opt.value = s.id;
        opt.textContent = s.stop_name + (s.pickup_time ? ' (' + s.pickup_time + ')' : '');
        if (currentStopId && parseInt(s.id) === currentStopId) {
            opt.selected = true;
            hasSelected = true;
        }
        stopSelect.appendChild(opt);
    });

    list.innerHTML = '';
    stops.forEach(function(s) {
        const div = document.createElement('div');
        div.className = 'bg-white rounded-2 px-3 py-2 border d-flex justify-content-between align-items-center';
        let info = '<span><i class="bi bi-geo-alt text-primary me-1"></i><strong>' + s.stop_name + '</strong></span>';
        let details = '';
        if (s.pickup_time) details += '<span class="text-muted ms-2"><i class="bi bi-sunrise me-1"></i>' + s.pickup_time + '</span>';
        if (s.drop_time) details += '<span class="text-muted ms-2"><i class="bi bi-sunset me-1"></i>' + s.drop_time + '</span>';
        if (parseFloat(s.fare) > 0) details += '<span class="fw-semibold text-success ms-2">₹' + parseFloat(s.fare).toFixed(2) + '</span>';
        div.innerHTML = info + (details ? '<div class="small">' + details + '</div>' : '');
        list.appendChild(div);
    });

    preview.style.display = 'block';
}

document.getElementById('routeSelect').addEventListener('change', updateStops);
updateStops();
</script>
<?= view('layouts/footer') ?>

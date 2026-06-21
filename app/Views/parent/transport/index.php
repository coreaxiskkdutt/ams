<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-bus-front fs-5 text-primary"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0">View and manage your children's bus route and stop</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('info')): ?>
    <div class="alert alert-info py-2 small"><?= session()->getFlashdata('info') ?></div>
    <?php endif; ?>

    <?php if (empty($children)): ?>
    <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No children linked to your account.</p></div></div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($children as $child): ?>
        <?php $a = $assignments[$child['id']] ?? null; ?>
        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:48px;height:48px;"><i class="bi bi-person-circle fs-4 text-primary"></i></div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-0"><?= esc($child['first_name'] . ' ' . $child['last_name']) ?></h5>
                            <small class="text-muted"><?= esc(ucfirst($child['college_type'] ?? 'N/A')) ?> — Yr <?= $child['current_year'] ?? '?' ?><?= $child['current_semester'] !== null ? ' Sem ' . $child['current_semester'] : '' ?></small>
                        </div>
                    </div>

                    <?php if ($a): ?>
                    <div class="bg-light rounded-3 p-3 mb-3">
                        <div class="fw-semibold mb-2"><i class="bi bi-signpost-2 me-1 text-success"></i>Assigned Route</div>
                        <div class="d-flex flex-column gap-1 small">
                            <div><span class="text-muted">Route:</span> <strong><?= esc($a['route_name'] ?? 'N/A') ?></strong></div>
                            <div><span class="text-muted">Stop:</span> <strong><?= esc($a['stop_name'] ?? 'N/A') ?></strong></div>
                            <?php if (!empty($a['pickup_time'])): ?>
                            <div><span class="text-muted">Pickup:</span> <strong><?= esc($a['pickup_time']) ?></strong></div>
                            <?php endif; ?>
                            <?php if (!empty($a['drop_time'])): ?>
                            <div><span class="text-muted">Drop:</span> <strong><?= esc($a['drop_time']) ?></strong></div>
                            <?php endif; ?>
                            <?php if (!empty($a['fare']) && $a['fare'] > 0): ?>
                            <div><span class="text-muted">Fare:</span> <strong>₹<?= number_format((float)$a['fare'], 2) ?></strong></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?= base_url('parent/transport/select/' . $child['id']) ?>" class="btn btn-outline-warning btn-sm w-100"><i class="bi bi-pencil me-1"></i>Change Stop</a>
                    <?php else: ?>
                    <div class="bg-light rounded-3 p-3 mb-3 text-center">
                        <i class="bi bi-bus-front fs-2 text-muted d-block mb-2"></i>
                        <p class="small text-muted mb-0">No transport assigned yet</p>
                    </div>
                    <a href="<?= base_url('parent/transport/select/' . $child['id']) ?>" class="btn btn-primary btn-sm w-100"><i class="bi bi-plus-circle me-1"></i>Select a Stop</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>

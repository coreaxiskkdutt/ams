<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/transport/routes') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Routes</a><h2 class="fs-4 fw-bold mb-0 mt-2">Stops: <?= esc($route['route_name']) ?></h2></div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <div class="row g-3">
    <div class="col-md-5">
      <div class="card border shadow-sm">
        <div class="card-header bg-white fw-semibold py-3"><i class="bi bi-plus-circle me-1"></i>Add Stop</div>
        <div class="card-body">
          <form method="post" action="<?= base_url("admin/transport/stops/{$route['id']}") ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <div class="row g-2">
              <div class="col-12"><label class="form-label small fw-semibold">Stop Name</label><input type="text" name="stop_name" class="form-control form-control-sm" required></div>
              <div class="col-4"><label class="form-label small fw-semibold">Order</label><input type="number" name="stop_order" class="form-control form-control-sm" value="<?= count($stops) + 1 ?>"></div>
              <div class="col-4"><label class="form-label small fw-semibold">Pickup</label><input type="time" name="pickup_time" class="form-control form-control-sm"></div>
              <div class="col-4"><label class="form-label small fw-semibold">Drop</label><input type="time" name="drop_time" class="form-control form-control-sm"></div>
              <div class="col-12"><label class="form-label small fw-semibold">Fare (₹)</label><input type="number" step="0.01" name="fare" class="form-control form-control-sm" value="0"></div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm mt-3">Add Stop</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-md-7">
      <div class="card border shadow-sm">
        <div class="card-header bg-white fw-semibold py-3"><i class="bi bi-list-ol me-1"></i>Stops (<?= count($stops) ?>)</div>
        <div class="list-group list-group-flush">
          <?php if (empty($stops)): ?>
          <div class="list-group-item text-muted text-center py-3 small">No stops added</div>
          <?php else: ?>
          <?php foreach ($stops as $s): ?>
          <div class="list-group-item d-flex align-items-center justify-content-between py-2">
            <div>
              <span class="badge bg-secondary me-2">#<?= $s['stop_order'] ?></span>
              <span class="fw-semibold small"><?= esc($s['stop_name']) ?></span>
              <?php if ($s['pickup_time']): ?><span class="text-muted" style="font-size:0.75rem;"> &middot; Pickup <?= $s['pickup_time'] ?></span><?php endif; ?>
              <?php if ($s['drop_time']): ?><span class="text-muted" style="font-size:0.75rem;"> &middot; Drop <?= $s['drop_time'] ?></span><?php endif; ?>
              <?php if ($s['fare'] > 0): ?><span class="text-muted" style="font-size:0.75rem;"> &middot; ₹<?= number_format($s['fare'], 0) ?></span><?php endif; ?>
            </div>
            <form method="post" action="<?= base_url("admin/transport/stops/{$route['id']}") ?>" class="m-0">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="stop_id" value="<?= $s['id'] ?>">
              <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2"><i class="bi bi-x"></i></button>
            </form>
          </div>
          <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

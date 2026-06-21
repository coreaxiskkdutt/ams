<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/transport/assignments') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Assignments</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <form method="post" action="<?= base_url('admin/transport/assignments/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">Student</label>
            <select name="student_id" class="form-select form-select-sm">
              <option value="">Select student</option>
              <?php foreach ($students as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Route</label>
            <select name="route_id" class="form-select form-select-sm">
              <option value="">Select route</option>
              <?php foreach ($routes as $r): ?>
              <option value="<?= $r['id'] ?>"><?= esc($r['route_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Stop</label>
            <select name="stop_id" class="form-select form-select-sm">
              <option value="">Select stop</option>
              <?php foreach ($stops as $s): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['stop_name']) ?> (Route #<?= $s['route_id'] ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-bus-front me-1"></i>Assign Transport</button></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

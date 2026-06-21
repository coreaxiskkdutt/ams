<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/hostel/allocations') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Allocations</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <form method="post" action="<?= base_url('admin/hostel/allocations/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">Student</label>
            <select name="student_id" class="form-select form-select-sm">
              <option value="">Select student</option>
              <?php foreach ($students as $s): ?>
              <?php if (!in_array($s['id'], $allocatedIds)): ?>
              <option value="<?= $s['id'] ?>"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></option>
              <?php endif; ?>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Room</label>
            <select name="room_id" class="form-select form-select-sm">
              <option value="">Select room</option>
              <?php foreach ($rooms as $r): ?>
              <option value="<?= $r['id'] ?>"><?= esc($r['room_number']) ?> (Floor <?= $r['floor'] ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">End Date</label><input type="date" name="end_date" class="form-control form-control-sm"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Fee Amount (₹)</label><input type="number" step="0.01" name="fee_amount" class="form-control form-control-sm"></div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-house-check me-1"></i>Allocate Room</button></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

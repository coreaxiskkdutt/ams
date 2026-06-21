<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($rooms) ?> rooms</p></div>
    <div class="d-flex gap-2">
      <a href="<?= base_url('admin/hostel/allocations') ?>" class="btn btn-outline-info btn-sm"><i class="bi bi-people me-1"></i>Allocations</a>
      <a href="<?= base_url('admin/hostel/rooms/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Room</a>
    </div>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="row g-3">
    <?php if (empty($rooms)): ?>
    <div class="col-12"><div class="card border shadow-sm"><div class="card-body text-center text-muted py-4 small">No rooms added yet</div></div></div>
    <?php else: ?>
    <?php foreach ($rooms as $r): ?>
    <?php $occ = $occupancyMap[$r['id']] ?? 0; $pct = $r['capacity'] > 0 ? round(($occ / $r['capacity']) * 100) : 0; ?>
    <div class="col-md-4 col-lg-3">
      <div class="card border shadow-sm h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h6 class="fw-bold mb-0">Room <?= esc($r['room_number']) ?></h6>
            <span class="badge bg-<?= $r['status'] === 'available' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($r['status'])) ?></span>
          </div>
          <div class="small text-muted mb-2">Floor <?= $r['floor'] ?> &middot; ₹<?= number_format($r['rent_per_month'], 0) ?>/mo</div>
          <div class="progress mb-2" style="height:6px;"><div class="progress-bar bg-<?= $pct >= 100 ? 'danger' : ($pct >= 50 ? 'warning' : 'success') ?>" style="width:<?= $pct ?>%"></div></div>
          <div class="small text-muted"><?= $occ ?> / <?= $r['capacity'] ?> occupied</div>
          <?php if ($r['description']): ?><div class="small text-muted mt-1"><?= esc($r['description']) ?></div><?php endif; ?>
        </div>
        <div class="card-footer bg-white border-top-0 d-flex justify-content-end gap-2 pt-0">
          <a href="<?= base_url("admin/hostel/rooms/edit/{$r['id']}") ?>" class="btn btn-outline-primary btn-sm py-0"><i class="bi bi-pencil"></i></a>
          <a href="<?= base_url("admin/hostel/rooms/delete/{$r['id']}") ?>" class="btn btn-outline-danger btn-sm py-0" onclick="return confirm('Delete this room?')"><i class="bi bi-trash"></i></a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<?= view('layouts/footer') ?>

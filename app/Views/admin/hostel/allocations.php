<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($allocations) ?> records</p></div>
    <a href="<?= base_url('admin/hostel/allocations/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Allocate Room</a>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Student</th><th>Room</th><th>Floor</th><th>Rent</th><th>Start</th><th>End</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($allocations)): ?><tr><td colspan="8" class="text-center text-muted py-4">No allocations</td></tr>
          <?php else: ?>
          <?php foreach ($allocations as $a): ?>
          <tr>
            <td class="fw-semibold"><?= esc($a['first_name'] . ' ' . $a['last_name']) ?></td>
            <td><?= esc($a['room_number']) ?></td>
            <td>Floor <?= $a['floor'] ?></td>
            <td>₹<?= number_format($a['rent_per_month'], 0) ?>/mo</td>
            <td><?= $a['start_date'] ?></td>
            <td><?= $a['end_date'] ?? '<span class="text-muted">—</span>' ?></td>
            <td><span class="badge bg-<?= $a['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($a['status'])) ?></span></td>
            <td class="text-end">
              <?php if ($a['status'] === 'active'): ?>
              <a href="<?= base_url("admin/hostel/allocations/end/{$a['id']}") ?>" class="btn btn-outline-warning btn-sm" onclick="return confirm('End this allocation?')"><i class="bi bi-stop"></i></a>
              <?php endif; ?>
              <a href="<?= base_url("admin/hostel/allocations/delete/{$a['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this allocation?')"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

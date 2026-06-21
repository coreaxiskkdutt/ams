<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($routes) ?> routes</p></div>
    <div class="d-flex gap-2">
      <a href="<?= base_url('admin/transport/assignments') ?>" class="btn btn-outline-info btn-sm"><i class="bi bi-people me-1"></i>Assignments</a>
      <a href="<?= base_url('admin/transport/routes/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Route</a>
    </div>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Route Name</th><th>Vehicle</th><th>Driver</th><th>Phone</th><th>Stops</th><th>Students</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($routes)): ?><tr><td colspan="8" class="text-center text-muted py-4">No routes found</td></tr>
          <?php else: ?>
          <?php foreach ($routes as $r): ?>
          <tr>
            <td class="fw-semibold"><?= esc($r['route_name']) ?></td>
            <td><?= esc($r['vehicle_number'] ?? '—') ?></td>
            <td><?= esc($r['driver_name'] ?? '—') ?></td>
            <td><?= esc($r['driver_phone'] ?? '—') ?></td>
            <td><a href="<?= base_url("admin/transport/stops/{$r['id']}") ?>" class="text-decoration-none"><?= $stopCounts[$r['id']] ?? 0 ?></a></td>
            <td><?= $studentCounts[$r['id']] ?? 0 ?></td>
            <td><span class="badge bg-<?= $r['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($r['status'])) ?></span></td>
            <td class="text-end">
              <a href="<?= base_url("admin/transport/stops/{$r['id']}") ?>" class="btn btn-outline-info btn-sm" title="Stops"><i class="bi bi-signpost-2"></i></a>
              <a href="<?= base_url("admin/transport/routes/edit/{$r['id']}") ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="<?= base_url("admin/transport/routes/delete/{$r['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this route?')"><i class="bi bi-trash"></i></a>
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

<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($assignments) ?> assignments</p></div>
    <a href="<?= base_url('admin/transport/assignments/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Assign Transport</a>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Student</th><th>Route</th><th>Stop</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($assignments)): ?><tr><td colspan="5" class="text-center text-muted py-4">No assignments</td></tr>
          <?php else: ?>
          <?php foreach ($assignments as $a): ?>
          <tr>
            <td class="fw-semibold"><?= esc($a['first_name'] . ' ' . $a['last_name']) ?></td>
            <td><?= esc($a['route_name'] ?? '—') ?></td>
            <td><?= esc($a['stop_name'] ?? '—') ?></td>
            <td><span class="badge bg-<?= $a['status'] === 'active' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($a['status'])) ?></span></td>
            <td class="text-end">
              <a href="<?= base_url("admin/transport/assignments/delete/{$a['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this assignment?')"><i class="bi bi-trash"></i></a>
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

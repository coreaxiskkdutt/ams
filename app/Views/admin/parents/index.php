<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($parents) ?> parents</p></div>
    <a href="<?= base_url('admin/parents/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Parent</a>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Children</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($parents)): ?>
          <tr><td colspan="6" class="text-center text-muted py-4">No parents found</td></tr>
          <?php else: ?>
          <?php foreach ($parents as $p): ?>
          <tr>
            <td class="fw-semibold"><?= esc($p['first_name'] . ' ' . $p['last_name']) ?></td>
            <td><?= esc($p['username']) ?></td>
            <td><?= esc($p['email']) ?></td>
            <td><?= esc($p['phone'] ?? '—') ?></td>
            <td>
              <?php if (isset($childrenMap[$p['id']])): ?>
                <?php foreach ($childrenMap[$p['id']] as $c): ?>
                <span class="badge bg-info me-1"><?= esc($c['first_name'] . ' ' . $c['last_name']) ?></span>
                <?php endforeach; ?>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
            <td class="text-end">
              <a href="<?= base_url("admin/parents/edit/{$p['id']}") ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="<?= base_url("admin/parents/delete/{$p['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this parent?')"><i class="bi bi-trash"></i></a>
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

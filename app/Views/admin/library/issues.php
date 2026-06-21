<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($issues) ?> records</p></div>
    <a href="<?= base_url('admin/library/issues/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Issue Book</a>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Book</th><th>Author</th><th>Borrower</th><th>Issue Date</th><th>Due Date</th><th>Return Date</th><th>Status</th><th>Fine</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($issues)): ?><tr><td colspan="9" class="text-center text-muted py-4">No issues found</td></tr>
          <?php else: ?>
          <?php foreach ($issues as $i): ?>
          <tr>
            <td class="fw-semibold"><?= esc($i['book_title']) ?></td>
            <td><?= esc($i['author']) ?></td>
            <td><?= esc($i['first_name'] . ' ' . $i['last_name']) ?></td>
            <td><?= $i['issue_date'] ?></td>
            <td><?= $i['due_date'] ?></td>
            <td><?= $i['return_date'] ?? '<span class="text-muted">—</span>' ?></td>
            <td><span class="badge bg-<?= $i['status'] === 'returned' ? 'success' : 'warning' ?>"><?= esc(ucfirst($i['status'])) ?></span></td>
            <td>₹<?= number_format($i['fine_amount'], 2) ?></td>
            <td class="text-end">
              <?php if ($i['status'] === 'issued'): ?>
              <a href="<?= base_url("admin/library/issues/return/{$i['id']}") ?>" class="btn btn-outline-success btn-sm"><i class="bi bi-arrow-return-left"></i></a>
              <?php endif; ?>
              <a href="<?= base_url("admin/library/issues/delete/{$i['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this issue record?')"><i class="bi bi-trash"></i></a>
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

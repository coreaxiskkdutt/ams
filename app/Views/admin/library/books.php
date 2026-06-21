<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="d-flex align-items-center justify-content-between mb-4">
    <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0"><?= count($books) ?> books</p></div>
    <div class="d-flex gap-2">
      <a href="<?= base_url('admin/library/issues') ?>" class="btn btn-outline-info btn-sm"><i class="bi bi-journal-arrow-up me-1"></i>Issues</a>
      <a href="<?= base_url('admin/library/books/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Book</a>
    </div>
  </div>
  <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>
  <div class="card border shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light"><tr><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Qty</th><th>Available</th><th>Shelf</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
          <?php if (empty($books)): ?><tr><td colspan="8" class="text-center text-muted py-4">No books found</td></tr>
          <?php else: ?>
          <?php foreach ($books as $b): ?>
          <tr>
            <td class="fw-semibold"><?= esc($b['title']) ?></td>
            <td><?= esc($b['author']) ?></td>
            <td><?= esc($b['isbn'] ?? '—') ?></td>
            <td><span class="badge bg-light text-dark"><?= esc($b['category'] ?? 'General') ?></span></td>
            <td><?= $b['quantity'] ?></td>
            <td><span class="badge bg-<?= $b['available'] > 0 ? 'success' : 'danger' ?>"><?= $b['available'] ?></span></td>
            <td><?= esc($b['shelf_location'] ?? '—') ?></td>
            <td class="text-end">
              <a href="<?= base_url("admin/library/books/edit/{$b['id']}") ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i></a>
              <a href="<?= base_url("admin/library/books/delete/{$b['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Delete this book?')"><i class="bi bi-trash"></i></a>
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

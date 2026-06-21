<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/library/issues') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Issues</a><h2 class="fs-4 fw-bold mb-0 mt-2">Return Book</h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <p class="mb-3"><strong>Book:</strong> <?= esc($issue['book_title'] ?? '') ?><br><strong>Borrower:</strong> <?= esc(($issue['first_name'] ?? '') . ' ' . ($issue['last_name'] ?? '')) ?><br><strong>Issue Date:</strong> <?= $issue['issue_date'] ?? '' ?><br><strong>Due Date:</strong> <?= $issue['due_date'] ?? '' ?></p>
      <form method="post" action="<?= base_url("admin/library/issues/return/{$issue['id']}") ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label small fw-semibold">Return Date</label><input type="date" name="return_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Fine (₹)</label><input type="number" step="0.01" name="fine_amount" class="form-control form-control-sm" value="0"></div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-success btn-sm"><i class="bi bi-arrow-return-left me-1"></i>Return Book</button></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/library/issues') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Issues</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <form method="post" action="<?= base_url('admin/library/issues/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">Book</label>
            <select name="book_id" class="form-select form-select-sm">
              <option value="">Select book</option>
              <?php foreach ($books as $b): ?>
              <option value="<?= $b['id'] ?>"><?= esc($b['title']) ?> (<?= $b['available'] ?> available)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Borrower</label>
            <select name="user_id" class="form-select form-select-sm">
              <option value="">Select user</option>
              <?php foreach ($users as $u): ?>
              <option value="<?= $u['id'] ?>"><?= esc($u['first_name'] . ' ' . $u['last_name']) ?> (<?= esc(ucfirst($u['role'])) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Issue Date</label><input type="date" name="issue_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Due Date</label><input type="date" name="due_date" class="form-control form-control-sm"></div>
        </div>
        <div class="mt-4"><button type="submit" class="btn btn-primary btn-sm">Issue Book</button></div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

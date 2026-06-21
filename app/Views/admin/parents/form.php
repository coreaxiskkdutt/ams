<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/parents') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Parents</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <?php $isEdit = isset($parent); ?>
      <form method="post" action="<?= $isEdit ? base_url("admin/parents/edit/{$parent['id']}") : base_url('admin/parents/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label small fw-semibold">First Name</label><input type="text" name="first_name" class="form-control form-control-sm" value="<?= old('first_name', $isEdit ? $parent['first_name'] : '') ?>"></div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Last Name</label><input type="text" name="last_name" class="form-control form-control-sm" value="<?= old('last_name', $isEdit ? $parent['last_name'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Username</label><input type="text" name="username" class="form-control form-control-sm" value="<?= old('username', $isEdit ? $parent['username'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= old('email', $isEdit ? $parent['email'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?= old('phone', $isEdit ? $parent['phone'] : '') ?>"></div>
          <?php if (!$isEdit): ?>
          <div class="col-md-4"><label class="form-label small fw-semibold">Password</label><input type="password" name="password" class="form-control form-control-sm"></div>
          <?php else: ?>
          <div class="col-md-4"><label class="form-label small fw-semibold">Password <span class="text-muted fw-normal">(leave blank to keep)</span></label><input type="password" name="password" class="form-control form-control-sm"></div>
          <?php endif; ?>
          <div class="col-12">
            <label class="form-label small fw-semibold">Link Children</label>
            <div class="row g-2">
              <?php foreach ($students as $s): ?>
              <?php $checked = (isset($linkedStudentIds) && in_array($s['id'], $linkedStudentIds)) || (isset($parent) && $s['parent_id'] == $parent['id']); ?>
              <div class="col-md-4 col-6">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="child_ids[]" value="<?= $s['id'] ?>" id="child_<?= $s['id'] ?>" <?= $checked ? 'checked' : '' ?>>
                  <label class="form-check-label small" for="child_<?= $s['id'] ?>"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></label>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="mt-4">
          <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Add' ?> Parent</button>
          <a href="<?= base_url('admin/parents') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

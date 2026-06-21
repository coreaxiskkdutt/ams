<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
  <div class="mb-4"><a href="<?= base_url('admin/staff') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Staff</a><h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2></div>
  <div class="card border shadow-sm">
    <div class="card-body p-4">
      <?php $isEdit = isset($staff); ?>
      <form method="post" action="<?= $isEdit ? base_url("admin/staff/edit/{$staff['id']}") : base_url('admin/staff/create') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label small fw-semibold">Employee ID</label><input type="text" name="employee_id" class="form-control form-control-sm" value="<?= old('employee_id', $isEdit ? $staff['employee_id'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">First Name</label><input type="text" name="first_name" class="form-control form-control-sm" value="<?= old('first_name', $isEdit ? $staff['first_name'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Last Name</label><input type="text" name="last_name" class="form-control form-control-sm" value="<?= old('last_name', $isEdit ? $staff['last_name'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control form-control-sm" value="<?= old('email', $isEdit ? $staff['email'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" class="form-control form-control-sm" value="<?= old('phone', $isEdit ? $staff['phone'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Designation</label><input type="text" name="designation" class="form-control form-control-sm" value="<?= old('designation', $isEdit ? $staff['designation'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Department</label>
            <select name="department" class="form-select form-select-sm">
              <option value="">Select</option>
              <?php foreach (['CSE','ECE','EEE','ME','CE','IT','MBA','Science','Arts','Administration','Accounts','Library','Sports'] as $d): ?>
              <option value="<?= $d ?>" <?= old('department', $isEdit ? $staff['department'] : '') === $d ? 'selected' : '' ?>><?= $d ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Qualification</label><input type="text" name="qualification" class="form-control form-control-sm" value="<?= old('qualification', $isEdit ? $staff['qualification'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Joining Date</label><input type="date" name="joining_date" class="form-control form-control-sm" value="<?= old('joining_date', $isEdit ? $staff['joining_date'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Salary (₹)</label><input type="number" step="0.01" name="salary" class="form-control form-control-sm" value="<?= old('salary', $isEdit ? $staff['salary'] : '') ?>"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Emergency Contact</label><input type="text" name="emergency_contact" class="form-control form-control-sm" value="<?= old('emergency_contact', $isEdit ? $staff['emergency_contact'] : '') ?>"></div>
          <div class="col-12"><label class="form-label small fw-semibold">Address</label><textarea name="address" class="form-control form-control-sm" rows="2"><?= old('address', $isEdit ? $staff['address'] : '') ?></textarea></div>
        </div>
        <div class="mt-4">
          <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Add' ?> Staff</button>
          <a href="<?= base_url('admin/staff') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?= view('layouts/footer') ?>

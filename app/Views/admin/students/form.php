<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="mb-4">
        <a href="<?= base_url('admin/students') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
        <h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card border shadow-sm">
        <div class="card-body p-4">
            <?php $isEdit = isset($student); ?>
            <form method="post" action="<?= $isEdit ? base_url("admin/students/edit/{$student['id']}") : base_url('admin/students/create') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">First Name</label>
                        <input type="text" name="first_name" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('first_name') ? 'is-invalid' : '' ?>" value="<?= old('first_name', $isEdit ? $student['first_name'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('first_name') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Last Name</label>
                        <input type="text" name="last_name" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('last_name') ? 'is-invalid' : '' ?>" value="<?= old('last_name', $isEdit ? $student['last_name'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('last_name') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('username') ? 'is-invalid' : '' ?>" value="<?= old('username', $isEdit ? $student['username'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('username') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('email') ? 'is-invalid' : '' ?>" value="<?= old('email', $isEdit ? $student['email'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('email') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Password <?= $isEdit ? '<span class="text-muted fw-normal">(leave blank to keep)</span>' : '' ?></label>
                        <input type="password" name="password" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('password') ? 'is-invalid' : '' ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('password') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control form-control-sm" value="<?= old('phone', $isEdit ? $student['phone'] : '') ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">College Type</label>
                        <select name="college_type" class="form-select form-select-sm <?= isset($validation) && $validation->hasError('college_type') ? 'is-invalid' : '' ?>">
                            <option value="">Select</option>
                            <option value="engineering" <?= old('college_type', $isEdit ? $student['college_type'] : '') === 'engineering' ? 'selected' : '' ?>>Engineering</option>
                            <option value="intermediate" <?= old('college_type', $isEdit ? $student['college_type'] : '') === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                            <option value="diploma" <?= old('college_type', $isEdit ? $student['college_type'] : '') === 'diploma' ? 'selected' : '' ?>>Diploma</option>
                        </select>
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('college_type') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Year</label>
                        <input type="number" name="current_year" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('current_year') ? 'is-invalid' : '' ?>" value="<?= old('current_year', $isEdit ? $student['current_year'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('current_year') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Semester</label>
                        <input type="number" name="current_semester" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('current_semester') ? 'is-invalid' : '' ?>" value="<?= old('current_semester', $isEdit ? $student['current_semester'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('current_semester') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Parent</label>
                        <select name="parent_id" class="form-select form-select-sm">
                            <option value="">No parent</option>
                            <?php foreach ($parents as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= old('parent_id', $isEdit ? $student['parent_id'] : '') == $p['id'] ? 'selected' : '' ?>><?= esc($p['first_name'] . ' ' . $p['last_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Create' ?> Student</button>
                    <a href="<?= base_url('admin/students') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="mb-4">
        <a href="<?= base_url('admin/classes') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Subjects</a>
        <h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2>
    </div>

    <div class="card border shadow-sm">
        <div class="card-body p-4">
            <?php $isEdit = isset($class); ?>
            <form method="post" action="<?= $isEdit ? base_url("admin/classes/edit/{$class['id']}") : base_url('admin/classes/create') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Subject Name</label>
                        <input type="text" name="name" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('name') ? 'is-invalid' : '' ?>" value="<?= old('name', $isEdit ? $class['name'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('name') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Code</label>
                        <input type="text" name="code" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('code') ? 'is-invalid' : '' ?>" value="<?= old('code', $isEdit ? $class['code'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('code') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">College Type</label>
                        <select name="college_type" class="form-select form-select-sm <?= isset($validation) && $validation->hasError('college_type') ? 'is-invalid' : '' ?>">
                            <option value="">Select</option>
                            <option value="engineering" <?= old('college_type', $isEdit ? $class['college_type'] : '') === 'engineering' ? 'selected' : '' ?>>Engineering</option>
                            <option value="intermediate" <?= old('college_type', $isEdit ? $class['college_type'] : '') === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                            <option value="diploma" <?= old('college_type', $isEdit ? $class['college_type'] : '') === 'diploma' ? 'selected' : '' ?>>Diploma</option>
                        </select>
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('college_type') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Year</label>
                        <input type="number" name="year" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('year') ? 'is-invalid' : '' ?>" value="<?= old('year', $isEdit ? $class['year'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('year') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Semester</label>
                        <input type="number" name="semester" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('semester') ? 'is-invalid' : '' ?>" value="<?= old('semester', $isEdit ? $class['semester'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('semester') ?></div><?php endif; ?>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Description</label>
                        <textarea name="description" class="form-control form-control-sm" rows="2"><?= old('description', $isEdit ? $class['description'] : '') ?></textarea>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Create' ?> Subject</button>
                    <a href="<?= base_url('admin/classes') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

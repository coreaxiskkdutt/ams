<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="mb-4">
        <a href="<?= base_url('admin/fees') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Fees</a>
        <h2 class="fs-4 fw-bold mb-0 mt-2"><?= $title ?></h2>
    </div>

    <div class="card border shadow-sm">
        <div class="card-body p-4">
            <?php $isEdit = isset($fee); ?>
            <form method="post" action="<?= $isEdit ? base_url("admin/fees/edit/{$fee['id']}") : base_url('admin/fees/create') ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Fee Name</label>
                        <input type="text" name="name" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('name') ? 'is-invalid' : '' ?>" value="<?= old('name', $isEdit ? $fee['name'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('name') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Subject</label>
                        <select name="class_id" class="form-select form-select-sm <?= isset($validation) && $validation->hasError('class_id') ? 'is-invalid' : '' ?>">
                            <option value="">Select subject</option>
                            <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= old('class_id', $isEdit ? $fee['class_id'] : '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('class_id') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control form-control-sm <?= isset($validation) && $validation->hasError('amount') ? 'is-invalid' : '' ?>" value="<?= old('amount', $isEdit ? $fee['amount'] : '') ?>">
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('amount') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Type</label>
                        <select name="type" class="form-select form-select-sm <?= isset($validation) && $validation->hasError('type') ? 'is-invalid' : '' ?>">
                            <option value="tuition" <?= old('type', $isEdit ? $fee['type'] : '') === 'tuition' ? 'selected' : '' ?>>Tuition</option>
                            <option value="lab" <?= old('type', $isEdit ? $fee['type'] : '') === 'lab' ? 'selected' : '' ?>>Lab</option>
                            <option value="library" <?= old('type', $isEdit ? $fee['type'] : '') === 'library' ? 'selected' : '' ?>>Library</option>
                            <option value="other" <?= old('type', $isEdit ? $fee['type'] : '') === 'other' ? 'selected' : '' ?>>Other</option>
                        </select>
                        <?php if (isset($validation)): ?><div class="invalid-feedback"><?= $validation->getError('type') ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Due Date</label>
                        <input type="date" name="due_date" class="form-control form-control-sm" value="<?= old('due_date', $isEdit ? $fee['due_date'] : '') ?>">
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-sm"><?= $isEdit ? 'Update' : 'Create' ?> Fee</button>
                    <a href="<?= base_url('admin/fees') ?>" class="btn btn-outline-secondary btn-sm">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0"><?= count($fees) ?> fee items</p>
        </div>
        <a href="<?= base_url('admin/fees/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Fee</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card border shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Subject</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Due Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fees)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No fees configured</td></tr>
                    <?php else: ?>
                    <?php foreach ($fees as $f): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($f['name']) ?></td>
                        <td><?= esc($f['class_name']) ?> <span class="text-muted" style="font-size:0.75rem;">(<?= esc($f['class_code']) ?>)</span></td>
                        <td><span class="badge bg-<?= $f['type'] === 'tuition' ? 'primary' : ($f['type'] === 'lab' ? 'info' : ($f['type'] === 'library' ? 'warning' : 'secondary')) ?>"><?= esc(ucfirst($f['type'])) ?></span></td>
                        <td class="fw-semibold">₹<?= number_format($f['amount'], 2) ?></td>
                        <td><?= $f['due_date'] ? date('d M Y', strtotime($f['due_date'])) : '<span class="text-muted">—</span>' ?></td>
                        <td class="text-end">
                            <a href="<?= base_url("admin/fees/edit/{$f['id']}") ?>" class="btn btn-outline-primary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= base_url("admin/fees/delete/{$f['id']}") ?>" class="btn btn-outline-danger btn-sm" title="Delete" onclick="return confirm('Delete this fee?')"><i class="bi bi-trash"></i></a>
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

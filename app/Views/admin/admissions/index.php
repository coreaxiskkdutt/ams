<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div><h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2><p class="text-muted small mb-0">Manage admission applications</p></div>
    </div>
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div><?php endif; ?>

    <div class="row g-2 mb-3">
        <div class="col-auto"><a href="<?= base_url('admin/admissions') ?>" class="btn btn-sm <?= !$currentStatus ? 'btn-dark' : 'btn-outline-dark' ?>">All (<?= $pendingCount + $approvedCount + $rejectedCount ?>)</a></div>
        <div class="col-auto"><a href="<?= base_url('admin/admissions?status=pending') ?>" class="btn btn-sm <?= $currentStatus === 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">Pending (<?= $pendingCount ?>)</a></div>
        <div class="col-auto"><a href="<?= base_url('admin/admissions?status=approved') ?>" class="btn btn-sm <?= $currentStatus === 'approved' ? 'btn-success' : 'btn-outline-success' ?>">Approved (<?= $approvedCount ?>)</a></div>
        <div class="col-auto"><a href="<?= base_url('admin/admissions?status=rejected') ?>" class="btn btn-sm <?= $currentStatus === 'rejected' ? 'btn-danger' : 'btn-outline-danger' ?>">Rejected (<?= $rejectedCount ?>)</a></div>
    </div>

    <div class="card border shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light"><tr><th>Name</th><th>Email</th><th>Phone</th><th>Course</th><th>Status</th><th>Date</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    <?php if (empty($applications)): ?><tr><td colspan="7" class="text-center text-muted py-4">No applications found</td></tr>
                    <?php else: ?>
                    <?php foreach ($applications as $a): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($a['first_name'] . ' ' . $a['last_name']) ?></td>
                        <td><?= esc($a['email']) ?></td>
                        <td><?= esc($a['phone']) ?></td>
                        <td><?= esc($a['class_applying']) ?></td>
                        <td><span class="badge bg-<?= $a['status'] === 'approved' ? 'success' : ($a['status'] === 'pending' ? 'warning text-dark' : 'danger') ?>"><?= esc(ucfirst($a['status'])) ?></span></td>
                        <td><?= date('d M Y', strtotime($a['created_at'])) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url("admin/admissions/view/{$a['id']}") ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i></a>
                            <?php if ($a['status'] === 'pending'): ?>
                            <a href="<?= base_url("admin/admissions/approve/{$a['id']}") ?>" class="btn btn-outline-success btn-sm" onclick="return confirm('Approve and create student account?')"><i class="bi bi-check-lg"></i></a>
                            <a href="<?= base_url("admin/admissions/reject/{$a['id']}") ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Reject this application?')"><i class="bi bi-x-lg"></i></a>
                            <?php endif; ?>
                            <a href="<?= base_url("admin/admissions/delete/{$a['id']}") ?>" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Delete this application?')"><i class="bi bi-trash"></i></a>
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

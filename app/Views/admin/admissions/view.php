<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="mb-4"><a href="<?= base_url('admin/admissions') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Admissions</a><h2 class="fs-4 fw-bold mb-0 mt-2">Application Details</h2></div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card border shadow-sm">
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                    <span class="fw-semibold"><?= esc($app['first_name'] . ' ' . $app['last_name']) ?></span>
                    <span class="badge bg-<?= $app['status'] === 'approved' ? 'success' : ($app['status'] === 'pending' ? 'warning text-dark' : 'danger') ?> fs-6"><?= esc(ucfirst($app['status'])) ?></span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="small text-muted fw-semibold">Email</label><p class="mb-0"><?= esc($app['email']) ?></p></div>
                        <div class="col-md-6"><label class="small text-muted fw-semibold">Phone</label><p class="mb-0"><?= esc($app['phone']) ?></p></div>
                        <div class="col-md-6"><label class="small text-muted fw-semibold">Date of Birth</label><p class="mb-0"><?= $app['dob'] ? date('d M Y', strtotime($app['dob'])) : '—' ?></p></div>
                        <div class="col-md-6"><label class="small text-muted fw-semibold">Previous School</label><p class="mb-0"><?= esc($app['previous_school'] ?: '—') ?></p></div>
                        <div class="col-12"><label class="small text-muted fw-semibold">Address</label><p class="mb-0"><?= nl2br(esc($app['address'] ?: '—')) ?></p></div>
                        <div class="col-12"><label class="small text-muted fw-semibold">Course Applying For</label><p class="mb-0 fw-semibold"><?= esc($app['class_applying']) ?></p></div>
                        <div class="col-12"><hr></div>
                        <div class="col-md-4"><label class="small text-muted fw-semibold">Parent Name</label><p class="mb-0"><?= esc($app['parent_name'] ?: '—') ?></p></div>
                        <div class="col-md-4"><label class="small text-muted fw-semibold">Parent Email</label><p class="mb-0"><?= esc($app['parent_email'] ?: '—') ?></p></div>
                        <div class="col-md-4"><label class="small text-muted fw-semibold">Parent Phone</label><p class="mb-0"><?= esc($app['parent_phone'] ?: '—') ?></p></div>
                        <div class="col-12"><label class="small text-muted fw-semibold">Applied On</label><p class="mb-0"><?= date('d M Y h:i A', strtotime($app['created_at'])) ?></p></div>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <?php if ($app['status'] === 'pending'): ?>
                    <a href="<?= base_url("admin/admissions/approve/{$app['id']}") ?>" class="btn btn-success btn-sm" onclick="return confirm('Approve and create student account?')"><i class="bi bi-check-lg me-1"></i>Approve</a>
                    <a href="<?= base_url("admin/admissions/reject/{$app['id']}") ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this application?')"><i class="bi bi-x-lg me-1"></i>Reject</a>
                    <?php endif; ?>
                    <a href="<?= base_url("admin/admissions/delete/{$app['id']}") ?>" class="btn btn-outline-secondary btn-sm ms-auto" onclick="return confirm('Delete this application?')"><i class="bi bi-trash me-1"></i>Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

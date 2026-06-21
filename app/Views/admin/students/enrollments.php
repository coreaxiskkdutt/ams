<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="mb-4">
        <a href="<?= base_url('admin/students') ?>" class="text-decoration-none small"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
        <h2 class="fs-4 fw-bold mb-0 mt-2">Enrollments: <?= esc($student['first_name'] . ' ' . $student['last_name']) ?></h2>
        <p class="text-muted small mb-0"><?= esc(ucfirst($student['college_type'] ?? 'N/A')) ?> &middot; Yr<?= $student['current_year'] ?> Sem<?= $student['current_semester'] ?></p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white fw-semibold py-3"><i class="bi bi-check-circle text-success me-1"></i> Enrolled Subjects</div>
                <div class="list-group list-group-flush">
                    <?php $hasEnrolled = false; ?>
                    <?php foreach ($classes as $c): ?>
                    <?php if (in_array($c['id'], $enrolledIds)): $hasEnrolled = true; ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-2">
                        <div>
                            <span class="fw-semibold small"><?= esc($c['name']) ?></span>
                            <span class="text-muted" style="font-size:0.75rem;"> &middot; <?= esc($c['code']) ?></span>
                        </div>
                        <form method="post" action="<?= base_url("admin/students/enrollments/{$student['id']}") ?>" class="m-0">
                            <?= csrf_field() ?>
                            <input type="hidden" name="class_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="btn btn-outline-danger btn-sm py-0 px-2" title="Remove"><i class="bi bi-x"></i></button>
                        </form>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (!$hasEnrolled): ?>
                    <div class="list-group-item text-muted small text-center py-3">Not enrolled in any subjects</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white fw-semibold py-3"><i class="bi bi-plus-circle text-primary me-1"></i> Available Subjects</div>
                <div class="list-group list-group-flush">
                    <?php $hasAvailable = false; ?>
                    <?php foreach ($classes as $c): ?>
                    <?php if (!in_array($c['id'], $enrolledIds)): $hasAvailable = true; ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-2">
                        <div>
                            <span class="fw-semibold small"><?= esc($c['name']) ?></span>
                            <span class="text-muted" style="font-size:0.75rem;"> &middot; <?= esc($c['code']) ?></span>
                            <span class="badge bg-light text-dark" style="font-size:0.65rem;"><?= esc($c['college_type']) ?> Yr<?= $c['year'] ?> Sem<?= $c['semester'] ?></span>
                        </div>
                        <form method="post" action="<?= base_url("admin/students/enrollments/{$student['id']}") ?>" class="m-0">
                            <?= csrf_field() ?>
                            <input type="hidden" name="class_id" value="<?= $c['id'] ?>">
                            <input type="hidden" name="action" value="enroll">
                            <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2" title="Enroll"><i class="bi bi-plus"></i></button>
                        </form>
                    </div>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if (!$hasAvailable): ?>
                    <div class="list-group-item text-muted small text-center py-3">No available subjects</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

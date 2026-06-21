<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/students') ?>">Students</a></li>
            <li class="breadcrumb-item active">Promote</li>
        </ol>
    </nav>
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0">Advance students to the next semester/year or mark as graduated</p>
        </div>
        <a href="<?= base_url('admin/students') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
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
                        <th>Student</th>
                        <th>College</th>
                        <th>Year / Sem</th>
                        <th>Status</th>
                        <th>Enrollments</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No active students found</td></tr>
                    <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <?php
                        $maxYear = ['engineering' => 4, 'intermediate' => 2, 'diploma' => 3];
                        $maxYr = $maxYear[$s['college_type']] ?? 4;
                        $curYear = max(1, (int)$s['current_year']);
                        $curSem = $s['current_semester'] !== null ? (int)$s['current_semester'] : 1;
                        $hasSem = ($s['current_semester'] !== null);
                        $isLastSemOfYear = ($s['college_type'] === 'engineering' || $s['college_type'] === 'diploma') ? ($curSem % 2 === 0) : ($curSem >= $maxYr);
                        $isLastYear = $curYear >= $maxYr;
                        $isLast = $isLastYear && $isLastSemOfYear;
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></td>
                        <td><span class="badge bg-light text-dark"><?= esc(ucfirst($s['college_type'] ?? 'N/A')) ?></span></td>
                        <td>Yr <?= $s['current_year'] ?? '?' ?><?= $hasSem ? ' — Sem ' . $s['current_semester'] : '' ?></td>
                        <td><span class="badge bg-success">Active</span></td>
                        <td><?= $enrCounts[$s['id']] ?? 0 ?> subjects</td>
                        <td class="text-end">
                            <?php if ($isLast): ?>
                            <a href="<?= base_url("admin/students/graduate/{$s['id']}") ?>" class="btn btn-dark btn-sm" onclick="return confirm('Graduate <?= esc(addslashes($s['first_name'] . ' ' . $s['last_name'])) ?>?')"><i class="bi bi-mortarboard me-1"></i>Graduate</a>
                            <?php else: ?>
                            <a href="<?= base_url("admin/students/promote/{$s['id']}") ?>" class="btn btn-success btn-sm"><i class="bi bi-arrow-up-circle me-1"></i>Promote</a>
                            <?php endif; ?>
                            <a href="<?= base_url("admin/students/lifecycle/{$s['id']}") ?>" class="btn btn-outline-info btn-sm"><i class="bi bi-diagram-3"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="row g-3 mt-2">
        <div class="col-md-6">
            <div class="card border shadow-sm">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-1"><i class="bi bi-arrow-up-circle text-success me-1"></i> Promotion</h6>
                    <p class="small text-muted mb-0">Advances a student to the next semester. Engineering students advance every semester, while Intermediate/Diploma advance yearly. Automatically enrolls in new semester subjects.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border shadow-sm">
                <div class="card-body p-3">
                    <h6 class="fw-bold mb-1"><i class="bi bi-mortarboard text-dark me-1"></i> Graduation</h6>
                    <p class="small text-muted mb-0">Marks a student as graduated when all semesters are complete. Graduated students are moved to alumni status and can be reactivated if needed.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

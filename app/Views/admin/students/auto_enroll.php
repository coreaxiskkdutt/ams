<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/students') ?>">Students</a></li>
            <li class="breadcrumb-item active">Bulk Enrollment</li>
        </ol>
    </nav>
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0">Enroll all active students in a subject based on their current year/semester</p>
        </div>
        <a href="<?= base_url('admin/students') ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Students</a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card border shadow-sm">
                <div class="card-header bg-white fw-semibold py-2"><i class="bi bi-person-plus me-1"></i> Enroll by Subject</div>
                <div class="card-body">
                    <form method="post" action="<?= base_url('admin/students/auto-enroll') ?>">
                        <?= csrf_field() ?>
                        <label class="form-label small fw-semibold">Select Subject</label>
                        <select name="class_id" class="form-select form-select-sm mb-3">
                            <option value="">— Choose subject —</option>
                            <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= esc(ucfirst($c['college_type'])) ?> — <?= esc($c['name']) ?> (<?= esc($c['code']) ?>) — Yr<?= $c['year'] ?> Sem<?= $c['semester'] ?>
                                (<?= $classEnrCounts[$c['id']] ?? 0 ?> eligible)
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-journal-plus me-1"></i>Enroll Eligible Students</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card border shadow-sm">
                <div class="card-header bg-white fw-semibold py-2"><i class="bi bi-journal-text me-1"></i> Enroll All — Current Semester</div>
                <div class="card-body">
                    <p class="small text-muted mb-3">Enrolls every active student in all subjects matching their current college type, year, and semester. Skip subjects they're already enrolled in.</p>
                    <form method="post" action="<?= base_url('admin/students/auto-enroll') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="enroll_all" value="1">
                        <button type="submit" class="btn btn-success btn-sm w-100" onclick="return confirm('Enroll all active students in their current semester subjects?')"><i class="bi bi-journal-text me-1"></i>Enroll All Students in Current Subjects</button>
                    </form>
                    <hr>
                    <h6 class="fw-bold mb-2">Eligibility Summary</h6>
                    <div class="table-responsive">
                        <table class="table table-sm small mb-0">
                            <thead class="table-light"><tr><th>College Type</th><th>Subjects</th><th>Eligible Students</th></tr></thead>
                            <tbody>
                                <?php
                                $grouped = [];
                                foreach ($classes as $c) {
                                    $type = $c['college_type'];
                                    if (!isset($grouped[$type])) $grouped[$type] = ['count' => 0, 'students' => 0];
                                    $grouped[$type]['count']++;
                                    $grouped[$type]['students'] += $classEnrCounts[$c['id']] ?? 0;
                                }
                                ?>
                                <?php foreach ($grouped as $type => $g): ?>
                                <tr><td><?= esc(ucfirst($type)) ?></td><td><?= $g['count'] ?></td><td><?= $g['students'] ?></td></tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

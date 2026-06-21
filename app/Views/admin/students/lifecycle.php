<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/students') ?>">Students</a></li>
            <li class="breadcrumb-item active">Lifecycle</li>
        </ol>
    </nav>
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0">Student Lifecycle</h2>
            <p class="text-muted small mb-0"><?= esc($student['first_name'] . ' ' . $student['last_name']) ?> (<?= esc($student['username']) ?>)</p>
        </div>
        <div class="d-flex gap-2">
            <?php if (($student['status'] ?? 'active') !== 'graduated'): ?>
            <a href="<?= base_url("admin/students/promote/{$student['id']}") ?>" class="btn btn-success btn-sm"><i class="bi bi-arrow-up-circle me-1"></i>Promote</a>
            <a href="<?= base_url("admin/students/graduate/{$student['id']}") ?>" class="btn btn-dark btn-sm" onclick="return confirm('Mark this student as graduated?')"><i class="bi bi-mortarboard me-1"></i>Graduate</a>
            <?php else: ?>
            <a href="<?= base_url("admin/students/reactivate/{$student['id']}") ?>" class="btn btn-warning btn-sm" onclick="return confirm('Reactivate this student?')"><i class="bi bi-arrow-counterclockwise me-1"></i>Reactivate</a>
            <?php endif; ?>
            <a href="<?= base_url("admin/students/edit/{$student['id']}") ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success py-2 small"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger py-2 small"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card border shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width:80px;height:80px;">
                            <i class="bi bi-person-fill fs-1 text-secondary"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold mb-1"><?= esc($student['first_name'] . ' ' . $student['last_name']) ?></h5>
                    <p class="text-muted small mb-2">@<?= esc($student['username']) ?></p>
                    <?php $status = $student['status'] ?? 'active'; ?>
                    <span class="badge bg-<?= $status === 'active' ? 'success' : ($status === 'graduated' ? 'dark' : 'secondary') ?> rounded-pill px-3 py-1"><?= esc(ucfirst($status)) ?></span>
                    <hr>
                    <div class="text-start small">
                        <div class="mb-2"><span class="text-muted">Email:</span> <?= esc($student['email']) ?></div>
                        <div class="mb-2"><span class="text-muted">College:</span> <?= esc(ucfirst($student['college_type'] ?? 'N/A')) ?></div>
                        <div class="mb-2"><span class="text-muted">Year/Sem:</span> <?= $student['current_year'] ?? '?' ?><?= $student['current_semester'] !== null ? ' / ' . $student['current_semester'] : '' ?></div>
                        <div class="mb-0"><span class="text-muted">Joined:</span> <?= date('d M Y', strtotime($student['created_at'] ?? 'now')) ?></div>
                    </div>
                </div>
            </div>

            <?php if (!empty($grades)): ?>
            <div class="card border shadow-sm mt-3">
                <div class="card-header bg-white fw-semibold small py-2">Recent Grades</div>
                <div class="card-body p-0">
                    <table class="table table-sm small mb-0">
                        <thead class="table-light"><tr><th>Subject</th><th>Grade</th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($grades, 0, 10) as $g): ?>
                            <tr><td><?= esc($g['subject'] ?? 'N/A') ?></td><td><strong><?= esc($g['grade'] ?? $g['letter_grade'] ?? 'N/A') ?></strong></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-header bg-white fw-semibold py-2"><i class="bi bi-diagram-3 me-1"></i>Lifecycle Timeline</div>
                <div class="card-body p-4">
                    <?php if (empty($events)): ?>
                    <p class="text-muted text-center small mb-0">No lifecycle events recorded yet.</p>
                    <?php else: ?>
                    <div class="position-relative" style="padding-left:30px;">
                        <div class="position-absolute top-0 bottom-0 start-0" style="width:2px;background:#dee2e6;transform:translateX(8px);"></div>
                        <?php foreach ($events as $i => $ev): ?>
                        <div class="mb-4 position-relative">
                            <div class="position-absolute start-0 top-0 rounded-circle bg-<?= $ev['color'] ?> text-white d-flex align-items-center justify-content-center" style="width:18px;height:18px;margin-left:-21px;font-size:10px;z-index:1;">
                                <i class="bi bi-<?= $ev['icon'] ?>"></i>
                            </div>
                            <div class="ps-3">
                                <div class="fw-semibold small"><?= esc($ev['title']) ?></div>
                                <div class="text-muted" style="font-size:12px;"><?= esc($ev['desc']) ?></div>
                                <?php if ($ev['date']): ?>
                                <div class="text-muted" style="font-size:11px;"><?= date('d M Y', strtotime($ev['date'])) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

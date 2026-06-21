<?= view('layouts/header', ['title' => 'My Children']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-people fs-5 text-primary"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">My Children</h2>
            <p class="text-muted small mb-0">View your children's academic overview</p>
        </div>
    </div>

    <?php if (empty($children)): ?>
        <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No children linked to your account.</p></div></div>
    <?php else: ?>
        <?php
        $typeBadge = ['engineering' => ['label' => 'B.Tech', 'class' => 'bg-primary'], 'intermediate' => ['label' => 'Inter', 'class' => 'bg-info'], 'diploma' => ['label' => 'Diploma', 'class' => 'bg-success']];
        ?>
        <div class="row g-4">
            <?php foreach ($children as $child): ?>
            <?php
            $ct = $child['college_type'] ?? 'engineering';
            $badge = $typeBadge[$ct] ?? ['label' => ucfirst($ct), 'class' => 'bg-secondary'];
            $s = $stats[$child['id']] ?? ['feeBalance' => 0, 'marksPct' => 0, 'attPct' => 0];
            ?>
            <div class="col-md-6">
                <div class="card border shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:48px;height:48px;"><i class="bi bi-person-circle fs-4 text-primary"></i></div>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-0"><?= esc($child['first_name'] . ' ' . $child['last_name']) ?></h5>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge rounded-pill <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                                    <?php if (!empty($child['current_year'])): ?>
                                    <small class="text-muted">Year <?= $child['current_year'] ?></small>
                                    <?php endif; ?>
                                    <?php if (!empty($child['current_semester'])): ?>
                                    <small class="text-muted">Sem <?= $child['current_semester'] ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <div class="bg-light rounded-3 p-2 text-center">
                                    <div class="fw-bold fs-5 <?= $s['marksPct'] >= 60 ? 'text-success' : ($s['marksPct'] >= 40 ? 'text-warning' : 'text-danger') ?>"><?= $s['marksPct'] ?>%</div>
                                    <div class="text-muted" style="font-size:0.65rem;">Marks</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light rounded-3 p-2 text-center">
                                    <div class="fw-bold fs-5 <?= $s['attPct'] >= 75 ? 'text-success' : 'text-danger' ?>"><?= $s['attPct'] ?>%</div>
                                    <div class="text-muted" style="font-size:0.65rem;">Attendance</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="bg-light rounded-3 p-2 text-center">
                                    <div class="fw-bold fs-5 <?= $s['feeBalance'] > 0 ? 'text-warning' : 'text-success' ?>">₹<?= number_format($s['feeBalance']) ?></div>
                                    <div class="text-muted" style="font-size:0.65rem;">Due Fees</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <a href="<?= base_url('parent/marks') ?>" class="btn btn-outline-primary btn-sm flex-fill"><i class="bi bi-trophy me-1"></i>Marks</a>
                            <a href="<?= base_url('parent/fees') ?>" class="btn btn-outline-success btn-sm flex-fill"><i class="bi bi-credit-card me-1"></i>Fees</a>
                            <a href="<?= base_url('parent/timetable') ?>" class="btn btn-outline-info btn-sm flex-fill"><i class="bi bi-calendar-week me-1"></i>Schedule</a>
                            <a href="<?= base_url('parent/attendance') ?>" class="btn btn-outline-secondary btn-sm flex-fill"><i class="bi bi-calendar-check me-1"></i>Attendance</a>
                        </div>

                        <div class="small fw-semibold text-secondary mb-2"><i class="bi bi-book me-1"></i> Current Subjects</div>
                        <?php
                        $found = false;
                        $currentSubjects = array_filter($enrollments, function($e) use ($child, $ct) {
                            if ($e['student_id'] != $child['id']) return false;
                            if ($ct === 'intermediate') {
                                return ($e['college_type'] ?? '') === 'intermediate' && ($e['year'] ?? 0) == ($child['current_year'] ?? 0);
                            }
                            return ($e['year'] ?? 0) == ($child['current_year'] ?? 0) && ($e['semester'] ?? 0) == ($child['current_semester'] ?? 0);
                        });
                        ?>
                        <div class="d-flex flex-column gap-1">
                            <?php foreach ($currentSubjects as $e): $found = true; ?>
                            <div class="bg-light rounded-2 px-3 py-2 small"><i class="bi bi-check-circle-fill text-success me-1 small"></i> <?= esc($e['class_name']) ?></div>
                            <?php endforeach; ?>
                            <?php if (!$found): ?>
                            <div class="text-muted small">No current semester subjects</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>
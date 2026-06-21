<?= view('layouts/header', ['title' => 'Marks']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-trophy fs-5 text-warning"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Academic Marks</h2>
            <p class="text-muted small mb-0">View your children's exam results subject-wise</p>
        </div>
    </div>

    <?php if (empty($childrenData)): ?>
        <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No marks recorded yet.</p></div></div>
    <?php else: ?>
        <?php
        $typeBadge = ['engineering' => ['label' => 'B.Tech', 'class' => 'bg-primary'], 'intermediate' => ['label' => 'Inter', 'class' => 'bg-info'], 'diploma' => ['label' => 'Diploma', 'class' => 'bg-success']];
        ?>
        <?php foreach ($childrenData as $sid => $cd): ?>
        <?php $ct = $cd['child']['college_type'] ?? 'engineering'; $badge = $typeBadge[$ct] ?? ['label' => ucfirst($ct), 'class' => 'bg-secondary']; ?>
        <div class="card border shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-semibold"><i class="bi bi-person-circle me-1 text-primary"></i> <?= esc($cd['child']['first_name'] . ' ' . $cd['child']['last_name']) ?></span>
                    <span class="badge rounded-pill <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                    <?php if (!empty($cd['child']['current_year'])): ?>
                    <small class="text-muted">Year <?= $cd['child']['current_year'] ?></small>
                    <?php endif; ?>
                    <?php if (!empty($cd['child']['current_semester'])): ?>
                    <small class="text-muted">Sem <?= $cd['child']['current_semester'] ?></small>
                    <?php endif; ?>
                </div>
                <span class="small text-muted">
                    <?php if ($cd['totalMax'] > 0): ?>
                        Total: <span class="fw-semibold"><?= $cd['totalObtained'] ?></span> / <?= $cd['totalMax'] ?>
                        (<span class="fw-semibold text-<?= ($cd['totalObtained']/$cd['totalMax']*100) >= 50 ? 'success' : 'danger' ?>"><?= round(($cd['totalObtained']/$cd['totalMax'])*100) ?>%</span>)
                    <?php endif; ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr><th>Subject</th><th>Year</th><th>Exam</th><th>Max</th><th>Obtained</th><th>%</th><th>Grade</th><th>Remarks</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cd['subjects'] as $subject => $sd): ?>
                                <?php foreach ($sd['exams'] as $i => $m): ?>
                                <tr>
                                    <?php if ($i === 0): ?>
                                    <td rowspan="<?= count($sd['exams']) ?>" class="fw-semibold align-middle" style="min-width:140px;">
                                        <?= esc($subject) ?>
                                    </td>
                                    <td rowspan="<?= count($sd['exams']) ?>" class="align-middle">
                                        <?php if ($m['class_year']): ?>
                                            <span class="badge bg-light text-dark border fw-normal" style="font-size:0.65rem;">Yr <?= $m['class_year'] ?><?= $m['class_semester'] ? ' Sem ' . $m['class_semester'] : '' ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>
                                    <td><?= esc($m['exam_name']) ?>
                                        <?php if ($m['exam_type']): ?>
                                            <span class="badge bg-light text-muted fw-normal ms-1" style="font-size:0.65rem;"><?= ucfirst($m['exam_type']) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted"><?= $m['max_marks'] ?: '-' ?></td>
                                    <td class="fw-semibold"><?= $m['marks_obtained'] ?></td>
                                    <td>
                                        <?php if ($m['max_marks']): ?>
                                            <?php $pct = ($m['marks_obtained'] / $m['max_marks']) * 100; ?>
                                            <span class="badge rounded-pill bg-<?= $pct >= 75 ? 'success' : ($pct >= 50 ? 'warning' : 'danger') ?>">
                                                <?= round($pct) ?>%
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($m['max_marks']): ?>
                                            <?php
                                            $pct = ($m['marks_obtained'] / $m['max_marks']) * 100;
                                            $grade = $pct >= 90 ? 'A+' : ($pct >= 80 ? 'A' : ($pct >= 70 ? 'B+' : ($pct >= 60 ? 'B' : ($pct >= 50 ? 'C' : ($pct >= 40 ? 'D' : 'F')))));
                                            ?>
                                            <span class="fw-bold text-<?= $pct >= 60 ? 'success' : ($pct >= 40 ? 'warning' : 'danger') ?>"><?= $grade ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-muted"><?= esc($m['remarks'] ?? '-') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>

<?= view('layouts/header', ['title' => 'Parent Dashboard']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-people fs-5 text-primary"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Parent Dashboard</h2>
            <p class="text-muted small mb-0">Overview of your children's academic journey</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-primary"><?= $childrenCount ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Children</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-<?= $attendancePct >= 75 ? 'success' : ($attendancePct >= 50 ? 'warning' : 'danger') ?>"><?= $attendancePct ?>%</div>
                <div class="small text-muted text-uppercase fw-semibold">Attendance</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-info"><?= $marksCount ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Marks</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-success"><?= count($recentPayments) ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Payments</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-warning"><?= $unreadNotifications ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Unread</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-secondary"><?= $enrollmentCount ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Enrollments</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <?php $ql = [
            ['Children', 'parent/children', 'people', 'primary'],
            ['Timetable', 'parent/timetable', 'calendar-week', 'primary'],
            ['Attendance', 'parent/attendance', 'calendar-check', 'success'],
            ['Marks', 'parent/marks', 'trophy', 'warning'],
            ['Fees', 'parent/fees', 'credit-card', 'info'],
            ['Notifications', 'parent/notifications', 'bell', 'danger'],
        ]; ?>
        <?php foreach ($ql as $q): ?>
        <div class="col-6 col-md col-lg">
            <a href="<?= base_url($q[1]) ?>" class="text-decoration-none card border shadow-sm text-center p-3 h-100 d-block">
                <div class="fs-2 mb-1"><i class="bi bi-<?= $q[2] ?> text-<?= $q[3] ?>"></i></div>
                <div class="fw-semibold small text-secondary"><?= $q[0] ?></div>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                    <span class="fw-semibold"><i class="bi bi-trophy text-warning me-1"></i> Recent Marks</span>
                    <a href="<?= base_url('parent/marks') ?>" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <?php if (empty($recentMarks)): ?>
                    <div class="card-body"><p class="text-muted text-center py-3 mb-0 small">No marks recorded yet.</p></div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentMarks as $m): ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-3">
                        <div>
                            <div class="fw-semibold small"><?= esc($m['first_name'] . ' ' . $m['last_name']) ?>
                                <?php if (!empty($m['college_type'])): ?>
                                <span class="badge rounded-pill bg-<?= $m['college_type'] === 'engineering' ? 'primary' : ($m['college_type'] === 'diploma' ? 'success' : 'info') ?>" style="font-size:0.6rem;"><?= substr($m['college_type'], 0, 4) ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted" style="font-size:0.8rem;"><?= esc($m['exam_name']) ?> &mdash; <?= esc($m['class_name']) ?></div>
                        </div>
                        <span class="badge rounded-pill bg-<?= $m['marks_obtained'] >= 40 ? 'success' : 'danger' ?>"><?= $m['marks_obtained'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                    <span class="fw-semibold"><i class="bi bi-credit-card text-success me-1"></i> Recent Payments</span>
                    <a href="<?= base_url('parent/fees') ?>" class="btn btn-outline-primary btn-sm">View All</a>
                </div>
                <?php if (empty($recentPayments)): ?>
                    <div class="card-body"><p class="text-muted text-center py-3 mb-0 small">No payments made yet.</p></div>
                <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($recentPayments as $p): ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-3">
                        <div>
                            <div class="fw-semibold small"><?= esc($p['first_name'] . ' ' . $p['last_name']) ?></div>
                            <div class="text-muted" style="font-size:0.8rem;"><?= esc($p['fee_name']) ?> &middot; <?= $p['payment_date'] ?></div>
                        </div>
                        <span class="fw-semibold text-success small">₹<?= number_format($p['amount_paid'], 2) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

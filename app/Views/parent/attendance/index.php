<?= view('layouts/header', ['title' => 'Attendance']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-calendar-check fs-5 text-success"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Attendance Records</h2>
            <p class="text-muted small mb-0">Track your children's daily attendance</p>
        </div>
    </div>

    <?php if (empty($records)): ?>
        <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No attendance records found.</p></div></div>
    <?php else: ?>
    <div class="card border shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr><th>Child</th><th>Class</th><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td>
                            <span class="fw-semibold"><?= esc($r['first_name'] . ' ' . $r['last_name']) ?></span>
                            <?php if (!empty($r['college_type'])): ?>
                            <span class="badge rounded-pill bg-<?= $r['college_type'] === 'engineering' ? 'primary' : ($r['college_type'] === 'diploma' ? 'success' : 'info') ?>" style="font-size:0.6rem;"><?= substr($r['college_type'], 0, 4) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($r['class_name']) ?></td>
                        <td class="text-nowrap"><?= $r['date'] ?></td>
                        <td>
                            <span class="badge rounded-pill bg-<?= $r['status'] === 'present' ? 'success' : ($r['status'] === 'absent' ? 'danger' : 'warning') ?>">
                                <?= ucfirst($r['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>

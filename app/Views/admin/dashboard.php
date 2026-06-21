<?= view('layouts/header', ['title' => 'Admin Dashboard']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-shield-lock fs-5 text-danger"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Admin Dashboard</h2>
            <p class="text-muted small mb-0">System overview and management</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-primary"><?= $totalStudents ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Students</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-info"><?= $totalParents ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Parents</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-success"><?= $totalStaff ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Staff</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-warning"><?= $totalClasses ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Subjects</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-danger"><?= $totalBooks ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Books</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-primary"><?= $totalRooms ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Hostel Rooms</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-info"><?= $totalRoutes ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Transport Routes</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border shadow-sm text-center p-3 h-100">
                <div class="fs-3 fw-bold text-success">₹<?= number_format($totalRevenue ?? 0, 0) ?></div>
                <div class="small text-muted text-uppercase fw-semibold">Revenue</div>
            </div>
        </div>
        <?php if (($pendingAdmissions ?? 0) > 0): ?>
        <div class="col-6 col-md-3">
            <a href="<?= base_url('admin/admissions?status=pending') ?>" class="text-decoration-none">
                <div class="card border border-warning shadow-sm text-center p-3 h-100 bg-warning bg-opacity-10">
                    <div class="fs-3 fw-bold text-warning"><?= $pendingAdmissions ?></div>
                    <div class="small text-muted text-uppercase fw-semibold">Pending Admissions</div>
                </div>
            </a>
        </div>
        <?php endif; ?>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white fw-semibold py-3"><i class="bi bi-pie-chart me-1 text-muted"></i> Students by College Type</div>
                <div class="card-body">
                    <?php $colors = ['engineering' => 'primary', 'intermediate' => 'info', 'diploma' => 'success']; ?>
                    <?php $total = array_sum($collegeBreakdown) ?: 1; ?>
                    <?php foreach ($collegeBreakdown as $type => $count): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold"><span class="badge bg-<?= $colors[$type] ?? 'secondary' ?> me-1"><?= ucfirst($type) ?></span></span>
                            <span><?= $count ?> (<?= round(($count / $total) * 100) ?>%)</span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar bg-<?= $colors[$type] ?? 'secondary' ?>" style="width:<?= ($count / $total) * 100 ?>%"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                    <span class="fw-semibold"><i class="bi bi-credit-card text-success me-1"></i> Recent Payments</span>
                    <a href="<?= base_url('admin/payments') ?>" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <?php if (empty($recentPayments)): ?>
                    <div class="card-body"><p class="text-muted text-center py-3 mb-0 small">No payments yet.</p></div>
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

    <div class="row g-3">
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/students') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-people fs-4 text-primary mb-1"></i>
                    <div class="small fw-semibold">Students</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/staff') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-person-badge fs-4 text-info mb-1"></i>
                    <div class="small fw-semibold">Staff</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/parents') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-people-arrows fs-4 text-success mb-1"></i>
                    <div class="small fw-semibold">Parents</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/admissions') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-file-earmark-text fs-4 text-danger mb-1"></i>
                    <div class="small fw-semibold">Admissions</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/classes') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-book fs-4 text-warning mb-1"></i>
                    <div class="small fw-semibold">Subjects</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/fees') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-cash-coin fs-4 text-primary mb-1"></i>
                    <div class="small fw-semibold">Fees</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/payments') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-credit-card fs-4 text-info mb-1"></i>
                    <div class="small fw-semibold">Payments</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/library/books') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-bookmark-check fs-4 text-success mb-1"></i>
                    <div class="small fw-semibold">Library</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/hostel/rooms') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-building fs-4 text-warning mb-1"></i>
                    <div class="small fw-semibold">Hostel</div>
                </div>
            </a>
        </div>
        <div class="col-4 col-md-3 col-lg-2">
            <a href="<?= base_url('admin/transport/routes') ?>" class="text-decoration-none">
                <div class="card border shadow-sm text-center p-3 h-100">
                    <i class="bi bi-bus-front fs-4 text-danger mb-1"></i>
                    <div class="small fw-semibold">Transport</div>
                </div>
            </a>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

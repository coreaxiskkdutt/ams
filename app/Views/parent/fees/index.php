<?= view('layouts/header', ['title' => 'Fees']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-credit-card fs-5 text-success"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Fees &amp; Payments</h2>
            <p class="text-muted small mb-0">View fee dues, pay online, and track payment history</p>
        </div>
    </div>

    <?php if (empty($children)): ?>
        <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No children linked to your account.</p></div></div>
    <?php else: ?>

    <?php
    $typeBadge = ['engineering' => ['label' => 'B.Tech', 'class' => 'bg-primary'], 'intermediate' => ['label' => 'Inter', 'class' => 'bg-info'], 'diploma' => ['label' => 'Diploma', 'class' => 'bg-success']];
    ?>
    <!-- Fee dues per child -->
    <div class="row g-4 mb-4">
        <?php foreach ($childrenData as $cd): ?>
        <?php $ct = $cd['child']['college_type'] ?? 'engineering'; $badge = $typeBadge[$ct] ?? ['label' => ucfirst($ct), 'class' => 'bg-secondary']; ?>
        <div class="col-md-6">
            <div class="card border shadow-sm h-100">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="bi bi-person-circle me-1 text-primary"></i> <?= esc($cd['child']['first_name'] . ' ' . $cd['child']['last_name']) ?> <span class="badge rounded-pill <?= $badge['class'] ?>"><?= $badge['label'] ?></span></span>
                    <span class="small <?= $cd['balance'] > 0 ? 'text-danger fw-semibold' : 'text-success fw-semibold' ?>">
                        <?php if ($cd['balance'] > 0): ?>
                            Due: ₹<?= number_format($cd['balance'], 2) ?>
                        <?php else: ?>
                            <i class="bi bi-check-circle-fill"></i> All Paid
                        <?php endif; ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr><th>Fee</th><th>Amount</th><th>Paid</th><th>Status</th><th></th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($cd['fees'] as $fr): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= esc($fr['fee']['name']) ?></div>
                                        <div class="text-muted" style="font-size:0.75rem;"><?= esc($fr['fee']['class_name']) ?></div>
                                    </td>
                                    <td class="fw-semibold">₹<?= number_format($fr['fee']['amount'], 2) ?></td>
                                    <td class="text-success">₹<?= number_format($fr['paid'], 2) ?></td>
                                    <td>
                                        <?php if ($fr['is_paid']): ?>
                                            <span class="badge rounded-pill bg-success"><i class="bi bi-check"></i> Paid</span>
                                        <?php elseif ($fr['paid'] > 0): ?>
                                            <span class="badge rounded-pill bg-warning text-dark">Partial</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill bg-danger">Due</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($fr['is_paid'] && $fr['payment_id']): ?>
                                            <a href="<?= base_url('parent/fees/invoice/' . $fr['payment_id']) ?>" class="btn btn-outline-secondary btn-sm fw-semibold" target="_blank"><i class="bi bi-file-pdf me-1"></i>Invoice</a>
                                        <?php elseif (!$fr['is_paid']): ?>
                                            <a href="<?= base_url('parent/payment/checkout/' . $fr['fee']['id'] . '/' . $cd['child']['id']) ?>" class="btn btn-success btn-sm fw-semibold">Pay</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td class="fw-semibold">Total</td>
                                    <td class="fw-bold">₹<?= number_format($cd['totalFees'], 2) ?></td>
                                    <td class="fw-bold text-success">₹<?= number_format($cd['totalPaid'], 2) ?></td>
                                    <td colspan="2" class="fw-bold <?= $cd['balance'] > 0 ? 'text-danger' : 'text-success' ?>">
                                        <?= $cd['balance'] > 0 ? 'Balance: ₹' . number_format($cd['balance'], 2) : 'Fully Paid' ?>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Payment History -->
    <div class="card border shadow-sm">
        <div class="card-header bg-white py-3 fw-semibold"><i class="bi bi-clock-history me-1 text-muted"></i> Payment History</div>
        <div class="card-body p-0">
            <?php if (empty($payments)): ?>
                <p class="text-muted text-center py-4 mb-0 small">No payments found.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light"><tr><th>Child</th><th>Fee</th><th>Amount</th><th>Date</th><th>Method</th><th>Transaction</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <?php
                            $childName = '';
                            foreach ($children as $c) {
                                if ($c['id'] == $p['student_id']) {
                                    $childName = $c['first_name'] . ' ' . $c['last_name'];
                                    break;
                                }
                            }
                            ?>
                            <td class="fw-semibold"><?= esc($childName) ?></td>
                            <td><?= esc($p['fee_name']) ?></td>
                            <td class="fw-semibold text-success">₹<?= number_format($p['amount_paid'], 2) ?></td>
                            <td class="text-muted text-nowrap"><?= $p['payment_date'] ?></td>
                            <td><span class="badge rounded-pill bg-<?= $p['payment_method'] === 'online' || $p['payment_method'] === 'upi' || $p['payment_method'] === 'card' || $p['payment_method'] === 'netbanking' ? 'success' : 'secondary' ?>"><?= ucfirst(esc($p['payment_method'])) ?></span></td>
                            <td><small class="text-muted"><?= esc($p['transaction_id'] ?? '—') ?></small></td>
                            <td><a href="<?= base_url('parent/fees/invoice/' . $p['id']) ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><i class="bi bi-file-pdf"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>

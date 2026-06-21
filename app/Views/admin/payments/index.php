<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0"><?= count($payments) ?> total payments</p>
        </div>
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
                        <th>Fee</th>
                        <th>Subject</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction ID</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($payments)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No payments yet</td></tr>
                    <?php else: ?>
                    <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($p['first_name'] . ' ' . $p['last_name']) ?></td>
                        <td><?= esc($p['fee_name']) ?></td>
                        <td><?= esc($p['class_name'] ?? '—') ?></td>
                        <td class="fw-semibold">₹<?= number_format($p['amount_paid'], 2) ?></td>
                        <td><span class="badge bg-light text-dark"><?= esc(ucfirst(str_replace('_', ' ', $p['payment_method'] ?? 'N/A'))) ?></span></td>
                        <td><code><?= esc($p['transaction_id']) ?></code></td>
                        <td>
                            <span class="badge bg-<?= $p['status'] === 'completed' ? 'success' : ($p['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                                <?= esc(ucfirst($p['status'])) ?>
                            </span>
                        </td>
                        <td><?= date('d M Y', strtotime($p['payment_date'])) ?></td>
                        <td class="text-end">
                            <a href="<?= base_url("admin/payments/delete/{$p['id']}") ?>" class="btn btn-outline-danger btn-sm" title="Delete" onclick="return confirm('Delete this payment record?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

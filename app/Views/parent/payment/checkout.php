<?= view('layouts/header', ['title' => 'Pay Online']) ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light mb-3" style="width:56px;height:56px;">
                            <i class="bi bi-credit-card fs-3 text-primary"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Online Payment</h4>
                        <p class="text-muted small mb-0">Complete your fee payment securely</p>
                    </div>

                    <div class="bg-light rounded-3 p-3 mb-4 small">
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Student</span><span class="fw-semibold"><?= esc($student['first_name'] . ' ' . $student['last_name']) ?></span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Fee</span><span class="fw-semibold"><?= esc($fee['name']) ?></span></div>
                        <div class="d-flex justify-content-between py-1"><span class="text-muted">Type</span><span><?= ucfirst(esc($fee['type'])) ?></span></div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between pt-1"><span class="text-muted fw-semibold">Amount</span><span class="fs-5 fw-bold text-primary">₹<?= number_format($fee['amount'], 2) ?></span></div>
                    </div>

                    <div class="alert alert-info d-flex align-items-center py-2 ps-3 small mb-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i> Demo mode &mdash; all payments simulate success.
                    </div>

                    <form action="<?= base_url('parent/payment/pay/' . $fee['id'] . '/' . $student['id']) ?>" method="post" id="paymentForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_method" id="paymentMethod" value="card">

                        <ul class="nav nav-pills nav-justified gap-1 mb-4" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#cardTab" data-method="card">
                                    <i class="bi bi-credit-card-2-front me-1"></i> Card
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#upiTab" data-method="upi">
                                    <i class="bi bi-phone me-1"></i> UPI
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" type="button" role="tab" data-bs-toggle="tab" data-bs-target="#netbankingTab" data-method="netbanking">
                                    <i class="bi bi-bank me-1"></i> Net Banking
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="cardTab">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Card Number</label>
                                    <input type="text" class="form-control bg-light" value="4111 1111 1111 1111" readonly>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">Expiry</label>
                                        <input type="text" class="form-control bg-light" value="12/28" readonly>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-semibold small">CVV</label>
                                        <input type="text" class="form-control bg-light" value="123" readonly>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Cardholder Name</label>
                                    <input type="text" class="form-control bg-light" value="<?= esc(session()->get('user')['first_name'] . ' ' . session()->get('user')['last_name']) ?>" readonly>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="upiTab">
                                <div class="text-center mb-3">
                                    <div class="d-inline-flex align-items-center justify-content-center border rounded-3 bg-light mb-3" style="width:140px;height:140px;">
                                        <i class="bi bi-qr-code" style="font-size:4rem;color:#9ca3af;"></i>
                                    </div>
                                    <p class="fw-semibold mb-0 small">college@upi</p>
                                    <p class="text-muted small">Scan QR or enter UPI ID above</p>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">UPI ID</label>
                                    <input type="text" class="form-control bg-light" value="parent@paytm" readonly>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="netbankingTab">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Select Bank</label>
                                    <select class="form-select bg-light" readonly>
                                        <option>State Bank of India</option>
                                        <option>HDFC Bank</option>
                                        <option>ICICI Bank</option>
                                        <option>Axis Bank</option>
                                        <option>Kotak Mahindra</option>
                                    </select>
                                </div>
                                <div class="alert alert-info d-flex align-items-center py-2 ps-3 small" role="alert">
                                    <i class="bi bi-info-circle me-2"></i> Select your bank to proceed.
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mt-4 fw-semibold">
                            <i class="bi bi-lock-fill me-2"></i> Pay ₹<?= number_format($fee['amount'], 2) ?>
                        </button>
                        <a href="<?= base_url('parent/fees') ?>" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(el) {
    el.addEventListener('shown.bs.tab', function() {
        document.getElementById('paymentMethod').value = this.getAttribute('data-method');
    });
});
</script>
<?= view('layouts/footer') ?>

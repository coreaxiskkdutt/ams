<?= view('layouts/header', ['title' => 'Login']) ?>

<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background:linear-gradient(135deg,#f1f5f9,#e2e8f0);">
    <div class="card shadow-lg border-0" style="max-width:420px;width:100%;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light mb-3" style="width:56px;height:56px;">
                    <i class="bi bi-mortarboard-fill fs-3 text-primary"></i>
                </div>
                <h4 class="fw-bold mb-1">Welcome Back</h4>
                <p class="text-muted small mb-0">Sign in to your parent portal</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger d-flex align-items-center py-2 ps-3 small" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success d-flex align-items-center py-2 ps-3 small" role="alert"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger py-2 ps-3 small">
                    <?php foreach (session()->getFlashdata('errors') as $e): ?><div><i class="bi bi-exclamation-triangle-fill me-2"></i><?= $e ?></div><?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('authenticate') ?>" method="post">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label for="login" class="form-label fw-semibold small">Username or Email</label>
                    <input type="text" class="form-control" id="login" name="login" placeholder="Enter your username or email" value="<?= old('login') ?>" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Sign In</button>
            </form>

            <div class="bg-light rounded-3 p-3 mt-4">
                <p class="small text-muted text-center mb-2"><i class="bi bi-info-circle me-1"></i> Demo credentials (password: <code class="px-1 rounded">password</code>)</p>
                <table class="w-100 small">
                    <tr><td class="text-end text-muted pe-2">Admin:</td><td><code class="px-1 rounded">admin</code></td></tr>
                    <tr><td class="text-end text-muted pe-2">Parent:</td><td><code class="px-1 rounded">parent</code></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<?= view('layouts/footer') ?>

<?= view('layouts/header', ['title' => $title ?? 'Admin Panel']) ?>
<div class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success d-flex align-items-center py-2 ps-3" role="alert"><i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger d-flex align-items-center py-2 ps-3" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?= $this->renderSection('content') ?>
</div>
<?= view('layouts/footer') ?>

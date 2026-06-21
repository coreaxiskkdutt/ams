<?= view('layouts/header', ['title' => $title]) ?>
<section class="bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Courses Offered</h1>
        <p class="text-white-50 mb-0">Comprehensive academic programs across multiple disciplines</p>
    </div>
</section>
<div class="container py-4">
    <?php $typeOrder = ['engineering' => 'Engineering', 'intermediate' => 'Intermediate', 'diploma' => 'Diploma', 'general' => 'General']; ?>
    <?php $colors = ['engineering' => 'primary', 'intermediate' => 'info', 'diploma' => 'success', 'general' => 'secondary']; ?>
    <?php foreach ($typeOrder as $key => $label): ?>
    <?php if (!isset($grouped[$key]) || empty($grouped[$key])) continue; ?>
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge bg-<?= $colors[$key] ?> fs-6 px-3 py-2"><?= $label ?></span>
            <span class="text-muted small"><?= count($grouped[$key]) ?> courses</span>
        </div>
        <div class="row g-2">
            <?php foreach ($grouped[$key] as $c): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card border shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="fw-bold mb-1 small"><?= esc($c['name']) ?></h6>
                        <div class="small text-muted">
                            <span class="badge bg-light text-dark me-1"><?= esc($c['code']) ?></span>
                            Yr<?= $c['year'] ?> Sem<?= $c['semester'] ?>
                        </div>
                        <?php if ($c['description']): ?>
                        <p class="small text-muted mt-2 mb-0"><?= esc($c['description']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>
    <?php if (empty(array_filter($grouped))): ?>
    <div class="text-center py-5 text-muted"><p>No courses available at this time.</p></div>
    <?php endif; ?>
    <div class="text-center mt-4">
        <a href="<?= base_url('admissions/apply') ?>" class="btn btn-primary btn-lg px-5"><i class="bi bi-pencil-square me-2"></i>Apply for Admission</a>
    </div>
</div>
<?= view('layouts/footer') ?>

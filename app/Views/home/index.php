<?= view('layouts/header', ['title' => 'College Management System']) ?>

<section class="bg-dark text-white d-flex align-items-center" style="min-height:100vh;">
    <div class="container text-center py-5">
        <span class="badge bg-light text-dark bg-opacity-10 rounded-pill fs-6 fw-normal px-3 py-2 mb-4">
            <i class="bi bi-mortarboard-fill me-1 text-primary"></i> Education Management Platform
        </span>
        <h1 class="display-3 fw-bold mb-3">College Management<br>System</h1>
        <p class="lead text-white-50 mx-auto mb-4" style="max-width:520px;">Streamline your academic management with an integrated platform for students, parents, and staff.</p>
        <a href="<?= base_url('login') ?>" class="btn btn-primary btn-lg px-5 py-3 rounded-3 fw-semibold">
            <i class="bi bi-shield-lock me-2"></i> Portal Login <i class="bi bi-arrow-right ms-1"></i>
        </a>
        <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
            <a href="<?= base_url('courses') ?>" class="btn btn-outline-light btn-lg px-4 py-2 rounded-3"><i class="bi bi-book me-2"></i>Courses Offered</a>
            <a href="<?= base_url('admissions/apply') ?>" class="btn btn-outline-light btn-lg px-4 py-2 rounded-3"><i class="bi bi-pencil-square me-2"></i>Apply for Admission</a>
        </div>
        <div class="d-flex flex-wrap gap-4 justify-content-center mt-5">
            <span class="text-white-50 small d-flex align-items-center gap-1"><i class="bi bi-check-circle-fill text-primary"></i> Attendance Tracking</span>
            <span class="text-white-50 small d-flex align-items-center gap-1"><i class="bi bi-check-circle-fill text-primary"></i> Academic Records</span>
            <span class="text-white-50 small d-flex align-items-center gap-1"><i class="bi bi-check-circle-fill text-primary"></i> Fee Management</span>
            <span class="text-white-50 small d-flex align-items-center gap-1"><i class="bi bi-check-circle-fill text-primary"></i> Parent Portal</span>
        </div>
    </div>
</section>

<?= view('layouts/footer') ?>

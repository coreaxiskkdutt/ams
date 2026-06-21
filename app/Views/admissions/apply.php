<?= view('layouts/header', ['title' => $title]) ?>
<section class="bg-dark text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Apply for Admission</h1>
        <p class="text-white-50 mb-0">Submit your application and our team will get back to you</p>
    </div>
</section>
<div class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success d-flex align-items-center py-3"><i class="bi bi-check-circle-fill me-2 fs-5"></i> <?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger py-3">
        <ul class="mb-0 small"><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-body p-4">
                    <form method="post" action="<?= base_url('admissions/submit') ?>">
                        <?= csrf_field() ?>
                        <h5 class="fw-bold mb-3"><i class="bi bi-person me-1"></i> Student Information</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6"><label class="form-label small fw-semibold">First Name *</label><input type="text" name="first_name" class="form-control form-control-sm" value="<?= old('first_name') ?>"></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Last Name *</label><input type="text" name="last_name" class="form-control form-control-sm" value="<?= old('last_name') ?>"></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control form-control-sm" value="<?= old('email') ?>"></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Phone *</label><input type="text" name="phone" class="form-control form-control-sm" value="<?= old('phone') ?>"></div>
                            <div class="col-md-4"><label class="form-label small fw-semibold">Date of Birth</label><input type="date" name="dob" class="form-control form-control-sm" value="<?= old('dob') ?>"></div>
                            <div class="col-md-8"><label class="form-label small fw-semibold">Previous School</label><input type="text" name="previous_school" class="form-control form-control-sm" value="<?= old('previous_school') ?>"></div>
                            <div class="col-12"><label class="form-label small fw-semibold">Address</label><textarea name="address" class="form-control form-control-sm" rows="2"><?= old('address') ?></textarea></div>
                        </div>

                        <h5 class="fw-bold mb-3"><i class="bi bi-book me-1"></i> Course Selection</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Applying for *</label>
                                <select name="class_applying" class="form-select form-select-sm" id="courseSelect">
                                    <option value="">Select course</option>
                                    <?php $currentType = ''; ?>
                                    <?php foreach ($classes as $c): ?>
                                    <?php if ($c['college_type'] !== $currentType): $currentType = $c['college_type']; ?>
                                    <option value="" disabled style="font-weight:bold;background:#f0f0f0;">— <?= esc(ucfirst($currentType)) ?> —</option>
                                    <?php endif; ?>
                                    <?php $optVal = $c['id'] . '::' . $c['name'] . ' (' . $c['code'] . ')'; ?>
                                    <option value="<?= esc($optVal) ?>" data-college-type="<?= esc($c['college_type']) ?>" data-year="<?= esc($c['year'] ?? 1) ?>" data-semester="<?= esc($c['semester'] ?? 1) ?>" <?= old('class_applying') === $optVal ? 'selected' : '' ?>><?= esc($c['name']) ?> (<?= esc($c['code']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
<input type="hidden" name="admission_college_type" id="admissionCollegeType" value="<?= old('admission_college_type') ?>">
<input type="hidden" name="admission_year" id="admissionYear" value="<?= old('admission_year') ?>">
<input type="hidden" name="admission_semester" id="admissionSemester" value="<?= old('admission_semester') ?>">
<script>
document.getElementById('courseSelect')?.addEventListener('change', function(){
    var opt = this.options[this.selectedIndex];
    document.getElementById('admissionCollegeType').value = opt.getAttribute('data-college-type') || '';
    document.getElementById('admissionYear').value = opt.getAttribute('data-year') || '';
    document.getElementById('admissionSemester').value = opt.getAttribute('data-semester') || '';
});
</script>
                            </div>
                        </div>

                        <h5 class="fw-bold mb-3"><i class="bi bi-people me-1"></i> Parent / Guardian Information</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6"><label class="form-label small fw-semibold">Parent Name</label><input type="text" name="parent_name" class="form-control form-control-sm" value="<?= old('parent_name') ?>"></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Parent Email</label><input type="email" name="parent_email" class="form-control form-control-sm" value="<?= old('parent_email') ?>"></div>
                            <div class="col-md-6"><label class="form-label small fw-semibold">Parent Phone</label><input type="text" name="parent_phone" class="form-control form-control-sm" value="<?= old('parent_phone') ?>"></div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-send me-2"></i>Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-info-circle me-1"></i> After Submitting</h6>
                    <ul class="small text-muted mb-0 ps-3">
                        <li>You'll receive a confirmation</li>
                        <li>Our team reviews your application</li>
                        <li>Status updates via email</li>
                        <li>Approved students get login credentials</li>
                    </ul>
                </div>
            </div>
            <div class="card border shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold"><i class="bi bi-mortarboard me-1"></i> Browse Courses</h6>
                    <p class="small text-muted mb-2">View our full course catalog</p>
                    <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary btn-sm w-100"><i class="bi bi-book me-1"></i>View Courses</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= view('layouts/footer') ?>

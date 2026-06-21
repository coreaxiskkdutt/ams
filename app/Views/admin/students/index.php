<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0"><?= count($students) ?> total students</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/students/promote') ?>" class="btn btn-success btn-sm"><i class="bi bi-arrow-up-circle me-1"></i>Promote</a>
            <a href="<?= base_url('admin/students/auto-enroll') ?>" class="btn btn-info btn-sm"><i class="bi bi-journal-plus me-1"></i>Bulk Enroll</a>
            <a href="<?= base_url('admin/students/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Student</a>
        </div>
    </div>
    <ul class="nav nav-pills mb-3 small gap-1">
        <li class="nav-item"><a class="nav-link py-1 px-3 <?= !$currentStatus ? 'active' : '' ?>" href="<?= base_url('admin/students') ?>">All (<?= ($statusCounts['active'] ?? 0) + ($statusCounts['graduated'] ?? 0) + ($statusCounts['inactive'] ?? 0) ?>)</a></li>
        <li class="nav-item"><a class="nav-link py-1 px-3 <?= $currentStatus === 'active' ? 'active' : '' ?>" href="<?= base_url('admin/students?status=active') ?>">Active (<?= $statusCounts['active'] ?? 0 ?>)</a></li>
        <li class="nav-item"><a class="nav-link py-1 px-3 <?= $currentStatus === 'graduated' ? 'active' : '' ?>" href="<?= base_url('admin/students?status=graduated') ?>">Graduated (<?= $statusCounts['graduated'] ?? 0 ?>)</a></li>
        <li class="nav-item"><a class="nav-link py-1 px-3 <?= $currentStatus === 'inactive' ? 'active' : '' ?>" href="<?= base_url('admin/students?status=inactive') ?>">Inactive (<?= $statusCounts['inactive'] ?? 0 ?>)</a></li>
    </ul>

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
                        <th>Name</th>
                        <th>Username</th>
                        <th>College</th>
                        <th>Year/Sem</th>
                        <th>Status</th>
                        <th>Parent</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">No students found</td></tr>
                    <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <?php $st = $s['status'] ?? 'active'; ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($s['first_name'] . ' ' . $s['last_name']) ?></td>
                        <td><?= esc($s['username']) ?></td>
                        <td><span class="badge bg-light text-dark"><?= esc(ucfirst($s['college_type'] ?? 'N/A')) ?></span></td>
                        <td>Yr<?= $s['current_year'] ?? '?' ?><?= $s['current_semester'] !== null ? ' Sem' . $s['current_semester'] : '' ?></td>
                        <td><span class="badge bg-<?= $st === 'active' ? 'success' : ($st === 'graduated' ? 'dark' : 'secondary') ?> rounded-pill"><?= esc(ucfirst($st)) ?></span></td>
                        <td><?= isset($parentMap[$s['parent_id']]) ? esc($parentMap[$s['parent_id']]) : '<span class="text-muted">—</span>' ?></td>
                        <td class="text-end">
                            <a href="<?= base_url("admin/students/lifecycle/{$s['id']}") ?>" class="btn btn-outline-info btn-sm" title="Lifecycle"><i class="bi bi-diagram-3"></i></a>
                            <a href="<?= base_url("admin/students/enrollments/{$s['id']}") ?>" class="btn btn-outline-info btn-sm" title="Enrollments"><i class="bi bi-book"></i></a>
                            <a href="<?= base_url("admin/students/edit/{$s['id']}") ?>" class="btn btn-outline-primary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= base_url("admin/students/delete/{$s['id']}") ?>" class="btn btn-outline-danger btn-sm" title="Delete" onclick="return confirm('Delete this student?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el){
    new bootstrap.Tooltip(el);
});
</script>
<?= view('layouts/footer') ?>

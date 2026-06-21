<?= view('layouts/header', ['title' => $title]) ?>
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="fs-4 fw-bold mb-0"><?= $title ?></h2>
            <p class="text-muted small mb-0"><?= count($classes) ?> total subjects</p>
        </div>
        <a href="<?= base_url('admin/classes/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Subject</a>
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
                        <th>Name</th>
                        <th>Code</th>
                        <th>College</th>
                        <th>Year/Sem</th>
                        <th>Students</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No subjects found</td></tr>
                    <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($c['name']) ?></td>
                        <td><code><?= esc($c['code']) ?></code></td>
                        <td><span class="badge bg-light text-dark"><?= esc(ucfirst($c['college_type'])) ?></span></td>
                        <td>Yr<?= $c['year'] ?> Sem<?= $c['semester'] ?></td>
                        <td><?= $enrollmentCounts[$c['id']] ?? 0 ?></td>
                        <td class="text-end">
                            <a href="<?= base_url("admin/classes/edit/{$c['id']}") ?>" class="btn btn-outline-primary btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="<?= base_url("admin/classes/delete/{$c['id']}") ?>" class="btn btn-outline-danger btn-sm" title="Delete" onclick="return confirm('Delete this subject? This will remove enrollments, fees, and exams.')"><i class="bi bi-trash"></i></a>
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

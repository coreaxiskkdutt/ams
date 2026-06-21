<?= view('layouts/header', ['title' => 'Notifications']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-bell fs-5 text-danger"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Notifications</h2>
            <p class="text-muted small mb-0">Stay updated with the latest announcements</p>
        </div>
    </div>

    <div class="card border shadow-sm">
        <?php if (empty($notifications)): ?>
            <div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No notifications.</p></div>
        <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($notifications as $n): ?>
            <div class="list-group-item py-3">
                <div class="fw-semibold small"><?= esc($n['title']) ?></div>
                <div class="text-muted small mb-1"><?= esc($n['message']) ?></div>
                <small class="text-muted opacity-75" style="font-size:0.75rem;"><?= $n['created_at'] ?></small>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<?= view('layouts/footer') ?>

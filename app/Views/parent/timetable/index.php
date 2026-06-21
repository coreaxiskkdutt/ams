<?= view('layouts/header', ['title' => 'Timetable']) ?>
<div class="container py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center justify-content-center rounded-3 bg-light flex-shrink-0" style="width:44px;height:44px;"><i class="bi bi-calendar-week fs-5 text-primary"></i></div>
        <div>
            <h2 class="fs-4 fw-bold mb-0">Class Timetable</h2>
            <p class="text-muted small mb-0">Weekly schedule for your children</p>
        </div>
    </div>

    <?php
    $dayLabels = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday'];
    $dayShort  = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri'];
    $slots = [
        '09:00' => ['09:00', '09:55'],
        '10:00' => ['10:00', '10:55'],
        '11:00' => ['11:00', '11:55'],
        '12:00' => ['12:00', '12:55'],
        '13:00' => ['13:00', '13:55'],
        '14:00' => ['14:00', '14:55'],
        '15:00' => ['15:00', '15:55'],
    ];
    $subjectColors = ['bg-primary','bg-success','bg-warning text-dark','bg-info text-dark','bg-secondary','bg-danger','bg-dark'];
    $typeBadge = ['engineering' => ['label' => 'B.Tech', 'class' => 'bg-primary'], 'intermediate' => ['label' => 'Inter', 'class' => 'bg-info'], 'diploma' => ['label' => 'Diploma', 'class' => 'bg-success']];
    ?>

    <?php if (empty($childrenData)): ?>
        <div class="card border shadow-sm"><div class="card-body"><p class="text-muted text-center py-4 mb-0 small">No timetable available yet.</p></div></div>
    <?php else: ?>
        <?php foreach ($childrenData as $cd): ?>
        <?php
        $ct = $cd['child']['college_type'] ?? 'engineering';
        $badge = $typeBadge[$ct] ?? ['label' => ucfirst($ct), 'class' => 'bg-secondary'];
        ?>
        <div class="card border shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex align-items-center gap-2">
                <span class="fw-semibold"><i class="bi bi-person-circle me-1 text-primary"></i> <?= esc($cd['child']['first_name'] . ' ' . $cd['child']['last_name']) ?></span>
                <span class="badge rounded-pill <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
                <?php if (!empty($cd['child']['current_year'])): ?>
                <small class="text-muted">Year <?= $cd['child']['current_year'] ?><?= $cd['child']['current_semester'] ? ' Sem ' . $cd['child']['current_semester'] : '' ?></small>
                <?php endif; ?>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 small">
                        <thead class="table-light">
                            <tr><th style="width:70px;">Time</th>
                            <?php for ($d = 1; $d <= 5; $d++): ?>
                                <th class="text-center"><?= $dayShort[$d] ?></th>
                            <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($slots as $start => $times): ?>
                            <tr>
                                <td class="text-muted fw-semibold text-nowrap" style="font-size:0.7rem;"><?= $times[0] ?>-<?= substr($times[1], 3) ?></td>
                                <?php if ($start === '12:00'): ?>
                                    <td colspan="5" class="text-center text-muted bg-light"><i class="bi bi-cup-straw me-1"></i> Lunch Break</td>
                                <?php else: ?>
                                    <?php for ($d = 1; $d <= 5; $d++): ?>
                                    <td class="p-1 text-center" style="min-height:50px;">
                                        <?php
                                        $found = false;
                                        if (!empty($cd['days'][$d])) {
                                            foreach ($cd['days'][$d] as $entry) {
                                                if (substr($entry['start_time'], 0, 5) === $start) {
                                                    $found = true;
                                                    $colorIdx = abs(crc32($entry['class_code'])) % 7;
                                                    ?>
                                                    <div class="rounded-2 p-1 <?= $subjectColors[$colorIdx] ?> text-white" style="font-size:0.65rem;line-height:1.3;">
                                                        <div class="fw-semibold"><?= esc($entry['class_name']) ?></div>
                                                        <?php if (!empty($entry['room'])): ?>
                                                        <div style="font-size:0.6rem;opacity:0.9;"><?= esc($entry['room']) ?></div>
                                                        <?php endif; ?>
                                                        <?php if (!empty($entry['faculty'])): ?>
                                                        <div style="font-size:0.55rem;opacity:0.75;"><?= esc(explode(' ', $entry['faculty'])[0]) ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php
                                                    break;
                                                }
                                            }
                                        }
                                        if (!$found): ?>
                                            <span class="text-muted" style="font-size:0.6rem;">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php endfor; ?>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?= view('layouts/footer') ?>

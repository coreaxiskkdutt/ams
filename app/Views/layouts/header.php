<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'College Management System' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
<?php if (session()->has('user')):
$isAdmin = (session()->get('user')['role'] ?? '') === 'admin';
$navLinks = $isAdmin ? [
    ['Dashboard', 'admin/dashboard', 'speedometer2'],
    ['Students', 'admin/students', 'people'],
    ['Admissions', 'admin/admissions', 'file-earmark-text'],
    ['Staff', 'admin/staff', 'person-badge'],
    ['Parents', 'admin/parents', 'people-arrows'],
    ['Subjects', 'admin/classes', 'book'],
    ['Fees', 'admin/fees', 'cash-coin'],
    ['Payments', 'admin/payments', 'credit-card'],
    ['Library', 'admin/library/books', 'bookmark-check'],
    ['Hostel', 'admin/hostel/rooms', 'building'],
    ['Transport', 'admin/transport/routes', 'bus-front'],
] : [
    ['Dashboard', 'parent/dashboard', 'speedometer2'],
    ['Children', 'parent/children', 'people'],
    ['Attendance', 'parent/attendance', 'calendar-check'],
    ['Timetable', 'parent/timetable', 'calendar-week'],
    ['Marks', 'parent/marks', 'trophy'],
    ['Fees', 'parent/fees', 'credit-card'],
    ['Transport', 'parent/transport', 'bus-front'],
    ['Notifications', 'parent/notifications', 'bell'],
];
?>
<script>const NAV_LINKS=<?= json_encode($navLinks) ?>;const BASE_URL='<?= base_url() ?>';</script>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark py-0 shadow-sm">
    <div class="container">
        <a class="navbar-brand py-3 fw-bold" href="<?= base_url() ?>"><i class="bi bi-mortarboard-fill me-1"></i>CollegeMS</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list fs-5 lh-1"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-grid-3x3-gap-fill me-1"></i> Menu
                    </a>
                    <ul class="dropdown-menu">
                        <?php foreach ($navLinks as $l): ?>
                        <li><a class="dropdown-item" href="<?= base_url($l[1]) ?>"><i class="bi bi-<?= $l[2] ?> me-2"></i><?= $l[0] ?></a></li>
                        <?php endforeach; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
            <div class="input-group flex-grow-1 mx-0 mx-lg-2 my-2 my-lg-0">
                <input class="form-control form-control-sm" type="search" placeholder="Search pages..." id="quickSearchInput" style="background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.15);color:#fff;">
                <span class="input-group-text bg-transparent border-0" style="margin-left:-2.25rem;z-index:5;"><i class="bi bi-search text-white-50"></i></span>
                <div class="dropdown-menu w-100 p-2 mt-1" id="quickSearchResults" style="display:none;max-height:60vh;overflow-y:auto;"></div>
            </div>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <span class="d-none d-lg-inline"><?= session()->get('user')['first_name'] . ' ' . session()->get('user')['last_name'] ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>
<main>

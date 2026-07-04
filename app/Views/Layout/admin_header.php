<?php
$role = session()->get('role_id');
// $panelTitle = ($role == ADMIN) ? 'Admin Panel' : 'Doctor Portal';
$panelTitle = "HMS";
$homeUrl = ($role == ADMIN) ? '/' : '/';
?>
<header id="header" class="header fixed-top d-flex align-items-center">
    <div class="d-flex align-items-center justify-content-between">
        <a href="<?= $homeUrl ?>" class="logo d-flex align-items-center text-decoration-none">
            <span class="d-none d-lg-block text-primary fw-bold" style="font-size: 22px;"><?= $panelTitle ?></span>
        </a>
        <i class="bi bi-list toggle-sidebar-btn" style="font-size: 26px; cursor: pointer; padding-left: 15px;"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center list-unstyled mb-0 px-4">
            <li class="nav-item pe-3">
                <span class="d-none d-md-block text-dark">Welcome, <strong><?= session()->get('user_name') ?></strong></span>
            </li>
            <li class="nav-item">
                <a href="/logout" class="btn btn-outline-danger btn-sm">Logout</a>
            </li>
        </ul>
    </nav>
</header>
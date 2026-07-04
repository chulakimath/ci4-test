<?php
$role = session()->get('role_id');
// route to highlight navbar
$route = trim($_SERVER['REQUEST_URI'], '/');
$last = basename($route);
$homeRoute = ["", "admin", "manager", "submanager", "staff", "operator"];
$departmentRoute = ["departments"];
$navbarTitle = [
    ADMIN => "Admin Panel",
    DOCTOR => "Doctor",
    SUBMANAGER => "Service",
    STAFF => "Staff Panel",
    OPERATOR => "Operator Panel"
];

?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand"><?= $navbarTitle[$role] ?></span>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= in_array($last, $homeRoute) ? 'active' : '' ?>" href="/">Home</a>
                </li>
                <?php if ($role == SUBMANAGER) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $last == 'hosipital_visitors' ? 'active' : '' ?>" href="/hosipital_visitors">Hospital Visitors</a>
                    </li>
                <?php endif; ?>

                <?php if ($role == ADMIN) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= in_array($last, $departmentRoute) ? 'active' : '' ?>" href="/departments">Departments</a>
                    </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center">
                <span class="text-light me-3">Welcome, <?= session()->get('user_name') ?></span>
                <a href="/logout" class="btn btn-outline-danger btn-sm">Logout</a>
            </div>
        </div>
    </div>
</nav>
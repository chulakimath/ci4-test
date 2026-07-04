<?php
$route = trim($_SERVER['REQUEST_URI'], '/');
$last = basename($route);
$role = session()->get('role_id');
?>
<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
        <?php if ($role == ADMIN) : ?>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'admin_dashboard') ? '' : 'collapsed' ?>" href="/admin_dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'admin') ? '' : 'collapsed' ?>" href="/admin">
                    <i class="bi bi-grid"></i>
                    <span>Users Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'departments') ? '' : 'collapsed' ?>" href="/departments">
                    <i class="bi bi-building"></i>
                    <span>Departments</span>
                </a>
            </li>
        <?php elseif ($role == DOCTOR) : ?>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'manager_dashboard') ? '' : 'collapsed' ?>" href="/manager_dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'manager') ? '' : 'collapsed' ?>" href="/manager">
                    <i class="bi bi-calendar3"></i>
                    <span>Appointments</span>
                </a>
            </li>
        <?php elseif ($role == SUBMANAGER) : ?>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'submanager_dashboard') ? '' : 'collapsed' ?>" href="/submanager_dashboard">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'submanager') ? '' : 'collapsed' ?>" href="/submanager">
                    <i class="bi bi-calendar3"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= ($last == 'hosipital_visitors') ? '' : 'collapsed' ?>" href="/hosipital_visitors">
                    <i class="bi bi-people"></i>
                    <span>Hospital Visitors</span>
                </a>
            </li>
        <?php endif; ?>
    </ul>
</aside>

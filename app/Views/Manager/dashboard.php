<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <?= $this->include('Layout/header') ?>
    <!-- Bootstrap Icons CDN for action buttons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f6f9ff;
            font-family: "Open Sans", sans-serif;
        }

        .metric-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0px 0 30px rgba(1, 41, 112, 0.08);
            transition: all 0.3s ease-in-out;
            background-color: #ffffff;
        }

        .metric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 5px 30px rgba(1, 41, 112, 0.15);
        }

        .metric-card .card-title {
            padding: 20px 0 15px 0;
            font-size: 18px;
            font-weight: 500;
            color: #012970;
            font-family: "Poppins", sans-serif;
        }

        .metric-card .card-title span {
            color: #899bbd;
            font-size: 14px;
            font-weight: 400;
        }

        .metric-icon-box {
            font-size: 32px;
            line-height: 0;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            flex-grow: 0;
        }

        .ps-3 h6 {
            font-size: 28px;
            color: #012970;
            font-weight: 700;
            margin: 0;
            padding: 0;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar & Sidebar -->
    <?= $this->include('Layout/admin_header') ?>
    <?= $this->include('Layout/admin_sidebar') ?>

    <main id="main" class="main">
        <div class="container my-4">
            <div class="pagetitle mb-4">
                <h1 class="fw-bold" style="font-size: 26px; color: #012970;">Doctor Dashboard</h1>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/manager_dashboard" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </nav>
            </div>

            <section class="section dashboard">
                <div class="row g-4">
                    <!-- Available Appointments Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card metric-card info-card p-3 h-100">
                            <div class="card-body p-0">
                                <h5 class="card-title text-muted mb-2">Available <span>| Scheduled</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="metric-icon-box rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-calendar2-week"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= esc($scheduledAppointments) ?></h6>
                                        <span class="text-primary small pt-1 fw-bold">Pending</span> <span class="text-muted small pt-2 ps-1">checkups</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Attended Appointments Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card metric-card info-card p-3 h-100">
                            <div class="card-body p-0">
                                <h5 class="card-title text-muted mb-2">Attended <span>| Completed</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="metric-icon-box rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= esc($attendedAppointments) ?></h6>
                                        <span class="text-success small pt-1 fw-bold">Diagnosed</span> <span class="text-muted small pt-2 ps-1">patients</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cancelled Appointments Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card metric-card info-card p-3 h-100">
                            <div class="card-body p-0">
                                <h5 class="card-title text-muted mb-2">Cancelled <span>| Appointments</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="metric-icon-box rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center">
                                        <i class="bi bi-x-circle-fill"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= esc($cancelledAppointments) ?></h6>
                                        <span class="text-danger small pt-1 fw-bold">Cancelled</span> <span class="text-muted small pt-2 ps-1">slots</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Appointments Card -->
                    <div class="col-xl-3 col-md-6">
                        <div class="card metric-card info-card p-3 h-100">
                            <div class="card-body p-0">
                                <h5 class="card-title text-muted mb-2">Total <span>| Overall</span></h5>
                                <div class="d-flex align-items-center">
                                    <div class="metric-icon-box rounded-circle bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center">
                                        <i class="bi bi-folder-fill"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= esc($totalAppointments) ?></h6>
                                        <span class="text-secondary small pt-1 fw-bold">Bookings</span> <span class="text-muted small pt-2 ps-1">logged</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Script Operations -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>

</html>
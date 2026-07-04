<?php
$session = session();
$sessionData = $session->get();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - <?= esc($sessionData['user_name']) ?></title>
    <?= $this->include('Layout/header') ?>
    <!-- Bootstrap Icons CDN for action icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .main-card {
            border: none;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 24px;
        }

        .card-header {
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            font-weight: 600;
        }

        .visitor-preview-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            font-size: 0.875rem;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
        }

        .table {
            vertical-align: middle;
        }

        .table th {
            font-weight: 600;
            background-color: #f8fafc;
            color: #475569;
        }

        .status-badge-1 {
            background-color: #dbeafe;
            color: #1e40af;
        }

        /* Scheduled */
        .status-badge-2 {
            background-color: #d1fae5;
            color: #065f46;
        }

        /* Completed */
        .status-badge-3 {
            background-color: #fee2e2;
            color: #991b1b;
        }

        /* Cancelled */
        .status-badge-4 {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* No Show */
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <?= $this->include('Layout/navbar') ?>

    <div class="container my-4">
        <div class="row">
            <!-- Header Row -->
            <div class="col-12 mb-3">
                <div class="p-3 bg-white rounded shadow-sm d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-1 text-primary"><i class="bi bi-heart-pulse-fill me-2"></i>Doctor's Daily Portal</h4>
                        <p class="text-muted mb-0">Logged in as: <strong><?= esc($sessionData['user_name']) ?></strong></p>
                    </div>
                    <span class="badge bg-primary px-3 py-2 fs-6">Active Session</span>
                </div>
            </div>

            <!-- Main Table Card -->
            <div class="col-12">
                <div class="card main-card">
                    <div class="card-header bg-secondary text-white py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar3 me-2 fs-5"></i>
                            <h5 class="card-title mb-0">Patient Appointments Log</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div id="generalAlertContainer" class="alert d-none" role="alert"></div>

                        <div class="table-responsive">
                            <table id="doctorAppointmentsTable" class="table table-hover table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>MR Number</th>
                                        <th>Patient Name</th>
                                        <th>Appt Date</th>
                                        <th>Appt Time</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                        <th class="text-center" style="width: 150px;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Populated dynamically via AJAX -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- https://docs.google.com/spreadsheets/d/1LxIpnJ-oqGl-rLRntCPYJkp-tE-YvVR05Qb6xxmWzEU/edit?usp=sharing -->
        <!-- <div class="col-12">
            <iframe src="https://docs.google.com/spreadsheets/d/1LxIpnJ-oqGl-rLRntCPYJkp-tE-YvVR05Qb6xxmWzEU/edit?usp=sharing" width="100%" height="600px"></iframe>
        </div> -->
        <a href="https://docs.google.com/spreadsheets/d/1LxIpnJ-oqGl-rLRntCPYJkp-tE-YvVR05Qb6xxmWzEU/edit?usp=sharing" target="_blank" class="btn btn-primary">View Google Sheet</a>
    </div>

    <!-- Modal: View Detailed Patient Profile -->
    <div class="modal fade" id="viewPatientModal" tabindex="-1" aria-labelledby="viewPatientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewPatientModalLabel">
                        <i class="bi bi-person-bounding-box me-2"></i> Patient Demographics & Profile
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img id="view_photo" src="" alt="Patient Photo" class="visitor-preview-thumb" style="width: 110px; height: 110px; border-radius: 12px; object-fit: cover;">
                        </div>
                        <div class="col-md-9">
                            <h4 id="view_name" class="text-primary mb-1"></h4>
                            <p class="text-muted mb-2">
                                <span class="badge bg-secondary fs-6" id="view_mr_number"></span>
                            </p>
                            <div class="row text-start mt-2">
                                <div class="col-6"><strong>Age:</strong> <span id="view_age"></span> years</div>
                                <div class="col-6"><strong>Mobile:</strong> <span id="view_mobile"></span></div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <div class="card border-light-subtle">
                                <div class="card-header bg-light"><strong>Contact & General Info</strong></div>
                                <div class="card-body" style="font-size: 0.95rem;">
                                    <div class="row g-2">
                                        <div class="col-md-6"><strong>Email:</strong> <span id="view_email"></span></div>
                                        <div class="col-md-6"><strong>Pincode:</strong> <span id="view_pincode"></span></div>
                                        <div class="col-12"><strong>Full Address:</strong> <span id="view_address"></span></div>
                                        <div class="col-md-4"><strong>Place:</strong> <span id="view_place"></span></div>
                                        <div class="col-md-4"><strong>City:</strong> <span id="view_city"></span></div>
                                        <div class="col-md-4"><strong>State & Country:</strong> <span id="view_state_country"></span></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Action Tab (Diagnose & Status Update) -->
    <div class="modal fade" id="diagnoseModal" tabindex="-1" aria-labelledby="diagnoseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="diagnoseModalLabel">
                        <i class="bi bi-prescription2 me-2"></i> Patient Diagnosis & Prescription
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="diagnoseForm" novalidate>
                    <div class="modal-body p-4">
                        <div id="diagnoseAlertContainer" class="alert d-none" role="alert"></div>

                        <input type="hidden" id="diag_appointment_id" name="appointment_id">
                        <input type="hidden" id="diag_medical_number" name="medical_number">

                        <!-- Patient Info Header -->
                        <div class="row g-3 mb-4 bg-light p-3 rounded border">
                            <div class="col-md-2 text-center">
                                <img id="diag_photo" src="" alt="Patient Photo" class="visitor-preview-thumb" style="width: 70px; height: 70px; object-fit: cover;">
                            </div>
                            <div class="col-md-10 d-flex flex-column justify-content-center">
                                <h5 class="mb-1"><span id="diag_name_text" class="text-primary"></span></h5>
                                <div>
                                    <span class="badge bg-secondary me-2" id="diag_mr_text"></span>
                                    <span class="text-muted" id="diag_visitor_meta"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Prescription Fields -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="symptoms" class="form-label">Symptoms / Chief Complaints</label>
                                <textarea class="form-control" id="symptoms" name="symptoms" rows="3" placeholder="Describe symptoms..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="diagnosis" class="form-label">Diagnosis <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" placeholder="Enter patient diagnosis..." required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="medications" class="form-label">Medications (Rx)</label>
                                <textarea class="form-control" id="medications" name="medications" rows="3" placeholder="e.g. Paracetamol 500mg (1-0-1) x 5 days"></textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="instructions" class="form-label">Special Advice / Instructions</label>
                                <textarea class="form-control" id="instructions" name="instructions" rows="3" placeholder="Take after food, avoid cold drinks, review in 1 week..."></textarea>
                            </div>

                            <div class="col-md-12">
                                <label for="status" class="form-label">Appointment Action / Outcome <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="2">2 - Mark as Completed (Diagnosed)</option>
                                    <option value="3">3 - Cancel Appointment</option>
                                    <option value="4">4 - Mark as No Show</option>
                                    <option value="1">1 - Keep Scheduled</option>
                                </select>
                                <div class="form-text">Choose the new status for this patient appointment.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="diagnoseSubmitBtn" class="btn btn-primary">
                            <i class="bi bi-save2 me-1"></i> Save Diagnosis & Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var baseUrl = '<?= base_url() ?>';

            // Initialize DataTable
            var doctorAppointmentsTable = $('#doctorAppointmentsTable').DataTable({
                "order": [
                    [2, "desc"],
                    [3, "desc"]
                ], // Date and time descending
                "columnDefs": [{
                        "orderable": false,
                        "targets": 6
                    },
                    {
                        "className": "text-center align-middle",
                        "targets": [5, 6]
                    },
                    {
                        "className": "align-middle",
                        "targets": [0, 1, 2, 3, 4]
                    }
                ]
            });

            // AJAX: Fetch and load appointments for logged in doctor
            function loadAppointments() {
                $.ajax({
                    url: '<?= base_url('doctor_appointments_list') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        doctorAppointmentsTable.clear();
                        $.each(data, function(idx, app) {
                            var statusHtml = '';
                            if (app.status == 1) statusHtml = '<span class="badge status-badge-1">Scheduled</span>';
                            else if (app.status == 2) statusHtml = '<span class="badge status-badge-2">Completed</span>';
                            else if (app.status == 3) statusHtml = '<span class="badge status-badge-3">Cancelled</span>';
                            else if (app.status == 4) statusHtml = '<span class="badge status-badge-4">No Show</span>';

                            var actionHtml = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm view-btn text-white" 
                                            data-id="${app.id}"
                                            data-mr="${app.medical_number}"
                                            data-name="${app.visitor_name || 'N/A'}"
                                            data-age="${app.visitor_age || 'N/A'}"
                                            data-mobile="${app.visitor_mobile || 'N/A'}"
                                            data-email="${app.visitor_email || 'N/A'}"
                                            data-address="${app.visitor_address || 'N/A'}"
                                            data-place="${app.visitor_place || 'N/A'}"
                                            data-city="${app.visitor_city || ''}"
                                            data-state="${app.visitor_state || ''}"
                                            data-country="${app.visitor_country || ''}"
                                            data-pincode="${app.visitor_pincode || 'N/A'}"
                                            data-photo="${baseUrl + (app.visitor_image || 'uploads/visitors/null')}"
                                            title="View Patient Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm diagnose-btn text-dark" 
                                            data-id="${app.id}"
                                            data-mr="${app.medical_number}"
                                            data-name="${app.visitor_name || 'N/A'}"
                                            data-age="${app.visitor_age || ''}"
                                            data-mobile="${app.visitor_mobile || ''}"
                                            data-photo="${baseUrl + (app.visitor_image || 'uploads/visitors/null')}"
                                            data-status="${app.status}"
                                            title="Diagnose Patient">
                                        <i class="bi bi-prescription2"></i> Diagnose
                                    </button>
                                </div>
                            `;

                            doctorAppointmentsTable.row.add([
                                app.medical_number,
                                app.visitor_name || '<span class="text-danger">Invalid Visitor</span>',
                                app.appointment_date,
                                app.appointment_time,
                                app.department_name || '<span class="text-muted">None</span>',
                                statusHtml,
                                actionHtml
                            ]);
                        });
                        doctorAppointmentsTable.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load doctor appointments: " + error);
                    }
                });
            }

            // Initial Load
            loadAppointments();

            // 1. POPULATE VIEW PATIENT PROFILE
            $('#doctorAppointmentsTable').on('click', '.view-btn', function() {
                var btn = $(this);

                $('#view_photo').attr('src', btn.data('photo'));
                $('#view_name').text(btn.data('name'));
                $('#view_mr_number').text(btn.data('mr'));
                $('#view_age').text(btn.data('age'));
                $('#view_mobile').text(btn.data('mobile'));
                $('#view_email').text(btn.data('email'));
                $('#view_address').text(btn.data('address'));
                $('#view_place').text(btn.data('place'));
                $('#view_city').text(btn.data('city'));
                $('#view_state_country').text(btn.data('state') + ', ' + btn.data('country'));
                $('#view_pincode').text(btn.data('pincode'));

                $('#viewPatientModal').modal('show');
            });

            // 2. POPULATE DIAGNOSIS MODAL
            $('#doctorAppointmentsTable').on('click', '.diagnose-btn', function() {
                var btn = $(this);

                $('#diagnoseAlertContainer').addClass('d-none').html('');
                $('#diagnoseForm')[0].reset();

                $('#diag_appointment_id').val(btn.data('id'));
                $('#diag_medical_number').val(btn.data('mr'));
                $('#diag_photo').attr('src', btn.data('photo'));
                $('#diag_name_text').text(btn.data('name'));
                $('#diag_mr_text').text(btn.data('mr'));
                $('#diag_visitor_meta').text('Age: ' + btn.data('age') + ' years | Mobile: ' + btn.data('mobile'));

                // Default status option based on current appointment status
                var currentStatus = btn.data('status');
                if (currentStatus == 1) {
                    $('#status').val('2'); // Suggest Completed on schedule
                } else {
                    $('#status').val(currentStatus);
                }

                $('#diagnoseModal').modal('show');
            });

            // 3. SUBMIT DIAGNOSIS FORM
            $('#diagnoseForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#diagnoseAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                var submitBtn = $('#diagnoseSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving Prescription...');

                $.ajax({
                    url: '<?= base_url('doctor_add_diagnosis') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-save2 me-1"></i> Save Diagnosis & Update Status');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadAppointments();

                            setTimeout(function() {
                                $('#diagnoseModal').modal('hide');
                                alertContainer.addClass('d-none');
                            }, 1500);
                        } else if (response.status === 'validation_error') {
                            var errorHtml = '<ul class="mb-0 ps-3">';
                            $.each(response.errors, function(key, val) {
                                errorHtml += '<li>' + val + '</li>';
                            });
                            errorHtml += '</ul>';
                            alertContainer.addClass('alert-danger').removeClass('d-none').html(errorHtml);
                        } else {
                            alertContainer.addClass('alert-danger').removeClass('d-none').text(response.message);
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-save2 me-1"></i> Save Diagnosis & Update Status');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An error occurred. Failed to save diagnosis.');
                    }
                });
            });
        });
    </script>
</body>

</html>
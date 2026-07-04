<?php
$session = session();
$sessionData = $session->get();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <?= $this->include('Layout/header') ?>
    <!-- Bootstrap Icons CDN for action icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f6f9ff;
            font-family: "Open Sans", sans-serif;
        }

        .main-card {
            border: none;
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0px 0 30px rgba(1, 41, 112, 0.08);
            margin-bottom: 24px;
        }

        .visitor-preview-thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e2e8f0;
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

        .modal-content {
            border: none;
            border-radius: 16px;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar & Sidebar -->
    <?= $this->include('Layout/admin_header') ?>
    <?= $this->include('Layout/admin_sidebar') ?>

    <main id="main" class="main">
        <div class="container my-4">
            <!-- Header Row -->
            <div class="row mb-4 align-items-center">
                <div class="col d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0 fw-bold text-dark" style="color: #012970 !important;">Doctor's Daily Portal</h2>
                        <p class="text-muted mb-0">Logged in as: <strong><?= esc($sessionData['user_name']) ?></strong></p>
                    </div>
                    <a href="https://docs.google.com/spreadsheets/d/1LxIpnJ-oqGl-rLRntCPYJkp-tE-YvVR05Qb6xxmWzEU/edit?usp=sharing" target="_blank" class="btn btn-primary rounded-3 px-4 shadow-sm">
                        <i class="bi bi-file-earmark-spreadsheet-fill me-2"></i>View Google Sheet
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Main Table Card -->
                <div class="col-12">
                    <div class="card main-card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-calendar3 me-2 fs-5 text-secondary"></i>
                                <h5 class="card-title mb-0 fw-bold text-secondary">Patient Appointments Log</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="doctorAppointmentsTable" class="table table-hover table-bordered w-100" style="font-size: 0.95rem;">
                                    <thead class="table-light">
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
        </div>
    </main>

    <!-- Modal: View Detailed Patient Profile -->
    <div class="modal fade" id="viewPatientModal" tabindex="-1" aria-labelledby="viewPatientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-info" id="viewPatientModalLabel">
                        <i class="bi bi-person-bounding-box me-2"></i> Patient Demographics & Profile
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center mb-4 bg-light p-3 rounded-4 border mx-0">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img id="view_photo" src="" alt="Patient Photo" class="visitor-preview-thumb" style="width: 110px; height: 110px; border-radius: 12px; object-fit: cover;">
                        </div>
                        <div class="col-md-9">
                            <h4 id="view_name" class="text-primary mb-1 fw-bold"></h4>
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
                            <div class="card border-light-subtle shadow-none mb-0">
                                <div class="card-header bg-light border-0"><strong>Contact & General Info</strong></div>
                                <div class="card-body pt-3" style="font-size: 0.95rem;">
                                    <div class="row g-3">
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

                    <!-- Diagnosis / Prescription Section -->
                    <div class="row g-3 mt-3" id="view_diagnosis_section" style="display: none;">
                        <div class="col-md-12">
                            <div class="card border-warning-subtle shadow-none mb-0">
                                <div class="card-header bg-warning-subtle border-0 text-warning-emphasis"><strong>Diagnosis & Prescription</strong></div>
                                <div class="card-body pt-3" style="font-size: 0.95rem;">
                                    <div class="row g-3">
                                        <div class="col-md-6"><strong>Symptoms / Complaints:</strong>
                                            <p id="view_symptoms" class="text-secondary mb-0"></p>
                                        </div>
                                        <div class="col-md-6"><strong>Diagnosis:</strong>
                                            <p id="view_diagnosis" class="text-secondary mb-0 fw-bold"></p>
                                        </div>
                                        <div class="col-md-6"><strong>Medications (Rx):</strong>
                                            <p id="view_medications" class="text-secondary mb-0" style="white-space: pre-line;"></p>
                                        </div>
                                        <div class="col-md-6"><strong>Advice / Instructions:</strong>
                                            <p id="view_instructions" class="text-secondary mb-0" style="white-space: pre-line;"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Action Tab (Diagnose & Status Update) -->
    <div class="modal fade" id="diagnoseModal" tabindex="-1" aria-labelledby="diagnoseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning" id="diagnoseModalLabel">
                        <i class="bi bi-prescription2 me-2"></i> Patient Diagnosis & Prescription
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="diagnoseForm" novalidate>
                    <div class="modal-body p-4">
                        <input type="hidden" id="diag_appointment_id" name="appointment_id">
                        <input type="hidden" id="diag_medical_number" name="medical_number">

                        <!-- Patient Info Header -->
                        <div class="row g-3 mb-4 bg-light p-3 rounded-4 border mx-0">
                            <div class="col-md-2 text-center">
                                <img id="diag_photo" src="" alt="Patient Photo" class="visitor-preview-thumb" style="width: 70px; height: 70px; object-fit: cover;">
                            </div>
                            <div class="col-md-10 d-flex flex-column justify-content-center">
                                <h5 class="mb-1 fw-bold"><span id="diag_name_text" class="text-primary"></span></h5>
                                <div>
                                    <span class="badge bg-secondary me-2" id="diag_mr_text"></span>
                                    <span class="text-muted" id="diag_visitor_meta"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Prescription Fields -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea class="form-control rounded-3" id="symptoms" name="symptoms" style="height: 100px;" placeholder="Describe symptoms..."></textarea>
                                    <label for="symptoms">Symptoms / Chief Complaints</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea class="form-control rounded-3" id="diagnosis" name="diagnosis" style="height: 100px;" placeholder="Enter patient diagnosis..." required></textarea>
                                    <label for="diagnosis">Diagnosis *</label>
                                    <div class="invalid-feedback">Please enter patient diagnosis.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea class="form-control rounded-3" id="medications" name="medications" style="height: 100px;" placeholder="Medications (Rx)"></textarea>
                                    <label for="medications">Medications (Rx)</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <textarea class="form-control rounded-3" id="instructions" name="instructions" style="height: 100px;" placeholder="Special Advice"></textarea>
                                    <label for="instructions">Special Advice / Instructions</label>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="status" name="status" required>
                                        <option value="2">2 - Mark as Completed (Diagnosed)</option>
                                        <option value="3">3 - Cancel Appointment</option>
                                        <!-- <option value="4">4 - Mark as No Show</option> -->
                                        <option value="1">1 - Keep Scheduled</option>
                                    </select>
                                    <label for="status">Appointment Action / Outcome *</label>
                                    <div class="invalid-feedback">Please select appointment outcome.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="diagnoseSubmitBtn" class="btn btn-primary rounded-3 px-4">
                            <i class="bi bi-save2 me-1"></i> Save Diagnosis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Operations -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <script>
        $(document).ready(function() {
            var baseUrl = '<?= base_url() ?>';

            // SweetAlert Toast Mixin
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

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
                            // else if (app.status == 4) statusHtml = '<span class="badge status-badge-4">No Show</span>';

                            var diagnoseBtn = '';
                            if (app.status == 1) {
                                diagnoseBtn = `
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
                                `;
                            }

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
                                            data-symptoms="${app.symptoms || ''}"
                                            data-diagnosis="${app.diagnosis || ''}"
                                            data-medications="${app.medications || ''}"
                                            data-instructions="${app.instructions || ''}"
                                            title="View Patient Details">
                                        <i class="bi bi-eye-fill"></i> View
                                    </button>
                                    ${diagnoseBtn}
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

                // Handle Diagnosis Display
                var diagnosis = btn.data('diagnosis');
                if (diagnosis && $.trim(diagnosis) !== '') {
                    $('#view_symptoms').text(btn.data('symptoms') || 'None');
                    $('#view_diagnosis').text(diagnosis);
                    $('#view_medications').text(btn.data('medications') || 'None');
                    $('#view_instructions').text(btn.data('instructions') || 'None');
                    $('#view_diagnosis_section').show();
                } else {
                    $('#view_diagnosis_section').hide();
                }

                $('#viewPatientModal').modal('show');
            });

            // 2. POPULATE DIAGNOSIS MODAL
            $('#doctorAppointmentsTable').on('click', '.diagnose-btn', function() {
                var btn = $(this);

                $('#diagnoseForm').find('.is-invalid').removeClass('is-invalid');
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

            // Frontend UI Validation
            function validateDiagnoseForm() {
                var isValid = true;
                $('#diagnoseForm').find('.is-invalid').removeClass('is-invalid');

                var diagnosisInput = $('#diagnosis');
                if ($.trim(diagnosisInput.val()) === '') {
                    diagnosisInput.addClass('is-invalid');
                    isValid = false;
                }

                var statusInput = $('#status');
                if (statusInput.val() === '' || statusInput.val() === null) {
                    statusInput.addClass('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please enter patient diagnosis.'
                    });
                }

                return isValid;
            }

            // 3. SUBMIT DIAGNOSIS FORM
            $('#diagnoseForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateDiagnoseForm()) {
                    return;
                }

                var submitBtn = $('#diagnoseSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                $.ajax({
                    url: '<?= base_url('doctor_add_diagnosis') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-save2 me-1"></i> Save Diagnosis');

                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadAppointments();
                            $('#diagnoseModal').modal('hide');
                        } else if (response.status === 'validation_error') {
                            var errorHtml = '<ul class="text-start mb-0 ps-3">';
                            $.each(response.errors, function(key, val) {
                                errorHtml += '<li>' + val + '</li>';
                            });
                            errorHtml += '</ul>';
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                html: errorHtml
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-save2 me-1"></i> Save Diagnosis');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Failed to save diagnosis.'
                        });
                    }
                });
            });
        });
    </script>
</body>

</html>
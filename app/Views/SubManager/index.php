<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Desk - Appointment Booking</title>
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

        /* Appointment */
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
            <!-- Top Column: Appointment Booking Form -->
            <div class="col-12">
                <div class="card main-card">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-plus-fill me-2 fs-5"></i>
                            <h5 class="card-title mb-0">Book New Patient Appointment</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div id="createAlertContainer" class="alert d-none" role="alert"></div>

                        <form id="createAppointmentForm" novalidate>
                            <div class="row g-3">
                                <!-- Patient Medical Number & Details Lookup -->
                                <div class="col-md-4">
                                    <label for="medical_number" class="form-label">
                                        Patient MR Number <span class="text-danger">*</span>
                                        <span class="spinner-border spinner-border-sm text-primary d-none ms-1" id="mr_loader" role="status"></span>
                                        <span class="text-danger ms-2 d-none" id="mr_error" style="font-size: 0.75rem;">Not Found</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                        <input type="text" class="form-control" id="medical_number" name="medical_number" placeholder="e.g. MN-00000001" required autocomplete="off" maxlength="11">
                                    </div>
                                    <div class="form-text"></div>
                                </div>

                                <!-- Disabled Visitor Details for display only -->
                                <div class="col-md-8 bg-light p-3 rounded border border-light-subtle d-flex align-items-center">
                                    <div class="me-3">
                                        <img id="visitor_photo_preview" src="<?= base_url('uploads/visitors/null') ?>" alt="Photo" class="visitor-preview-thumb d-none">
                                        <div id="visitor_photo_placeholder" class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                            <i class="bi bi-person-fill fs-1"></i>
                                        </div>
                                    </div>
                                    <div class="row w-100 g-2">
                                        <div class="col-sm-6">
                                            <label class="form-label mb-1">Visitor Name (Read Only)</label>
                                            <input type="text" class="form-control form-control-sm bg-white" id="visitor_name_display" disabled placeholder="No visitor loaded">
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label mb-1">Age (Read Only)</label>
                                            <input type="text" class="form-control form-control-sm bg-white" id="visitor_age_display" disabled placeholder="No visitor loaded">
                                        </div>
                                    </div>
                                </div>

                                <!-- Appointment Settings -->
                                <div class="col-md-3">
                                    <label for="department_id" class="form-label">Department <span class="text-danger">*</span></label>
                                    <select class="form-select" id="department_id" name="department_id" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="doctor_id" class="form-label">
                                        Doctor <span class="text-danger">*</span>
                                        <span class="spinner-border spinner-border-sm text-primary d-none ms-1" id="doctor_loader" role="status"></span>
                                    </label>
                                    <select class="form-select" id="doctor_id" name="doctor_id" required disabled>
                                        <option value="">Choose Department First</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label for="appointment_date" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="appointment_date" name="appointment_date" required min="<?= date('Y-m-d') ?>">
                                </div>

                                <div class="col-md-3">
                                    <label for="appointment_time" class="form-label">Appointment Time <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="appointment_time" name="appointment_time" required>
                                </div>

                                <!-- Submit Buttons -->
                                <div class="col-12 text-end mt-4">
                                    <button type="reset" id="resetFormBtn" class="btn btn-light px-4 me-2">Clear Form</button>
                                    <button type="submit" id="createSubmitBtn" class="btn btn-primary px-5">
                                        <i class="bi bi-calendar-check me-1"></i> Book Appointment
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bottom Column: Appointments List (DataTable) -->
            <div class="col-12">
                <div class="card main-card">
                    <div class="card-header bg-secondary text-white py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-journal-text me-2 fs-5"></i>
                            <h5 class="card-title mb-0">Scheduled Appointments Log</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div id="generalAlertContainer" class="alert d-none" role="alert"></div>

                        <div class="table-responsive">
                            <table id="appointmentsTable" class="table table-hover table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>MR Number</th>
                                        <th>Visitor Name</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Department</th>
                                        <th>Doctor</th>
                                        <th>Status</th>
                                        <th class="text-center" style="width: 140px;">Actions</th>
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

    <!-- Modal: View Appointment Profile & Patient Details -->
    <div class="modal fade" id="viewAppointmentModal" tabindex="-1" aria-labelledby="viewAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewAppointmentModalLabel">
                        <i class="bi bi-card-list me-2"></i> Scheduled Appointment Details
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
                        <div class="col-md-6">
                            <div class="card h-100 border-light-subtle">
                                <div class="card-header bg-light"><strong>Appointment Info</strong></div>
                                <div class="card-body">
                                    <p class="mb-2"><strong>Date:</strong> <span id="view_date"></span></p>
                                    <p class="mb-2"><strong>Time:</strong> <span id="view_time"></span></p>
                                    <p class="mb-2"><strong>Department:</strong> <span id="view_department"></span></p>
                                    <p class="mb-2"><strong>Doctor Assigned:</strong> <span id="view_doctor"></span></p>
                                    <p class="mb-0"><strong>Status:</strong> <span class="badge" id="view_status_badge"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border-light-subtle">
                                <div class="card-header bg-light"><strong>Visitor Address & Contact</strong></div>
                                <div class="card-body" style="font-size: 0.9rem;">
                                    <p class="mb-2"><strong>Email:</strong> <span id="view_email"></span></p>
                                    <p class="mb-2"><strong>Street Address:</strong> <span id="view_address"></span></p>
                                    <p class="mb-2"><strong>Place/Locality:</strong> <span id="view_place"></span></p>
                                    <p class="mb-0"><strong>Location:</strong> <span id="view_city_state"></span> (Pin: <span id="view_pincode"></span>)</p>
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

    <!-- Modal: Edit Appointment -->
    <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editAppointmentModalLabel">
                        <i class="bi bi-pencil-square me-2"></i> Edit Scheduled Appointment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editAppointmentForm" novalidate>
                    <div class="modal-body p-4">
                        <div id="editAlertContainer" class="alert d-none" role="alert"></div>
                        <input type="hidden" id="edit_id" name="id">

                        <div class="row g-3 mb-4 bg-light p-3 rounded border">
                            <div class="col-md-2 text-center">
                                <img id="edit_photo" src="" alt="Visitor Image" class="visitor-preview-thumb" style="width: 70px; height: 70px; object-fit: cover;">
                            </div>
                            <div class="col-md-10 d-flex flex-column justify-content-center">
                                <h5 class="mb-1"><span id="edit_name_text" class="text-primary"></span></h5>
                                <div>
                                    <span class="badge bg-secondary me-2" id="edit_mr_text"></span>
                                    <span class="text-muted" id="edit_visitor_meta"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_department_id" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_doctor_id" class="form-label">
                                    Doctor <span class="text-danger">*</span>
                                    <span class="spinner-border spinner-border-sm text-primary d-none ms-1" id="edit_doctor_loader" role="status"></span>
                                </label>
                                <select class="form-select" id="edit_doctor_id" name="doctor_id" required>
                                    <option value="">Choose Department First</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_appointment_date" class="form-label">Appointment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit_appointment_date" name="appointment_date" required>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_appointment_time" class="form-label">Appointment Time <span class="text-danger">*</span></label>
                                <input type="time" class="form-control" id="edit_appointment_time" name="appointment_time" required>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="1">1 - Appointment Scheduled</option>
                                    <option value="2">2 - Completed</option>
                                    <option value="3">3 - Cancelled</option>
                                    <option value="4">4 - No Show</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="editSubmitBtn" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Delete Appointment Confirmation (Soft Delete) -->
    <div class="modal fade" id="deleteAppointmentModal" tabindex="-1" aria-labelledby="deleteAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteAppointmentModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Cancel & Delete Appointment
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-calendar-x text-danger" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0 fs-5 fw-semibold">Are you sure you want to cancel and delete this appointment schedule?</p>
                    <p class="text-muted mt-2 mb-1" id="delete_visitor_name_text"></p>
                    <p class="text-muted mb-2">MR Number: <span class="badge bg-secondary" id="delete_mr_text"></span></p>
                    <p class="text-primary fw-semibold" id="delete_datetime_text"></p>
                    <input type="hidden" id="delete_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Appointment</button>
                    <button type="button" id="deleteConfirmBtn" class="btn btn-danger px-4">Yes, Cancel & Delete</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var baseUrl = '<?= base_url() ?>';

            // Initialize DataTable
            var appointmentsTable = $('#appointmentsTable').DataTable({
                "order": [
                    [2, "desc"],
                    [3, "desc"]
                ], // Order by date, then time descending
                "columnDefs": [{
                        "orderable": false,
                        "targets": 7
                    },
                    {
                        "className": "text-center align-middle",
                        "targets": [6, 7]
                    },
                    {
                        "className": "align-middle",
                        "targets": [0, 1, 2, 3, 4, 5]
                    }
                ]
            });

            // 1. AJAX: Fetch visitor profile by medical_number
            function lookupVisitor(medicalNumber) {
                if (medicalNumber.length < 11) {
                    clearVisitorPreview();
                    return;
                }

                $('#mr_loader').removeClass('d-none');
                $('#mr_error').addClass('d-none');

                $.ajax({
                    url: '<?= base_url('get_visitor_for_appointment') ?>',
                    type: 'GET',
                    data: {
                        medical_number: medicalNumber
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#mr_loader').addClass('d-none');
                        if (response.status === 'success') {
                            $('#visitor_name_display').val(response.visitor_name);
                            $('#visitor_age_display').val(response.age);
                            $('#visitor_photo_preview').attr('src', baseUrl + response.visitor_image).removeClass('d-none');
                            $('#visitor_photo_placeholder').addClass('d-none');
                        } else {
                            clearVisitorPreview();
                            $('#mr_error').removeClass('d-none');
                        }
                    },
                    error: function() {
                        $('#mr_loader').addClass('d-none');
                        clearVisitorPreview();
                        $('#mr_error').removeClass('d-none');
                    }
                });
            }

            function clearVisitorPreview() {
                $('#visitor_name_display').val('');
                $('#visitor_age_display').val('');
                $('#visitor_photo_preview').addClass('d-none').attr('src', '');
                $('#visitor_photo_placeholder').removeClass('d-none');
            }

            // Trigger visitor lookup on input keyup (when long enough) or focusout
            $('#medical_number').on('keyup', function() {
                var val = $(this).val().trim();
                lookupVisitor(val);
            });

            $('#medical_number').on('focusout', function() {
                var val = $(this).val().trim();
                lookupVisitor(val);
            });

            // 2. AJAX: Load Cascading Doctor dropdown
            function loadDoctors(departmentId, doctorDropdownId, loaderId, defaultOptionText, preselectedDoctorId = '') {
                var dropdown = $(doctorDropdownId);
                var loader = $(loaderId);

                dropdown.prop('disabled', true).html('<option value="">Loading Doctors...</option>');
                loader.removeClass('d-none');

                $.ajax({
                    url: '<?= base_url('get_doctors_for_appointment') ?>',
                    type: 'GET',
                    data: {
                        department_id: departmentId
                    },
                    dataType: 'json',
                    success: function(doctors) {
                        loader.addClass('d-none');
                        dropdown.prop('disabled', false);

                        var html = `<option value="">${defaultOptionText}</option>`;
                        $.each(doctors, function(idx, doc) {
                            var selected = (doc.id == preselectedDoctorId) ? 'selected' : '';
                            html += `<option value="${doc.id}" ${selected}>${doc.name}</option>`;
                        });
                        dropdown.html(html);
                    },
                    error: function() {
                        loader.addClass('d-none');
                        dropdown.prop('disabled', false).html('<option value="">Error loading doctors</option>');
                    }
                });
            }

            // Department selection triggers doctor reload in CREATE form
            $('#department_id').on('change', function() {
                var deptId = $(this).val();
                if (deptId) {
                    loadDoctors(deptId, '#doctor_id', '#doctor_loader', 'Select Doctor');
                } else {
                    $('#doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
                }
            });

            // Department selection triggers doctor reload in EDIT modal
            $('#edit_department_id').on('change', function() {
                var deptId = $(this).val();
                if (deptId) {
                    loadDoctors(deptId, '#edit_doctor_id', '#edit_doctor_loader', 'Select Doctor');
                } else {
                    $('#edit_doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
                }
            });

            // 3. AJAX: Load appointment list into DataTable
            function loadAppointments() {
                $.ajax({
                    url: '<?= base_url('appointments_list') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        appointmentsTable.clear();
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
                                            data-date="${app.appointment_date}"
                                            data-time="${app.appointment_time}"
                                            data-dept="${app.department_name}"
                                            data-doc="${app.doctor_name}"
                                            data-status="${app.status}"
                                            title="View Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm edit-btn text-dark" 
                                            data-id="${app.id}"
                                            data-mr="${app.medical_number}"
                                            data-name="${app.visitor_name || 'N/A'}"
                                            data-age="${app.visitor_age || ''}"
                                            data-mobile="${app.visitor_mobile || ''}"
                                            data-photo="${baseUrl + (app.visitor_image || 'uploads/visitors/null')}"
                                            data-date="${app.appointment_date}"
                                            data-time="${app.appointment_time}"
                                            data-dept-id="${app.department_id}"
                                            data-doc-id="${app.doctor_id}"
                                            data-status="${app.status}"
                                            title="Edit Appointment">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            data-id="${app.id}"
                                            data-mr="${app.medical_number}"
                                            data-name="${app.visitor_name || 'N/A'}"
                                            data-date="${app.appointment_date}"
                                            data-time="${app.appointment_time}"
                                            title="Cancel & Delete">
                                        <i class="bi bi-calendar-x-fill"></i>
                                    </button>
                                </div>
                            `;

                            appointmentsTable.row.add([
                                app.medical_number,
                                app.visitor_name || '<span class="text-danger">Invalid MR Number</span>',
                                app.appointment_date,
                                app.appointment_time,
                                app.department_name || '<span class="text-muted">None</span>',
                                app.doctor_name || '<span class="text-muted">None</span>',
                                statusHtml,
                                actionHtml
                            ]);
                        });
                        appointmentsTable.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load appointments: " + error);
                    }
                });
            }

            // Initial load of table data
            loadAppointments();

            // 4. SUBMIT CREATE APPOINTMENT
            $('#createAppointmentForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#createAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                var submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Booking...');

                $.ajax({
                    url: '<?= base_url('appointment_create') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-calendar-check me-1"></i> Book Appointment');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            $('#createAppointmentForm')[0].reset();
                            clearVisitorPreview();
                            $('#doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
                            loadAppointments();

                            setTimeout(function() {
                                alertContainer.addClass('d-none');
                            }, 4000);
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
                        submitBtn.prop('disabled', false).html('<i class="bi bi-calendar-check me-1"></i> Book Appointment');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An error occurred. Please check details and try again.');
                    }
                });
            });

            // Helper to reset preview on form clear/reset
            $('#resetFormBtn').on('click', function() {
                clearVisitorPreview();
                $('#doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
            });

            // 5. VIEW APPOINTMENT INFO MODAL
            $('#appointmentsTable').on('click', '.view-btn', function() {
                var btn = $(this);

                $('#view_photo').attr('src', btn.data('photo'));
                $('#view_name').text(btn.data('name'));
                $('#view_mr_number').text(btn.data('mr'));
                $('#view_age').text(btn.data('age'));
                $('#view_mobile').text(btn.data('mobile'));
                $('#view_email').text(btn.data('email'));
                $('#view_address').text(btn.data('address'));
                $('#view_place').text(btn.data('place'));
                $('#view_city_state').text(btn.data('city') + ', ' + btn.data('state') + ', ' + btn.data('country'));
                $('#view_pincode').text(btn.data('pincode'));
                $('#view_date').text(btn.data('date'));
                $('#view_time').text(btn.data('time'));
                $('#view_department').text(btn.data('dept'));
                $('#view_doctor').text(btn.data('doc'));

                var status = btn.data('status');
                var statusText = '';
                var statusClass = '';
                if (status == 1) {
                    statusText = 'Scheduled';
                    statusClass = 'status-badge-1';
                } else if (status == 2) {
                    statusText = 'Completed';
                    statusClass = 'status-badge-2';
                } else if (status == 3) {
                    statusText = 'Cancelled';
                    statusClass = 'status-badge-3';
                } else if (status == 4) {
                    statusText = 'No Show';
                    statusClass = 'status-badge-4';
                }

                $('#view_status_badge').text(statusText).removeClass().addClass('badge ' + statusClass);

                $('#viewAppointmentModal').modal('show');
            });

            // 6. EDIT APPOINTMENT MODAL (PRE-POPULATE)
            $('#appointmentsTable').on('click', '.edit-btn', function() {
                var btn = $(this);

                $('#editAlertContainer').addClass('d-none').html('');
                $('#edit_id').val(btn.data('id'));
                $('#edit_photo').attr('src', btn.data('photo'));
                $('#edit_name_text').text(btn.data('name'));
                $('#edit_mr_text').text(btn.data('mr'));
                $('#edit_visitor_meta').text('Age: ' + btn.data('age') + ' years | Mobile: ' + btn.data('mobile'));
                $('#edit_appointment_date').val(btn.data('date'));
                $('#edit_appointment_time').val(btn.data('time'));
                $('#edit_department_id').val(btn.data('dept-id'));
                $('#edit_status').val(btn.data('status'));

                // Fetch doctors cascade and preselect
                loadDoctors(btn.data('dept-id'), '#edit_doctor_id', '#edit_doctor_loader', 'Select Doctor', btn.data('doc-id'));

                $('#editAppointmentModal').modal('show');
            });

            // 7. SUBMIT UPDATE APPOINTMENT
            $('#editAppointmentForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#editAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                var submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                $.ajax({
                    url: '<?= base_url('appointment_update') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).text('Save Changes');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadAppointments();

                            setTimeout(function() {
                                $('#editAppointmentModal').modal('hide');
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
                        submitBtn.prop('disabled', false).text('Save Changes');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('Failed to update. Please try again.');
                    }
                });
            });

            // 8. OPEN CANCEL / DELETE MODAL
            $('#appointmentsTable').on('click', '.delete-btn', function() {
                var btn = $(this);
                var id = btn.data('id');
                var mr = btn.data('mr');
                var name = btn.data('name');
                var date = btn.data('date');
                var time = btn.data('time');

                $('#delete_id').val(id);
                $('#delete_mr_text').text(mr);
                $('#delete_visitor_name_text').text('Patient: ' + name);
                $('#delete_datetime_text').text('Schedule: ' + date + ' @ ' + time);

                $('#deleteAppointmentModal').modal('show');
            });

            // 9. SUBMIT SOFT-DELETE ACTION
            $('#deleteConfirmBtn').on('click', function() {
                var id = $('#delete_id').val();
                var generalAlert = $('#generalAlertContainer');
                generalAlert.addClass('d-none').removeClass('alert-danger alert-success').text('');

                var confirmBtn = $(this);
                confirmBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Cancelling...');

                $.ajax({
                    url: '<?= base_url('appointment_delete') ?>',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        confirmBtn.prop('disabled', false).text('Yes, Cancel & Delete');
                        $('#deleteAppointmentModal').modal('hide');

                        if (response.status === 'success') {
                            generalAlert.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadAppointments();

                            setTimeout(function() {
                                generalAlert.addClass('d-none');
                            }, 4000);
                        } else {
                            generalAlert.addClass('alert-danger').removeClass('d-none').text(response.message);
                        }
                    },
                    error: function() {
                        confirmBtn.prop('disabled', false).text('Yes, Cancel & Delete');
                        $('#deleteAppointmentModal').modal('hide');
                        generalAlert.addClass('alert-danger').removeClass('d-none').text('Failed to delete appointment. Please try again.');
                    }
                });
            });
        });
    </script>
</body>

</html>
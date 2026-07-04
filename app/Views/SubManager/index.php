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
                        <h2 class="mb-0 fw-bold text-dark" style="color: #012970 !important;">Service Desk - Appointments</h2>
                        <p class="text-muted mb-0">Manage scheduling and bookings for patients</p>
                    </div>
                    <button type="button" class="btn btn-primary rounded-3 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createAppointmentModal">
                        <i class="bi bi-calendar-plus-fill me-2"></i>Book Appointment
                    </button>
                </div>
            </div>

            <div class="row">
                <!-- Appointments List (DataTable) -->
                <div class="col-12">
                    <div class="card main-card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-journal-text me-2 fs-5 text-secondary"></i>
                                <h5 class="card-title mb-0 fw-bold text-secondary">Scheduled Appointments Log</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="appointmentsTable" class="table table-hover table-bordered w-100" style="font-size: 0.95rem;">
                                    <thead class="table-light">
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
    </main>

    <!-- Modal: Book New Appointment -->
    <div class="modal fade" id="createAppointmentModal" tabindex="-1" aria-labelledby="createAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary" id="createAppointmentModalLabel">
                        <i class="bi bi-calendar-plus-fill me-2"></i>Book New Patient Appointment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createAppointmentForm" novalidate>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <!-- Patient Medical Number & Details Lookup -->
                            <!-- Disabled Visitor Details for display only -->
                            <div class="col-md-12 bg-light p-3 rounded border border-light-subtle d-flex align-items-center">
                                <div class="me-3">
                                    <img id="visitor_photo_preview" src="<?= base_url('uploads/visitors/null') ?>" alt="Photo" class="visitor-preview-thumb d-none">
                                    <div id="visitor_photo_placeholder" class="bg-secondary text-white rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                        <i class="bi bi-person-fill fs-1"></i>
                                    </div>
                                </div>
                                <div class="row w-100 g-2">
                                    <div class="col-sm-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control form-control-sm bg-white" id="visitor_name_display" disabled placeholder="Visitor Name">
                                            <label>Visitor Name (Read Only)</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control form-control-sm bg-white" id="visitor_age_display" disabled placeholder="Age">
                                            <label>Age (Read Only)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="medical_number" name="medical_number" placeholder="MR Number" required autocomplete="off" maxlength="11">
                                    <label for="medical_number">Patient MR Number *</label>
                                    <div class="invalid-feedback">Please enter a valid Patient MR Number.</div>
                                </div>
                                <div class="mt-2 text-start">
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="mr_loader" role="status"></span>
                                    <span class="text-danger d-none fw-bold small" id="mr_error"><i class="bi bi-exclamation-triangle-fill"></i> MR Number Not Found</span>
                                </div>
                            </div>



                            <!-- Appointment Settings -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="department_id" name="department_id" required>
                                        <option value="" selected disabled>Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="department_id">Department *</label>
                                    <div class="invalid-feedback">Please select a department.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="doctor_id" name="doctor_id" required disabled>
                                        <option value="">Choose Department First</option>
                                    </select>
                                    <label for="doctor_id">Doctor *</label>
                                    <div class="invalid-feedback">Please select a doctor.</div>
                                </div>
                                <div class="mt-1">
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="doctor_loader" role="status"></span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control rounded-3" id="appointment_date" name="appointment_date" required min="<?= date('Y-m-d') ?>">
                                    <label for="appointment_date">Appointment Date *</label>
                                    <div class="invalid-feedback">Please select a date.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="time" class="form-control rounded-3" id="appointment_time" name="appointment_time" required>
                                    <label for="appointment_time">Appointment Time *</label>
                                    <div class="invalid-feedback">Please select a time.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createSubmitBtn" class="btn btn-primary rounded-3 px-4">
                            <i class="bi bi-calendar-check me-1"></i> Book Appointment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: View Appointment Profile & Patient Details -->
    <div class="modal fade" id="viewAppointmentModal" tabindex="-1" aria-labelledby="viewAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-info" id="viewAppointmentModalLabel">
                        <i class="bi bi-card-list me-2"></i> Scheduled Appointment Details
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
                        <div class="col-md-6">
                            <div class="card h-100 border-light-subtle shadow-none mb-0">
                                <div class="card-header bg-light border-0"><strong>Appointment Info</strong></div>
                                <div class="card-body pt-3">
                                    <p class="mb-2"><strong>Date:</strong> <span id="view_date"></span></p>
                                    <p class="mb-2"><strong>Time:</strong> <span id="view_time"></span></p>
                                    <p class="mb-2"><strong>Department:</strong> <span id="view_department"></span></p>
                                    <p class="mb-2"><strong>Doctor Assigned:</strong> <span id="view_doctor"></span></p>
                                    <p class="mb-0"><strong>Status:</strong> <span class="badge" id="view_status_badge"></span></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border-light-subtle shadow-none mb-0">
                                <div class="card-header bg-light border-0"><strong>Visitor Address & Contact</strong></div>
                                <div class="card-body pt-3" style="font-size: 0.9rem;">
                                    <p class="mb-2"><strong>Email:</strong> <span id="view_email"></span></p>
                                    <p class="mb-2"><strong>Street Address:</strong> <span id="view_address"></span></p>
                                    <p class="mb-2"><strong>Place/Locality:</strong> <span id="view_place"></span></p>
                                    <p class="mb-0"><strong>Location:</strong> <span id="view_city_state"></span> (Pin: <span id="view_pincode"></span>)</p>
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

    <!-- Modal: Edit Appointment -->
    <div class="modal fade" id="editAppointmentModal" tabindex="-1" aria-labelledby="editAppointmentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning" id="editAppointmentModalLabel">
                        <i class="bi bi-pencil-square me-2"></i> Edit Scheduled Appointment
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editAppointmentForm" novalidate>
                    <div class="modal-body p-4">
                        <input type="hidden" id="edit_id" name="id">

                        <div class="row g-3 mb-4 bg-light p-3 rounded-4 border mx-0">
                            <div class="col-md-2 text-center">
                                <img id="edit_photo" src="" alt="Visitor Image" class="visitor-preview-thumb" style="width: 70px; height: 70px; object-fit: cover;">
                            </div>
                            <div class="col-md-10 d-flex flex-column justify-content-center">
                                <h5 class="mb-1 fw-bold"><span id="edit_name_text" class="text-primary"></span></h5>
                                <div>
                                    <span class="badge bg-secondary me-2" id="edit_mr_text"></span>
                                    <span class="text-muted" id="edit_visitor_meta"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="edit_department_id" name="department_id" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="edit_department_id">Department *</label>
                                    <div class="invalid-feedback">Please select a department.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="edit_doctor_id" name="doctor_id" required>
                                        <option value="">Choose Department First</option>
                                    </select>
                                    <label for="edit_doctor_id">Doctor *</label>
                                    <div class="invalid-feedback">Please select a doctor.</div>
                                </div>
                                <div class="mt-1">
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="edit_doctor_loader" role="status"></span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="date" class="form-control rounded-3" id="edit_appointment_date" name="appointment_date" required>
                                    <label for="edit_appointment_date">Appointment Date *</label>
                                    <div class="invalid-feedback">Please select a date.</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="time" class="form-control rounded-3" id="edit_appointment_time" name="appointment_time" required>
                                    <label for="edit_appointment_time">Appointment Time *</label>
                                    <div class="invalid-feedback">Please select a time.</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="edit_status" name="status" required>
                                        <option value="1">1 - Appointment Scheduled</option>
                                        <option value="2">2 - Completed</option>
                                        <option value="3">3 - Cancelled</option>
                                        <option value="4">4 - No Show</option>
                                    </select>
                                    <label for="edit_status">Status *</label>
                                    <div class="invalid-feedback">Please select a status.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="editSubmitBtn" class="btn btn-primary rounded-3 px-4">Save Changes</button>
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
            var appointmentsTable = $('#appointmentsTable').DataTable({
                "order": [
                    [2, "desc"],
                    [3, "desc"]
                ], // date and time desc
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

            // Trigger visitor lookup on input keyup or focusout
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
                    loadDoctors(deptId, '#doctor_id', '#mr_loader', 'Select Doctor');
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

                            var editDeleteBtns = '';
                            if (app.status == 1) {
                                editDeleteBtns = `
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
                                            data-date="${app.appointment_date}"
                                            data-time="${app.appointment_time}"
                                            data-dept="${app.department_name}"
                                            data-doc="${app.doctor_name}"
                                            data-status="${app.status}"
                                            title="View Details">
                                        <i class="bi bi-eye-fill"></i> View
                                    </button>
                                    ${editDeleteBtns}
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

            // Frontend Client-Side Validation for CREATE
            function validateCreateForm() {
                var isValid = true;
                $('#createAppointmentForm').find('.is-invalid').removeClass('is-invalid');

                var inputs = ['medical_number', 'department_id', 'doctor_id', 'appointment_date', 'appointment_time'];
                $.each(inputs, function(idx, fieldName) {
                    var el = $('#' + fieldName);
                    if ($.trim(el.val()) === '') {
                        el.addClass('is-invalid');
                        isValid = false;
                    }
                });

                if ($('#visitor_name_display').val() === '') {
                    $('#medical_number').addClass('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please check required fields.'
                    });
                }
                return isValid;
            }

            // 4. SUBMIT CREATE APPOINTMENT
            $('#createAppointmentForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateCreateForm()) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Booked!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#createAppointmentForm')[0].reset();
                            clearVisitorPreview();
                            $('#doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
                            $('#createAppointmentModal').modal('hide');
                            loadAppointments();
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
                        submitBtn.prop('disabled', false).html('<i class="bi bi-calendar-check me-1"></i> Book Appointment');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Please check details and try again.'
                        });
                    }
                });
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

                $('#editAppointmentForm').find('.is-invalid').removeClass('is-invalid');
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

            // Frontend Client-Side Validation for EDIT
            function validateEditForm() {
                var isValid = true;
                $('#editAppointmentForm').find('.is-invalid').removeClass('is-invalid');

                var inputs = ['edit_department_id', 'edit_doctor_id', 'edit_appointment_date', 'edit_appointment_time', 'edit_status'];
                $.each(inputs, function(idx, fieldId) {
                    var el = $('#' + fieldId);
                    if ($.trim(el.val()) === '') {
                        el.addClass('is-invalid');
                        isValid = false;
                    }
                });

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please check required fields.'
                    });
                }
                return isValid;
            }

            // 7. SUBMIT UPDATE APPOINTMENT
            $('#editAppointmentForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateEditForm()) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadAppointments();
                            $('#editAppointmentModal').modal('hide');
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
                        submitBtn.prop('disabled', false).text('Save Changes');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update appointment. Please try again.'
                        });
                    }
                });
            });

            // 8. DIRECT DELETE ACTION WITH SWEETALERT2 CONFIRMATION
            $('#appointmentsTable').on('click', '.delete-btn', function() {
                var btn = $(this);
                var id = btn.data('id');
                var mr = btn.data('mr');
                var name = btn.data('name');
                var date = btn.data('date');
                var time = btn.data('time');

                Swal.fire({
                    title: 'Cancel Appointment?',
                    html: `Are you sure you want to cancel the appointment for <strong>${name}</strong> (MR: ${mr}) scheduled on <strong>${date} at ${time}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, cancel it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('appointment_delete') ?>',
                            type: 'POST',
                            data: {
                                id: id
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Cancelled!',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                    loadAppointments();
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: response.message
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Failed to cancel appointment. Please try again.'
                                });
                            }
                        });
                    }
                });
            });

            // Clear creation form invalid states when modal closes
            $('#createAppointmentModal').on('hidden.bs.modal', function() {
                $('#createAppointmentForm').find('.is-invalid').removeClass('is-invalid');
                $('#createAppointmentForm')[0].reset();
                clearVisitorPreview();
                $('#doctor_id').prop('disabled', true).html('<option value="">Choose Department First</option>');
            });
        });
    </script>
</body>

</html>
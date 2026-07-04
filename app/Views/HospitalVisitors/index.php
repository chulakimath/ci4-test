<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Visitors Management</title>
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

        .visitor-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }

        .visitor-preview-lg {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #3b82f6;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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

        .btn-group .btn {
            border-radius: 6px;
        }

        .table {
            vertical-align: middle;
        }

        .table th {
            font-weight: 600;
            background-color: #f8fafc;
            color: #475569;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <?= $this->include('Layout/navbar') ?>

    <div class="container my-4">
        <div class="row">
            <!-- Top Column: Registration Form -->
            <div class="col-12">
                <div class="card main-card">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-person-badge-fill me-2 fs-5"></i>
                            <h5 class="card-title mb-0">Hospital Visitor Registration Form</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div id="createAlertContainer" class="alert d-none" role="alert"></div>

                        <form id="createVisitorForm" enctype="multipart/form-data" novalidate>
                            <div class="row g-3">
                                <!-- Personal Info -->
                                <div class="col-md-3">
                                    <label for="visitor_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="visitor_name" name="visitor_name" placeholder="John Doe" required>
                                </div>
                                <div class="col-md-3">
                                    <label for="visitor_mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="visitor_mobile" name="visitor_mobile" placeholder="e.g. 9876543210" required>
                                </div>
                                <div class="col-md-2">
                                    <label for="age" class="form-label">Age <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="age" name="age" min="1" max="120" placeholder="Age" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="email" class="form-label">Email Address (Optional)</label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="john.doe@example.com">
                                </div>

                                <!-- Address Info -->
                                <div class="col-md-4">
                                    <label for="pincode" class="form-label">
                                        Pincode <span class="text-danger">*</span>
                                        <span class="spinner-border spinner-border-sm text-primary d-none ms-1" id="pincode_loader" role="status"></span>
                                        <span class="text-danger ms-2 d-none" id="pincode_error" style="font-size: 0.75rem;">Invalid Pincode</span>
                                    </label>
                                    <input type="text" class="form-control" id="pincode" name="pincode" placeholder="Pincode" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="address" class="form-label">Street Address <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="123 Hospital St" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="place" class="form-label">Place/Locality <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="place" name="place" placeholder="Near Main Gate" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="city" class="form-label">City <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="city" name="city" placeholder="City" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="state" class="form-label">State <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="state" name="state" placeholder="State" required>
                                </div>
                                <div class="col-md-4">
                                    <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="country" name="country" placeholder="Country" required>
                                </div>


                                <!-- Photo Upload -->
                                <div class="col-md-12">
                                    <label for="visitor_image" class="form-label">Visitor Photo <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="visitor_image" name="visitor_image" accept="image/*" required>
                                    <div class="form-text">Supported formats: JPG, JPEG, PNG. Max size 2MB.</div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 text-end mt-4">
                                    <button type="reset" class="btn btn-light px-4 me-2">Reset</button>
                                    <button type="submit" id="createSubmitBtn" class="btn btn-primary px-5">
                                        <i class="bi bi-check-circle me-1"></i> Register Visitor
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Bottom Column: Data Table -->
            <div class="col-12">
                <div class="card main-card">
                    <div class="card-header bg-secondary text-white py-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-table me-2 fs-5"></i>
                            <h5 class="card-title mb-0">Registered Hospital Visitors</h5>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div id="generalAlertContainer" class="alert d-none" role="alert"></div>

                        <div class="table-responsive">
                            <table id="visitorsTable" class="table table-hover table-bordered w-100">
                                <thead>
                                    <tr>
                                        <th>MR Number</th>
                                        <th>Visitor Name</th>
                                        <th>Mobile Number</th>
                                        <th class="text-center" style="width: 100px;">Photo</th>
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

    <!-- Modal: View Visitor Details -->
    <div class="modal fade" id="viewVisitorModal" tabindex="-1" aria-labelledby="viewVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewVisitorModalLabel">
                        <i class="bi bi-info-circle-fill me-2"></i> Visitor Detailed Profile
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center mb-4">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img id="view_photo" src="" alt="Visitor Photo" class="visitor-preview-lg">
                        </div>
                        <div class="col-md-9">
                            <h4 id="view_name" class="text-primary mb-1"></h4>
                            <p class="text-muted mb-2">
                                <span class="badge bg-secondary fs-6" id="view_mr_number"></span>
                            </p>
                            <div class="row text-start mt-3">
                                <div class="col-6">
                                    <strong>Age:</strong> <span id="view_age"></span> years
                                </div>
                                <div class="col-6">
                                    <strong>Mobile:</strong> <span id="view_mobile"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card mb-3 border-light-subtle">
                        <div class="card-header bg-light"><strong>Contact & General Info</strong></div>
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-6"><strong>Email Address:</strong> <span id="view_email"></span></div>
                                <div class="col-md-6"><strong>Pincode:</strong> <span id="view_pincode"></span></div>
                                <div class="col-12"><strong>Full Address:</strong> <span id="view_address"></span></div>
                                <div class="col-md-4"><strong>Place:</strong> <span id="view_place"></span></div>
                                <div class="col-md-4"><strong>City:</strong> <span id="view_city"></span></div>
                                <div class="col-md-4"><strong>State & Country:</strong> <span id="view_state_country"></span></div>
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

    <!-- Modal: Edit Visitor Details -->
    <div class="modal fade" id="editVisitorModal" tabindex="-1" aria-labelledby="editVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editVisitorModalLabel">
                        <i class="bi bi-pencil-square me-2"></i> Edit Visitor Profile
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editVisitorForm" enctype="multipart/form-data" novalidate>
                    <div class="modal-body p-4">
                        <div id="editAlertContainer" class="alert d-none" role="alert"></div>
                        <input type="hidden" id="edit_id" name="id">

                        <div class="row g-3">
                            <div class="col-md-12 mb-2 d-flex align-items-center">
                                <div class="me-3">
                                    <img id="edit_current_photo" src="" alt="Current Photo" class="visitor-thumbnail" style="width:65px; height:65px;">
                                </div>
                                <div>
                                    <label class="form-label d-block mb-1">Current MR Number</label>
                                    <span class="badge bg-secondary fs-6" id="edit_mr_number"></span>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="edit_visitor_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_visitor_name" name="visitor_name" required>
                            </div>
                            <div class="col-md-4">
                                <label for="edit_visitor_mobile" class="form-label">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="edit_visitor_mobile" name="visitor_mobile" required>
                            </div>
                            <div class="col-md-4">
                                <label for="edit_age" class="form-label">Age <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="edit_age" name="age" required>
                            </div>

                            <div class="col-md-6">
                                <label for="edit_email" class="form-label">Email Address (Optional)</label>
                                <input type="email" class="form-control" id="edit_email" name="email">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_visitor_image" class="form-label">Update Photo (Optional)</label>
                                <input type="file" class="form-control" id="edit_visitor_image" name="visitor_image" accept="image/*">
                            </div>

                            <div class="col-md-6">
                                <label for="edit_pincode" class="form-label">
                                    Pincode <span class="text-danger">*</span>
                                    <span class="spinner-border spinner-border-sm text-primary d-none ms-1" id="edit_pincode_loader" role="status"></span>
                                    <span class="text-danger ms-2 d-none" id="edit_pincode_error" style="font-size: 0.75rem;">Invalid Pincode</span>
                                </label>
                                <input type="text" class="form-control" id="edit_pincode" name="pincode" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_address" class="form-label">Street Address <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_address" name="address" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_place" class="form-label">Place/Locality <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_place" name="place" required>
                            </div>

                            <div class="col-md-3">
                                <label for="edit_city" class="form-label">City <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_city" name="city" required>
                            </div>
                            <div class="col-md-3">
                                <label for="edit_state" class="form-label">State <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_state" name="state" required>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_country" class="form-label">Country <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_country" name="country" required>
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

    <!-- Modal: Delete Confirmation -->
    <div class="modal fade" id="deleteVisitorModal" tabindex="-1" aria-labelledby="deleteVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteVisitorModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Delete Action
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-toggle="modal" data-bs-target="#deleteVisitorModal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-trash text-danger" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0 fs-5 fw-semibold">Are you sure you want to delete this visitor record?</p>
                    <p class="text-muted mt-2" id="delete_visitor_name_text"></p>
                    <span class="badge bg-secondary fs-6" id="delete_visitor_mr_text"></span>
                    <input type="hidden" id="delete_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="deleteConfirmBtn" class="btn btn-danger px-4">Yes, Delete Record</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            var baseUrl = '<?= base_url() ?>';

            // Initialize DataTable
            var visitorsTable = $('#visitorsTable').DataTable({
                "order": [
                    [0, "desc"]
                ],
                "columnDefs": [{
                        "orderable": false,
                        "targets": [3, 4]
                    },
                    {
                        "className": "text-center align-middle",
                        "targets": [3, 4]
                    },
                    {
                        "className": "align-middle",
                        "targets": [0, 1, 2]
                    }
                ]
            });

            // AJAX: Load visitors into DataTable
            function loadVisitors() {
                $.ajax({
                    url: '<?= base_url('hosipital_visitors_list') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        visitorsTable.clear();
                        $.each(data, function(index, visitor) {
                            var photoUrl = baseUrl + visitor.visitor_image;
                            var photoHtml = `<img src="${photoUrl}" alt="Photo" class="visitor-thumbnail">`;

                            var actionHtml = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm view-btn text-white" 
                                            data-id="${visitor.id}"
                                            data-mr="${visitor.medical_number}"
                                            data-name="${visitor.visitor_name}"
                                            data-mobile="${visitor.visitor_mobile}"
                                            data-age="${visitor.age}"
                                            data-email="${visitor.email || 'N/A'}"
                                            data-address="${visitor.address}"
                                            data-place="${visitor.place}"
                                            data-city="${visitor.city}"
                                            data-state="${visitor.state}"
                                            data-country="${visitor.country}"
                                            data-pincode="${visitor.pincode}"
                                            data-photo="${photoUrl}"
                                            title="View Detailed Profile">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm edit-btn text-dark" 
                                            data-id="${visitor.id}"
                                            data-mr="${visitor.medical_number}"
                                            data-name="${visitor.visitor_name}"
                                            data-mobile="${visitor.visitor_mobile}"
                                            data-age="${visitor.age}"
                                            data-email="${visitor.email || ''}"
                                            data-address="${visitor.address}"
                                            data-place="${visitor.place}"
                                            data-city="${visitor.city}"
                                            data-state="${visitor.state}"
                                            data-country="${visitor.country}"
                                            data-pincode="${visitor.pincode}"
                                            data-photo="${photoUrl}"
                                            title="Edit Visitor Profile">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            data-id="${visitor.id}"
                                            data-mr="${visitor.medical_number}"
                                            data-name="${visitor.visitor_name}"
                                            title="Delete Visitor">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            `;

                            visitorsTable.row.add([
                                visitor.medical_number,
                                visitor.visitor_name,
                                visitor.visitor_mobile,
                                photoHtml,
                                actionHtml
                            ]);
                        });
                        visitorsTable.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load visitors: " + error);
                    }
                });
            }

            // Initial list loading
            loadVisitors();

            // 1. CREATE VISITOR (AJAX WITH FILE UPLOAD)
            $('#createVisitorForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#createAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                var submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Registering...');

                var formData = new FormData(this);

                $.ajax({
                    url: '<?= base_url('hosipital_visitors_create') ?>',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Register Visitor');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            $('#createVisitorForm')[0].reset();
                            loadVisitors();

                            // Auto-fade alert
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
                        submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Register Visitor');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An error occurred. Please verify form details and file size.');
                    }
                });
            });

            // 2. VIEW PROFILE MODAL
            $('#visitorsTable').on('click', '.view-btn', function() {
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

                $('#viewVisitorModal').modal('show');
            });

            // 3. EDIT PROFILE MODAL (PRE-FILL FORM)
            $('#visitorsTable').on('click', '.edit-btn', function() {
                var btn = $(this);

                $('#editAlertContainer').addClass('d-none').html('');
                $('#edit_visitor_image').val(''); // Clear file input

                $('#edit_id').val(btn.data('id'));
                $('#edit_mr_number').text(btn.data('mr'));
                $('#edit_visitor_name').val(btn.data('name'));
                $('#edit_visitor_mobile').val(btn.data('mobile'));
                $('#edit_age').val(btn.data('age'));
                $('#edit_email').val(btn.data('email'));
                $('#edit_address').val(btn.data('address'));
                $('#edit_place').val(btn.data('place'));
                $('#edit_city').val(btn.data('city'));
                $('#edit_state').val(btn.data('state'));
                $('#edit_country').val(btn.data('country'));
                $('#edit_pincode').val(btn.data('pincode'));
                $('#edit_current_photo').attr('src', btn.data('photo'));

                $('#editVisitorModal').modal('show');
            });

            // 4. UPDATE VISITOR AJAX SUBMISSION
            $('#editVisitorForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#editAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                var submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                var formData = new FormData(this);

                $.ajax({
                    url: '<?= base_url('hosipital_visitors_update') ?>',
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).text('Save Changes');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadVisitors();

                            // Close modal after delay
                            setTimeout(function() {
                                $('#editVisitorModal').modal('hide');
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
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('Failed to save changes. Please try again.');
                    }
                });
            });

            // 5. DELETE CLICK EVENT (OPEN MODAL)
            $('#visitorsTable').on('click', '.delete-btn', function() {
                var btn = $(this);
                var id = btn.data('id');
                var name = btn.data('name');
                var mr = btn.data('mr');

                $('#delete_id').val(id);
                $('#delete_visitor_name_text').text('Visitor: ' + name);
                $('#delete_visitor_mr_text').text(mr);

                $('#deleteVisitorModal').modal('show');
            });

            // 6. CONFIRM DELETE ACTION
            $('#deleteConfirmBtn').on('click', function() {
                var id = $('#delete_id').val();
                var generalAlert = $('#generalAlertContainer');
                generalAlert.addClass('d-none').removeClass('alert-danger alert-success').text('');

                var confirmBtn = $(this);
                confirmBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Deleting...');

                $.ajax({
                    url: '<?= base_url('hosipital_visitors_delete') ?>',
                    type: 'POST',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        confirmBtn.prop('disabled', false).text('Yes, Delete Record');
                        $('#deleteVisitorModal').modal('hide');

                        if (response.status === 'success') {
                            generalAlert.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadVisitors();

                            setTimeout(function() {
                                generalAlert.addClass('d-none');
                            }, 4000);
                        } else {
                            generalAlert.addClass('alert-danger').removeClass('d-none').text(response.message);
                        }
                    },
                    error: function() {
                        confirmBtn.prop('disabled', false).text('Yes, Delete Record');
                        $('#deleteVisitorModal').modal('hide');
                        generalAlert.addClass('alert-danger').removeClass('d-none').text('Failed to delete visitor. Please try again.');
                    }
                });
            });

            // 7. AUTO-FILL ADDRESS VIA PINCODE API
            $('#pincode').on('focusout', function() {
                var pincode = $(this).val().trim();
                if (pincode.length >= 6) {
                    $('#pincode_loader').removeClass('d-none');
                    $('#pincode_error').addClass('d-none');

                    $.ajax({
                        url: `https://api.postalpincode.in/pincode/${pincode}`,
                        method: 'GET',
                        success: function(response) {
                            $('#pincode_loader').addClass('d-none');
                            var isSuccess = false;

                            if (Array.isArray(response) && response[0] && response[0].Status === "Success") {
                                var postOffice = response[0].PostOffice[0];
                                if (postOffice) {
                                    $('#place').val(postOffice.Name || postOffice.Block || '');
                                    $('#city').val(postOffice.District || postOffice.Block || '');
                                    $('#state').val(postOffice.State || '');
                                    $('#country').val(postOffice.Country || '');
                                    isSuccess = true;
                                }
                            }

                            if (!isSuccess) {
                                $('#pincode_error').removeClass('d-none');
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#pincode_loader').addClass('d-none');
                            $('#pincode_error').removeClass('d-none');
                            console.error("Pincode API failed: " + error);
                        }
                    });
                }
            });

            $('#edit_pincode').on('focusout', function() {
                var pincode = $(this).val().trim();
                if (pincode.length >= 6) {
                    $('#edit_pincode_loader').removeClass('d-none');
                    $('#edit_pincode_error').addClass('d-none');

                    $.ajax({
                        url: `https://api.postalpincode.in/pincode/${pincode}`,
                        method: 'GET',
                        success: function(response) {
                            $('#edit_pincode_loader').addClass('d-none');
                            var isSuccess = false;

                            if (Array.isArray(response) && response[0] && response[0].Status === "Success") {
                                var postOffice = response[0].PostOffice[0];
                                if (postOffice) {
                                    $('#edit_place').val(postOffice.Name || postOffice.Block || '');
                                    $('#edit_city').val(postOffice.District || postOffice.Block || '');
                                    $('#edit_state').val(postOffice.State || '');
                                    $('#edit_country').val(postOffice.Country || '');
                                    isSuccess = true;
                                }
                            }

                            if (!isSuccess) {
                                $('#edit_pincode_error').removeClass('d-none');
                            }
                        },
                        error: function(xhr, status, error) {
                            $('#edit_pincode_loader').addClass('d-none');
                            $('#edit_pincode_error').removeClass('d-none');
                            console.error("Pincode API failed: " + error);
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>
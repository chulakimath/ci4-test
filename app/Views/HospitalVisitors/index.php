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

        .table {
            vertical-align: middle;
        }

        .table th {
            font-weight: 600;
            background-color: #f8fafc;
            color: #475569;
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
                        <h2 class="mb-0 fw-bold text-dark" style="color: #012970 !important;">Hospital Visitors</h2>
                        <p class="text-muted mb-0">Register and manage hospital patients / visitors</p>
                    </div>
                    <button type="button" class="btn btn-primary rounded-3 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createVisitorModal">
                        <i class="bi bi-person-plus-fill me-2"></i>Register Visitor
                    </button>
                </div>
            </div>

            <div class="row">
                <!-- Visitors List (DataTable) -->
                <div class="col-12">
                    <div class="card main-card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-table me-2 fs-5 text-secondary"></i>
                                <h5 class="card-title mb-0 fw-bold text-secondary">Registered Hospital Visitors</h5>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="visitorsTable" class="table table-hover table-bordered w-100" style="font-size: 0.95rem;">
                                    <thead class="table-light">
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
    </main>

    <!-- Modal: Register Visitor -->
    <div class="modal fade" id="createVisitorModal" tabindex="-1" aria-labelledby="createVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary" id="createVisitorModalLabel">
                        <i class="bi bi-person-badge-fill me-2"></i>Hospital Visitor Registration Form
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createVisitorForm" enctype="multipart/form-data" novalidate>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <!-- Personal Info -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="visitor_name" name="visitor_name" placeholder="John Doe" required>
                                    <label for="visitor_name">Full Name *</label>
                                    <div class="invalid-feedback">Please enter full name.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control rounded-3" id="visitor_mobile" name="visitor_mobile" placeholder="Mobile Number" required>
                                    <label for="visitor_mobile">Mobile Number *</label>
                                    <div class="invalid-feedback">Please enter a valid mobile number.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="age" name="age" min="1" max="120" placeholder="Age" required>
                                    <label for="age">Age *</label>
                                    <div class="invalid-feedback">Please enter age (1-120).</div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-floating">
                                    <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="Email Address">
                                    <label for="email">Email Address (Optional)</label>
                                </div>
                            </div>

                            <!-- Address Info -->
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="pincode" name="pincode" placeholder="Pincode" required>
                                    <label for="pincode">Pincode *</label>
                                    <div class="invalid-feedback">Please enter pincode.</div>
                                </div>
                                <div class="mt-1">
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="pincode_loader" role="status"></span>
                                    <span class="text-danger d-none fw-bold small" id="pincode_error"><i class="bi bi-exclamation-triangle-fill"></i> Invalid Pincode</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="address" name="address" placeholder="Street Address" required>
                                    <label for="address">Street Address *</label>
                                    <div class="invalid-feedback">Please enter address.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="place" name="place" placeholder="Place/Locality" required>
                                    <label for="place">Place/Locality *</label>
                                    <div class="invalid-feedback">Please enter place.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="city" name="city" placeholder="City" required>
                                    <label for="city">City *</label>
                                    <div class="invalid-feedback">Please enter city.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="state" name="state" placeholder="State" required>
                                    <label for="state">State *</label>
                                    <div class="invalid-feedback">Please enter state.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="country" name="country" placeholder="Country" required>
                                    <label for="country">Country *</label>
                                    <div class="invalid-feedback">Please enter country.</div>
                                </div>
                            </div>

                            <!-- Photo Upload -->
                            <div class="col-md-12">
                                <div class="form-floating">
                                    <input type="file" class="form-control rounded-3" id="visitor_image" name="visitor_image" accept="image/*" required style="padding-top: 1.625rem;">
                                    <label for="visitor_image">Visitor Photo *</label>
                                    <div class="invalid-feedback">Please upload a photo.</div>
                                </div>
                                <div class="form-text">Supported formats: JPG, JPEG, PNG. Max size 2MB.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createSubmitBtn" class="btn btn-primary rounded-3 px-4">
                            <i class="bi bi-check-circle me-1"></i> Register Visitor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: View Visitor Details -->
    <div class="modal fade" id="viewVisitorModal" tabindex="-1" aria-labelledby="viewVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-info" id="viewVisitorModalLabel">
                        <i class="bi bi-info-circle-fill me-2"></i> Visitor Detailed Profile
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row align-items-center mb-4 bg-light p-3 rounded-4 border mx-0">
                        <div class="col-md-3 text-center mb-3 mb-md-0">
                            <img id="view_photo" src="" alt="Visitor Photo" class="visitor-preview-lg">
                        </div>
                        <div class="col-md-9">
                            <h4 id="view_name" class="text-primary mb-1 fw-bold"></h4>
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

                    <div class="card border-light-subtle shadow-none mb-0">
                        <div class="card-header bg-light border-0"><strong>Contact & General Info</strong></div>
                        <div class="card-body pt-3" style="font-size: 0.95rem;">
                            <div class="row g-3">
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
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close Profile</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Edit Visitor Details -->
    <div class="modal fade" id="editVisitorModal" tabindex="-1" aria-labelledby="editVisitorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning" id="editVisitorModalLabel">
                        <i class="bi bi-pencil-square me-2"></i> Edit Visitor Profile
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editVisitorForm" enctype="multipart/form-data" novalidate>
                    <div class="modal-body p-4">
                        <input type="hidden" id="edit_id" name="id">

                        <div class="row g-3 mb-4 bg-light p-3 rounded-4 border mx-0">
                            <div class="col-md-2 text-center">
                                <img id="edit_current_photo" src="" alt="Current Photo" class="visitor-thumbnail" style="width:65px; height:65px; object-fit: cover; border-radius: 8px;">
                            </div>
                            <div class="col-md-10 d-flex flex-column justify-content-center">
                                <label class="form-label mb-1">Current MR Number</label>
                                <div>
                                    <span class="badge bg-secondary fs-6" id="edit_mr_number"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_visitor_name" name="visitor_name" placeholder="Name" required>
                                    <label for="edit_visitor_name">Full Name *</label>
                                    <div class="invalid-feedback">Please enter full name.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="tel" class="form-control rounded-3" id="edit_visitor_mobile" name="visitor_mobile" placeholder="Mobile" required>
                                    <label for="edit_visitor_mobile">Mobile Number *</label>
                                    <div class="invalid-feedback">Please enter mobile.</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="edit_age" name="age" placeholder="Age" required>
                                    <label for="edit_age">Age *</label>
                                    <div class="invalid-feedback">Please enter age.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control rounded-3" id="edit_email" name="email" placeholder="Email">
                                    <label for="edit_email">Email Address (Optional)</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="file" class="form-control rounded-3" id="edit_visitor_image" name="visitor_image" accept="image/*" style="padding-top: 1.625rem;">
                                    <label for="edit_visitor_image">Update Photo (Optional)</label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_pincode" name="pincode" placeholder="Pincode" required>
                                    <label for="edit_pincode">Pincode *</label>
                                    <div class="invalid-feedback">Please enter pincode.</div>
                                </div>
                                <div class="mt-1">
                                    <span class="spinner-border spinner-border-sm text-primary d-none" id="edit_pincode_loader" role="status"></span>
                                    <span class="text-danger d-none fw-bold small" id="edit_pincode_error"><i class="bi bi-exclamation-triangle-fill"></i> Invalid Pincode</span>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_address" name="address" placeholder="Address" required>
                                    <label for="edit_address">Street Address *</label>
                                    <div class="invalid-feedback">Please enter address.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_place" name="place" placeholder="Place" required>
                                    <label for="edit_place">Place/Locality *</label>
                                    <div class="invalid-feedback">Please enter place.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_city" name="city" placeholder="City" required>
                                    <label for="edit_city">City *</label>
                                    <div class="invalid-feedback">Please enter city.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_state" name="state" placeholder="State" required>
                                    <label for="edit_state">State *</label>
                                    <div class="invalid-feedback">Please enter state.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_country" name="country" placeholder="Country" required>
                                    <label for="edit_country">Country *</label>
                                    <div class="invalid-feedback">Please enter country.</div>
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
                                            data-email="${visitor.email || ''}"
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

            // Client-Side Validation for CREATE
            function validateCreateForm() {
                var isValid = true;
                $('#createVisitorForm').find('.is-invalid').removeClass('is-invalid');

                var fields = ['visitor_name', 'visitor_mobile', 'age', 'pincode', 'address', 'place', 'city', 'state', 'country', 'visitor_image'];
                $.each(fields, function(idx, fieldName) {
                    var el = $('#' + fieldName);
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

            // 1. CREATE VISITOR (AJAX WITH FILE UPLOAD)
            $('#createVisitorForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateCreateForm()) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Registered!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            $('#createVisitorForm')[0].reset();
                            $('#createVisitorModal').modal('hide');
                            loadVisitors();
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
                        submitBtn.prop('disabled', false).html('<i class="bi bi-check-circle me-1"></i> Register Visitor');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred. Please verify form details and file size.'
                        });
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
                $('#view_email').text(btn.data('email') || 'None');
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

                $('#editVisitorForm').find('.is-invalid').removeClass('is-invalid');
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

            // Client-Side Validation for EDIT
            function validateEditForm() {
                var isValid = true;
                $('#editVisitorForm').find('.is-invalid').removeClass('is-invalid');

                var fields = ['edit_visitor_name', 'edit_visitor_mobile', 'edit_age', 'edit_pincode', 'edit_address', 'edit_place', 'edit_city', 'edit_state', 'edit_country'];
                $.each(fields, function(idx, fieldId) {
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

            // 4. UPDATE VISITOR AJAX SUBMISSION
            $('#editVisitorForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateEditForm()) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Saved!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadVisitors();
                            $('#editVisitorModal').modal('hide');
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
                            text: 'Failed to save changes. Please try again.'
                        });
                    }
                });
            });

            // 5. DIRECT DELETE ACTION WITH SWEETALERT2 CONFIRMATION
            $('#visitorsTable').on('click', '.delete-btn', function() {
                var btn = $(this);
                var id = btn.data('id');
                var name = btn.data('name');
                var mr = btn.data('mr');

                Swal.fire({
                    title: 'Delete Visitor?',
                    html: `Are you sure you want to permanently delete the visitor record for <strong>${name}</strong> (MR: ${mr})?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('hosipital_visitors_delete') ?>',
                            type: 'POST',
                            data: { id: id },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: response.message,
                                        timer: 1500,
                                        showConfirmButton: false
                                    });
                                    loadVisitors();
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
                                    text: 'Failed to delete visitor record. Please try again.'
                                });
                            }
                        });
                    }
                });
            });

            // 6. AUTO-FILL ADDRESS VIA PINCODE API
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

            // Clear creation form invalid states when modal closes
            $('#createVisitorModal').on('hidden.bs.modal', function() {
                $('#createVisitorForm').find('.is-invalid').removeClass('is-invalid');
                $('#createVisitorForm')[0].reset();
                $('#pincode_error').addClass('d-none');
            });
        });
    </script>
</body>

</html>
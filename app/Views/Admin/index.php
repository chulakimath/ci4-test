<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?= $this->include('Layout/header') ?>
    <!-- Bootstrap Icons CDN for action buttons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .main-card {
            border: none;
            border-radius: 12px;
            background-color: #fff;
            margin-bottom: 20px;
        }

        .modal-content {
            border: none;
            border-radius: 16px;
        }

        .table th {
            font-weight: 600;
            background-color: #f8fafc;
            color: #475569;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar & Sidebar -->
    <?= $this->include('Layout/admin_header') ?>
    <?= $this->include('Layout/admin_sidebar') ?>

    <main id="main" class="main">
        <div class="container my-4">
            <!-- Header row -->
            <div class="row mb-4 align-items-center">
                <div class="col d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fw-bold">Users Management</h2>
                    <button type="button" class="btn btn-primary rounded-3 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createUserModal">
                        <i class="bi bi-person-plus-fill me-2"></i>Add New User
                    </button>
                </div>
            </div>

            <div class="row">
                <!-- Users List (DataTable) -->
                <div class="col-12">
                    <div class="card main-card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title mb-0 fw-bold text-secondary">Registered Users</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="usersTable" class="table table-hover table-striped table-bordered w-100" style="font-size: 0.95rem;">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Department</th>
                                            <th>Role</th>
                                            <th style="width: 160px;">Actions</th>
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

    <!-- Modal: Create User -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary" id="createUserModalLabel">
                        <i class="bi bi-person-plus-fill me-2"></i>Create New User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createUserForm" novalidate>
                    <div class="modal-body pt-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="Full Name" required>
                                    <label for="name">Full Name</label>
                                    <div class="invalid-feedback">Please enter a valid full name.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="email" name="email" placeholder="Username" required>
                                    <label for="email">Username</label>
                                    <div class="invalid-feedback">Please enter your username.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="age" name="age" placeholder="Age" required>
                                    <label for="age">Age</label>
                                    <div class="invalid-feedback">Please enter a valid age (positive integer).</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Password" required>
                                    <label for="password">Password</label>
                                    <div class="invalid-feedback">Password must be at least 6 characters.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="role_id" name="role_id" required>
                                        <option value="" selected disabled>Select Role</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="role_id">Role</label>
                                    <div class="invalid-feedback">Please select a role.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="department_id" name="department_id" required>
                                        <option value="" selected disabled>Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="department_id">Department</label>
                                    <div class="invalid-feedback">Please select a department.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createSubmitBtn" class="btn btn-primary rounded-3 px-4">
                            <i class="bi bi-person-plus me-1"></i> Create User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: View User Details -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-info" id="viewUserModalLabel">
                        <i class="bi bi-info-circle-fill me-2"></i>User Information Details
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <table class="table table-bordered table-striped mb-0 rounded-3 overflow-hidden">
                        <tr>
                            <th style="width: 35%;" class="table-light">Full Name</th>
                            <td id="view_name" class="fw-semibold"></td>
                        </tr>
                        <tr>
                            <th class="table-light">User name</th>
                            <td id="view_email"></td>
                        </tr>
                        <tr>
                            <th class="table-light">Age</th>
                            <td id="view_age"></td>
                        </tr>
                        <tr>
                            <th class="table-light">Role</th>
                            <td id="view_role"></td>
                        </tr>
                        <tr>
                            <th class="table-light">Departments</th>
                            <td id="view_departments"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Edit User -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning" id="editUserModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit User Information
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserForm" novalidate>
                    <div class="modal-body pt-3">
                        <input type="hidden" id="edit_user_id" name="id">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_name" name="name" placeholder="Full Name" required>
                                    <label for="edit_name">Full Name</label>
                                    <div class="invalid-feedback">Please enter a valid full name.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control rounded-3" id="edit_email" name="email" placeholder="Username" required>
                                    <label for="edit_email">Username</label>
                                    <div class="invalid-feedback">Please enter your username.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="number" class="form-control rounded-3" id="edit_age" name="age" placeholder="Age" required>
                                    <label for="edit_age">Age</label>
                                    <div class="invalid-feedback">Please enter a valid age (positive integer).</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control rounded-3" id="edit_password" name="password" placeholder="Leave blank to keep current password">
                                    <label for="edit_password">Password</label>
                                    <div class="invalid-feedback">Password must be at least 6 characters.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="edit_role_id" name="role_id" required>
                                        <option value="" disabled>Select Role</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="edit_role_id">Role</label>
                                    <div class="invalid-feedback">Please select a role.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select rounded-3" id="edit_department_id" name="department_id" required>
                                        <option value="" disabled>Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <label for="edit_department_id">Department</label>
                                    <div class="invalid-feedback">Please select a department.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="editSubmitBtn" class="btn btn-warning rounded-3 px-4 text-white">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Operations -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    <script>
        $(document).ready(function() {
            // SweetAlert Toast Mixin
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            // Initialize jQuery DataTable
            var usersTable = $('#usersTable').DataTable({
                "columnDefs": [{
                        "orderable": false,
                        "targets": 3
                    } // disable sorting on action buttons column
                ]
            });

            // Fetch and load users list
            function loadUsers() {
                $.ajax({
                    url: '<?= base_url('users') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(users) {
                        usersTable.clear();
                        $.each(users, function(index, user) {
                            var deptList = user.department_names ? user.department_names.split(',').join(', ') : '<span class="text-muted">None</span>';

                            var actionHtml = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-info btn-sm view-btn" 
                                            data-name="${user.name}" 
                                            data-email="${user.email}" 
                                            data-age="${user.age}" 
                                            data-role-name="${user.role_name || ''}" 
                                            data-departments="${deptList}" 
                                            title="View Details">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <button class="btn btn-warning btn-sm edit-btn" 
                                            data-id="${user.id}" 
                                            data-name="${user.name}" 
                                            data-email="${user.email}" 
                                            data-age="${user.age}" 
                                            data-role-id="${user.role_id}" 
                                            data-departments="${user.department_ids || ''}" 
                                            title="Edit User">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            data-id="${user.id}" 
                                            title="Delete User">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </div>
                            `;

                            usersTable.row.add([
                                user.name,
                                deptList,
                                user.role_name || '<span class="text-muted">None</span>',
                                actionHtml
                            ]);
                        });
                        usersTable.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load users data: " + error);
                    }
                });
            }

            // Initial data load
            loadUsers();

            // Frontend UI Validation Function
            function validateUserForm(formId) {
                var isValid = true;
                var form = $(formId);

                // Reset previous invalid states
                form.find('.is-invalid').removeClass('is-invalid');

                // Name check
                var nameInput = form.find('[name="name"]');
                if ($.trim(nameInput.val()) === '') {
                    nameInput.addClass('is-invalid');
                    isValid = false;
                }

                // Username check
                var emailInput = form.find('[name="email"]');
                if ($.trim(emailInput.val()) === '') {
                    emailInput.addClass('is-invalid');
                    isValid = false;
                }

                // Age check
                var ageInput = form.find('[name="age"]');
                var ageVal = parseInt(ageInput.val(), 10);
                if (isNaN(ageVal) || ageVal <= 0) {
                    ageInput.addClass('is-invalid');
                    isValid = false;
                }

                // Password check
                var passwordInput = form.find('[name="password"]');
                if (formId === '#createUserForm') {
                    if ($.trim(passwordInput.val()).length < 6) {
                        passwordInput.addClass('is-invalid');
                        isValid = false;
                    }
                } else {
                    var pwdVal = $.trim(passwordInput.val());
                    if (pwdVal !== '' && pwdVal.length < 6) {
                        passwordInput.addClass('is-invalid');
                        isValid = false;
                    }
                }

                // Role check
                var roleInput = form.find('[name="role_id"]');
                if (roleInput.val() === '' || roleInput.val() === null) {
                    roleInput.addClass('is-invalid');
                    isValid = false;
                }

                // Department check
                var deptInput = form.find('[name="department_id"]');
                if (deptInput.val() === '' || deptInput.val() === null) {
                    deptInput.addClass('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please correct the highlighted fields.'
                    });
                }

                return isValid;
            }

            // 1. CREATE USER AJAX FORM SUBMISSION
            $('#createUserForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateUserForm('#createUserForm')) {
                    return;
                }

                var submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Creating...');

                $.ajax({
                    url: '<?= base_url('user_create') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-person-plus me-1"></i> Create User');

                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#createUserForm')[0].reset();
                            $('#createUserModal').modal('hide');
                            loadUsers();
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
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-person-plus me-1"></i> Create User');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred. Please try again.'
                        });
                    }
                });
            });

            // 3. EYE ICON CLICK - VIEW DETAILS
            $('#usersTable').on('click', '.view-btn', function() {
                var btn = $(this);

                $('#view_name').text(btn.data('name'));
                $('#view_email').text(btn.data('email'));
                $('#view_age').text(btn.data('age'));
                $('#view_role').text(btn.data('role-name') || 'None');
                $('#view_departments').text(btn.data('departments') || 'None');

                $('#viewUserModal').modal('show');
            });

            // 4. EDIT ICON CLICK - OPEN EDIT FORM
            $('#usersTable').on('click', '.edit-btn', function() {
                var btn = $(this);

                // Clear previous validation states and password
                $('#editUserForm').find('.is-invalid').removeClass('is-invalid');
                $('#edit_password').val('');

                // Fill simple text/number details
                $('#edit_user_id').val(btn.data('id'));
                $('#edit_name').val(btn.data('name'));
                $('#edit_email').val(btn.data('email'));
                $('#edit_age').val(btn.data('age'));
                $('#edit_role_id').val(btn.data('role-id'));

                // Set department select element
                var deptIdsStr = btn.attr('data-departments');
                var selectedDeptIds = deptIdsStr ? deptIdsStr.split(',') : [];
                var deptId = selectedDeptIds.length > 0 ? selectedDeptIds[0] : '';
                $('#edit_department_id').val(deptId);

                $('#editUserModal').modal('show');
            });

            // 5. UPDATE USER AJAX FORM SUBMISSION
            $('#editUserForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateUserForm('#editUserForm')) {
                    return;
                }

                var submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                $.ajax({
                    url: '<?= base_url('user_update') ?>',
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
                            loadUsers();
                            $('#editUserModal').modal('hide');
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
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).text('Save Changes');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to update user. Please try again.'
                        });
                    }
                });
            });

            // 6. DELETE USER CLICK EVENT
            $('#usersTable').on('click', '.delete-btn', function() {
                var userId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this user?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('user_delete') ?>',
                            type: 'POST',
                            data: {
                                id: userId
                            },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success') {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Deleted!',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                    loadUsers();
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
                                    text: 'Failed to delete user. Please try again.'
                                });
                            }
                        });
                    }
                });
            });

            // Clear creation form invalid states when modal closes
            $('#createUserModal').on('hidden.bs.modal', function() {
                $('#createUserForm').find('.is-invalid').removeClass('is-invalid');
                $('#createUserForm')[0].reset();
            });
        });
    </script>
</body>

</html>
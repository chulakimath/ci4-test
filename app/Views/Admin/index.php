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
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            background-color: #fff;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <?= $this->include('Layout/navbar') ?>

    <div class="container my-4">
        <!-- Header row -->
        <div class="row mb-4 align-items-center">
            <div class="col">
                <h2>Users Management</h2>
            </div>
            <!-- Departments are now managed on a dedicated page -->
        </div>

        <div class="row">
            <!-- Left Column: Create User Form -->
            <div class="col-lg-12 col-md-12">
                <div class="card main-card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">Create New User</h5>
                    </div>
                    <div class="card-body p-3">
                        <div id="createAlertContainer" class="alert d-none" role="alert"></div>

                        <form id="createUserForm" novalidate>
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control form-control-sm" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-sm" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="age" class="form-label">Age</label>
                                <input type="number" class="form-control form-control-sm" id="age" name="age" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control form-control-sm" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="role_id" class="form-label">Role</label>
                                <select class="form-select form-select-sm" id="role_id" name="role_id" required>
                                    <option value="">Select Role</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select form-select-sm" id="department_id" name="department_id" required>
                                    <option value="">Select Department</option>
                                    <?php foreach ($departments as $dept): ?>
                                        <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" id="createSubmitBtn" class="btn btn-primary btn-sm w-100 mt-2">
                                <i class="bi bi-person-plus me-1"></i> Create User
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Users List (DataTable) -->
            <div class="col-lg-12 col-md-12">
                <div class="card main-card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">Registered Users</h5>
                    </div>
                    <div class="card-body p-3">
                        <div id="generalAlertContainer" class="alert d-none" role="alert"></div>

                        <div class="table-responsive">
                            <table id="usersTable" class="table table-striped table-bordered w-100" style="font-size: 0.9rem;">
                                <thead>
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

    <!-- Dedicated departments page handles department CRUD -->

    <!-- Modal: View User Details -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-labelledby="viewUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="viewUserModalLabel">User Information Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered table-striped mb-0">
                        <tr>
                            <th style="width: 35%;">Full Name</th>
                            <td id="view_name"></td>
                        </tr>
                        <tr>
                            <th>Email Address</th>
                            <td id="view_email"></td>
                        </tr>
                        <tr>
                            <th>Age</th>
                            <td id="view_age"></td>
                        </tr>
                        <tr>
                            <th>Role</th>
                            <td id="view_role"></td>
                        </tr>
                        <tr>
                            <th>Departments</th>
                            <td id="view_departments"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Edit User -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editUserModalLabel">Edit User Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editUserForm" novalidate>
                    <div class="modal-body">
                        <div id="editAlertContainer" class="alert d-none" role="alert"></div>
                        <input type="hidden" id="edit_user_id" name="id">

                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="edit_email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_age" class="form-label">Age</label>
                            <input type="number" class="form-control" id="edit_age" name="age" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Leave blank to keep current password">
                        </div>
                        <div class="mb-3">
                            <label for="edit_role_id" class="form-label">Role</label>
                            <select class="form-select" id="edit_role_id" name="role_id" required>
                                <option value="">Select Role</option>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id'] ?>"><?= $role['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="edit_department_id" class="form-label">Department</label>
                            <select class="form-select" id="edit_department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= $dept['id'] ?>"><?= $dept['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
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

    <!-- Script Operations -->
    <script>
        $(document).ready(function() {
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

            // 1. CREATE USER AJAX FORM SUBMISSION
            $('#createUserForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#createAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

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
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            $('#createUserForm')[0].reset();
                            loadUsers();

                            // Hide alert after 3 seconds
                            setTimeout(function() {
                                alertContainer.addClass('d-none');
                            }, 3000);
                        } else if (response.status === 'validation_error') {
                            var errorHtml = '<ul class="mb-0 ps-3">';
                            $.each(response.errors, function(key, val) {
                                errorHtml += '<li>' + val + '</li>';
                            });
                            errorHtml += '</ul>';
                            alertContainer.addClass('alert-danger').removeClass('d-none').html(errorHtml);
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-person-plus me-1"></i> Create User');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An unexpected error occurred. Please try again.');
                    }
                });
            });

            // Add Department is managed in its dedicated page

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

                // Clear any previous edit alerts and passwords
                $('#editAlertContainer').addClass('d-none').html('');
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

                var userId = $('#edit_user_id').val();
                var alertContainer = $('#editAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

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
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadUsers();

                            // Close modal after 1.2 seconds
                            setTimeout(function() {
                                $('#editUserModal').modal('hide');
                                alertContainer.addClass('d-none');
                            }, 1200);
                        } else if (response.status === 'validation_error') {
                            var errorHtml = '<ul class="mb-0 ps-3">';
                            $.each(response.errors, function(key, val) {
                                errorHtml += '<li>' + val + '</li>';
                            });
                            errorHtml += '</ul>';
                            alertContainer.addClass('alert-danger').removeClass('d-none').html(errorHtml);
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).text('Save Changes');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('Failed to update user. Please try again.');
                    }
                });
            });

            // 6. DELETE USER CLICK EVENT
            $('#usersTable').on('click', '.delete-btn', function() {
                var userId = $(this).data('id');
                var generalAlert = $('#generalAlertContainer');
                generalAlert.addClass('d-none').removeClass('alert-danger alert-success').text('');

                if (confirm("Are you sure you want to delete this user?")) {
                    $.ajax({
                        url: '<?= base_url('user_delete') ?>',
                        type: 'POST',
                        data: {
                            id: userId
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                generalAlert.addClass('alert-success').removeClass('d-none').text(response.message);
                                loadUsers();

                                // Hide alert after 3 seconds
                                setTimeout(function() {
                                    generalAlert.addClass('d-none');
                                }, 3000);
                            } else {
                                generalAlert.addClass('alert-danger').removeClass('d-none').text(response.message);
                            }
                        },
                        error: function() {
                            generalAlert.addClass('alert-danger').removeClass('d-none').text('Failed to delete user. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>
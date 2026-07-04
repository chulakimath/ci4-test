<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments Management</title>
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
    <!-- Shared Navigation Navbar -->
    <?= $this->include('Layout/navbar') ?>

    <div class="container my-4">
        <!-- Page Title -->
        <div class="row mb-4">
            <div class="col">
                <h2>Departments Administration</h2>
            </div>
        </div>

        <div class="row">
            <!-- Left Column: Add Department Form -->
            <div class="col-lg-4 col-md-5">
                <div class="card main-card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">Create New Department</h5>
                    </div>
                    <div class="card-body p-3">
                        <div id="createAlertContainer" class="alert d-none" role="alert"></div>

                        <form id="createDepartmentForm" novalidate>
                            <div class="mb-3">
                                <label for="name" class="form-label">Department Name</label>
                                <input type="text" class="form-control form-control-sm" id="name" name="name" placeholder="e.g. HR, Sales, Finance" required>
                            </div>
                            <button type="submit" id="createSubmitBtn" class="btn btn-success btn-sm w-100 mt-2">
                                <i class="bi bi-plus-circle me-1"></i> Save Department
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Departments List (DataTable) -->
            <div class="col-lg-8 col-md-7">
                <div class="card main-card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">Existing Departments</h5>
                    </div>
                    <div class="card-body p-3">
                        <div id="generalAlertContainer" class="alert d-none" role="alert"></div>

                        <div class="table-responsive">
                            <table id="departmentsTable" class="table table-striped table-bordered w-100" style="font-size: 0.9rem;">
                                <thead>
                                    <tr>
                                        <th style="width: 80px;">ID</th>
                                        <th>Name</th>
                                        <th style="width: 130px;">Actions</th>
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

    <!-- Modal: Edit Department -->
    <div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="editDepartmentModalLabel">Edit Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editDepartmentForm" novalidate>
                    <div class="modal-body">
                        <div id="editAlertContainer" class="alert d-none" role="alert"></div>
                        <input type="hidden" id="edit_dept_id" name="id">
                        
                        <div class="mb-3">
                            <label for="edit_dept_name" class="form-label">Department Name</label>
                            <input type="text" class="form-control" id="edit_dept_name" name="name" required>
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
            var departmentsTable = $('#departmentsTable').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": 2 } // disable sorting on action buttons column
                ]
            });

            // Fetch and load departments
            function loadDepartments() {
                $.ajax({
                    url: '<?= base_url('departments_list') ?>',
                    type: 'GET',
                    dataType: 'json',
                    success: function(departments) {
                        departmentsTable.clear();
                        $.each(departments, function(index, dept) {
                            var actionHtml = `
                                <div class="btn-group" role="group">
                                    <button class="btn btn-warning btn-sm edit-btn" 
                                            data-id="${dept.id}" 
                                            data-name="${dept.name}" 
                                            title="Edit Department">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-sm delete-btn" 
                                            data-id="${dept.id}" 
                                            title="Delete Department">
                                        <i class="bi bi-trash-fill"></i> Delete
                                    </button>
                                </div>
                            `;
                            
                            departmentsTable.row.add([
                                dept.id,
                                dept.name,
                                actionHtml
                            ]);
                        });
                        departmentsTable.draw();
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to load departments data: " + error);
                    }
                });
            }

            // Initial data load
            loadDepartments();

            // 1. CREATE DEPARTMENT AJAX FORM SUBMISSION
            $('#createDepartmentForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#createAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').text('');

                var submitBtn = $('#createSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                $.ajax({
                    url: '<?= base_url('department_create') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Save Department');
                        
                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            $('#createDepartmentForm')[0].reset();
                            loadDepartments();
                            
                            setTimeout(function() {
                                alertContainer.addClass('d-none');
                            }, 3000);
                        } else {
                            alertContainer.addClass('alert-danger').removeClass('d-none').text(response.message);
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Save Department');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An unexpected error occurred. Please try again.');
                    }
                });
            });

            // 2. EDIT BUTTON CLICK - OPEN EDIT FORM
            $('#departmentsTable').on('click', '.edit-btn', function() {
                var btn = $(this);
                
                $('#editAlertContainer').addClass('d-none').html('');
                $('#edit_dept_id').val(btn.data('id'));
                $('#edit_dept_name').val(btn.data('name'));

                $('#editDepartmentModal').modal('show');
            });

            // 3. UPDATE DEPARTMENT AJAX FORM SUBMISSION
            $('#editDepartmentForm').on('submit', function(e) {
                e.preventDefault();

                var alertContainer = $('#editAlertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').text('');

                var submitBtn = $('#editSubmitBtn');
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status"></span>Saving...');

                $.ajax({
                    url: '<?= base_url('department_update') ?>',
                    type: 'POST',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        submitBtn.prop('disabled', false).text('Save Changes');

                        if (response.status === 'success') {
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            loadDepartments();
                            
                            setTimeout(function() {
                                $('#editDepartmentModal').modal('hide');
                                alertContainer.addClass('d-none');
                            }, 1200);
                        } else {
                            alertContainer.addClass('alert-danger').removeClass('d-none').text(response.message);
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).text('Save Changes');
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('Failed to update department. Please try again.');
                    }
                });
            });

            // 4. DELETE DEPARTMENT CLICK EVENT
            $('#departmentsTable').on('click', '.delete-btn', function() {
                var deptId = $(this).data('id');
                var generalAlert = $('#generalAlertContainer');
                generalAlert.addClass('d-none').removeClass('alert-danger alert-success').text('');

                if (confirm("Are you sure you want to delete this department? Warning: Users linked to this department will lose their department linkage.")) {
                    $.ajax({
                        url: '<?= base_url('department_delete') ?>',
                        type: 'POST',
                        data: {
                            id: deptId
                        },
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                generalAlert.addClass('alert-success').removeClass('d-none').text(response.message);
                                loadDepartments();
                                
                                setTimeout(function() {
                                    generalAlert.addClass('d-none');
                                }, 3000);
                            } else {
                                generalAlert.addClass('alert-danger').removeClass('d-none').text(response.message);
                            }
                        },
                        error: function() {
                            generalAlert.addClass('alert-danger').removeClass('d-none').text('Failed to delete department. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
</body>

</html>

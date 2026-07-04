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
    <!-- Shared Navigation Navbar & Sidebar -->
    <?= $this->include('Layout/admin_header') ?>
    <?= $this->include('Layout/admin_sidebar') ?>

    <main id="main" class="main">
        <div class="container my-4">
            <!-- Page Title Row -->
            <div class="row mb-4 align-items-center">
                <div class="col d-flex justify-content-between align-items-center">
                    <h2 class="mb-0 fw-bold">Departments Administration</h2>
                    <button type="button" class="btn btn-success rounded-3 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#createDepartmentModal">
                        <i class="bi bi-plus-circle-fill me-2"></i>Add New Department
                    </button>
                </div>
            </div>

            <div class="row">
                <!-- Departments List (DataTable) -->
                <div class="col-12">
                    <div class="card main-card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="card-title mb-0 fw-bold text-secondary">Existing Departments</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="departmentsTable" class="table table-hover table-striped table-bordered w-100" style="font-size: 0.95rem;">
                                    <thead class="table-light">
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
    </main>

    <!-- Modal: Create Department -->
    <div class="modal fade" id="createDepartmentModal" tabindex="-1" aria-labelledby="createDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-success" id="createDepartmentModalLabel">
                        <i class="bi bi-plus-circle-fill me-2"></i>Create New Department
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createDepartmentForm" novalidate>
                    <div class="modal-body pt-3">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="name" name="name" placeholder="e.g. HR, Sales, Finance" required>
                            <label for="name">Department Name</label>
                            <div class="invalid-feedback">Please enter a valid department name.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="createSubmitBtn" class="btn btn-success rounded-3 px-4">
                            <i class="bi bi-plus-circle me-1"></i> Save Department
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal: Edit Department -->
    <div class="modal fade" id="editDepartmentModal" tabindex="-1" aria-labelledby="editDepartmentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content shadow-lg border-0 rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning" id="editDepartmentModalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Department
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editDepartmentForm" novalidate>
                    <div class="modal-body pt-3">
                        <input type="hidden" id="edit_dept_id" name="id">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control rounded-3" id="edit_dept_name" name="name" placeholder="Department Name" required>
                            <label for="edit_dept_name">Department Name</label>
                            <div class="invalid-feedback">Please enter a valid department name.</div>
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

            // Frontend UI Validation function
            function validateDepartmentForm(formId) {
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

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please enter a department name.'
                    });
                }

                return isValid;
            }

            // 1. CREATE DEPARTMENT AJAX FORM SUBMISSION
            $('#createDepartmentForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateDepartmentForm('#createDepartmentForm')) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            $('#createDepartmentForm')[0].reset();
                            $('#createDepartmentModal').modal('hide');
                            loadDepartments();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });
                        }
                    },
                    error: function() {
                        submitBtn.prop('disabled', false).html('<i class="bi bi-plus-circle me-1"></i> Save Department');
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred. Please try again.'
                        });
                    }
                });
            });

            // 2. EDIT BUTTON CLICK - OPEN EDIT FORM
            $('#departmentsTable').on('click', '.edit-btn', function() {
                var btn = $(this);
                
                $('#editDepartmentForm').find('.is-invalid').removeClass('is-invalid');
                $('#edit_dept_id').val(btn.data('id'));
                $('#edit_dept_name').val(btn.data('name'));

                $('#editDepartmentModal').modal('show');
            });

            // 3. UPDATE DEPARTMENT AJAX FORM SUBMISSION
            $('#editDepartmentForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateDepartmentForm('#editDepartmentForm')) {
                    return;
                }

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
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: response.message,
                                timer: 1500,
                                showConfirmButton: false
                            });
                            loadDepartments();
                            $('#editDepartmentModal').modal('hide');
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
                            text: 'Failed to update department. Please try again.'
                        });
                    }
                });
            });

            // 4. DELETE DEPARTMENT CLICK EVENT
            $('#departmentsTable').on('click', '.delete-btn', function() {
                var deptId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this department? Warning: Users linked to this department will lose their department linkage.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '<?= base_url('department_delete') ?>',
                            type: 'POST',
                            data: {
                                id: deptId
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
                                    loadDepartments();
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
                                    text: 'Failed to delete department. Please try again.'
                                });
                            }
                        });
                    }
                });
            });
            
            // Clear creation form invalid states when modal closes
            $('#createDepartmentModal').on('hidden.bs.modal', function () {
                $('#createDepartmentForm').find('.is-invalid').removeClass('is-invalid');
                $('#createDepartmentForm')[0].reset();
            });
        });
    </script>
</body>

</html>

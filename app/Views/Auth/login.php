<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <?= $this->include('Layout/header') ?>
    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Sign In</h3>

                        <div id="alertContainer" class="alert d-none" role="alert"></div>

                        <form id="loginForm" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                            </div>

                            <button type="submit" id="submitBtn" class="btn btn-primary w-100 mt-2">
                                Sign In
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                // Clear previous alerts and reset alert container
                var alertContainer = $('#alertContainer');
                alertContainer.addClass('d-none').removeClass('alert-danger alert-success').html('');

                // Disable form elements to prevent double submission
                var submitBtn = $('#submitBtn');
                var formInputs = $('#loginForm input, #loginForm button');

                var originalBtnText = submitBtn.text();
                submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...');
                formInputs.prop('disabled', true);

                // Collect form data
                var formData = {
                    email: $('#email').val(),
                    password: $('#password').val()
                };

                // Send AJAX request
                $.ajax({
                    url: '/login',
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            // Show success message and redirect
                            alertContainer.addClass('alert-success').removeClass('d-none').text(response.message);
                            setTimeout(function() {
                                window.location.href = response.redirect;
                            }, 1200);
                        } else if (response.status === 'validation_error') {
                            // Format and display validation errors
                            var errorHtml = '<ul class="mb-0 ps-3">';
                            $.each(response.errors, function(key, val) {
                                errorHtml += '<li>' + val + '</li>';
                            });
                            errorHtml += '</ul>';

                            alertContainer.addClass('alert-danger').removeClass('d-none').html(errorHtml);

                            // Re-enable form
                            submitBtn.text(originalBtnText);
                            formInputs.prop('disabled', false);
                        } else {
                            // Show general error message
                            alertContainer.addClass('alert-danger').removeClass('d-none').text(response.message);

                            // Re-enable form
                            submitBtn.text(originalBtnText);
                            formInputs.prop('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        alertContainer.addClass('alert-danger').removeClass('d-none').text('An unexpected error occurred. Please try again.');

                        // Re-enable form
                        submitBtn.text(originalBtnText);
                        formInputs.prop('disabled', false);
                    }
                });
            });
        });
    </script>
</body>

</html>
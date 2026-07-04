<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <?= $this->include('Layout/header') ?>
    <style>
        body {
            background-color: #f6f9ff;
            font-family: "Open Sans", sans-serif;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0px 0 30px rgba(1, 41, 112, 0.1);
            background-color: #ffffff;
        }

        .logo-text {
            font-family: "Poppins", sans-serif;
            font-weight: 700;
            color: #012970;
            font-size: 28px;
            letter-spacing: 0.5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-md-5 col-lg-4">

                <!-- Logo -->
                <div class="text-center mb-4">
                    <span class="logo-text">Welcome To HMS</span>
                </div>

                <div class="card login-card p-2">
                    <div class="card-body p-4">
                        <h5 class="card-title text-center pb-0 fs-4 fw-bold text-dark mb-4">Login to Your Account</h5>

                        <form id="loginForm" novalidate>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control rounded-3" id="username" name="username" placeholder="Username" required>
                                <label for="username">Username</label>
                                <div class="invalid-feedback">Please enter your username.</div>
                            </div>

                            <div class="form-floating mb-3">
                                <input type="password" class="form-control rounded-3" id="password" name="password" placeholder="Password" required>
                                <label for="password">Password</label>
                                <div class="invalid-feedback">Please enter your password.</div>
                            </div>

                            <button type="submit" id="submitBtn" class="btn btn-primary w-100 mt-2 py-2.5 rounded-3 fw-semibold">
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
            // SweetAlert Toast Mixin
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            // Form validation function
            function validateLoginForm() {
                var isValid = true;
                $('#loginForm').find('.is-invalid').removeClass('is-invalid');

                var usernameInput = $('#username');
                if ($.trim(usernameInput.val()) === '') {
                    usernameInput.addClass('is-invalid');
                    isValid = false;
                }

                var passwordInput = $('#password');
                if ($.trim(passwordInput.val()) === '') {
                    passwordInput.addClass('is-invalid');
                    isValid = false;
                }

                if (!isValid) {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please enter both username and password.'
                    });
                }

                return isValid;
            }

            $('#loginForm').on('submit', function(e) {
                e.preventDefault();

                if (!validateLoginForm()) {
                    return;
                }

                // Disable form elements to prevent double submission
                var submitBtn = $('#submitBtn');
                var formInputs = $('#loginForm input, #loginForm button');

                var originalBtnText = submitBtn.text();
                submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Signing in...');
                formInputs.prop('disabled', true);

                // Collect form data
                var formData = {
                    username: $('#username').val(),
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
                            Swal.fire({
                                icon: 'success',
                                title: 'Welcome!',
                                text: response.message,
                                timer: 1200,
                                showConfirmButton: false
                            });
                            setTimeout(function() {
                                window.location.href = response.redirect;
                            }, 1200);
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

                            // Re-enable form
                            submitBtn.text(originalBtnText);
                            formInputs.prop('disabled', false);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Authentication Failed',
                                text: response.message
                            });

                            // Re-enable form
                            submitBtn.text(originalBtnText);
                            formInputs.prop('disabled', false);
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An unexpected error occurred. Please try again.'
                        });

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
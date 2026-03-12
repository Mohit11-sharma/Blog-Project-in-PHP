<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];

unset($_SESSION['errors']);
unset($_SESSION['old_data']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sign Up</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/material-dashboard.css">
    <style>
    .error {
        color: red;
        font-family: poppins;
        font-size: 14px;
    }
    </style>
</head>

<body class="bg-gray-200">
    <main class="main-content mt-0">
        <div class="page-header align-items-center min-vh-100">
            <span class="mask bg-gradient-dark opacity-6"></span>

            <div class="container my-auto">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-8 col-12">

                        <!-- Card -->
                        <div class="card shadow-lg">
                            <div class="card-header bg-gradient-dark text-center py-3 border-radius-lg">
                                <h4 class="text-white fw-bold mb-0">Create Your Account</h4>
                            </div>

                            <div class="card-body p-4">
                                <form role="form" class="text-start" action="signback.php" method="POST">

                                    <!-- Row start -->
                                    <div class="row g-3">

                                        <div class="col-md-6">
                                            <label for="name" class="form-label fw-bold">Name:</label>
                                            <input type="text" id="name" class="form-control" name="name"
                                                placeholder="Enter your name"
                                                value="<?php echo ($old_data['name'] ?? ''); ?>" required>
                                            <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="email" class="form-label fw-bold">Email:</label>
                                            <input type="email" id="email" class="form-control" name="email"
                                                placeholder="Enter your email"
                                                value="<?php echo ($old_data['email'] ?? ''); ?>" required>
                                            <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="contact" class="form-label fw-bold">Contact No:</label>
                                            <input type="tel" id="contact" class="form-control" name="contact"
                                                placeholder="Enter your contact no."
                                                value="<?php echo ($old_data['contact'] ?? ''); ?>" required>
                                            <span class="error"><?php echo $errors['contact'] ?? ''; ?></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password" class="form-label fw-bold">Password:</label>
                                            <input type="password" id="password" class="form-control" name="password"
                                                placeholder="Enter your password"
                                                value="<?php echo ($old_data['password'] ?? ''); ?>" required>
                                            <span class="error"><?php echo $errors['password'] ?? ''; ?></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label for="confirmpassword" class="form-label fw-bold">Confirm
                                                Password:</label>
                                            <input type="password" id="confirmpassword" class="form-control"
                                                name="confirmpassword" placeholder="Confirm your password"
                                                value="<?php echo ($old_data['confirmpassword'] ?? ''); ?>" required>
                                            <span class="error"><?php echo $errors['confirmpassword'] ?? ''; ?></span>
                                        </div>



                                    </div>
                                    <!-- Row end -->

                                    <!-- Submit Button -->
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-dark w-100 py-2 mt-4">Sign Up</button>
                                    </div>

                                    <!-- Login Link -->
                                    <p class="mt-3 text-sm text-center">
                                        Already have an account?
                                        <a href="login.php" class="text-primary text-decoration-none fw-bold">Login</a>
                                    </p>

                                </form>
                            </div>
                        </div>
                        <!-- End Card -->

                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
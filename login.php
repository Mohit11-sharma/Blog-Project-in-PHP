<?php
session_start();

$errors   = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? [];
$msg      = $_SESSION['msg'] ?? '';
$success  = $_SESSION['success'] ?? '';
$loginerrors = $_SESSION['loginerrors'] ?? '';

unset($_SESSION['errors']);
unset($_SESSION['old_data']);
unset($_SESSION['msg']);
unset($_SESSION['success']);
// unset($_SESSION['loginerrors']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Login</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/material-dashboard.css">

  <style>
    .error {
      color: red;
      font-family: Poppins;
      font-size: 14px;
    }

    .message-box {
      position: relative;
      margin-top: 30px;
      background: red;
      color: white;
      padding: 15px 30px;
      border-radius: 8px;
      font-family: 'Poppins', sans-serif;
      font-weight: 500;
      text-align: center;
      width: fit-content;
      margin-left: auto;
      margin-right: auto;
    }
  </style>
</head>

<body class="bg-gray-200">
  <main class="main-content mt-0">
    <div class="page-header align-items-center min-vh-100">
      <span class="mask bg-gradient-dark opacity-6"></span>

      <div class="container my-auto">
        <div class="row justify-content-center">
          <div class="col-lg-4 col-md-6 col-12">

            <!-- Card -->
            <div class="card shadow">
              <div class="card-header bg-gradient-dark text-center py-3 border-radius-lg">
                <h4 class="text-white font-weight-bolder mb-0">Login</h4>
              </div>

              <?php
              if ($success != "") {
                echo "<div class='message-box' style='background:green; color:white; padding:10px; text-align:center; border-radius:5px;'>$success</div>";
              }

              if ($msg != "") {
                echo "<div class='message-box' style='background:red; color:white; padding:10px; text-align:center; border-radius:5px;'>$msg</div>";
              }

              if ($loginerrors != "") {
                echo "<div class='message-box' style='background:red; color:white; padding:10px; text-align:center; border-radius:5px;'>$loginerrors</div>";
              }
              unset($_SESSION['loginerrors']);
              
              ?>

              <div class="card-body p-4">
                <form role="form" class="text-start" action="loginback.php" method="POST">

                  <!-- Email Field -->
                  <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email:</label>
                    <input type="email" id="email" class="form-control" name="email"
                           placeholder="Enter your email"
                           value="<?php echo ($old_data['email'] ?? ''); ?>" required>
                    <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                  </div>

                  <!-- Password Field -->
                  <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Password:</label>
                    <input type="password" id="password" class="form-control" name="password"
                           placeholder="Enter your password" required>
                    <span class="error"><?php echo $errors['password'] ?? ''; ?></span>
                  </div>

                  <!-- Submit Button -->
                  <div class="text-center">
                    <button type="submit" class="btn btn-dark w-100 py-2 mt-3">Login</button>
                  </div>

                  <!-- Sign Up Link -->
                  <p class="mt-3 text-sm text-center">
                    Don’t have an account?
                    <a href="sign-up.php" class="text-primary text-decoration-none fw-bold">Sign up</a>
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

  <script>
    setTimeout(() => {
      const msg = document.getElementById("messageBox");
      if (msg) {
        msg.style.opacity = "0";
        setTimeout(() => msg.remove(), 600);
      }
    }, 500); // 3 second ke baad message gayab
  </script>
</body>
</html>

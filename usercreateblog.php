<?php
   session_start();
   if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
   $errors = $_SESSION['errors'] ?? [];
   $old_data = $_SESSION['old_data'] ?? [];
   $msg = $_SESSION['msg'] ?? '';

   unset($_SESSION['errors']);
   unset($_SESSION['old_data']);
   unset($_SESSION['msg']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
    User Profile Page
  </title>
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <!-- Nucleo Icons -->
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <!-- Material Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <!-- CSS Files -->
  <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
 <link rel="stylesheet" href="assets/css/material-dashboard.css">
    <style>
    .error{
      color: red;
      font-family: poppins;
      font-size: 14px;
    }
  </style>
  
</head>

<body class="bg-gray-200">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg blur border-radius-xl top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
          <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="userblogpage.php">
              Blog Project
            </a>
            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
              <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center me-2 active" aria-current="page" href="userblogpage.php">
                    <i class="fa fa-chart-pie opacity-6 text-dark me-1"></i>
                    Blogs 
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="userprofile.php">
                    <i class="fa fa-user opacity-6 text-dark me-1"></i>
                    Profile
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="logout.php">
                    <i class="fas fa-user-circle opacity-6 text-dark me-1"></i>
                    Logout
                  </a>
                </li>
                
            </div>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-100">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container my-auto ">
        <div class="row mt-7">
          <div class="col-lg-4 col-md-8 col-12 mx-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
              <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                  <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">Create Blog</h4>
                  
                </div>
              </div>
              <div class="card-body">

               <form role="form" class="text-start" action="usercreateblogback.php" method="POST" enctype="multipart/form-data">

  <!-- Blog Title -->
  <div class="mb-3">
    <label for="title" class="form-label fw-bold">Title:</label>
    <input type="text" id="title" class="form-control" name="title" placeholder="Enter Blog Title" value="<?php echo $old_data['title'] ?? ''; ?>"required>
    <span class="error text-danger small">
      <?php echo $errors['title'] ?? ''; ?>
    </span>
  </div>

   <!-- Blog Content -->
  <div class="mb-3">
    <label for="blogcontent" class="form-label fw-bold">Blog Content:</label>
    <textarea id="blogcontent" class="form-control" name="blogcontent" rows="5" placeholder="Write your blog content here..." required><?php echo $old_data['blogcontent'] ?? ''; ?></textarea>
    <span class="error text-danger small">
      <?php echo $errors['blogcontent'] ?? ''; ?>
    </span>
  </div>

  <!-- Featured Image -->
  <div class="mb-3">
    <label for="image" class="form-label fw-bold">Featured Image:</label>
    <input type="file" id="image" class="form-control" name="image" accept="image/*" required>
    <span class="error text-danger small">
      <?php echo $errors['image'] ?? ''; ?>
    </span>
  </div>

  <!-- Buttons -->
  <div class="d-flex justify-content-between mt-4">
    <button type="submit" name="publish" class="btn btn-dark px-4 py-2">Publish</button>
    <button type="submit" name="draft" class="btn btn-outline-primary px-4 py-2">Save as Draft</button>
  </div>

</form>

              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- <footer class="footer position-absolute bottom-2 py-2 w-100">
        <div class="container">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-12 col-md-6 my-auto">
              <div class="copyright text-center text-sm text-white text-lg-start">
                © <script>
                  document.write(new Date().getFullYear())
                </script>,
                made with <i class="fa fa-heart" aria-hidden="true"></i> by
                <a href="https://www.creative-tim.com" class="font-weight-bold text-white" target="_blank">Creative Tim</a>
                for a better web.
              </div>
            </div>
            <!-- <div class="col-12 col-md-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="https://www.creative-tim.com" class="nav-link text-white" target="_blank">Creative Tim</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/presentation" class="nav-link text-white" target="_blank">About Us</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/blog" class="nav-link text-white" target="_blank">Blog</a>
                </li>
                <li class="nav-item">
                  <a href="https://www.creative-tim.com/license" class="nav-link pe-0 text-white" target="_blank">License</a>
                </li>
              </ul>
            </div> -->
          </div>
        </div>
      </footer> -->
    </div>
  </main>
  <!--   Core JS Files   -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>
</body>

</html>
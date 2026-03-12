<?php
   session_start();
   if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}
   $errors = $_SESSION['errors'] ?? [];
   $old_data = $_SESSION['old_data'] ?? [];

   unset($_SESSION['errors']);
   unset($_SESSION['old_data']);
   

   

   $user = $_SESSION['user'] ?? null;
  if(!$user){
    header("Location: login.php");
    exit;
    }
    $conn = mysqli_connect("localhost", "root", "", "blogproject");
    

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

$userid = $_SESSION['user']['userid'] ?? null;

// user ki details fetch karo
$query = "SELECT * FROM users WHERE userid = '$userid'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Agar user ki image hai, to wahi dikhao
if (!empty($user['image'])) {
  $preview = $user['image'];
}else{
  $preview = 'assets/defaultimages/image.png';
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>User Admin Page</title>

  <!-- Fonts and Icons -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900" />
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
  <link id="pagestyle" href="../assets/css/material-dashboard.css?v=3.2.0" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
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
  <!-- Navbar -->
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <nav class="navbar navbar-expand-lg blur border-radius-xl top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
          <div class="container-fluid ps-2 pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="admineditprofile.php">
              Blog Project
            </a>
            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation"
              aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </span>
            </button>

            <div class="collapse navbar-collapse" id="navigation">
              <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                  <a class="nav-link d-flex align-items-center me-2 active" href="admindashboard.php">
                    <i class="fa fa-chart-pie opacity-6 text-dark me-1"></i> Dashboard
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link me-2" href="usersdashboard.php">
                    <i class="fa fa-user opacity-6 text-dark me-1"></i> Users
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link me-2" href="adminblogs.php">
                    <i class="fas fa-user-circle opacity-6 text-dark me-1"></i> Blogs
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="adminprofile.php">
                    <i class="fas fa-user-circle opacity-6 text-dark me-1"></i> Profile
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="logout.php">
                    <i class="fas fa-user-circle opacity-6 text-dark me-1"></i> Logout
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
      </div>
    </div>
  </div>
  <!-- End Navbar -->
   

    <main class="main-content  mt-0">
    <div class="page-header align-items-start min-vh-100" >
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container my-auto ">
        <div class="row mt-9 mb-10">
          <div class="col-lg-4 col-md-8 col-12 mx-auto">
            <div class="card z-index-0 fadeIn3 fadeInBottom">
              <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg py-3 pe-1">
                  <h4 class="text-white font-weight-bolder text-center mt-1 mb-0">Edit Your Profile</h4>
                  <!-- <div class="row mt-3">
                    <div class="col-2 text-center ms-auto">
                      <a class="btn btn-link px-3" href="javascript:;">
                        <i class="fa fa-facebook text-white text-lg"></i>
                      </a>
                    </div>
                    <div class="col-2 text-center px-1">
                      <a class="btn btn-link px-3" href="javascript:;">
                        <i class="fa fa-github text-white text-lg"></i>
                      </a>
                    </div>
                    <div class="col-2 text-center me-auto">
                      <a class="btn btn-link px-3" href="javascript:;">
                        <i class="fa fa-google text-white text-lg"></i>
                      </a>
                    </div>
                  </div> -->
                </div>
              </div>
              <div class="card-body">
               <form role="form" class="text-start" action="admineditprofileback.php" method="POST" enctype="multipart/form-data">

                  
                   <!--  current password -->
                  <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Name:</label>
                    <input type="text" id="name" class="form-control" name="name" placeholder="Enter Your Name"  value="<?php echo htmlspecialchars($old_data['name'] ?? $user['name']); ?>"required>
                    <span class="error"><?php echo $errors['name'] ?? ''; ?></span>
                  </div>

                  <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email Address:</label>
                    <input type="email" id="email" class="form-control" name="email" placeholder="Enter Your Number" value="<?php  echo htmlspecialchars($old_data['email'] ?? $user['email']); ?>" required>
                    <span class="error"><?php echo $errors['email'] ?? ''; ?></span>
                  </div>

                  <!-- New password -->
                  <div class="mb-3">
                    <label for="contact" class="form-label fw-bold">Contact No.:</label>
                    <input type="tel" id="contact" class="form-control" name="contact" placeholder="Enter Your Number" value="<?php  echo htmlspecialchars($old_data['contact'] ?? $user['contact']); ?>" required>
                    <span class="error"><?php echo $errors['contact'] ?? ''; ?></span>
                  </div>

                  <!-- <div class="mb-3">
                    <label for="role" class="form-label fw-bold">Role:</label>
                    <input type="text" id="role" class="form-control" name="role"  value="<?php  echo htmlspecialchars($old_data['role'] ?? $user['role']); ?>" required>
                    <span class="error"><?php echo $errors['role'] ?? ''; ?></span>
                  </div> -->

                   <!-- confirm password -->
                  <div class="mb-3">
                    <label for="image" class="form-label fw-bold d-block mb-2">User Image:</label>
                     <div class="border rounded-3 p-0" style="width:140px; height:140px; position:relative;">
                      <img id="preview" src="<?php echo $preview; ?>" alt="User Image" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                    <label for="image"  style="position:absolute; bottom:5px; right:5px; background:rgba(0,0,0,0.6); color:white; border-radius:20px; padding:5px; cursor:pointer;">
                    <i class="bi bi-pencil"></i>
                    </label>
                  </div>

                  <input type="file" id="image" name="image" class="form-control mt-3" accept="image/*" hidden>
                  <span class="error text-danger d-block mt-2"><?php echo $errors['image'] ?? ''; ?></span>
                  </div>

                <!-- Submit Button -->
                  <div class="text-center">
                    <button type="submit" class="btn btn-dark w-100 py-2 mt-3">Update</button>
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


  <!-- Core JS Files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
    }
  </script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>
  <script>
  const imageInput = document.getElementById('image');
  const preview = document.getElementById('preview');

  imageInput.addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
      preview.src = URL.createObjectURL(file); // Show selected image
    }
  });
</script>
</body>

</html>

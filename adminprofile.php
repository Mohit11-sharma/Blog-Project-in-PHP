<?php
session_start();

// agar user logged in nahi hai ya admin nahi hai
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost","root","","blogproject");

// Get admin userid from session
$userid = $_SESSION['user']['userid'];

// Fetch admin data from database
$sql = "SELECT * FROM users WHERE userid = '$userid'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){
    $user = mysqli_fetch_assoc($result);
    $name = $user['name'];
    $email = $user['email'];
    $contact = $user['contact'];
    $role = $user['role'];
    $image = !empty($user['image']) ? $user['image'] : 'assets/defaultimages/image.png';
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
  <link rel="stylesheet" href="assets/css/material-dashboard.css">
  <style>
    .message-box {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background: #4CAF50; /* green */
  color: white;
  padding: 15px 30px;
  border-radius: 8px;
  font-size: 18px;
  font-family: 'Poppins', sans-serif;
  text-align: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  z-index: 9999;
  opacity: 1;
  transition: opacity 0.6s ease;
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
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="adminprofile.php">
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
   

   <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg mt-7">

<div class="container-fluid py-5 d-flex justify-content-center align-items-center" style="min-height: 85vh;">

    <div class="card shadow-lg border-0 text-center" 
         style="max-width: 420px; width: 100%; border-radius: 20px; overflow: hidden;">
         <?php
           if (isset($_SESSION['msg']) && $_SESSION['msg'] != '') {
        ?>
        <div id="messageBox" class="message-box">
        <?php 
           echo $_SESSION['msg']; 
        ?>
        </div>
        <?php
           unset($_SESSION['msg']);
         }
        ?>
      <!-- Header Section -->
      <div class="card-header bg-gradient-dark text-white py-5 position-relative">
        <h4 class="fw-bold mb-4 text-white">My Profile</h4>
        <img src="<?php echo $image; ?>  " 
             class="rounded-circle shadow-sm mb-3"
             width="110" height="110" 
             alt="User Image"
             style="object-fit: cover; border: 4px solid #fff;">
      </div>

      <!-- Body Section -->
      <div class="card-body py-4 px-4" style="background-color: #f9f9f9;">
        <div class="mb-4">
          <p class="mb-1 text-muted small"> Name</p>
          <h6 class="fw-semibold mb-0"><?php echo $name; ?></h6>
        </div>
        <div class="mb-4">
          <p class="mb-1 text-muted small">Email</p>
          <h6 class="fw-semibold mb-0"><?php echo $email; ?></h6>
        </div>
        <div class="mb-4">
          <p class="mb-1 text-muted small">Contact</p>
          <h6 class="fw-semibold mb-0"><?php echo $contact; ?></h6>
        </div>
        <div class="mb-4">
          <p class="mb-1 text-muted small">Role</p>
          <h6 class="fw-semibold mb-0"><?php echo $role; ?></h6>
        </div>

        <!-- Buttons -->
        <div class="d-flex justify-content-center gap-3 mt-3">
          <a href="admineditprofile.php" class="btn btn-dark btn-sm px-4 shadow-sm">Edit Profile</a>
          <a href="adminchangepassword.php" class="btn btn-outline-primary btn-sm px-4 shadow-sm">Change Password</a>
        </div>
      </div>

    </div>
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
    <script>
setTimeout(() => {
  const msg = document.getElementById("messageBox");
  if (msg) {
    msg.style.opacity = "0";
    setTimeout(() => msg.remove(), 600);
  }
}, 1000); 
</script>
</body>

</html>

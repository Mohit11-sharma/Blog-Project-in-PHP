<?php
session_start();
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    // User is not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "blogproject");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get blog id from URL
$blogid = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($blogid == 0) {
    die("Blog ID missing!");
}

// Fetch blog data
$query = "SELECT * FROM blogpage WHERE blogid = '$blogid'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $old_data = mysqli_fetch_assoc($result);
} else {
    die("Blog not found!");
}

// Image check
if(!empty($old_data['image'])){
    $image = $old_data['image'];
} else {
    $image = 'assets/defaultimages/image.png';
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>User Profile Page</title>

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
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="../pages/dashboard.html">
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
                  <a class="nav-link d-flex align-items-center me-2 active" aria-current="page" href="userblogpage.php">
                    <i class="fa fa-chart-pie opacity-6 text-dark me-1"></i> Blogs
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link me-2" href="userprofile.php">
                    <i class="fa fa-user opacity-6 text-dark me-1"></i> Profile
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
     

  <div class="container-fluid py-2">
    <div class="row">
      <div class="col-12">
        <div class="card my-4">

          <!-- Card Header -->
          <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
              <h5 class="text-white text-center text-capitalize mb-0 w-100">User Blog View Page</h5>
            </div>
          </div>

          <!-- Card Body -->
          <div class="card-body px-0 pb-2" style="margin-top: -20px;">
            <div class="page-header min-vh-100">
              <div class="container h-100">
                <div class="row h-100">

                  <!-- Left Image -->
                  <div class="container my-5">
  <div class="row justify-content-center align-items-start">

    <!-- Left Image -->
   <div class="col-12 col-lg-6 d-flex justify-content-center align-items-start mb-3 mb-lg-0">
  <div style="width: 100%; max-width: 400px; border-radius: 20px; border: 2px solid #42424a; overflow: hidden;">
    <img src="<?php echo $image; ?>" 
         alt="Left Image" 
         class="img-fluid" 
         style="width: 100%; height: auto; object-fit: cover; border-radius: 20px;">
  </div>
</div>


    <!-- Right Blog Content -->
    <div class="col-lg-6 d-flex flex-column justify-content-start" style="margin-top: -1.3rem;">
      <!-- Blog Header -->
     <div class="mb-3 text-start">
  <h4 class="fw-bold mt-2">
    <?php echo htmlspecialchars($old_data['title'] ?? $user['title']); ?>
  </h4>

  <small class="text-muted">
    Published on: <?php 
    $modifiedDate = $old_data['modified_date'] ?? $user['modified_date'];
    echo htmlspecialchars(date("d M Y", strtotime($modifiedDate)));
  ?>
  </small><br>

  <small class="text-muted">
    Status: <?php echo htmlspecialchars($old_data['latest_status'] ?? $user['latest_status']); ?>
  </small>
</div>

      <!-- Blog Content -->
      <div style="background-color: #f9f9f9; padding: 20px; border-radius: 10px; overflow-y: auto;">
         <h6 class="fw-bold mt-2"><pre style="font-family: inherit; white-space: pre-wrap;"><?php echo htmlspecialchars($old_data['blogcontent'] ?? $user['blogcontent']); ?></pre></h6>
         

        
      </div>
    </div>
    

  </div>
  
</div>
<div class="mt-3 text-center">
  <a href="userblogpage.php" class="btn btn-outline-dark btn-sm">← Back</a>
</div>

          <!-- /Card Body -->

        </div>
      </div>
    </div>
  </div>
</main>


 <!-- <main class="main-content  mt-0">
    <section>
  <div class="page-header min-vh-100">
    <div class="container h-100">
      <div class="row h-100">
        <div class="col-6 d-lg-flex d-none justify-content-center align-items-center position-relative">
          <div class="position-relative bg-gradient-primary" 
               style="background-image: url('assets/defaultimages/3.jpg'); 
                      background-size: cover; 
                      background-position: center;
                      width: 400px; 
                      height: 550px;
                      margin-top: 80px; 
                      border-radius: 20px;">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

  </main> -->



   
   

  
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
</body>
</html>














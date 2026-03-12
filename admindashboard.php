<?php
session_start();
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    // User is not logged in
    header("Location: login.php");
    exit();
}

// Check if user is admin
if ($_SESSION['user']['role'] != 'admin') {
    // User is not admin, redirect to user dashboard or some other page
    header("Location: login.php"); // ya koi aur page
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="../assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="../assets/img/favicon.png">
  <title>
   Admin Dashboard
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
</head>

<body class="g-sidenav-show bg-gray-100">

  <!-- NAVBAR -->
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <nav class="navbar navbar-expand-lg blur border-radius-xl top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
          <div class="container-fluid ps-2 pe-0">

            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3" href="admindashboard.php">
              Blog Project
            </a>

            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation">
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
  <?php
    $conn = mysqli_connect("localhost", "root", "", "blogproject");
    if (!$conn) { die("DB error: " . mysqli_connect_error()); }
  ?>
  <!-- MAIN CONTENT : BOTH TABLES -->
  <div class="row mb-4 justify-content-center mt-6">

    <!-- LEFT TABLE : Recent Users -->
    <div class="col-lg-5 col-md-6 mb-md-0 mb-4 mt-5">
      <div class="card">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-12 text-center">
              <h6 class="text-center">Recent Users</h6>
            </div>
          </div>
        </div>

        <div class="card-body px-0 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sr No.</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Image</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                </tr>
              </thead>
              <tbody>
                 <?php
                   
                      $query = "SELECT userid,image, name, email
                                FROM users 
                                ORDER BY userid DESC LIMIT 5";
                      $result = mysqli_query($conn, $query);
                      

                      if (mysqli_num_rows($result) > 0) {
                       $srno = mysqli_num_rows($result);
                        while ($row = mysqli_fetch_assoc($result)) {
                          
                          // var_dump($row);

                          echo "
                            <tr>
                              <td class='align-middle text-center text-sm'>{$srno}</td>
                              <td class='align-middle'>
                                <div class='d-flex align-items-center'>
                                  <img src='{$row['image']}' 
                                 class='rounded-circle me-2' 
                                     width='40' height='40' 
                                        style='object-fit: cover;'>
                                     </div>
                                     </td>

                              
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['name']}</h6>
                              </td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['email']}</h6>
                              </td>
                              
                            
                            
                            </tr>
                          ";
                          $srno--;
                        }
                      } else {
                        echo "
                          <tr>
                            <td colspan='6' class='text-center text-secondary'>No User found!</td>
                          </tr>
                        ";
                      }
                    
                    ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>


    <!-- RIGHT TABLE : Recent Blogs -->
    <div class="col-lg-5 col-md-6 mb-md-0 mb-4 mt-5">
      <div class="card" style="min-height: 400px;">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-12 text-center">
              <h6 class="text-center">Recent Blogs</h6>
            </div>
          </div>
        </div>

        <div class="card-body px-3 pb-2">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Sr No.</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2 text-center">Title</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Created Date</th>
                </tr>
              </thead>
              <tbody>
                 <?php
                   
                      $query = "SELECT blogid,title, created_date
                                FROM blogpage
                                WHERE latest_status = 'publish'
                                ORDER BY blogid DESC LIMIT 5";
                      $result = mysqli_query($conn, $query);
                      

                      if (mysqli_num_rows($result) > 0) {
                       $srno = mysqli_num_rows($result);
                        while ($row = mysqli_fetch_assoc($result)) {
                          
                          // var_dump($row);

                          echo "
                            <tr>
                              <td class='align-middle text-center text-sm py-3' >{$srno}</td>
                              <td class='align-middle text-center text-sm py-3'>
                                <h6 class='mb-0 text-sm'>{$row['title']}</h6>
                              </td>
                              <td class='align-middle text-center text-sm py-3'>
                                <h6 class='mb-0 text-sm'>" . date("d M Y", strtotime($row['created_date'])) . "</h6>
                              </td>
                              
                            
                            
                            </tr>
                          ";
                          $srno--;
                        }
                      } else {
                        echo "
                          <tr>
                            <td colspan='3' class='text-center text-secondary'>No blogs found!</td>
                          </tr>
                        ";
                      }
                    
                    ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </div>




        
  <!--   Core JS Files   -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/core/popper.min.js"></script>
  <script src="../assets/js/core/bootstrap.min.js"></script>
  <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="../assets/js/plugins/chartjs.min.js"></script>
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="../assets/js/material-dashboard.min.js?v=3.2.0"></script>
</body>

</html>
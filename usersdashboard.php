<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    $_SESSION['loginerrors'] = "Invalid Credentials";
    header("Location: login.php");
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
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="usersdashboard.php">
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
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-12">
          <div class="card my-4">

            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
             <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 text-center px-3">
              <h5 class="text-white text-capitalize mb-0">Users Table</h5>
             </div>
            </div>
            <!-- /Card Header -->
            <!-- Card Body -->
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
            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sr No.</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Contact No.</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created On</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Blogs Count</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                    </tr>
                  </thead>
                    <tbody>
                    <?php
                    $conn = mysqli_connect("localhost", "root", "", "blogproject");
                    $sql = "SELECT u.userid, 
                                   u.name, 
                                   u.email, 
                                   u.contact,
                                   u.created_date, 
                                   COUNT(b.blogid) AS blogs_count
                                  FROM users AS u
                                  LEFT JOIN blogpage AS b
                                  ON u.userid = b.userid
                                  GROUP BY u.userid 
                                  ORDER BY u.created_date DESC";
                    $result = mysqli_query($conn, $sql);
                      if (mysqli_num_rows($result) > 0) {
                        $srno = mysqli_num_rows($result);
                        while ($row = mysqli_fetch_assoc($result)){

                          echo "
                            <tr>
                              <td class='align-middle text-center text-sm'>{$srno}</td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['name']}</h6>
                              </td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['email']}</h6>
                              </td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['contact']}</h6>
                              </td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['created_date']}</h6>
                              </td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['blogs_count']}</h6>
                              </td>
                              
                            <td class='align-middle text-center'>
                            <div class='d-flex justify-content-center gap-2'>
                              <a href='adminblogview.php?id={$row['userid']}' class='btn btn-sm btn-outline-info px-3 py-1'>View</a>
                              <form action='adminblogdelete.php' method='POST' style='display:inline;' onsubmit='return confirmDelete();'>
                               <input type='hidden' name='blogid' value='{$row['userid']}'>
                               <button type='submit' class='btn btn-sm btn-outline-danger px-3 py-1'>Delete</button>
                              </form>
                            </div>
                            </td>
                            </tr>
                          ";
                          $srno--;
                        }
                      } else {
                        echo "
                          <tr>
                            <td colspan='6' class='text-center text-secondary'>No blogs found!</td>
                          </tr>
                        ";
                      }
                    
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <!-- /Card Body -->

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
setTimeout(() => {
  const msg = document.getElementById("messageBox");
  if (msg) {
    msg.style.opacity = "0";
    setTimeout(() => msg.remove(), 600);
  }
}, 2000);
</script>
<script>
  function confirmDelete(){
  return confirm('Are You Sure Delete This Record Please Confirm?');
    }
</script>

</body>

</html>

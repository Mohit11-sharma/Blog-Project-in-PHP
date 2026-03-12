<?php
session_start();
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    // User is not logged in, redirect to login page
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
  <title>User Blog Page</title>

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
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " href="userblogpage.php">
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
                <h6 class="text-white text-capitalize mb-0">Blog Table</h6>
                <div class="d-flex">
                  <!-- <a class="btn btn-outline-primary btn-sm mb-0 me-2" href="userbloglisting.php">Blog Listing</a> -->
                  <a href="usercreateblog.php" class="btn btn-sm mb-0 bg-gradient-light text-dark">Create Blog</a>
                </div>
              </div>
            </div>
            <!-- /Card Header -->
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


            <!-- Card Body -->
            <div class="card-body px-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Sr No.</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Title</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created On</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Modified On</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                    </tr>
                  </thead>
                    <tbody>
                    <?php
                    $conn = mysqli_connect("localhost", "root", "", "blogproject");
                    if (!$conn) {
                      die("Connection failed: " . mysqli_connect_error());
                    }

                    $userid = $_SESSION['user']['userid'] ?? null;

                    if (!$userid) {
                      echo "
                        <tr>
                          <td colspan='6' class='text-center text-danger'>
                            Please login to see your blogs.
                          </td>
                        </tr>
                      ";
                    } else {
                      $query = "SELECT blogid, title, latest_status, created_date,modified_date
                                FROM blogpage 
                                WHERE userid = '$userid' 
                                ORDER BY created_date DESC, modified_date DESC";
                      $result = mysqli_query($conn, $query);

                      if (mysqli_num_rows($result) > 0) {
                        $srno = mysqli_num_rows($result);
                        while ($row = mysqli_fetch_assoc($result)) {
                          // var_dump($row);

                          if ($row['latest_status'] == 'publish') {
                            $statusClass = 'bg-gradient-success';
                          } else {
                            $statusClass = 'bg-gradient-secondary';
                          }

                          echo "
                            <tr>
                              <td class='align-middle text-center text-sm'>{$srno}</td>
                              <td class='align-middle text-center'>
                                <h6 class='mb-0 text-sm'>{$row['title']}</h6>
                              </td>
                              <td class='align-middle text-center text-sm'>
                                <span class='badge badge-sm {$statusClass}'>{$row['latest_status']}</span>
                              </td>
                              <td class='align-middle text-center'>
                                <span class='text-secondary text-xs font-weight-bold'>".date("d M Y", strtotime($row['created_date']))."</span>
                              </td>
                              <td class='align-middle text-center'>
                                <span class='text-secondary text-xs font-weight-bold'>".date("d M Y", strtotime($row['modified_date']))."</span>
                              </td>
                            
                            <td class='align-middle text-center'>
                            <div class='d-flex justify-content-center gap-2'>
                              <a href='viewblog.php?id={$row['blogid']}' class='btn btn-sm btn-outline-info px-3 py-1'>View</a>

                              <a href='editblog.php?id={$row['blogid']}' class='btn btn-sm btn-outline-warning px-3 py-1'>Edit</a>

                              <form action='userdeleteblog.php' method='POST' style='display:inline;' onsubmit='return confirmDelete();'>
                                 <input type='hidden' name='blogid' value='{$row['blogid']}'>
                                 <button type='submit' class='btn btn-sm btn-outline-danger px-3 py-1'>Delete</button>
                              </form>

                                <script>
                                  function confirmDelete(){
                                  return confirm('Are You Sure Delete This Record Please Confirm?');
                                  }
                              </script>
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

</body>

</html>

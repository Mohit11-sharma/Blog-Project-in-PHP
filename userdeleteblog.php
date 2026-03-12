<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
$conn = mysqli_connect("localhost", "root", "", "blogproject");
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Check if ID is passed
if (isset($_POST['blogid'])) {
  $blogid = $_POST['blogid'];


  // Step 1: Fetch image path before deleting the record
  $selectQuery = "SELECT image FROM blogpage WHERE blogid = '$blogid'";
  $result = mysqli_query($conn, $selectQuery);
  $data = mysqli_fetch_assoc($result);

  if ($data) {
    $imagepath = $data['image'];

    // Step 2: Delete image file if it exists
    if (!empty($imagepath) && file_exists($imagepath)) {
      unlink($imagepath);
    }

    // Step 3: Delete blog record from database
    $deleteQuery = "DELETE FROM blogpage WHERE blogid = '$blogid'";
    if (mysqli_query($conn, $deleteQuery)) {
         
          $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'mohitsharma000369@gmail.com';
                $mail->Password   = 'egiszxdprwyofudg';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

               $mail->setFrom('blogproject@gmail.com', 'Blog Project');
                // $mail->addAddress($email, $name);
                $userEmail = $_SESSION['user']['email'];
                $userName  = $_SESSION['user']['name'];

                // 👇 Send mail to logged-in user
                $mail->addAddress($userEmail, $userName);

                
                $mail->isHTML(true);
               $mail->Subject = 'Your Blogs Has Been Deleted';
               $mail->Body = '
  <h3 style="color:#333; font-family:Poppins, sans-serif;">Blogs Deletion Confirmation</h3>
  <p style="font-family:Poppins, sans-serif; font-size:16px; color:#333;">
    Hi <strong>' . htmlspecialchars($userName) . ',</strong><br><br>
    We wanted to let you know that your <strong>Blogs</strong>has been deleted successfully.<br><br>
     Thank you for being part of BlogProject.<br><br>
    — Team <strong>BlogProject</strong>
  </p>
';


                // Enable full debugging
                $mail->SMTPDebug = 0;
                $mail->Debugoutput = '';

                $mail->send();
                echo "Mail sent successfully!";
            } catch (Exception $e){
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
      $_SESSION['msg'] = " Blog Deleted Successfully";
  header("Location: userblogpage.php");
  exit();
    } else {
      $_SESSION['msg'] = "Error deleting blog";
       header("Location: userblogpage.php");
  exit();
    }

  } else {
    $_SESSION['msg'] = " Invalid blog ID!";
  }
  header("Location: login.php");
  exit();
  
} else {
  $_SESSION['msg'] = " Blog ID not Found!";
  header("Location: userblogpage.php");
  exit();
}
}else{
  header("Location: login.php");
  exit();
}
?>

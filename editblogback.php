<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

$titleErr = $blogcontentErr = $imageErr = "";
$title = $blogcontent = $image = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

//     echo "<pre>";
// print_r($_POST);
// echo "</pre>";
// exit;
    // echo"<pre>";
    //  print_r($_POST);
    // echo"</pre>";

//  if (isset($_POST['blogid']) && !empty($_POST['blogid'])) {
//         $blogid = $_POST['blogid'];
//     } else {
//         die(" Blog ID not found! Please try again from edit page.");
//     }

    if(empty($_POST["title"])){
        $titleErr = "Title is required";
    } else {
        $title = test_input($_POST["title"]);
    }

       if (isset($_POST['status'])) {
        if ($_POST['status'] == "publish" || $_POST['status'] == "draft") {
            $status = $_POST['status']; 
            } else {
               $status = "draft"; 
                }
            } else {
            $status = "draft"; 
               }

    if(empty($_POST["blogcontent"])){
        $blogcontentErr = "Content is required";
    } else {
        $blogcontent = test_input($_POST["blogcontent"]);
    }

    if(!empty($_FILES['image']['name']) ){
        $target_dir = "assets/usersblogimage/";
        $filename = basename($_FILES["image"]["name"]);
        $new_name = time() . "_" . $filename;
        $target_file = $target_dir . $new_name;
        $imagefiletype = strtolower(pathinfo($target_file , PATHINFO_EXTENSION));

        if($imagefiletype != "jpg" && $imagefiletype != "png" && $imagefiletype != "jpeg" && $imagefiletype != "gif"){
            $imageErr = "Only JPG, JPEG, PNG and GIF Files are Allowed";
        } else {
            $blogid = $_SESSION['blogid']['blogid'] ?? 0;
            $conn = mysqli_connect("localhost", "root" ,"","blogproject");
            $oldimagequery = mysqli_query($conn ,"SELECT image FROM blogpage WHERE  blogid = $blogid");
            if ($oldimagequery && mysqli_num_rows($oldimagequery) > 0){
                $oldimagerow = mysqli_fetch_assoc($oldimagequery);
                $oldimagepath = $oldimagerow['image'];
                if(file_exists($oldimagepath)){
                    unlink($oldimagepath);
                }
            }
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
                $image = $target_file; 
            } else {
                echo " not saved the image? ";
            }
        }
    }else{
        $blogid = $_POST['blogid'];
        $conn = mysqli_connect("localhost", "root", "", "blogproject");
        $old = mysqli_query($conn, "SELECT image FROM blogpage WHERE blogid = $blogid");
        $oldRow = mysqli_fetch_assoc($old);
        $image = $oldRow['image'];
    }

    if($titleErr || $blogcontentErr || $imageErr){
        $_SESSION['errors'] = [
            'title'=> $titleErr,
            'blogcontent'=> $blogcontentErr,
            'image'=> $imageErr
        ];

        $_SESSION['old_data'] = [
            'title' => $title,
            'blogcontent' => $blogcontent,
            'image' => $image,
            'status' => $status
        ];

        header("Location: editblog.php");
        exit();
    } else {
        $conn = mysqli_connect("localhost", "root", "", "blogproject");

        // Userid session se le rahe hain
        $email = $_SESSION['user']['email'] ?? '';
        $userid = $_SESSION['user']['userid'] ?? 0;
        if ($userid == 0) {
            die("User not logged in or session expired");
        }

        $blogid = $_POST['blogid'] ?? 0;
        $title = mysqli_real_escape_string($conn, $title);
        $blogcontent = mysqli_real_escape_string($conn, $blogcontent);
        $latest_status = $_POST['status'] ?? '';
        $image = mysqli_real_escape_string($conn, $image);

        $sql = "UPDATE blogpage SET 
                title = '$title', 
                blogcontent = '$blogcontent',
                latest_status = '$latest_status',
                image = '$image'
                WHERE blogid = $blogid";

        if(mysqli_query($conn, $sql)){

            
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
                $mail->Subject = 'Blog Update Successful - Our Website';
                $mail->Body = '
                   <div style="font-family:Arial,sans-serif; line-height:1.6; color:#333;">
                   <h2 style="color:#333;">Hello ' . htmlspecialchars($name) . ',</h2>
                   <p>Your Blog has been <strong>updated successfully</strong>.</p>
                   
                   <p>If you did not make this change, please contact our support team immediately.</p>
                   <p>Thank you for staying with us!<br><b>- Team Blog Project</b></p>
                   </div>
                   ';

                // Enable full debugging
                $mail->SMTPDebug = 0;
                $mail->Debugoutput = '';

                $mail->send();
                echo "Mail sent successfully!";
            } catch (Exception $e){
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
            $_SESSION['msg'] = "Your blog has been Updated successfully!";
            header("Location: userblogpage.php");
            exit();
        }
    }
}else{
    header("Location: userprofile.php");
    exit();
}
?>
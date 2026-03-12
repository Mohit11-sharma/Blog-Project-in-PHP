<?php
   session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

   function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
   }

   $titleErr = $blogcontentErr = $imageErr = '';
   $title = $blogcontent = $image = '';

   if($_SERVER["REQUEST_METHOD"] == "POST"){
//         echo "<pre>";
// print_r($_POST);
// print_r($_FILES['image']);
// echo "</pre>";
// die("DEBUG STOP HERE");
// //     echo "<pre>";
// print_r($_POST);
// exit();
// echo "</pre>";
    if(empty($_POST["title"])){
        $titleErr = "Please Fill This Field";
    }else{
        $title = test_input($_POST["title"]);
    }

    if(empty($_POST["blogcontent"])){
        $blogcontentErr = "Please Fill This Field";
    }else{
        $blogcontent = test_input($_POST["blogcontent"]);
    }

    if(!isset($_FILES['image']) || $_FILES['image']['error']!== 0){
        $imageErr = "File Uploaded Failed";
    }else{
        $target_dir = "assets/usersblogimage/";
        $filename = basename($_FILES["image"]["name"]);
        $new_name = time() . "_" . $filename;
        $target_file = $target_dir . $new_name;
        $imagefiletype = strtolower(pathinfo($target_file , PATHINFO_EXTENSION));

        if($imagefiletype != "jpg" && $imagefiletype != "png" && $imagefiletype != "jpeg" && $imagefiletype != "gif"){
            $imageErr = "Only JPG, JPEG, PNG and GIF Files are Allowed";
        }else{
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
                $image = $target_file;
            }else{
                echo " not saved the image? ";
            }
        }
    }

    if($titleErr || $blogcontentErr || $imageErr){
        $_SESSION['errors'] = [
            'title'=> $titleErr,
            'blogcontent' => $blogcontentErr,
            'image' => $imageErr
        ];
        
        $_SESSION['old_data'] = [
          'title' => $title,
          'blogcontent' => $blogcontent
            ];
        header("Location: usercreateblog.php");
        exit();
    }else{
        $conn = mysqli_connect("localhost", "root", "" ,"blogproject");
        if(isset($_POST['publish'])){
            $status = "publish";
        } elseif(isset($_POST['draft'])){
            $status = "draft";
        } else {
            $status = "draft"; // default
        }
        
        if(!isset($_SESSION['user']['userid'])) {
          die("User ID missing in session!");
         }else{
          $userid = $_SESSION['user']['userid'];
        }
        
        $title = mysqli_real_escape_string($conn,$title);
        $blogcontent = mysqli_real_escape_string($conn,$blogcontent);
        $image = mysqli_real_escape_string($conn,$image);


        $query = "INSERT INTO blogpage(title,blogcontent,image,latest_status,userid,created_date,modified_date) VALUES ('$title','$blogcontent','$image','$status','$userid',CURDATE(),NOW())";
          if(mysqli_query($conn, $query)){

            if ($status == 'publish') {
                $_SESSION['msg'] = "Your blog has been published successfully!";
                } else {
                $_SESSION['msg'] = "Your blog has been saved as draft.";
                }
                
                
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
                $mail->Subject = 'Your Blog Has Been Posted!';
                $mail->Body    = '<h2>Dear ' . htmlspecialchars($userName) . ',</h2>
                      <p>Your blog has been successfully created and saved!</p>
                      <p>Thank you for using our platform.</p>';
                $mail->SMTPDebug = 0;
                // $mail->Debugoutput = '';

                $mail->send();
                echo "Mail sent successfully!";
            } catch (Exception $e){
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
            header("Location: userblogpage.php");
            exit();
        }

        mysqli_close($conn);
    }
   }else{
    header("Location: login.php");
    exit();
   }
?>
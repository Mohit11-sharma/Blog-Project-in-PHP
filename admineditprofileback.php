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

$nameErr = $contactErr  = "";
$name = $contact = $image = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["name"])){
        $nameErr = "name is required";
    } else {
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$name)) {
            $nameErr = "Only letters and white space allowed";
        }
    }

    if(empty($_POST["contact"])){
        $contactErr = "Contact Is Required";
    } else {
        $contact = test_input($_POST["contact"]);
        if (!preg_match("/^[6-9][0-9]{9}$/", $contact)) {
            $contactErr = "Enter a valid 10-digit mobile number.";
        }
    }

    if(!empty($_FILES['image']['name']) ){
        $target_dir = "assets/usersignimage/";
        $filename = basename($_FILES["image"]["name"]);
        $new_name = time() . "_" . $filename;
        $target_file = $target_dir . $new_name;
        $imagefiletype = strtolower(pathinfo($target_file , PATHINFO_EXTENSION));

        if($imagefiletype != "jpg" && $imagefiletype != "png" && $imagefiletype != "jpeg" && $imagefiletype != "gif"){
            $imageErr = "Only JPG, JPEG, PNG and GIF Files are Allowed";
        } else {
            $userid = $_SESSION['user']['userid'] ?? 0;
            $conn = mysqli_connect("localhost", "root" ,"","blogproject");
            $oldimagequery = mysqli_query($conn ,"SELECT image FROM users WHERE  userid = $userid");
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
        $image = 'assets/defaultimages/image.png';
    }

    if($nameErr || $contactErr || $imageErr){
        
        $_SESSION['errors'] = [
            'name'=> $nameErr,
            'contact'=> $contactErr,
            'image'=> $imageErr
        ];

        $_SESSION['old_data'] = [
            'name' => $name,
            'contact' => $contact,
            'image' => $image
        ];

        header("Location: admineditprofile.php");
        exit();
    } else {
        $conn = mysqli_connect("localhost", "root", "", "blogproject");

        // Userid session se le rahe hain
        $email = $_SESSION['user']['email'] ?? '';
        $userid = $_SESSION['user']['userid'] ?? 0;
        if ($userid == 0) {
            die("User not logged in or session expired");
        }

        $name = mysqli_real_escape_string($conn, $name);
        $contact = mysqli_real_escape_string($conn, $contact);
        $image = mysqli_real_escape_string($conn, $image);

        $sql = "UPDATE users SET 
                name = '$name', 
                contact = '$contact', 
                image = '$image'
                WHERE userid = $userid";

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
                $mail->Subject = 'Profile Update Successful - Our Website';
$mail->Body = '
    <div style="font-family:Arial,sans-serif; line-height:1.6; color:#333;">
        <h2 style="color:#333;">Hello ' . htmlspecialchars($name) . ',</h2>
        <p>Your profile has been <strong>updated successfully</strong>.</p>
        <p><b>Updated Details:</b></p>
        <ul>
            <li><b>Name:</b> ' . htmlspecialchars($name) . '</li>
            <li><b>Contact:</b> ' . htmlspecialchars($contact) . '</li>
        </ul>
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
            header("Location: adminprofile.php");
            exit();
        }
    }
}else{
    header("Location: login.php");
    exit();
}
?>

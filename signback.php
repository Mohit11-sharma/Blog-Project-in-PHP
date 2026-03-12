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

   $nameErr = $emailErr = $contactErr = $passwordErr = $confirmpasswordErr = "";
   $name = $email = $contact = $password = $confirmpassword = "";

   if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["name"])){
        $nameErr = "Name is Required";
    }else{
        $name = test_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z-' ]*$/",$name)){
            $nameErr = "Only Letters and Whitespaces are Allowed";
        }
    }

    if(empty($_POST["email"])){
        $emailErr = "Email is Required";
    }else{
        $email = test_input($_POST["email"]);
         if (!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $emailErr = "Invalid Email Format";
         }
    }

    if(empty($_POST["contact"])){
        $contactErr = "Contact is Required";
    }else{
        $contact = test_input($_POST["contact"]);
        if (!preg_match("/^[6-9][0-9]{9}$/", $contact)) {
           $contactErr = "Enter a valid 10-digit mobile number.";
         }
    }

    if(empty($_POST["password"])){
        $passwordErr = "Password is Required";
    }else{
        $password = test_input($_POST["password"]);
        $hashedpassword = password_hash($password, PASSWORD_DEFAULT);
    }

    if(empty($_POST["confirmpassword"])) {
        $confirmpasswordErr = "Confirm password is required";
    } else {
        $confirmpassword = test_input($_POST["confirmpassword"]);
        if($password !== $confirmpassword) {
        $confirmpasswordErr = "Passwords do not match";
       }
    }

    // if(!isset($_FILES['image']) || $_FILES['image']['error']!== 0){
    //     $imageErr = "File Uploaded Failed";
    // }else{
    //     $target_dir = "assets/usersignimage/";
    //     $filename = basename($_FILES["image"]["name"]);
    //     $new_name = time() . "_" . $filename;
    //     $target_file = $target_dir . $new_name;
    //     $imagefiletype = strtolower(pathinfo($target_file , PATHINFO_EXTENSION));

    //     if($imagefiletype != "jpg" && $imagefiletype != "png" && $imagefiletype != "jpeg" && $imagefiletype != "gif"){
    //         $imageErr = "Only JPG, JPEG, PNG and GIF Files are Allowed";
    //     }else{
    //         if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
    //             $image = $target_file;
    //         }else{
    //             echo " not saved the image? ";
    //         }
    //     }
    // }

    if($nameErr || $emailErr || $contactErr || $passwordErr || $confirmpasswordErr) {
        $_SESSION['errors'] = [
            'name' => $nameErr,
            'email' => $emailErr,
            'contact' => $contactErr,
            'password' => $passwordErr,
            'confirmpassword' => $confirmpasswordErr
        ];
        $_SESSION['old_data'] = [
            'name' => $name,
            'email' => $email,
            'contact' => $contact,
            'password' => $password,
            'confirmpassword' => $confirmpassword
        ];
        header("Location: sign-up.php");
        exit();
    }else{
        $conn = mysqli_connect('localhost','root','','blogproject');
        mysqli_report(MYSQLI_REPORT_OFF);

        $name = mysqli_real_escape_string($conn, $name);
        $email = mysqli_real_escape_string($conn, $email);
        $contact = mysqli_real_escape_string($conn, $contact);
        // $image = mysqli_real_escape_string($conn, $image);
        $role = 'user';
        $image = "assets/defaultimages/image.png";
        // $created_date = date('Y-m-d');

        $query = "INSERT INTO users(name,email,contact,password,image,role) VALUES ('$name','$email','$contact','$hashedpassword','$image','$role')";
        if(mysqli_query($conn, $query)){

              $_SESSION['user'] = [
                 'name' => $name,
                 'contact' => $contact,
                 'role' => $role
                ];
                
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
                $mail->addAddress($email, $name);
                
                $mail->isHTML(true);
               $mail->Subject = 'Welcome to BlogProject!';
               $mail->Body = '
                 <h3 style="color:#333; font-family:Poppins, sans-serif;">Welcome to BlogProject</h3>
                   <p style="font-family:Poppins, sans-serif; font-size:16px; color:#333;">
                      Hi <strong>' . htmlspecialchars($name) . ',</strong><br><br>
                       Your account has been created successfully.<br>
                       You can now <a href="http://localhost/bloggingproject/login.php" style="color:#2ecc71; text-decoration:none;">login here</a> and start sharing your blogs!<br><br>
                       Thank you for joining us.<br>
                       — Team BlogProject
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
            $_SESSION['success'] = "Signup Successfully! Please login to continue.";
            header("Location: login.php");
            exit();
        }else{
            if (mysqli_errno($conn) == 1062){
                $_SESSION ['errors'] = [
                    'email'  => "This Email Is Already Registered." 
                ];
                $_SESSION['old_data'] = [
                   'name' => $name,
                //    'email' => $email,
                   'contact' => $contact,
                   'password' => $password,
                   'confirmpassword' => $confirmpassword
                   ];
                
            }
            header("Location: sign-up.php");
            exit();
        }
    }

}else{
    header("Location: sign-up.php");
    exit;
   }

?>
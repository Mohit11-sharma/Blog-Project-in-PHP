<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// echo "<pre>";
// print_r($_SESSION['user']);
// echo "</pre>";
// exit();
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$oldpasswordErr = $newpasswordErr = $confirmpasswordErr = '';
$oldpassword = $newpassword = $confirmpassword = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     echo "<pre>";
// print_r($_POST);
// print_r($_SESSION['user']);
// echo "</pre>";
// die("DEBUG STOP HERE");

//     echo "<pre>";
// print_r($_POST);
// exit();
// echo "</pre>";
    if (empty($_POST["oldpassword"])) {
        $oldpasswordErr = "Please fill out this field";
    } else {
        $oldpassword = test_input($_POST["oldpassword"]);
    }

    if (empty($_POST["newpassword"])) {
        $newpasswordErr = "Please enter your new password";
    } else {
        $newpassword = test_input($_POST["newpassword"]);
    }

    if (empty($_POST["confirmpassword"])) {
        $confirmpasswordErr = "Please confirm your password";
    } else {
        $confirmpassword = test_input($_POST["confirmpassword"]);
    }

    
    if ($oldpasswordErr || $newpasswordErr || $confirmpasswordErr) {
        $_SESSION['errors'] = [
            'oldpassword' => $oldpasswordErr,
            'newpassword' => $newpasswordErr,
            'confirmpassword' => $confirmpasswordErr
        ];
        $_SESSION['old_data'] = [
            'oldpassword' => $oldpassword,
            'newpassword' => $newpassword,
            'confirmpassword' => $confirmpassword
        ];
        header("Location: changepassword.php");
        exit();
    }

    // Confirm password match check
    if ($newpassword !== $confirmpassword) {
        $_SESSION['errors'] = [
            'confirmpassword' => "New password and confirm password do not match!"
        ];
        header("Location: changepassword.php");
        exit();
    }

    // Continue if everything valid
   $userid = $_SESSION['user']['userid'] ?? null;
//     echo "<h3> Session Check</h3>";
// var_dump($userid);
// exit();user login hone ke baad $_SESSION['user'] me data set nahi ho raha matlab user session me data set hi nahi ho raha..
    if ($userid) {
        $conn = mysqli_connect("localhost", "root", "", "blogproject");
        if (!$conn) {
            die("Database connection failed: " . mysqli_connect_error());
        }

        $query = "SELECT password FROM users WHERE userid='$userid'";
        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
//             echo "<pre>";
// print_r($row);
// echo "</pre>";
// // die("DEBUG STOP 2");
// $old_db_password = $row['password'];
// if (password_verify($oldpassword, $old_db_password)) {
//     echo "✅ Old password matched<br>";

//     $hashed_new_password = password_hash($newpassword, PASSWORD_DEFAULT);
//     $update = mysqli_query($conn, "UPDATE users SET password='$hashed_new_password' WHERE userid='$userid'");

//     if ($update) {
//         echo "✅ Password updated successfully in database!";
//     } else {
//         echo "❌ Password update failed: " . mysqli_error($conn);
//     }

// } else {
//     echo "❌ Old password did NOT match!";
// }

            if (password_verify($oldpassword, $row['password'])) {
                $newpassword = mysqli_real_escape_string($conn, $newpassword);
                $hashed_new_password = password_hash($newpassword, PASSWORD_DEFAULT);

                $update = mysqli_query($conn, "UPDATE users SET password='$hashed_new_password' WHERE userid='$userid'");
                // new line for mail ke liye
                if($update){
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
                $mail->Subject = 'Your Password Has Been Changed!';
                $mail->Body    = '<h2>Dear ' . htmlspecialchars($userName) . ',</h2>
                      <p>Your Password has been Changed successfully !</p>
                      <p>Thank you for using our platform.</p>';
                // Enable full debugging
                $mail->SMTPDebug = 0;
                $mail->Debugoutput = '';

                $mail->send();
                // echo "Mail sent successfully!";
            } catch (Exception $e){
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
            
        
        // }else{
        //     if (mysqli_errno($conn) == 1062){
        //         $_SESSION['errors'] = [
        //             'email' => "This Email Is Already Registered"
        //         ];
        //     }
        //     header("Location: changepassword.php");
        //     exit();
        // }
//                 echo "<pre>";
// echo "SQL Query: UPDATE users SET password='$hashed_new_password' WHERE userid='$userid'\n";
// var_dump($update);
// echo mysqli_error($conn);
// echo "</pre>";
// exit(); 
                
                $_SESSION['msg'] = "✅ Password updated successfully!";
                 header("Location: userprofile.php");
                 exit();
                }else{
                $_SESSION['msg'] = "❌ Error updating password! Please try again.";
                header("Location: changepassword.php");
                exit();
             }  
            } else {
                $_SESSION['errors'] = ['oldpassword' => "Old password is incorrect!"];
                header("Location: changepassword.php");
                exit();
            }
        } else {
            $_SESSION['errors'] = ['general' => "User not found!"];
        }
    } else {
        $_SESSION['errors'] = ['general' => "User not logged in!"];
    }

    
}else{
    header("Location: login.php");
    exit();
}
?>

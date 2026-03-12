<?php
session_start();
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect("localhost", "root", "", "blogproject");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    $blogid = $_POST['blogid'] ?? 0;
    $status = $_POST['status'] ?? '';

    // if ($blogid == 0) {
    //     die("Invalid Blog ID");
    // }
    $sql = "UPDATE blogpage 
            SET latest_status = '$status'
            WHERE blogid = $blogid";

    if (mysqli_query($conn, $sql)) {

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
                      <p>Your blog Status hasbeen Updated!</p>
                      <p>Thank you for using our platform.</p>';
                $mail->SMTPDebug = 0;
                // $mail->Debugoutput = '';

                $mail->send();
                echo "Mail sent successfully!";
            } catch (Exception $e){
                echo "Mailer Error: {$mail->ErrorInfo}";
            }
            $_SESSION['msg'] = "Blog Status Changed Successfully.";
            header("Location: adminblogs.php");
            exit();
    } else {
        $_SESSION['msg'] = "Wrong Id";
        header("Location: adminblogs.php");
        exit();
    }
}else{
     header("Location: login.php");
        exit();
}
?>

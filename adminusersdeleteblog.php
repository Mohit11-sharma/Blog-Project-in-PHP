<?php
session_start();


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if($_SERVER["REQUEST_METHOD"]){
$conn = mysqli_connect("localhost", "root", "", "blogproject");
if (!$conn) {
    die("Database connection failed!");
}

// --- Step 1: Check blog ID ---
if (!isset($_POST['blogid']) || empty($_POST['blogid'])) {
    $_SESSION['msg'] = "Blog ID not found!";
    header("Location: adminblogs.php");
    exit();
}

$blogid = intval($_POST['blogid']);

$sql = "SELECT image FROM blogpage WHERE blogid = $blogid";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    $_SESSION['msg'] = "Invalid Blog ID!";
    header("Location: adminblogs.php");
    exit();
}

$imageName = $data['image'];
$imagePath = "assets/usersblogimages/" . $imageName;
if (!empty($imageName) && file_exists($imagePath)) {
    unlink($imagePath);
}
$deleteQuery = "DELETE FROM blogpage WHERE blogid = $blogid";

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

        // User Email from session
        $userEmail = $_SESSION['user']['email'];
        $userName  = $_SESSION['user']['name'];

        $mail->addAddress($userEmail, $userName);

        $mail->isHTML(true);
        $mail->Subject = "Your Blog Has Been Deleted";
        $mail->Body = "
            <h3>Hello " . htmlspecialchars($userName) . ",</h3>
            <p>Your blog has been <strong>deleted successfully</strong>.</p>
            <p>Thank you for using our platform.</p>
            <p><strong>- Team BlogProject</strong></p>
        ";

        $mail->send();

    } catch (Exception $e) {
         echo "Mailer Error: {$mail->ErrorInfo}";
    }

    $_SESSION['msg'] = "Blog deleted successfully!";
    header("Location: adminblogs.php");
    exit();

} else {

    $_SESSION['msg'] = "Unable to delete blog!";
    header("Location: adminblogs.php");
    exit();
}
}else{
    header("Location: login.php");
    exit();
}
?>

<?php
  session_start();

  function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }

  $emailErr = $passwordErr = '';
  $email = $password = '';

  if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(empty($_POST["email"])){
        $emailErr = "Please Fill This Field";
    }else{
        $email = test_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if(empty($_POST["password"])){
        $passwordErr = "Please fill This Field";
    }else{
        $password = test_input($_POST["password"]);
    }

    if($emailErr || $passwordErr){
        $_SESSION['errors'] = [
            'email' => $emailErr,
            'password' => $passwordErr
        ];
        $_SESSION['old_data'] = [
            'email' => $email
        ];
        header("Location: login.php");
        exit();
    }

//     if($email == "sharmamohit4177@gmail.com" && $password == "mohit"){
//         $_SESSION['user'] = [ 
//             'name' => $user['name'],
//             'contact' => $user['contact'],
//             'image' => $user['image'],  
//             'email' => $email,    
//             'role' => 'admin'
//         ];
//                     echo "<pre>";
// print_r($_SESSION['user']);
// echo "</pre>";
// exit();
//         header("Location: admindashboard.php");
//         exit();
//     }

    $conn = mysqli_connect("localhost" , "root" , "" , "blogproject");
    $email = mysqli_real_escape_string($conn,$email);
    $sql = "SELECT * FROM users WHERE email='$email'";
//     var_dump($sql);
// die();
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $hash_from_db = $user['password'];
        if(password_verify($password,$hash_from_db)){
            $_SESSION['user'] = [
                'userid' => $user['userid'],
                'name' => $user['name'],
                'email' => $user['email'],
                'contact' => $user['contact'],
                'password' => $user['password'],
                'image' => $user['image'],
                'role' => $user['role']
            ];
             if ($user['role'] == 'admin') {
                header("Location: admindashboard.php");
                exit();
            } else {
                header("Location: userblogpage.php");
                exit();
            }
        }else{
            $_SESSION['loginerrors'] = "Invalid Credentials";
                $_SESSION['old_data'] = [
                  'email' => $email
                    ];
                header("Location: login.php");
                exit();
        }
    } else{

    $_SESSION['loginerrors'] = "Invalid Credentials";
                $_SESSION['old_data'] = [
                  'email' => $email
                    ];
                header("Location: login.php");
                exit();
                 }
  }else{
    header("Location: login.php");
    exit();
  }
?>
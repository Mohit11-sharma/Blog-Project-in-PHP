<?php
session_start();


// Agar session cookie use ho rahi hai
if (ini_get("session.use_cookies")) {
    // Session cookie ke setting details lo
    $cookie = session_get_cookie_params();
    // Purani session cookie ko delete karo
    setcookie(
        session_name(),    // cookie name
        '',                // empty value
        time() - 1,    // past time → expire
        $cookie["path"], 
        $cookie["/"], 
        $cookie["secure"], 
        $cookie["httponly"]
    );
}
session_unset();
session_destroy();


header("Location: index.html");
exit();
?>

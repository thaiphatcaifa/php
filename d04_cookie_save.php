<?php
if (isset($_REQUEST["btnLogin"])) {
    $uid = trim($_REQUEST["username"]);
    $pwd = trim($_REQUEST["password"]);
    $rememberMe = isset($_REQUEST["rememberMe"]) ? true : false;

    //kiem tra dang nhap thanh cong hay khong (demo thoi, khong nen dung trong thuc te)
    $accounts = [
        "admin" => "54321",
        "visitor" => "123",
        "guest" => "abcde",
        "tam" => "xyz",
        "tung" => "12345"
    ];

    $loginSuccess = false;
    foreach ($accounts as $tk => $matkhau) {
        if ($uid === $tk && $pwd === $matkhau) {
            // Dang nhap thanh cong
            $loginSuccess = true;
            break;
        }
    }

    if (!$loginSuccess) {
        // Dang nhap that bai
        echo "<script>alert('Invalid username or password');</script>";
        
        // Redirect back to the form page 
        echo "<script>window.location.href = 'd04_cookie.php';</script>";

    } else {
        if ($rememberMe) {
            // Set a cookie named "user" with the value of the username that expires in 1 minute
            setcookie("user", $uid, time() + 1 * 60);
            setcookie("pass", $pwd, time() + 60);
        } else {
            // Clear the cookie if "Remember me" is not checked
            setcookie("user", "", time() - 3600);
            setcookie("pass", "", time() - 3600);
        }
        // Redirect back to the form page to see the cookie effect
        header("Location: d04_cookie.php");
        exit();
    }
}

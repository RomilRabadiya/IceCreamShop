<?php
session_start();
$email = base64_decode(urldecode($_GET["email"]));
if (isset($_SESSION[$email])) {
    unset($_SESSION[$email]);
    header("Location:index.php?msg='You have successfully logged out.'");
} else {
    header("Location:index.php?msg='Please login again.'");
}
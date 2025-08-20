<?php

const PASS_REQUIRED = 'Please enter your password';
const EMAIL_REQUIRED = 'Please enter your email';
const EMAIL_INVALID = 'Please enter a valid email';

$password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
$inputs['password'] = $password;

if ($password) {
    $password = trim($password);
    if ($password === '') {
        $errors['password'] = PASS_REQUIRED;
    }
}
else {
    $errors['password'] = PASS_REQUIRED;
}

$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$inputs['email'] = $email;
if ($email) {
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);
    if ($email === false) {
        $errors['email'] = EMAIL_INVALID;
    }
} 
else {
    $errors['email'] = EMAIL_REQUIRED;
}

?>
<?php if (count($errors) === 0) : ?>
    <?php
        session_start();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST["email"]) && isset($_POST["password"])) {
        $email = $_POST["email"];
        $password = $_POST["password"];
        define('DB_SERVER', '127.0.0.1');
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', ''); 
        define('DB_NAME', 'akshar');
        $link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
        if ($link === false) {
            die("ERROR: Could not connect. " . mysqli_connect_error());
        } 
    else
    {
        $sql = "SELECT * FROM login_detail";
        $result = mysqli_query($link, $sql);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                $authenticated = false;
                while ($row = mysqli_fetch_assoc($result)) {
                    if ($email == $row['email'] && $password == $row['password']) {
                        $_SESSION['email'] = $row['email'];
                        $param = urlencode(base64_encode($_SESSION['email']));
                        header("Location: home.php?email=$param");
                        exit();
                    }
                }
                echo "<h1>Incorrect username and/or password. Please retry.</h1>";
                echo "You can click to <a href='loginget.php'>login agian</a> here. <br/>";
            }
        }
        mysqli_close($link);
    }        
}
}
?>
<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}
?>
<?php endif ?>
<?php

const PASS_REQUIRED = 'Please enter your password';
const EMAIL_REQUIRED = 'Please enter your user name';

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

$user = filter_input(INPUT_POST, 'user', FILTER_SANITIZE_EMAIL);
$inputs['user'] = $user;

if ($user) {
    $user = trim($user);
    if ($user === '') {
        $errors['user'] = EMAIL_REQUIRED;
    }
}
else {
    $errors['user'] = EMAIL_REQUIRED;
}


?>
<?php if (count($errors) === 0) : ?>
    <?php
        session_start();
        if ($_SERVER['REQUEST_METHOD'] == "POST") {
        if (isset($_POST["user"]) && isset($_POST["password"])) {
        $user = $_POST["user"];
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
        $sql = "SELECT * FROM admin_detail";
        $result = mysqli_query($link, $sql);

        if ($result) {
            if (mysqli_num_rows($result) > 0) {
                $authenticated = false;
                while ($row = mysqli_fetch_assoc($result)) {
                    if ($user == $row['user'] && $password == $row['password']) {
                        $_SESSION['user'] = $row['user'];
                        $param = urlencode(base64_encode($_SESSION['user']));
                        header("Location: adminhome.php?user=$param");
                        exit();
                    }
                }
                echo "<h1>Incorrect username and/or password. Please retry.</h1>";
                echo "You can click to <a href='adminloginget.php'>login agian</a> here. <br/>";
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
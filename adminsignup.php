<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Singup</title>
    <link rel="stylesheet" href="romil.css">
</head>
<body>
<?php
require_once "signupconfig.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input_user = trim($_POST["user"]);
    $user = $input_user;

    $input_password = trim($_POST["password"]);
    $password = $input_password;

    $sql = "INSERT INTO admin_detail (user, password) VALUES (?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
    $param_user = $user;
    $param_password = $password;

    mysqli_stmt_bind_param($stmt, "ss", $param_user, $param_password);


        if (mysqli_stmt_execute($stmt)) {
            header("location: adminindex.php");
            exit();
        } else {
            echo "Something went wrong. Please try again later.";
        }
    }

    mysqli_stmt_close($stmt);
    mysqli_close($link);
}
?>

<div class="signup-container">
        <h2>Sign Up</h2>
        <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
            <div class="form-group">
                <label for="email">User name:</label>
                <input type="text" id="email" name="user" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
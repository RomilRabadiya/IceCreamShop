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

    $input_email = trim($_POST["email"]);
    $email = $input_email;

    $input_password = trim($_POST["password"]);
    $password = $input_password;

    $input_name = trim($_POST["name"]);
    $name = $input_name;

    $input_address = trim($_POST["address"]);
    $address = $input_address;

    $input_phone = trim($_POST["phone"]);
    $phone = $input_phone;

    // Prepare an insert statement
    $sql = "INSERT INTO login_detail (email, password, name, address,phone) VALUES (?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
    $param_email = $email;
    $param_password = $password;
    $param_name = $name;
    $param_address = $address;
    $param_phone = $phone;

    mysqli_stmt_bind_param($stmt, "ssssi", $param_email, $param_password, $param_name, $param_address, $param_phone);


        if (mysqli_stmt_execute($stmt)) {
            header("location: index.php");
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
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea id="address" name="address" required></textarea>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>
    </div>
</body>
</html>
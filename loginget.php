<link rel="stylesheet" href="romil.css">
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="login-form">
    <header>
        <h1 class="title">Akshar Ice-Cream and Candy</h1>
        <p class="title2">If you signed up in the past, please enter your email and password (your id will be terminated after 5min)</p>
    </header>
    <div>
        <label for="email">Email:</label>
        <input type="text" name="email" id="email" placeholder="Email Address" value="<?php echo $inputs['email'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['email'] ?? '' ?></small>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter the password" value="<?php echo $inputs['password'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['password'] ?? '' ?></small>
    </div>
    </div>
    <small>Don't have an account? <a href="signup.php" class="signup-page">Register here</a></small>
    <button type="submit">Log in</button>
</form>
<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}
?>

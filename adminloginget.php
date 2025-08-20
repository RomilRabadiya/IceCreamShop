<link rel="stylesheet" href="romil.css">
<form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="login-form">
    <header>
        <h1 class="title">Akshar Ice-Cream and Candy (for admin)</h1>
    </header>
    <div>
        <label for="email">User name :</label>
        <input type="text" name="user" id="emails" placeholder="User name" value="<?php echo $inputs['user'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['user'] ?? '' ?></small>
    </div>
    <div>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" placeholder="Enter the password" value="<?php echo $inputs['password'] ?? '' ?>">
        <small class="error-message"><?php echo $errors['password'] ?? '' ?></small>
    </div>
    </div>
    <small>Don't have an account? <a href="adminsignup.php" class="signup-page">Register here</a></small>
    <button type="submit">Log in</button>
</form>

<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}
?>
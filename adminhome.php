<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home Page</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}

.admin-container {
    width: 80%;
    margin: 50px auto;
    text-align: center;
}

h2 {
    color: #333;
}

p {
    color: #666;
    margin-bottom: 20px;
}

a {
    display: inline-block;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
}

a:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
    <div class="admin-container">
        <h2>Welcome, Admin!</h2>
        <p>This is the admin home page.</p>
        <a href="todaycounter.php">Show today counter</a>
        <a href="allcounter.php">Show All counter</a>
        <a href="project.php">Logout</a>
    </div>
</body>
</html>
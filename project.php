<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Shop</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f8f8f8;
}

.container {
    text-align: center;
    margin-top: 100px;
}

h1 {
    color: #333;
}

p {
    color: #666;
    margin-bottom: 10px;
}

.buttons {
    margin-top: 20px;
}

.admin-btn, .customer-btn {
    display: inline-block;
    padding: 10px 20px;
    margin: 0 10px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.admin-btn:hover, .customer-btn:hover {
    background-color: #0056b3;
}

        </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Akshar Ice Cream Shop</h1>
        <p>Visit us at: gokulnagar,radar road ,jamnagar-361004</p>
        <p></p>
        <div class="buttons">
        <form action="adminindex.php" method="POST">
                    <button class="admin-btn">Login with Admin</button>
        </form>
        <form action="index.php" method="POST">
                    <button class="customer-btn">Login as a Customer</button>
        </form>
        </div>
    </div>
</body>
</html>

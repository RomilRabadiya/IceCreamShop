<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Select Quantity</title>
</head>
<body>
<th>Candy</th>
            <td>Chopati</td>
            <td><img src="chopati.jpg" alt="Chopati Ice Cream"></td>
            <td>15/-</td>
            <td>4.6</td>
</tr>
<tr>
<form action="chopatibuy.php" method="post">
    <label for="quantity">Select Quantity:</label>
    <select name="quantity" id="quantity">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    </select>
    <form action="chopatibuy1.php" method="POST">
        <button class="buy-button">Pay Now</button>
    </form>
</form>

</body>
</html>
<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'akshar');
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
if ($link === false) {
    die("ERROR: Could not connect. " . mysqli_connect_error());
} 
else {
   
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['quantity'])) {
            $quantity = $_POST['quantity'];
            session_start();
            $email = $_SESSION['email'];
            $item_name = "Chopati";
            $price = 15;
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "akshar";
            $conn = new mysqli($servername, $username, $password, $database);
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }
            $sql = "INSERT INTO buy (email, item_name, price, quantity) VALUES (?, ?, ?, ?)";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("ssii", $email, $item_name, $price, $quantity);
                if ($stmt->execute()) {
                    header("location: chopatibuy1.php");
                } else {
                    echo "Error executing SQL statement: " . $stmt->error;
                }
        
                // Close statement
                $stmt->close();
            } else {
                echo "Error preparing SQL statement: " . $conn->error;
            }
        
            // Close connection
            $conn->close();
        }
}
}
?>
<form action="home.php" method="POST">
    <button class="buy-button">Go to Home</button>
</form>
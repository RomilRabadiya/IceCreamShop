<?php 
session_start();
$email = $_SESSION['email'];
$item_name = 'mawa malai'; // Assign the item name based on your logic

if (!isset($email)) {
    die("User not logged in");
}

$price = 25;
$rating = 4.7;
$servername = "localhost";
$username = "root";
$password = "";
$database = "akshar";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT item_name FROM cart WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$item_exists = false;

while ($row = $result->fetch_assoc()) {
    if ($row['item_name'] === $item_name) {
        $item_exists = true;
        break;
    }
}
$stmt->close();

if (!$item_exists) {
    $insert_sql = "INSERT INTO cart (email, item_name, price, rating) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);
    $stmt->bind_param("ssii", $email, $item_name, $price, $rating);
    if ($stmt->execute()) {
        $_SESSION['message'] = 'Item added to cart successfully';
        header("location:home.php");
        exit();
    } else {
        echo "Error executing SQL statement: " . $stmt->error;
    }
    $stmt->close();
} else {
    echo "Item already exists in the cart.";
}

$conn->close();
?>


<form action="home.php" method="POST">
    <button class="buy-button">Go to Home</button>
</form>

<?php

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if(isset($_POST['addToCart']))
    {
        
        $Type = $_POST['type'];
        $Flavor = $_POST['flavor'];
        $Action = $_POST['action'];
        $Price = $_POST['price'];
        $Rating = $_POST['rating'];

        define('DB_SERVER', '127.0.0.1');
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', ''); 
        define('DB_NAME', 'akshar');
        $link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

        $read= "INSERT INTO `cart`(`type`, `flavour`, `action`, `price`, `rating`) VALUES ('$Type','$Flavor','$Action','$Price','$Rating')";

        $r = mysqli_query($link , $read);
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ice Cream Menu</title>
    <link rel="stylesheet" href="romil.css">
</head>
<body>
<div class="menu">
    <h1>Ice Cream Menu</h1>
    <p>Login id is: <?php session_start();$email = $_SESSION['email']; 
            echo $email; ?></p> 
    <a href="cart.php"><button>CART</button></a>
    <table>
        <tr>
            <th>Type</th>
            <th>Flavor</th>
            <th>Image</th>
            <th>price</th>
            <th>rating</th>
            <th>action</th>
        </tr>
        <tr>
        <th>Ice cream</th>
            <td>Vanilla</td>
            <td><img src="vanilla.jpg" alt="Vanilla Ice Cream"></td>
            <td>20/-</td>
            <td>4.5</td>
            <td>
            <form action="vanillabuy.php" method="POST">
                    <button class="buy-button">Buy Now</button>
                </form>
                <form action="vanillacart.php" method="POST">
                    <button type="submit" class="cart-button" name="addToCart">Add to Cart</button>
                    <small class="error-message"><?php echo $errors['vanilla'] ?? '' ?></small>
                </form>
            </td>
        </tr>
        <tr>
        <th>Ice cream</th>
            <td>Kiwi Delight</td>
            <td><img src="kiwi_delight.jpg" alt="Kiwi Delight Ice Cream"></td>
            <td>35/-</td>
            <td>4.2</td>
            <td>
                <form action="kiwibuy.php" method="POST">
                    <button class="buy-button">Buy Now</button>
                </form>
                <form action="kiwicart.php" method="POST">
                    <button type="submit" class="cart-button" name="addToCart">Add to Cart</button>
                </form>
                <small class="error-message"><?php echo $errors['kiwi'] ?? '' ?></small>
            </td>
        </tr>
        <tr>
        <th>Candy</th>
            <td>Chopati</td>
            <td><img src="chopati.jpg" alt="Chopati Ice Cream"></td>
            <td>15/-</td>
            <td>4.6</td>
            <td>
                <form action="chopatibuy.php" method="POST">
                    <button class="buy-button">Buy Now</button>
                </form>
                <form action="chopaticart.php" method="POST">
                    <button type="submit" class="cart-button" name="addToCart">Add to Cart</button>
                </form>
            </td>
        </tr>
        <tr>
        <th>Candy</th>
            <td>Mawa Malai</td>
            <td><img src="mawa_malai.webp" alt="Mawa Malai Ice Cream"></td>
            <td>25/-</td>
            <td>4.7</td>
            <td>
                <form action="mawa_malaibuy.php" method="POST">
                    <button class="buy-button" >Buy Now</button>
                </form>
                <form action="mawa_malaicart.php" method="POST">
                    <button type="submit" class="cart-button" name="addToCart">Add to Cart</button>
                </form>
            </td>
        </tr>
    </table>
    <form action="index.php" method="GET">
                    <button type="submit" class="cart-button" name="addToCart">Logout</button>
                </form>
</div>

</body>
</html>


<?php
if (isset($_GET['msg'])) {
    echo "<h1>{$_GET['msg']}</h1>";
}
?>

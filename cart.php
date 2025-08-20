<!DOCTYPE html>
<html>
<head>
    <title>Go to Home Button</title>
    <style>
        .home-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 30px;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        .home-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <a href="home.php" class="home-btn">Go to Home</a>
</body>
</html>
<?php
require_once "signupconfig.php";

$sql = "SELECT * FROM cart";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $sum = 0;
    session_start();
    $email = $_SESSION['email'];
    if (mysqli_num_rows($result) > 0) {
        $count=1;
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th style='padding: 8px; text-align: left;'>ID</th><th style='padding: 8px; text-align: left;'>Item name</th><th style='padding: 8px; text-align: left;'>price</th><th style='padding: 8px; text-align: left;'>Image</th><th style='padding: 8px; text-align: left;'>Rating</th><th style='padding: 8px; text-align: left;'></th>";
        while($row = mysqli_fetch_assoc($result)) {
            if($row['email']==$email)
            {
                echo "<tr>";
            echo "<td style='padding: 8px;'>" . $count . "</td>";
            echo "<td style='padding: 8px;'>" . $row["item_name"] . "</td>";
            echo "<td style='padding: 8px;'>" . $row["price"] . "</td>";
            if ($row['item_name'] === "mawa malai") {
                echo '<td><img src="mawa_malai.webp" style="width: 140px; height:150px; margin:50px 10px 10px 50px;" alt="Mawa Malai"></td>';
            }
            if ($row['item_name'] === "vanilla") {
                echo '<td><img src="vanilla.jpg" style="width: 140px; height:150px; margin:50px 10px 10px 50px;" alt="Mawa Malai"></td>';
            }
            if ($row['item_name'] === "kiwi delight") {
                echo '<td><img src="kiwi_delight.jpg" style="width: 140px; height:150px; margin:50px 10px 10px 50px;" alt="Mawa Malai"></td>';
            }          
            if ($row['item_name'] === "chopati") {
                echo '<td><img src="chopati.jpg" style="width: 140px; height:150px; margin:50px 10px 10px 50px;" alt="Mawa Malai"></td>';
            }
            echo "<td style='padding: 8px;'>" . $row["rating"] . "</td>";
            if ($row['item_name'] === "mawa malai") {
                echo "<td style='padding: 8px;'><form action='mawa_malaibuy.php' method='POST'><button>Buy Now</button></form></td>";
            }
            if ($row['item_name'] === "vanilla") {
                echo "<td style='padding: 8px;'><form action='vanillabuy.php' method='POST'><button>Buy Now</button></form></td>";
            }
            if ($row['item_name'] === "kiwi delight") {
                echo "<td style='padding: 8px;'><form action='kiwibuy.php' method='POST'><button>Buy Now</button></form></td>";
            }          
            if ($row['item_name'] === "chopati") {
                echo "<td style='padding: 8px;'><form action='chopatibuy.php' method='POST'><button>Buy Now</button></form></td>";
            }
            echo "</tr>";
            $count++;
            }
        }
        echo "</table>";
    } else {
        echo "No records found.";
    }
} else {
    echo "Oops! Something went wrong. Please try again later.";
}
mysqli_stmt_close($stmt);
mysqli_close($link);
?>
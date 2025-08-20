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
    <a href="adminhome.php" class="home-btn">Go to Home</a>
</body>
</html>
<?php
require_once "signupconfig.php";
$today = date('Y-m-d');
$sql = "SELECT * FROM buy WHERE DATE(purchase_date) = ?";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "s", $today);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $sum = 0;
    if (mysqli_num_rows($result) > 0) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th style='padding: 8px; text-align: left;'>ID</th><th style='padding: 8px; text-align: left;'>Email</th><th style='padding: 8px; text-align: left;'>Item-name</th><th style='padding: 8px; text-align: left;'>Price</th><th style='padding: 8px; text-align: left;'>Quantity</th><th style='padding: 8px; text-align: left;'>GST</th><th style='padding: 8px; text-align: left;'>Total payment</th><th style='padding: 8px; text-align: left;'>Purchase_date</th></tr>";
        while($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td style='padding: 8px;'>" . $row["id"] . "</td>";
            echo "<td style='padding: 8px;'>" . $row["email"] . "</td>";
            echo "<td style='padding: 8px;'>" . $row["item_name"] . "</td>";
            echo "<td style='padding: 8px;'>" . $row["price"] . "</td>";
            echo "<td style='padding: 8px;'>" . $row["quantity"] . "</td>";
            echo "<td style='padding: 8px;'>" . 1.5 . "</td>";
            echo "<td style='padding: 8px;'>" . $row["quantity"]*($row["price"]+1.5) . "</td>";
            echo "<td style='padding: 8px;'>" . $row["purchase_date"] . "</td>";
            echo "</tr>";
            $sum+=$row["quantity"]*($row["price"]+1.5);
        }
        echo "<tr>";
        echo "<td colspan='6' style='text-align: center;font-size:30px;'>Total counter</td>";
        echo "<td style='font-weight: bold;font-size:30px;'>$sum</td>";
        echo "<td style='font-size:30px;'>For today</td>";
        echo "</tr>";
        echo "</table>";
    } else {
        echo "No records found in the last 1 day.";
    }
} else {
    echo "Oops! Something went wrong. Please try again later.";
}
mysqli_stmt_close($stmt);
mysqli_close($link);
?>

<h1 class="payment-message" style="color: green;font-weight: bold;font-size:50px;">Payment stoped!</h1>

<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "akshar";
$conn = new mysqli($servername, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT MAX(id) AS max_id FROM buy";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
$max_id = $row['max_id'];
$sql_delete = "DELETE FROM buy WHERE id = $max_id";

if (mysqli_query($conn, $sql_delete)) {
    header("location: home.php");
} else {
    echo "Error deleting last row: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

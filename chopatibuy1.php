

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vanilla Ice Cream Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .invoice {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 20px;
            max-width: 400px;
            margin: 0 auto;
            background-color: #f9f9f9;
        }
        .invoice h2 {
            text-align: center;
        }
        .invoice table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .invoice th, .invoice td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .invoice th {
            background-color: #f2f2f2;
        }
        .invoice .total {
            font-weight: bold;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        header {
            text-align: center;
            background-color: #333;
            color: white;
            margin-top: 30px;
            font-size: 15px;
        }
        .payment-options {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .payment-button {
            padding: 15px 25px;
            margin: 10px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            background-color: #555;
            color: white;
            height: 80px;
        }
        .payment-button:hover {
            background-color: #444;
        }
        #paypal {
            background-color: #007bff;
        }
        #credit-card {
            background-color: #4caf50;
        }
        #bitcoin {
            background-color: #f2a900;
        }
        .stop-button {
            width: 400px;
            height: 70px;
            font-size: 30px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="invoice">
        <h2>Your Bill</h2>
        <table>
            <tr>
                <th>Item</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
            </tr>
            <tr>
                <td>Chopati Candy</td>
                <td>
                    <?php
                    session_start();
                    if (isset($_SESSION['quantity'])) {
                        $quantity = $_SESSION['quantity'];
                    } else {
                        $quantity = 0; // Fallback value if not set
                    }
                    echo $quantity . " serving"; 
                    ?>
                </td>
                <td>15</td>
                <td><?php echo $quantity * 15; ?></td>
            </tr>
            <tr>
                <td>GST(/- per unit)</td>
                <td></td>
                <td>1.5</td>
                <td><?php echo $quantity * 1.5; ?></td>
            </tr>
            <tr class="total">
                <td colspan="3">Total</td>
                <td><?php echo $quantity * 16.5; ?></td>
            </tr>
        </table>
        <header>
            <h1>Choose Your Payment Method</h1>
        </header>
        <div class="payment-options">
            <form action="vanilladelete2.php" method="POST">
                <button class="payment-button" id="paypal">Pay with G-pay</button>
            </form>
            <form action="vanilladelete2.php" method="POST">
                <button class="payment-button" id="credit-card">Pay with Credit Card</button>
            </form>
            <form action="vanilladelete2.php" method="POST">
                <button class="payment-button" id="bitcoin">Payment in cash</button>
            </form>
        </div>
        <form action="vanilladelete.php" method="POST">
            <button class="stop-button" id="stop-payment">Stop payment</button>
        </form>
    </div>
    <?php
    if (isset($_GET['msg'])) {
        echo "<h1>{$_GET['msg']}</h1>";
    }
    ?>
</body>
</html>

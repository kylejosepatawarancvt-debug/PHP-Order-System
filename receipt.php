<?php
date_default_timezone_set('Asia/Manila');

// Prices:
$prices = [
    "Burger" => 50,
    "Fries"  => 75,
    "Steak"  => 150
];

$order = $_POST['order'];
$qty = $_POST['qty'];
$cash = $_POST['cash'];

$price = $prices[$order];
$total = $price * $qty;
$change = $cash - $total;
?>

<!DOCTYPE html>
<html>
<head>
    <title>RECEIPT</title>
    <style>
        body { font-family: serif; font-size: 28px; margin: 40px; }
    </style>
</head>
<body>

<h1>RECEIPT</h1>

<p>Total Price: <strong><?php echo $total; ?></strong></p>
<p>You paid: <strong><?php echo $cash; ?></strong></p>
<p>CHANGE: <strong><?php echo $change; ?></strong></p>

<p><?php echo date("F d, Y - h:i:s A"); ?></p>

</body>
</html>

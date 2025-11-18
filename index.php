<!DOCTYPE html>
<html>
<head>
    <title>Menu</title>
    <style>
        body { font-family: serif; font-size: 24px; margin: 40px; }
        table { border-collapse: collapse; width: 400px; margin-bottom: 20px; }
        table, th, td { border: 1px solid black; padding: 10px; }
        input, select { padding: 8px; font-size: 20px; margin-bottom: 15px; }
        button { padding: 10px 20px; font-size: 20px; }
    </style>
</head>
<body>

<h1>Menu</h1>

<table>
    <tr>
        <th>Order</th>
        <th>Amount</th>
    </tr>
    <tr>
        <td>Burger</td>
        <td>50</td>
    </tr>
    <tr>
        <td>Fries</td>
        <td>75</td>
    </tr>
    <tr>
        <td>Steak</td>
        <td>150</td>
    </tr>
</table>

<form action="receipt.php" method="POST">

    <label>Select an order:</label>
    <select name="order" required>
        <option value="Burger">Burger</option>
        <option value="Fries">Fries</option>
        <option value="Steak">Steak</option>
    </select>
    <br>

    <label>Quantity:</label>
    <input type="number" name="qty" min="1" required>
    <br>

    <label>Cash:</label>
    <input type="number" name="cash" min="1" required>
    <br>

    <button type="submit">Submit</button>

</form>

</body>
</html>

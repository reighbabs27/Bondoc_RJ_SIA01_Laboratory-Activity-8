<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Checkout</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 400px; margin: 0 auto; }
        input, button { display: block; width: 100%; margin: 10px 0; padding: 10px; }
        button { background: #6772e5; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Checkout Form</h1>
    <p>This form manually submits data to checkout.php to test if the process works.</p>

    <form action="checkout.php" method="POST">
        <label>Product ID:</label>
        <input type="text" name="product_id" value="prod_test123" required>

        <label>Product Name:</label>
        <input type="text" name="product_name" value="Test Product" required>

        <label>Product Price:</label>
        <input type="number" name="product_price" value="10.00" step="0.01" required>

        <button type="submit">Test Checkout</button>
    </form>

    <p><a href="products.php">← Back to Products</a></p>
    <p><a href="debug_checkout.log" target="_blank">View Checkout Debug Log</a></p>
</body>
</html>
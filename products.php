<?php
require_once 'config.php';

$config = require 'config.php';

// Set your secret key
\Stripe\Stripe::setApiKey($config['secret_key']);

try {
    // Fetch all products from Stripe
    $products = \Stripe\Product::all(['limit' => 100]);

    // Also fetch prices to get accurate pricing information
    $prices = \Stripe\Price::all(['limit' => 100]);
    $priceMap = [];
    foreach ($prices->data as $price) {
        // Include all active prices (both one-time and recurring)
        if ($price->active) {
            $priceMap[$price->product] = $price;
        }
    }

} catch (\Stripe\Exception\ApiErrorException $e) {
    echo 'Error: ' . $e->getMessage();
    $products = null;
    $priceMap = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store - Shop Premium Products</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        .product-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #f0f0f0;
        }
        .product-info {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .product-name {
            font-size: 1.3em;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        .product-description {
            color: #666;
            margin-bottom: 15px;
            font-size: 0.95em;
            line-height: 1.5;
            flex-grow: 1;
        }
        .product-price {
            font-size: 1.5em;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 20px;
        }
        .buy-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        .buy-button:hover:not(:disabled) {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        .buy-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .error {
            background-color: #fee;
            color: #c33;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #c33;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🛍️ Premium Store</h1>
            <p>Discover and purchase our curated collection of products</p>
        </div>

        <?php if (isset($e)): ?>
            <div class="error">
                <strong>Error:</strong> <?php echo $e->getMessage(); ?>
            </div>
        <?php elseif ($products && count($products->data) > 0): ?>
            <div class="products-grid">
            <?php foreach ($products->data as $product):
                $price = isset($priceMap[$product->id]) ? $priceMap[$product->id] : null;
                $displayPrice = 0;
                $priceId = '';

                if ($price) {
                    $displayPrice = $price->unit_amount / 100; // Convert from cents
                    $priceId = $price->id;
                } elseif (isset($product->metadata['price'])) {
                    $displayPrice = (float)$product->metadata['price'];
                }
            ?>
                <div class="product-card">
                    <?php if (!empty($product->images) && isset($product->images[0])): ?>
                        <img src="<?php echo htmlspecialchars($product->images[0]); ?>" alt="<?php echo htmlspecialchars($product->name); ?>" class="product-image">
                    <?php else: ?>
                        <div class="product-image" style="display: flex; align-items: center; justify-content: center; color: #999; font-size: 14px;">
                            📷 No Image
                        </div>
                    <?php endif; ?>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product->name); ?></div>
                        <div class="product-description">
                            <?php echo htmlspecialchars($product->description ?? 'Premium quality product'); ?>
                        </div>
                        <div class="product-price">$<?php echo number_format($displayPrice, 2); ?></div>
                        <form action="checkout.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product->name); ?>">
                            <input type="hidden" name="product_price" value="<?php echo $displayPrice; ?>">
                            <button type="submit" class="buy-button" <?php echo ($displayPrice <= 0 ? 'disabled' : ''); ?>>
                                <?php echo ($displayPrice <= 0 ? 'Price Not Available' : '🛒 Buy Now'); ?>
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="error">
            <strong>❌ No products found.</strong> Please check your Stripe configuration and ensure you have products in your Stripe dashboard.
        </div>
    <?php endif; ?>
    </div>
</body>
</html>
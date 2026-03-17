<?php
require_once 'config.php';

$config = require 'config.php';
\Stripe\Stripe::setApiKey($config['secret_key']);

$api_status = 'unknown';
$products_count = 0;
$test_mode = false;

try {
    // Test API connection by fetching account info
    $account = \Stripe\Account::retrieve();
    $api_status = 'connected';

    // Check if we're in test mode
    $test_mode = strpos($config['secret_key'], 'sk_test_') === 0;

    // Get product count
    $products = \Stripe\Product::all(['limit' => 1]);
    $products_count = $products->data ? count(\Stripe\Product::all(['limit' => 100])->data) : 0;

} catch (\Stripe\Exception\ApiErrorException $e) {
    $api_status = 'error: ' . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stripe Integration Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .test-container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .status-indicator {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
            margin-left: 10px;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
        }
        .status-error {
            background-color: #f8d7da;
            color: #721c24;
        }
        .status-warning {
            background-color: #fff3cd;
            color: #856404;
        }
        .test-section {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .test-button {
            background-color: #6772e5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            transition: background-color 0.2s;
        }
        .test-button:hover {
            background-color: #5469d4;
        }
        .test-button.secondary {
            background-color: #6c757d;
        }
        .test-button.secondary:hover {
            background-color: #545b62;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>🔧 Stripe Integration Test</h1>

        <div class="test-section">
            <h3>API Connection Status:
                <span class="status-indicator <?php echo $api_status === 'connected' ? 'status-success' : 'status-error'; ?>">
                    <?php echo $api_status === 'connected' ? 'Connected' : 'Error'; ?>
                </span>
            </h3>
            <?php if ($api_status !== 'connected'): ?>
                <p><strong>Error:</strong> <?php echo htmlspecialchars($api_status); ?></p>
                <p>Check your .env file and ensure your Stripe API keys are correct.</p>
            <?php endif; ?>
        </div>

        <div class="test-section">
            <h3>Environment:
                <span class="status-indicator <?php echo $test_mode ? 'status-warning' : 'status-success'; ?>">
                    <?php echo $test_mode ? 'Test Mode' : 'Live Mode'; ?>
                </span>
            </h3>
            <p>Products Found: <?php echo $products_count; ?></p>
        </div>

        <div class="test-section">
            <h3>Quick Actions</h3>
            <a href="products.php" class="test-button">View Products</a>
            <a href="https://dashboard.stripe.com/test/products" class="test-button secondary" target="_blank">Stripe Dashboard</a>
            <a href="https://docs.stripe.com/testing" class="test-button secondary" target="_blank">Test Cards</a>
        </div>

        <?php if ($api_status === 'connected' && $products_count > 0): ?>
        <div class="test-section">
            <h3>✅ Ready for Testing</h3>
            <p>Your Stripe integration is properly configured. You can now:</p>
            <ol>
                <li>Visit the <a href="products.php">products page</a></li>
                <li>Click "Buy Now" on any product</li>
                <li>Use test card: <code>4242 4242 4242 4242</code></li>
                <li>Complete the payment flow</li>
            </ol>
        </div>
        <?php elseif ($api_status === 'connected' && $products_count === 0): ?>
        <div class="test-section">
            <h3>⚠️ No Products Found</h3>
            <p>You need to create products in your Stripe Dashboard first.</p>
            <a href="https://dashboard.stripe.com/test/products" class="test-button" target="_blank">Create Products</a>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
require_once 'config.php';

$config = require 'config.php';

// Set your secret key
\Stripe\Stripe::setApiKey($config['secret_key']);

// Debug logging
$debug_log = __DIR__ . '/debug_checkout.log';
file_put_contents($debug_log, date('Y-m-d H:i:s') . " - Checkout accessed\n", FILE_APPEND);
file_put_contents($debug_log, "Request method: " . $_SERVER['REQUEST_METHOD'] . "\n", FILE_APPEND);
file_put_contents($debug_log, "POST data: " . print_r($_POST, true) . "\n", FILE_APPEND);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;

    // Validate input
    if (empty($product_id) || empty($product_name)) {
        die('Invalid product data: missing product information');
    }

    if ($product_price <= 0) {
        die('Invalid product data: missing price information');
    }

    try {
        file_put_contents($debug_log, "Creating checkout session for product: $product_name ($product_price)\n", FILE_APPEND);
        $line_items = [];

        // Always use price_data for one-time payments to avoid recurring price issues
        $line_items[] = [
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => $product_name,
                ],
                'unit_amount' => (int)($product_price * 100), // Convert to cents
            ],
            'quantity' => 1,
        ];

        // Create a checkout session
        $checkout_session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $line_items,
            'mode' => 'payment',
            'success_url' => 'http://localhost/RJB_stripe_php-app/success.php?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => 'http://localhost/RJB_stripe_php-app/cancel.php',
            'customer_email' => null, // Optional: pre-fill customer email if available
            // The following fields are removed to avoid requiring an address during checkout.
            // Stripe Checkout will still ask for payment card details.
            'metadata' => [
                'product_id' => $product_id,
                'product_name' => $product_name,
            ],
            // Automatic tax requires a valid company address in your Stripe dashboard.
            // Disable it by default when working in test mode.
            'automatic_tax' => [
                'enabled' => ($config['automatic_tax_enabled'] ?? false),
            ],
            'tax_rates' => [], // Add tax rates if needed
        ]);

        file_put_contents($debug_log, "Checkout session created successfully: " . $checkout_session->id . "\n", FILE_APPEND);
        file_put_contents($debug_log, "Redirecting to: " . $checkout_session->url . "\n\n", FILE_APPEND);

        // Redirect to Stripe Checkout
        // First show a brief loading page, then redirect
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Redirecting to Checkout...</title>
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
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    padding: 20px;
                }
                .loading-container {
                    background: white;
                    border-radius: 15px;
                    padding: 50px;
                    max-width: 600px;
                    width: 100%;
                    box-shadow: 0 20px 60px rgba(0,0,0,0.3);\n                    text-align: center;
                }
                h2 {
                    color: #333;
                    font-size: 1.8em;
                    margin-bottom: 15px;
                }
                p {
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 1.05em;
                }
                .loading-spinner {
                    border: 5px solid #f0f0f0;
                    border-top: 5px solid #667eea;
                    border-radius: 50%;
                    width: 50px;
                    height: 50px;
                    animation: spin 1s linear infinite;
                    margin: 30px auto;
                }
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                .order-summary {
                    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                    padding: 25px;
                    border-radius: 10px;
                    margin: 30px 0;
                    text-align: left;
                    border: 1px solid #dee2e6;
                }
                .order-summary h3 {
                    margin-bottom: 20px;
                    color: #333;
                    font-size: 1.1em;
                }
                .item {
                    display: flex;
                    justify-content: space-between;
                    margin-bottom: 12px;
                    font-size: 0.95em;
                }
                .item-label {
                    color: #555;
                }
                .item-value {
                    color: #333;
                    font-weight: 600;
                }
                .total-line {
                    border-top: 2px solid #dee2e6;
                    padding-top: 12px;
                    margin-top: 12px;
                    font-size: 1.1em;
                }
                .redirect-link {
                    color: #667eea;
                    text-decoration: none;
                    font-weight: 600;
                }
                .redirect-link:hover {
                    text-decoration: underline;
                }
            </style>
            <script>
                // Auto-redirect after 2 seconds
                setTimeout(function() {
                    window.location.href = '<?php echo htmlspecialchars($checkout_session->url); ?>';
                }, 2000);
            </script>
        </head>
        <body>
            <div class="loading-container">
                <div class="loading-spinner"></div>
                <h2>🔒 Securing Your Order</h2>
                <p>Preparing to send you to Stripe's secure checkout...</p>

                <div class="order-summary">
                    <h3>📦 Order Summary</h3>
                    <div class="item">
                        <span class="item-label">Product:</span>
                        <span class="item-value"><?php echo htmlspecialchars($product_name); ?></span>
                    </div>
                    <div class="item">
                        <span class="item-label">Price:</span>
                        <span class="item-value">$<?php echo number_format($product_price, 2); ?></span>
                    </div>
                    <div class="item total-line">
                        <span class="item-label">Total Charge:</span>
                        <span class="item-value">$<?php echo number_format($product_price, 2); ?></span>
                    </div>
                </div>

                <p style="font-size: 0.95em; color: #999;">If you're not automatically redirected, <a href="<?php echo htmlspecialchars($checkout_session->url); ?>" class="redirect-link">click here</a>.</p>
            </div>
        </body>
        </html>
        <?php
        exit();

    } catch (\Stripe\Exception\ApiErrorException $e) {
        file_put_contents($debug_log, "Stripe API Error: " . $e->getMessage() . "\n\n", FILE_APPEND);
        // Display error page instead of just echoing
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Checkout Error</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    max-width: 600px;
                    margin: 50px auto;
                    padding: 20px;
                    text-align: center;
                    background-color: #f5f5f5;
                }
                .error-container {
                    background: white;
                    border-radius: 8px;
                    padding: 40px;
                    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                }
                .error-icon {
                    color: #dc3545;
                    font-size: 4em;
                    margin-bottom: 20px;
                }
                h2 {
                    color: #dc3545;
                    margin-bottom: 20px;
                }
                p {
                    color: #666;
                    margin-bottom: 30px;
                }
                .back-button {
                    background-color: #6772e5;
                    color: white;
                    border: none;
                    padding: 12px 24px;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 1em;
                    text-decoration: none;
                    display: inline-block;
                    transition: background-color 0.2s;
                }
                .back-button:hover {
                    background-color: #5469d4;
                }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-icon">⚠️</div>
                <h2>Checkout Error</h2>
                <p>There was an error processing your checkout. Please try again.</p>
                <p><small>Error: <?php echo htmlspecialchars($e->getMessage()); ?></small></p>
                <a href="products.php" class="back-button">Back to Store</a>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
} else {
    // If someone tries to access checkout.php directly
    file_put_contents($debug_log, "Direct access attempt (GET), redirecting to products.php\n\n", FILE_APPEND);
    header('Location: products.php');
    exit();
}
?>
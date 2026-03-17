<?php
require_once 'config.php';

$config = require 'config.php';
\Stripe\Stripe::setApiKey($config['secret_key']);

$session = null;
$payment_status = 'unknown';

if (isset($_GET['session_id'])) {
    try {
        $session = \Stripe\Checkout\Session::retrieve($_GET['session_id']);
        $payment_status = $session->payment_status;
    } catch (\Stripe\Exception\ApiErrorException $e) {
        $payment_status = 'error';
    }
}
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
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
        .success-container {
            background: white;
            border-radius: 15px;
            padding: 50px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        .success-icon {
            font-size: 5em;
            margin-bottom: 25px;
            animation: bounceIn 0.8s ease;
        }
        @keyframes bounceIn {
            0% { transform: scale(0); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: scale(1); }
        }
        h2 {
            color: #27ae60;
            margin-bottom: 15px;
            font-size: 2em;
        }
        p {
            color: #555;
            margin-bottom: 25px;
            font-size: 1.1em;
            line-height: 1.6;
        }
        .payment-details {
            background-color: #f8fafb;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: left;
            border: 1px solid #e0e0e0;
        }
        .payment-details h3 {
            margin-bottom: 15px;
            color: #333;
            font-size: 1.1em;
        }
        .payment-details p {
            margin-bottom: 10px;
            font-size: 0.95em;
            text-align: left;
        }
        .detail-label {
            font-weight: 600;
            color: #333;
        }
        .detail-value {
            color: #666;
        }
        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
        }
        .back-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <div class="success-icon">✓</div>
        <h2>Payment Successful!</h2>
        <p>Thank you for your purchase. Your payment has been processed successfully.</p>

        <?php if ($session && $payment_status === 'paid'): ?>
            <div class="payment-details">
                <h3>Payment Details</h3>
                <p><strong>Session ID:</strong> <?php echo htmlspecialchars($session->id); ?></p>
                <p><strong>Amount:</strong> $<?php echo number_format($session->amount_total / 100, 2); ?></p>
                <p><strong>Currency:</strong> <?php echo strtoupper($session->currency); ?></p>
                <p><strong>Status:</strong> <span class="status-badge status-success">Paid</span></p>
                <?php if ($session->customer_email): ?>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($session->customer_email); ?></p>
                <?php endif; ?>
            </div>
        <?php elseif ($payment_status === 'error'): ?>
            <div class="payment-details">
                <p><strong>Status:</strong> <span class="status-badge status-error">Verification Failed</span></p>
                <p>Please contact support if you believe this is an error.</p>
            </div>
        <?php endif; ?>

        <a href="products.php" class="back-button">Continue Shopping</a>
    </div>
</body>
</html>
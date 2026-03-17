<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Cancelled</title>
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
        .cancel-container {
            background: white;
            border-radius: 15px;
            padding: 50px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }
        .cancel-icon {
            color: #e74c3c;
            font-size: 5em;
            margin-bottom: 25px;
            animation: shake 0.6s ease;
        }
        @keyframes shake {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }
        h2 {
            color: #e74c3c;
            margin-bottom: 15px;
            font-size: 2em;
        }
        p {
            color: #555;
            margin-bottom: 10px;
            font-size: 1.05em;
            line-height: 1.6;
        }
        .help-text {
            background-color: #fff3cd;
            padding: 25px;
            border-radius: 10px;
            margin: 30px 0;
            border-left: 4px solid #ffc107;
            text-align: left;
        }
        .help-text strong {
            display: block;
            margin-bottom: 15px;
            color: #333;
            font-size: 1.05em;
        }
        .help-text ul {
            margin: 0 0 0 20px;
            color: #555;
        }
        .help-text li {
            margin-bottom: 8px;
            line-height: 1.6;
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
    <div class="cancel-container">
        <div class="cancel-icon">✕</div>
        <h2>Payment Cancelled</h2>
        <p>Your payment was cancelled. You may try again whenever you're ready.</p>

        <div class="help-text">
            <strong>Need help?</strong>
            <ul>
                <li>Check your payment information and try again</li>
                <li>Ensure your card has sufficient funds</li>
                <li>Contact your bank if you continue having issues</li>
                <li>Try a different payment method</li>
            </ul>
        </div>

        <a href="products.php" class="back-button">Back to Store</a>
    </div>
</body>
</html>
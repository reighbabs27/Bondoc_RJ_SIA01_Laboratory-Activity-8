<?php
require_once 'config.php';
$config = require 'config.php';

echo "Testing Stripe Configuration:\n";
echo "Secret key loaded: " . (strpos($config['secret_key'], 'sk_test_') === 0 ? 'YES' : 'NO') . "\n";
echo "Publishable key loaded: " . (strpos($config['publishable_key'], 'pk_test_') === 0 ? 'YES' : 'NO') . "\n";

echo "\nTesting Stripe API connection:\n";
try {
    \Stripe\Stripe::setApiKey($config['secret_key']);
    $account = \Stripe\Account::retrieve();
    echo "API Connection: SUCCESS\n";
    echo "Account ID: " . $account->id . "\n";
} catch (\Stripe\Exception\ApiErrorException $e) {
    echo "API Connection: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting Prices:\n";
try {
    $prices = \Stripe\Price::all(['limit' => 10]);
    echo "Prices found: " . count($prices->data) . "\n";
    foreach ($prices->data as $price) {
        echo "- " . $price->id . ": $" . ($price->unit_amount / 100) . " (" . $price->type . ")\n";
    }
} catch (\Stripe\Exception\ApiErrorException $e) {
    echo "Prices fetch: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting Checkout Session Creation:\n";
try {
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => [[
            'price_data' => [
                'currency' => 'usd',
                'product_data' => [
                    'name' => 'Test Product',
                ],
                'unit_amount' => 1000, // $10.00
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => 'http://localhost/RJB_stripe_php-app/success.php?session_id={CHECKOUT_SESSION_ID}',
        'cancel_url' => 'http://localhost/RJB_stripe_php-app/cancel.php',
    ]);
    echo "Checkout session created: SUCCESS\n";
    echo "Session URL: " . $checkout_session->url . "\n";
} catch (\Stripe\Exception\ApiErrorException $e) {
    echo "Checkout session creation: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
}
?>
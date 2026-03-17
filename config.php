<?php
require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

return [
    'secret_key' => $_ENV['STRIPE_SECRET_KEY'],
    'publishable_key' => $_ENV['STRIPE_PUBLISHABLE_KEY'],
    // Set this to true after configuring your Stripe account with a valid head office address
    // (Dashboard → Settings → Financial connections → Reported address / Business settings).
    'automatic_tax_enabled' => isset($_ENV['STRIPE_AUTOMATIC_TAX']) ? filter_var($_ENV['STRIPE_AUTOMATIC_TAX'], FILTER_VALIDATE_BOOLEAN) : false,
];
<?php
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_your_secret_key_here');

header('Content-Type: application/json');

try {
    // Amount is in cents (e.g., 2500 = $25.00)
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => 2500,
        'currency' => 'usd',
        'automatic_payment_methods' => ['enabled' => true],
    ]);

    echo json_encode(['clientSecret' => $paymentIntent->client_secret]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
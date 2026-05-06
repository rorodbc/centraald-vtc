<?php
session_start();

// Constantes
define('STRIPE_SECRET_KEY', '');
define('ADMIN_EMAIL', 'contact@moseraigc.com');
define('SITE_URL', 'http://localhost/Cental');
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'central');

require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// Récupération des données
$client_email = isset($_POST['client_email']) ? trim($_POST['client_email']) : '';
$client_phone = isset($_POST['client_phone']) ? trim($_POST['client_phone']) : '';
$car_type = isset($_POST['car_type']) ? trim($_POST['car_type']) : '';
$pickup_address = isset($_POST['pickup_address']) ? trim($_POST['pickup_address']) : '';
$dropoff_address = isset($_POST['dropoff_address']) ? trim($_POST['dropoff_address']) : '';
$pickup_city = isset($_POST['pickup_city']) ? trim($_POST['pickup_city']) : '';
$dropoff_city = isset($_POST['dropoff_city']) ? trim($_POST['dropoff_city']) : '';
$pickup_datetime = isset($_POST['pickup_datetime']) ? trim($_POST['pickup_datetime']) : '';
$distance = isset($_POST['distance']) ? floatval($_POST['distance']) : 0;
$total_price = isset($_POST['total_price']) ? floatval($_POST['total_price']) : 0;
$deposit_amount = isset($_POST['deposit_amount']) ? floatval($_POST['deposit_amount']) : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$pickup_location = $pickup_city . ' ' . $pickup_address;
$dropoff_location = $dropoff_city . ' ' . $dropoff_address;
$booking_id = 'VTC' . date('Ymd') . rand(10000, 99999);
$rest_amount = $total_price - $deposit_amount;

// Validation
if (!filter_var($client_email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Email invalide']);
    exit;
}

if ($deposit_amount <= 0) {
    echo json_encode(['success' => false, 'error' => 'Montant invalide, veuillez rafraîchir la page']);
    exit;
}

if ($pickup_city === $dropoff_city) {
    echo json_encode(['success' => false, 'error' => 'La ville de départ et de destination ne peuvent pas être identiques']);
    exit;
}

try {
    // Création session Stripe
    $checkout_session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'customer_email' => $client_email,
        'line_items' => [[
            'price_data' => [
                'currency' => 'eur',
                'product_data' => [
                    'name' => 'Centraald VTC - Frais d\'Approche 20€',
                    'description' => "Trajet: " . substr($pickup_location, 0, 100) . " → " . substr($dropoff_location, 0, 100),
                ],
                'unit_amount' => intval($deposit_amount * 100),
            ],
            'quantity' => 1,
        ]],
        'mode' => 'payment',
        'success_url' => SITE_URL . '/success.php?booking_id=' . $booking_id,
        'cancel_url' => SITE_URL . '/cancel.php',
        'metadata' => [
            'booking_id' => $booking_id,
            'client_email' => $client_email,
            'client_phone' => $client_phone
        ]
    ]);

    // Sauvegarde en base de données
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($checkout_session && $checkout_session->id && !$conn->connect_error) {
        $stmt = $conn->prepare("INSERT INTO bookings (booking_id, client_email, client_phone, car_type, pickup_location, dropoff_location, pickup_datetime, distance, total_price, deposit_amount, stripe_session_id, status, message) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $status = 'pending_payment';

        $stmt->bind_param(
            "sssssssdddsss",
            $booking_id,
            $client_email,
            $client_phone,
            $car_type,
            $pickup_location,
            $dropoff_location,
            $pickup_datetime,
            $distance,
            $total_price,
            $deposit_amount,
            $checkout_session->id,
            $status,
            $message
        );
        $stmt->execute();
        $stmt->close();
        $conn->close();
    }

    $_SESSION['session_id'] = $checkout_session->id;

    echo json_encode([
        'success' => true,
        'checkout_url' => $checkout_session->url,
        'booking_id' => $booking_id
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}


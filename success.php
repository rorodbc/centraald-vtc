<?php
session_start();

$booking_id = isset($_GET['booking_id']) ? htmlspecialchars($_GET['booking_id']) : '';
$session_id = isset($_SESSION['session_id']) ? htmlspecialchars($_SESSION['session_id']) : '';

// Configuration BDD
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'central');

// Configuration Stripe
define('STRIPE_SECRET_KEY', '');

require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

\Stripe\Stripe::setApiKey(STRIPE_SECRET_KEY);

// Vérifier le statut du paiement Stripe
$payment_confirmed = false;
$booking_data = null;

if ($booking_id) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn->connect_error) {
        // Récupérer les infos de la réservation
        $stmt = $conn->prepare("SELECT status, client_email, client_phone, car_type, pickup_location, dropoff_location, pickup_datetime, distance, total_price, deposit_amount, message FROM bookings WHERE booking_id = ?");
        $stmt->bind_param("s", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $booking_data = $result->fetch_assoc();

            // Vérifier si déjà confirmé
            if ($booking_data['status'] === 'confirmed') {
                $payment_confirmed = true;
            } else {
                // Vérifier le paiement via Stripe
                try {
                    // Récupérer la session Stripe liée à cette réservation
                    $stmt2 = $conn->prepare("SELECT stripe_session_id FROM bookings WHERE booking_id = ?");
                    $stmt2->bind_param("s", $booking_id);
                    $stmt2->execute();
                    $result2 = $stmt2->get_result();

                    if ($result2->num_rows > 0) {
                        $row2 = $result2->fetch_assoc();
                        $stripe_session_id = $row2['stripe_session_id'];

                        if ($stripe_session_id) {
                            $session = \Stripe\Checkout\Session::retrieve($stripe_session_id);
                            if ($session->payment_status === 'paid') {
                                $payment_confirmed = true;

                                // Mettre à jour le statut
                                $updateStmt = $conn->prepare("UPDATE bookings SET status = 'confirmed' WHERE booking_id = ?");
                                $updateStmt->bind_param("s", $booking_id);
                                $updateStmt->execute();
                                $updateStmt->close();

                                // ENVOI DES EMAILS - MAINTENANT QUE LE PAIEMENT EST CONFIRMÉ
                                $rest_amount = $booking_data['total_price'] - $booking_data['deposit_amount'];

                                sendClientEmail(
                                    $booking_data['client_email'],
                                    $booking_id,
                                    $booking_data['pickup_location'],
                                    $booking_data['dropoff_location'],
                                    $booking_data['pickup_datetime'],
                                    $booking_data['total_price'],
                                    $booking_data['deposit_amount'],
                                    $rest_amount,
                                    $booking_data['distance']
                                );

                                sendAdminEmail(
                                    $booking_data['pickup_location'],
                                    $booking_data['dropoff_location'],
                                    $booking_data['pickup_datetime'],
                                    $booking_data['client_email'],
                                    $booking_data['client_phone'],
                                    $booking_id,
                                    $booking_data['total_price'],
                                    $booking_data['deposit_amount'],
                                    $booking_data['distance']
                                );
                            }
                        }
                    }
                    $stmt2->close();
                } catch (Exception $e) {
                    error_log("Erreur vérification Stripe: " . $e->getMessage());
                }
            }
        }
        $stmt->close();
        $conn->close();
    }
}

// Nettoyer la session
unset($_SESSION['session_id']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Confirmation - Centraald VTC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(145deg, #e9eef3 0%, #f5f7fa 100%);
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .success-card {
            background: #ffffff;
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04), 0 8px 16px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
        }

        .checkmark-circle {
            width: 88px;
            height: 88px;
            background: linear-gradient(145deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 12px 24px rgba(16, 185, 129, 0.25);
            animation: fadeScale 0.4s ease-out;
        }

        .checkmark-circle i {
            font-size: 44px;
            color: white;
        }

        @keyframes fadeScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        h1 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .booking-number {
            font-size: 1.4rem;
            font-weight: 600;
            color: #3b82f6;
            background: #eff6ff;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 40px;
            margin-bottom: 20px;
            letter-spacing: 0.5px;
        }

        .lead-text {
            color: #475569;
            font-size: 1rem;
            font-weight: 400;
            margin-bottom: 28px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 24px;
            padding: 20px;
            margin: 20px 0;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .info-box:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .info-box i {
            width: 36px;
            height: 36px;
            background: white;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .info-box .info-text {
            font-size: 0.95rem;
            color: #334155;
            font-weight: 500;
        }

        .info-box .info-sub {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 4px;
        }

        .btn-custom {
            background: #1e293b;
            color: white;
            padding: 14px 32px;
            border-radius: 48px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.25s ease;
            border: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-custom:hover {
            background: #0f172a;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            color: white;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 24px 0 20px;
        }

        @media (max-width: 576px) {
            .success-card {
                padding: 2rem 1.5rem !important;
            }

            .checkmark-circle {
                width: 72px;
                height: 72px;
            }

            .checkmark-circle i {
                font-size: 36px;
            }

            .booking-number {
                font-size: 1.1rem;
                padding: 6px 16px;
            }
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
        <div class="row justify-content-center w-100">
            <div class="col-lg-6 col-md-8 col-12">
                <div class="success-card text-center p-4 p-md-5">

                    <div class="checkmark-circle">
                        <i class="fas fa-check"></i>
                    </div>

                    <h1>Réservation confirmée</h1>

                    <div class="booking-number">
                        <i class="fas fa-ticket-alt me-2" style="font-size: 0.85rem;"></i>
                        <?php echo $booking_id; ?>
                    </div>

                    <p class="lead-text">
                        Votre trajet a bien été réservé. Nous vous remercions pour votre confiance.
                    </p>

                    <div class="info-box text-start">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-envelope fa-fw text-primary"></i>
                            <div>
                                <div class="info-text">Email de confirmation envoyé</div>
                                <div class="info-sub">Tous les détails de votre trajet sont dans votre boîte mail</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-box text-start">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-phone-alt fa-fw text-warning"></i>
                            <div>
                                <div class="info-text">Contact chauffeur à venir</div>
                                <div class="info-sub">Un chauffeur vous contactera dans les prochaines heures</div>
                            </div>
                        </div>
                    </div>

                    <div class="info-box text-start">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-map-marked-alt fa-fw text-info"></i>
                            <div>
                                <div class="info-text">Service client 24h/24</div>
                                <div class="info-sub">Une question ? Réponse immédiate par téléphone ou WhatsApp</div>
                            </div>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <div class="mt-2">
                        <a href="index.php#booking" class="btn-custom">
                            <i class="fas fa-arrow-left me-2"></i> Retour à l'accueil
                        </a>
                    </div>

                    <div class="mt-4">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="fab fa-whatsapp me-1"></i> WhatsApp: 06 99 31 42 15
                        </small>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
// ==================== FONCTIONS EMAIL ====================

function sendClientEmail($to, $booking_id, $pickup, $dropoff, $datetime, $total, $deposit, $rest, $distance)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'mail.moseraigc.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'contact@moseraigc.com';
        $mail->Password = '4f$XHJEgFUq9c4j';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 30;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('contact@moseraigc.com', 'Centraald VTC');
        $mail->addAddress($to);
        $mail->addReplyTo('contact@moseraigc.com', 'Centraald VTC');

        $mail->isHTML(true);
        $mail->Subject = "Confirmation réservation Centraald VTC - $booking_id";

        $body = "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;'>
            <div style='max-width: 600px; margin: auto; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);'>
                <div style='background: #2c3e50; color: white; padding: 20px; text-align: center;'>
                    <h2>✓ Réservation confirmée</h2>
                    <p>Numéro: <strong>$booking_id</strong></p>
                </div>
                <div style='padding: 25px;'>
                    <h3 style='color: #2c3e50;'>Détails de votre trajet</h3>
                    <table style='width: 100%; border-collapse: collapse; margin: 15px 0;'>
                        <tr><td style='padding: 8px 0;'><strong>Départ :</strong></td><td>$pickup</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Destination :</strong></td><td>$dropoff</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Date et heure :</strong></td><td>$datetime</td></tr>
                        <tr><td style='padding: 8px 0;'><strong>Distance :</strong></td><td>" . round($distance, 1) . " km</td></tr>
                    
                    <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;'>
                        <h4 style='margin: 0 0 10px 0;'>💰 Récapitulatif financier</h4>
                        <table style='width: 100%;'>
                            <tr><td>Prix total TTC :</td><td style='text-align: right;'><strong>" . number_format($total, 2) . " €</strong></td></tr>
                            <tr><td>Acompte versé (20€) :</td><td style='text-align: right; color: green;'><strong>" . number_format($deposit, 2) . " €</strong></td></tr>
                            <tr style='border-top: 1px solid #ddd;'><td style='padding-top: 10px;'>Reste à payer :</td><td style='text-align: right; padding-top: 10px;'><strong>" . number_format($rest, 2) . " €</strong></td></tr>
                         
                    </div>
                    
                    <div style='background: #e8f4fd; padding: 15px; border-radius: 8px;'>
                        <p style='margin: 0;'><strong>📞 Prochaines étapes :</strong><br>
                        Un chauffeur vous contactera dans les plus brefs délais pour confirmer la prise en charge.</p>
                    </div>
                </div>
                <div style='text-align: center; padding: 15px; font-size: 12px; color: #888; border-top: 1px solid #eee;'>
                    <p>Centraald VTC - Service client :+33 06 99 31 42 15</p>
                </div>
            </div>
        </body>
        </html>";

        $mail->Body = $body;
        $mail->send();
        error_log("Email client envoyé à $to");
        return true;
    } catch (Exception $e) {
        error_log("Email client ERREUR: " . $mail->ErrorInfo);
        return false;
    }
}

function sendAdminEmail($pickup, $dropoff, $datetime, $client_email, $client_phone, $booking_id, $total, $deposit, $distance)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'mail.moseraigc.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'contact@moseraigc.com';
        $mail->Password = '4f$XHJEgFUq9c4j';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 30;

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        $mail->setFrom('contact@moseraigc.com', 'Centraald VTC');
        $mail->addAddress('contact@moseraigc.com');
        $mail->addReplyTo($client_email, $client_email);

        $mail->isHTML(true);
        $mail->Subject = "Nouvelle réservation - $booking_id";

        $body = "
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family: Arial, sans-serif;'>
            <div style='max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px;'>
                <h2 style='color: #e67e22;'>Nouvelle réservation Centraald VTC</h2>
                
                <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;'>
                    <h4>Détails client</h4>
                    <p><strong>Email :</strong> $client_email<br>
                    <strong>Téléphone :</strong> +33 $client_phone</p>
                </div>
                
                <div style='background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0;'>
                    <h4>Détails du trajet</h4>
                    <p><strong>Départ :</strong> $pickup<br>
                    <strong>Destination :</strong> $dropoff<br>
                    <strong>Date/heure :</strong> $datetime<br>
                    <strong>Distance :</strong> " . round($distance, 1) . " km</p>
                </div>
                
                <div style='background: #e8f4fd; padding: 15px; border-radius: 8px; margin: 15px 0;'>
                    <h4>💰 Finances</h4>
                    <p><strong>Prix total :</strong> " . number_format($total, 2) . " €<br>
                    <strong>Acompte reçu :</strong> " . number_format($deposit, 2) . " €<br>
                    <strong>Reste à encaisser :</strong> " . number_format($total - $deposit, 2) . " €</p>
                </div>
                
                <div style='background: #fdf2e9; padding: 15px; border-radius: 8px;'>
                    <p><strong>📋 Action requise :</strong><br>
                    - Contacter le client pour confirmer<br>
                    - Planifier le chauffeur<br>
                    - Suivre le paiement</p>
                </div>
            </div>
        </body>
        </html>";

        $mail->Body = $body;
        $mail->send();
        error_log("Email admin envoyé");
        return true;
    } catch (Exception $e) {
        error_log("Email admin ERREUR: " . $mail->ErrorInfo);
        return false;
    }
}
?>
<?php
session_start();
header('Content-Type: application/json');

// Configuration
define('ADMIN_EMAIL', 'contact@moseraigc.com');
define('SITE_NAME', 'Centraald VTC');
define('MAX_MESSAGES_PER_HOUR', 10);
define('CONTACT_LOG_FILE', __DIR__ . '/contact_log.json');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

// Nettoyage des entrées
function clean_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Générer un email HTML stylé
function getStyledEmailBody($name, $email, $phone, $subject, $message, $ip, $date)
{
    return '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouveau message - Centraald VTC</title>
        <style>
            body {
                font-family: "Segoe UI", "Inter", system-ui, -apple-system, sans-serif;
                background-color: #f4f7fc;
                margin: 0;
                padding: 20px;
            }
            .email-container {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            }
            .email-header {
                background: linear-gradient(135deg, #1e2a3a 0%, #0f1724 100%);
                padding: 30px;
                text-align: center;
            }
            .email-header h1 {
                color: white;
                margin: 0;
                font-size: 24px;
                font-weight: 600;
            }
            .email-header p {
                color: #94a3b8;
                margin: 8px 0 0;
                font-size: 14px;
            }
            .email-content {
                padding: 30px;
            }
            .greeting {
                font-size: 18px;
                color: #1e293b;
                margin-bottom: 20px;
            }
            .info-card {
                background: #f8fafc;
                border-radius: 16px;
                padding: 20px;
                margin: 20px 0;
                border: 1px solid #e2e8f0;
            }
            .info-row {
                display: flex;
                padding: 10px 0;
                border-bottom: 1px solid #e2e8f0;
            }
            .info-row:last-child {
                border-bottom: none;
            }
            .info-label {
                width: 100px;
                font-weight: 600;
                color: #475569;
            }
            .info-value {
                flex: 1;
                color: #1e293b;
            }
            .message-box {
                background: #f1f5f9;
                border-radius: 16px;
                padding: 20px;
                margin: 20px 0;
                border-left: 4px solid #e67e22;
            }
            .message-box p {
                margin: 0;
                color: #334155;
                line-height: 1.6;
            }
            .footer {
                background: #f8fafc;
                padding: 20px;
                text-align: center;
                border-top: 1px solid #e2e8f0;
            }
            .footer p {
                margin: 5px 0;
                color: #64748b;
                font-size: 12px;
            }
            .badge {
                display: inline-block;
                background: #e67e22;
                color: white;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 500;
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h1>📧 Nouvelle prise de contact</h1>
                <p>Centraald VTC - Service client 24h/24</p>
            </div>
            <div class="email-content">
                <div class="greeting">
                    <strong>Bonjour l\'équipe Centraald,</strong>
                </div>
                
                <div class="info-card">
                    <div class="info-row">
                        <div class="info-label">👤 Nom</div>
                        <div class="info-value">' . $name . '</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">📧 Email</div>
                        <div class="info-value">' . $email . '</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">📱 Téléphone</div>
                        <div class="info-value">' . ($phone ?: 'Non renseigné') . '</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">🏷️ Sujet</div>
                        <div class="info-value"><span class="badge">' . $subject . '</span></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">🌐 IP</div>
                        <div class="info-value">' . $ip . '</div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">📅 Date</div>
                        <div class="info-value">' . $date . '</div>
                    </div>
                </div>
                
                <div class="message-box">
                    <p style="font-weight: 600; margin-bottom: 12px;">💬 Message du client :</p>
                    <p>' . nl2br($message) . '</p>
                </div>
                
                <div style="background: #e8f4fd; border-radius: 12px; padding: 15px; margin-top: 20px;">
                    <p style="margin: 0; font-size: 13px; color: #0369a1;">
                        <strong>🔔 Action requise :</strong><br>
                        Répondez à ce client dans les plus brefs délais.<br>
                        <strong>Email :</strong> ' . $email . '<br>
                        <strong>Tél :</strong> ' . ($phone ?: $email) . '
                    </p>
                </div>
            </div>
            <div class="footer">
                <p>Centraald VTC - Service VTC professionnel</p>
                <p>📞 06 99 31 42 15 | ✉️ contact@moseraigc.com</p>
                <p style="font-size: 10px;">Cet email a été généré automatiquement depuis le formulaire de contact.</p>
            </div>
        </div>
    </body>
    </html>';
}

// Email de confirmation pour le client
function getClientConfirmationEmail($name, $message)
{
    return '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Confirmation - Centraald VTC</title>
        <style>
            body {
                font-family: "Segoe UI", system-ui, sans-serif;
                background-color: #f4f7fc;
                padding: 20px;
            }
            .container {
                max-width: 500px;
                margin: 0 auto;
                background: white;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            }
            .header {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                padding: 30px;
                text-align: center;
            }
            .header h2 {
                color: white;
                margin: 0;
                font-size: 22px;
            }
            .content {
                padding: 30px;
            }
            .check {
                width: 60px;
                height: 60px;
                background: #10b981;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
            }
            .check span {
                color: white;
                font-size: 30px;
            }
            .footer {
                background: #f8fafc;
                padding: 15px;
                text-align: center;
                font-size: 12px;
                color: #64748b;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>✓ Message reçu</h2>
            </div>
            <div class="content">
                <div class="check">
                    <span>✓</span>
                </div>
                <p style="text-align: center; font-size: 16px; color: #1e293b;">
                    Bonjour <strong>' . $name . '</strong>,<br><br>
                    Nous accusons bonne réception de votre message.<br>
                    Notre équipe vous répondra dans les plus brefs délais.<br><br>
                    Merci de votre confiance !
                </p>
                <div style="background: #f1f5f9; border-radius: 12px; padding: 15px; margin-top: 20px;">
                    <p style="margin: 0; text-align: center; font-size: 14px;">
                        📞 Besoin d\'une réponse immédiate ?<br>
                        <strong>06 99 31 42 15</strong> (WhatsApp)
                    </p>
                </div>
            </div>
            <div class="footer">
                <p>Centraald VTC - Service disponible 24h/24</p>
            </div>
        </div>
    </body>
    </html>';
}

// Vérification anti-bot
if (!empty($_POST['website'])) {
    echo json_encode(['success' => false, 'error' => 'SPAM détecté']);
    exit;
}

// Vérification CSRF
if (!isset($_POST['csrf_token']) || strlen($_POST['csrf_token']) < 20) {
    echo json_encode(['success' => false, 'error' => 'Token de sécurité invalide']);
    exit;
}

// Vérification timestamp
$form_time = isset($_POST['form_timestamp']) ? intval($_POST['form_timestamp']) : 0;
$time_diff = time() - ($form_time / 1000);
if ($time_diff < 3 || $time_diff > 3600) {
    echo json_encode(['success' => false, 'error' => 'Formulaire expiré']);
    exit;
}

// Récupération des données
$name = isset($_POST['name']) ? clean_input($_POST['name']) : '';
$email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
$phone = isset($_POST['phone']) ? clean_input($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? clean_input($_POST['subject']) : '';
$message = isset($_POST['message_contact']) ? clean_input($_POST['message_contact']) : '';

// Validation
if (empty($name) || strlen($name) < 2) {
    echo json_encode(['success' => false, 'error' => 'Nom invalide']);
    exit;
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'error' => 'Email invalide']);
    exit;
}

if (empty($subject)) {
    echo json_encode(['success' => false, 'error' => 'Sujet invalide']);
    exit;
}

if (empty($message)) {
    echo json_encode(['success' => false, 'error' => 'Veuillez entrer un message']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'];
$date = date('d/m/Y à H:i:s');

// Envoi de l'email à l'admin avec PHPMailer
$mail = new PHPMailer(true);
$email_sent = false;

try {
    // Configuration SMTP
    $mail->isSMTP();
    $mail->Host = 'mail.moseraigc.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'contact@moseraigc.com';
    $mail->Password = '4f$XHJEgFUq9c4j';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = 465;
    $mail->CharSet = 'UTF-8';
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];

    // Email à l'admin
    $mail->setFrom('contact@moseraigc.com', SITE_NAME);
    $mail->addAddress(ADMIN_EMAIL);
    $mail->addReplyTo($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "📩 [Contact] " . $subject;
    $mail->Body = getStyledEmailBody($name, $email, $phone, $subject, $message, $ip, $date);

    $mail->send();
    $email_sent = true;

    // Envoi de la confirmation au client
    $mailClient = new PHPMailer(true);
    $mailClient->isSMTP();
    $mailClient->Host = 'mail.moseraigc.com';
    $mailClient->SMTPAuth = true;
    $mailClient->Username = 'contact@moseraigc.com';
    $mailClient->Password = '4f$XHJEgFUq9c4j';
    $mailClient->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mailClient->Port = 465;
    $mailClient->CharSet = 'UTF-8';
    $mailClient->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        ]
    ];

    $mailClient->setFrom('contact@moseraigc.com', SITE_NAME);
    $mailClient->addAddress($email);
    $mailClient->isHTML(true);
    $mailClient->Subject = "Confirmation - Nous avons bien reçu votre message";
    $mailClient->Body = getClientConfirmationEmail($name, $message);

    $mailClient->send();
} catch (Exception $e) {
    error_log("Erreur SMTP: " . $e->getMessage());
    $email_sent = false;
}

// Sauvegarde dans le log
$log_entry = [
    'date' => date('Y-m-d H:i:s'),
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message_contact' => $message,
    'ip' => $ip,
    'status' => $email_sent ? 'sent' : 'failed'
];

saveToLog($log_entry);

if ($email_sent) {
    echo json_encode([
        'success' => true,
        'message' => 'Message envoyé ! Vous allez recevoir une confirmation par email.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Erreur d\'envoi, veuillez nous contacter par téléphone'
    ]);
}

function saveToLog($entry)
{
    $log_file = CONTACT_LOG_FILE;
    $entries = [];
    if (file_exists($log_file)) {
        $entries = json_decode(file_get_contents($log_file), true);
        if (!is_array($entries)) $entries = [];
    }
    array_unshift($entries, $entry);
    $entries = array_slice($entries, 0, 1000);
    file_put_contents($log_file, json_encode($entries, JSON_PRETTY_PRINT));
}

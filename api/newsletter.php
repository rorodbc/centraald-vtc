<?php
session_start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Configuration
define('NEWSLETTER_FILE', __DIR__ . '/../newsletters.txt'); // Changé en .txt
define('NEWSLETTER_JSON', __DIR__ . '/newsletters.json'); // Gardé pour le log structuré
define('ADMIN_EMAIL', 'contact@moseraigc.com');
define('SITE_NAME', 'Centraald VTC');
define('RATE_LIMIT_PER_IP', 5);
define('RATE_LIMIT_PER_EMAIL', 3);

// ==================== FONCTIONS EMAIL STYLÉ ====================

function getWelcomeEmailHTML($email)
{
    $date = date('d/m/Y');
    return '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Bienvenue - Centraald VTC</title>
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: "Inter", "Segoe UI", system-ui, sans-serif;
                background-color: #eef2f5;
                margin: 0;
                padding: 20px;
            }
            .email-wrapper {
                max-width: 550px;
                margin: 0 auto;
                background: #ffffff;
                border-radius: 32px;
                overflow: hidden;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05), 0 5px 12px rgba(0, 0, 0, 0.03);
            }
            .email-header {
                background: linear-gradient(135deg, #1e2a3a 0%, #0f1724 100%);
                padding: 32px 24px;
                text-align: center;
            }
            .email-header .logo {
                font-size: 48px;
                margin-bottom: 16px;
            }
            .email-header h1 {
                color: #ffffff;
                font-size: 24px;
                font-weight: 600;
                margin: 0 0 8px 0;
                letter-spacing: -0.3px;
            }
            .email-header p {
                color: #94a3b8;
                font-size: 14px;
                margin: 0;
            }
            .email-content {
                padding: 32px;
            }
            .welcome-icon {
                text-align: center;
                margin-bottom: 24px;
            }
            .welcome-icon span {
                display: inline-block;
                width: 70px;
                height: 70px;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                border-radius: 50%;
                line-height: 70px;
                font-size: 32px;
                box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            }
            h2 {
                color: #1e293b;
                font-size: 22px;
                font-weight: 600;
                text-align: center;
                margin-bottom: 12px;
            }
            .greeting {
                text-align: center;
                color: #475569;
                font-size: 15px;
                line-height: 1.5;
                margin-bottom: 28px;
            }
            .info-card {
                background: #f8fafc;
                border-radius: 20px;
                padding: 20px;
                margin: 24px 0;
                border: 1px solid #e2e8f0;
            }
            .info-row {
                display: flex;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px solid #e2e8f0;
            }
            .info-row:last-child {
                border-bottom: none;
            }
            .info-icon {
                width: 36px;
                color: #e67e22;
                font-size: 18px;
            }
            .info-label {
                width: 100px;
                color: #64748b;
                font-size: 13px;
            }
            .info-value {
                flex: 1;
                color: #1e293b;
                font-weight: 500;
                font-size: 14px;
            }
            .features {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                margin: 24px 0;
            }
            .feature-item {
                flex: 1;
                background: #f8fafc;
                border-radius: 16px;
                padding: 12px 8px;
                text-align: center;
            }
            .feature-item i {
                font-size: 24px;
                display: block;
                margin-bottom: 8px;
            }
            .feature-item span {
                font-size: 11px;
                color: #64748b;
                display: block;
            }
            .benefits {
                background: #fef9e8;
                border-radius: 20px;
                padding: 20px;
                margin: 24px 0;
                border: 1px solid #fde68a;
            }
            .benefits p {
                margin: 8px 0;
                font-size: 13px;
                color: #92400e;
                display: flex;
                align-items: center;
                gap: 10px;
            }
            .btn {
                display: block;
                background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
                color: white;
                text-align: center;
                padding: 14px 24px;
                border-radius: 48px;
                text-decoration: none;
                font-weight: 600;
                font-size: 14px;
                margin: 24px 0 16px;
                transition: transform 0.2s ease;
            }
            .btn:hover {
                transform: translateY(-2px);
            }
            .email-footer {
                background: #f8fafc;
                padding: 20px;
                text-align: center;
                border-top: 1px solid #e2e8f0;
            }
            .email-footer p {
                margin: 5px 0;
                color: #64748b;
                font-size: 11px;
            }
            .social-icons {
                margin: 15px 0;
            }
            .social-icons a {
                display: inline-block;
                margin: 0 8px;
                color: #94a3b8;
                font-size: 18px;
                text-decoration: none;
            }
            @media (max-width: 480px) {
                .email-content {
                    padding: 24px;
                }
                .features {
                    flex-wrap: wrap;
                }
                .feature-item {
                    min-width: calc(50% - 6px);
                }
                .info-row {
                    flex-wrap: wrap;
                }
                .info-label {
                    width: 100%;
                    margin-bottom: 4px;
                }
            }
        </style>
    </head>
    <body>
        <div class="email-wrapper">
            <div class="email-header">
                <div class="logo">🚗✨</div>
                <h1>Centraald VTC</h1>
                <p>Service VTC Premium • 24h/24 7j/7</p>
            </div>
            <div class="email-content">
                <div class="welcome-icon">
                    <span style="line-height: 70px;">✓</span>
                </div>
                <h2>Bienvenue parmi nous !</h2>
                <div class="greeting">
                    Merci de vous abonner à la newsletter Centraald VTC.<br>
                    Vous recevrez nos meilleures offres et actualités.
                </div>
                
                <div class="info-card">
                    <div class="info-row">
                        <div class="info-icon">📧</div>
                        <div class="info-label">Email abonné</div>
                        <div class="info-value">' . htmlspecialchars($email) . '</div>
                    </div>
                    <div class="info-row">
                        <div class="info-icon">📅</div>
                        <div class="info-label">Date d\'inscription</div>
                        <div class="info-value">' . $date . '</div>
                    </div>
                </div>
                
                <div class="features">
                    <div class="feature-item">
                        <i>🚗</i>
                        <span>Trajets<br>Premium</span>
                    </div>
                    <div class="feature-item">
                        <i>⏰</i>
                        <span>24h/24<br>7j/7</span>
                    </div>
                    <div class="feature-item">
                        <i>💎</i>
                        <span>Flotte<br>Luxe</span>
                    </div>
                </div>
                
                <div class="benefits">
                    <p>⭐ <strong>Ce que vous recevrez :</strong></p>
                    <p>📩 Offres exclusives et codes promo</p>
                    <p>🚘 Nouveautés sur notre flotte de véhicules</p>
                    <p>🎁 Avantages fidélité et réductions</p>
                    <p>📍 Actualités des trajets et destinations</p>
                </div>
                
                <a href="https://centraald-vtc.com" class="btn">🔗 Découvrir nos offres</a>
                
                <div style="text-align: center; font-size: 12px; color: #94a3b8; margin-top: 16px;">
                    <i class="fas fa-shield-alt"></i> Vos données sont confidentielles
                </div>
            </div>
            <div class="email-footer">
                <div class="social-icons">
                    <a href="#">📘</a>
                    <a href="#">📷</a>
                    <a href="#">🎵</a>
                    <a href="#">💬</a>
                </div>
                <p>Centraald VTC - Service client disponible 24h/24</p>
                <p>📞 06 99 31 42 15 | ✉️ contact@moseraigc.com</p>
                <p style="font-size: 10px;">Cet email a été envoyé suite à votre inscription sur notre site.</p>
                <p style="font-size: 10px;">© ' . date('Y') . ' Centraald VTC - Tous droits réservés</p>
            </div>
        </div>
    </body>
    </html>';
}

function getAdminNotificationHTML($email, $ip)
{
    $date = date('d/m/Y à H:i:s');
    return '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Nouvel abonné - Centraald VTC</title>
        <style>
            @import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap");
            body {
                font-family: "Inter", sans-serif;
                background-color: #eef2f5;
                padding: 20px;
            }
            .container {
                max-width: 500px;
                margin: 0 auto;
                background: white;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            }
            .header {
                background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
                padding: 24px;
                text-align: center;
            }
            .header h2 {
                color: white;
                margin: 0;
                font-size: 20px;
            }
            .content {
                padding: 28px;
            }
            .stats {
                background: #f8fafc;
                border-radius: 16px;
                padding: 16px;
                margin: 16px 0;
            }
            .stat-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #e2e8f0;
            }
            .badge {
                background: #e67e22;
                color: white;
                padding: 4px 12px;
                border-radius: 20px;
                font-size: 12px;
            }
            .footer {
                background: #f8fafc;
                padding: 16px;
                text-align: center;
                font-size: 11px;
                color: #64748b;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>📋 Nouvel abonné newsletter</h2>
            </div>
            <div class="content">
                <div class="stats">
                    <div class="stat-row">
                        <strong>📧 Email</strong>
                        <span>' . htmlspecialchars($email) . '</span>
                    </div>
                    <div class="stat-row">
                        <strong>🌐 IP</strong>
                        <span>' . htmlspecialchars($ip) . '</span>
                    </div>
                    <div class="stat-row">
                        <strong>📅 Date</strong>
                        <span>' . $date . '</span>
                    </div>
                </div>
                <div style="text-align: center;">
                    <span class="badge">✅ Inscription confirmée</span>
                </div>
            </div>
            <div class="footer">
                <p>Centraald VTC - Système de newsletter</p>
            </div>
        </div>
    </body>
    </html>';
}

// ==================== FONCTIONS SÉCURITÉ ====================

function verifyCSRF()
{
    if (!isset($_POST['csrf_token']) || strlen($_POST['csrf_token']) < 20) {
        return false;
    }
    return true;
}

function verifyTimestamp()
{
    $timestamp = isset($_POST['timestamp']) ? intval($_POST['timestamp']) : 0;
    $time_diff = time() - ($timestamp / 1000);
    return !($time_diff < 2 || $time_diff > 3600);
}

function validateEmail($email)
{
    $email = trim($email);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    $blocked_domains = ['mailinator.com', 'tempmail.com', 'guerrillamail.com'];
    $domain = substr(strrchr($email, "@"), 1);
    if (in_array($domain, $blocked_domains)) {
        return false;
    }

    return $email;
}

function checkRateLimitByIP($ip)
{
    $log_file = NEWSLETTER_JSON;
    $now = time();
    $hour_ago = $now - 3600;

    if (!file_exists($log_file)) return true;

    $entries = json_decode(file_get_contents($log_file), true);
    if (!is_array($entries)) return true;

    $count = 0;
    foreach ($entries as $entry) {
        if ($entry['ip'] === $ip && strtotime($entry['date']) > $hour_ago) $count++;
    }

    return $count < RATE_LIMIT_PER_IP;
}

function checkRateLimitByEmail($email)
{
    $log_file = NEWSLETTER_JSON;
    $now = time();
    $day_ago = $now - 86400;

    if (!file_exists($log_file)) return true;

    $entries = json_decode(file_get_contents($log_file), true);
    if (!is_array($entries)) return true;

    $count = 0;
    foreach ($entries as $entry) {
        if ($entry['email'] === $email && strtotime($entry['date']) > $day_ago) $count++;
    }

    return $count < RATE_LIMIT_PER_EMAIL;
}

// NOUVELLE FONCTION : Sauvegarde dans newsletters.txt
function saveToTxtFile($email, $ip)
{
    $txt_file = NEWSLETTER_FILE;

    // Créer le dossier si nécessaire
    $dir = dirname($txt_file);
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }

    // Format: email | IP | date
    $line = $email . ' | ' . $ip . ' | ' . date('Y-m-d H:i:s') . PHP_EOL;

    // Ajouter au fichier
    $result = file_put_contents($txt_file, $line, FILE_APPEND | LOCK_EX);

    return $result !== false;
}

// Sauvegarde dans JSON pour le log structuré
function saveToJsonLog($email, $ip)
{
    $log_file = NEWSLETTER_JSON;
    $entries = [];

    if (file_exists($log_file)) {
        $entries = json_decode(file_get_contents($log_file), true);
        if (!is_array($entries)) $entries = [];
    }

    // Vérifier si l'email existe déjà
    foreach ($entries as $entry) {
        if ($entry['email'] === $email) return 'already_exists';
    }

    $new_entry = [
        'email' => $email,
        'ip' => $ip,
        'date' => date('Y-m-d H:i:s'),
        'timestamp' => time()
    ];

    array_unshift($entries, $new_entry);
    $entries = array_slice($entries, 0, 10000);

    if (file_put_contents($log_file, json_encode($entries, JSON_PRETTY_PRINT))) {
        return 'success';
    }
    return 'error';
}

// Envoi d'email de confirmation
function sendWelcomeEmail($email)
{
    $subject = "✨ Bienvenue à la newsletter Centraald VTC ✨";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Centraald VTC <contact@moseraigc.com>\r\n";

    return mail($email, $subject, getWelcomeEmailHTML($email), $headers);
}

// Notification admin
function notifyAdmin($email, $ip)
{
    $subject = "📋 Nouvel abonné newsletter - Centraald VTC";
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: Centraald VTC <contact@moseraigc.com>\r\n";

    return mail(ADMIN_EMAIL, $subject, getAdminNotificationHTML($email, $ip), $headers);
}

// ==================== TRAITEMENT PRINCIPAL ====================

if (!verifyCSRF()) {
    echo json_encode(['success' => false, 'error' => 'Token de sécurité invalide']);
    exit;
}

if (!verifyTimestamp()) {
    echo json_encode(['success' => false, 'error' => 'Formulaire expiré']);
    exit;
}

$email_input = isset($_POST['email']) ? trim($_POST['email']) : '';

if (empty($email_input)) {
    echo json_encode(['success' => false, 'error' => 'Veuillez entrer votre email']);
    exit;
}

$email = validateEmail($email_input);

if (!$email) {
    echo json_encode(['success' => false, 'error' => 'Email invalide']);
    exit;
}

$ip = $_SERVER['REMOTE_ADDR'];

if (!checkRateLimitByIP($ip)) {
    echo json_encode(['success' => false, 'error' => 'Trop de tentatives, réessayez plus tard']);
    exit;
}

if (!checkRateLimitByEmail($email)) {
    echo json_encode(['success' => false, 'error' => 'Cet email s\'est déjà inscrit récemment']);
    exit;
}

// Sauvegarde dans JSON (vérification doublon)
$jsonResult = saveToJsonLog($email, $ip);

if ($jsonResult === 'already_exists') {
    echo json_encode(['success' => false, 'error' => 'Cet email est déjà inscrit']);
    exit;
} elseif ($jsonResult === 'success') {
    // Sauvegarde dans le fichier TXT
    $txtSaved = saveToTxtFile($email, $ip);

    if ($txtSaved) {
        // Envoi des emails
        sendWelcomeEmail($email);
        notifyAdmin($email, $ip);

        echo json_encode([
            'success' => true,
            'message' => '✓ Inscription confirmée ! Vérifiez votre boîte mail.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Erreur lors de la sauvegarde'
        ]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Erreur technique']);
}

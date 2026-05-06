<?php
require_once 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Diagnostic SMTP - Centraald VTC</h2>";
echo "<p>Serveur: mail.moseraigc.com | Port: 465 | SSL</p>";

$mail = new PHPMailer(true);

try {
    // Configuration SMTP selon les paramètres LWS
    $mail->isSMTP();
    $mail->Host = 'mail.moseraigc.com';  // ou 'mail89.lwspanel.com'
    $mail->SMTPAuth = true;
    $mail->Username = 'contact@moseraigc.com';
    $mail->Password = '4f$XHJEgFUq9c4j';  // Ton mot de passe actuel
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;  // SSL sur port 465
    $mail->Port = 465;

    // Désactiver la vérification SSL (pour test)
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );

    // Debug complet
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = function ($str, $level) {
        echo "<pre style='margin:0; font-size:11px;'>[Debug $level] " . htmlspecialchars($str) . "</pre>";
    };

    $mail->setFrom('contact@moseraigc.com', 'Centraald VTC');
    $mail->addAddress('contact@moseraigc.com');  // Envoi à toi-même pour test
    $mail->addReplyTo('contact@moseraigc.com', 'Centraald VTC');

    $mail->isHTML(true);
    $mail->Subject = 'Test SMTP Centraald VTC - ' . date('H:i:s');
    $mail->Body = '
    <!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"></head>
    <body style="font-family: Arial, sans-serif;">
        <h2 style="color: #2c3e50;">✅ Test SMTP réussi</h2>
        <p>Félicitations ! Votre configuration SMTP fonctionne correctement.</p>
        <p><strong>Serveur :</strong> mail.moseraigc.com<br>
        <strong>Port :</strong> 465 (SSL)<br>
        <strong>Date du test :</strong> ' . date('d/m/Y H:i:s') . '</p>
        <hr>
        <p style="color: green;">Centraald VTC - Service VTC professionnel</p>
    </body>
    </html>';

    $mail->AltBody = "Test SMTP réussi ! Centraald VTC - " . date('d/m/Y H:i:s');

    if ($mail->send()) {
        echo "<h3 style='color:green; margin-top:20px;'>✅ EMAIL ENVOYÉ AVEC SUCCÈS !</h3>";
        echo "<p>Vérifie ta boîte de réception (contact@moseraigc.com).</p>";
    } else {
        echo "<h3 style='color:red;'>❌ Échec de l'envoi</h3>";
    }
} catch (Exception $e) {
    echo "<h3 style='color:red; margin-top:20px;'>❌ ERREUR SMTP</h3>";
    echo "<p><strong>Message :</strong> " . $mail->ErrorInfo . "</p>";
    echo "<p><strong>Détails :</strong> Vérifie ton mot de passe dans ton espace client LWS.</p>";
}

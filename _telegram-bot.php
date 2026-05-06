<?php
define('TELEGRAM_BOT_TOKEN', 'VOTRE_TOKEN_BOT_TELEGRAM');
define('TELEGRAM_CHAT_ID', 'ID_CHAT_ADMIN');

function sendTelegramNotification($booking_id, $email, $phone, $pickup, $dropoff, $datetime, $total)
{
    $message = "🆕 NOUVELLE RÉSERVATION VTC\n\n";
    $message .= "ID: $booking_id\n";
    $message .= "Client: $email\n";
    $message .= "Tél: $phone\n";
    $message .= "Départ: $pickup\n";
    $message .= "Arrivée: $dropoff\n";
    $message .= "Date/heure: $datetime\n";
    $message .= "Prix total: " . number_format($total, 2) . " €\n";
    $message .= "Acompte: " . number_format($total * 0.10, 2) . " € (payé)\n";
    $message .= "\n✅ Paiement validé - Course à confirmer";

    $url = "https://api.telegram.org/bot" . TELEGRAM_BOT_TOKEN . "/sendMessage";
    $data = ['chat_id' => TELEGRAM_CHAT_ID, 'text' => $message, 'parse_mode' => 'HTML'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);
}

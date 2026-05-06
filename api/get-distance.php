<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Constantes
define('TARIF_KM', 1.90);

function getDistanceFromAPI($origin, $destination)
{
    // Nettoyer les adresses
    $origin = trim(preg_replace('/\s+/', ' ', $origin));
    $destination = trim(preg_replace('/\s+/', ' ', $destination));

    // Utiliser une API gratuite OpenStreetMap Nominatim pour la géolocalisation
    $originCoords = getCoordinates($origin);
    $destCoords = getCoordinates($destination);

    if ($originCoords && $destCoords) {
        $distance = calculateDistance($originCoords['lat'], $originCoords['lon'], $destCoords['lat'], $destCoords['lon']);
        return round($distance, 1);
    }

    // Fallback vers tableau de distances
    return getFallbackDistance($origin, $destination);
}

function getCoordinates($address)
{
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($address) . '&format=json&limit=1';

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'VTC Booking System/1.0');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data[0]['lat']) && isset($data[0]['lon'])) {
        return ['lat' => floatval($data[0]['lat']), 'lon' => floatval($data[0]['lon'])];
    }

    return null;
}

function calculateDistance($lat1, $lon1, $lat2, $lon2)
{
    $earthRadius = 6371;

    $latDelta = deg2rad($lat2 - $lat1);
    $lonDelta = deg2rad($lon2 - $lon1);

    $a = sin($latDelta / 2) * sin($latDelta / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($lonDelta / 2) * sin($lonDelta / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return $earthRadius * $c;
}

function getFallbackDistance($origin, $destination)
{
    $distances = [
        'paris' => [
            'cdg' => 31,
            'beauvais' => 101,
            'orleans' => 133,
            'rouen' => 135,
            'reims' => 144,
            'deauville' => 202,
            'le_havre' => 198,
            'lille' => 224,
            'nantes' => 384
        ],

        'orly' => [
            'paris' => 18,
            'cdg' => 42,
            'beauvais' => 115,
            'orleans' => 118,
            'reims' => 158,
            'rouen' => 155,
            'le_havre' => 217,
            'nantes' => 374,
            'lille' => 238
        ],

        'cdg' => [
            'paris' => 31,
            'orly' => 42,
            'beauvais' => 82,
            'lille' => 208,
            'reims' => 133,
            'rouen' => 159,
            'le_havre' => 222,
            'orleans' => 160,
            'nantes' => 413
        ],

        'lille' => [
            'paris' => 224,
            'cdg' => 208,
            'orly' => 238,
            'reims' => 202,
            'beauvais' => 158,
            'rouen' => 258,
            'le_havre' => 308,
            'orleans' => 352,
            'nantes' => 605
        ],

        'nantes' => [
            'orleans' => 269,
            'paris' => 384,
            'orly' => 374,
            'cdg' => 413,
            'rouen' => 392,
            'le_havre' => 434,
            'lille' => 605
        ],

        'beauvais' => [
            'paris' => 101,
            'cdg' => 82,
            'orly' => 115,
            'amiens' => 62,
            'rouen' => 81,
            'lille' => 158
        ]
    ];

    $orig = strtolower(trim($origin));
    $dest = strtolower(trim($destination));

    foreach ($distances as $key => $dests) {
        if (strpos($orig, $key) !== false) {
            foreach ($dests as $dst => $dist) {
                if (strpos($dest, $dst) !== false) {
                    return $dist;
                }
            }
        }
    }

    foreach ($distances as $key => $dests) {
        if (strpos($dest, $key) !== false) {
            foreach ($dests as $dst => $dist) {
                if (strpos($orig, $dst) !== false) {
                    return $dist;
                }
            }
        }
    }

    // Distance par défaut
    return 50;
}
// Traitement de la requête
$pickup = isset($_POST['pickup']) ? trim($_POST['pickup']) : '';
$dropoff = isset($_POST['dropoff']) ? trim($_POST['dropoff']) : '';

if (empty($pickup) || empty($dropoff)) {
    echo json_encode(['success' => false, 'error' => 'Adresses manquantes']);
    exit;
}

$distance = getDistanceFromAPI($pickup, $dropoff);

echo json_encode([
    'success' => true,
    'distance' => $distance,
    'origin' => $pickup,
    'destination' => $dropoff
]);

<?php
header('Content-Type: application/json');
$apiKey = 'CHATGBT SUCKS';
$roomName = 'clp24130b1b-edac-419c-8201-d400d877ca21';
$ch = curl_init('https://api.whereby.com/v1/meetings');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $apiKey,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'roomName' => $roomName,
    'endDate'  => date('c', strtotime('+1 hour'))
]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
if ($httpCode === 200 || $httpCode === 201) {
    $data = json_decode($response, true);
    echo json_encode(['roomToken' => $data['room']['roomToken']]);
} else {
    echo $response;
}

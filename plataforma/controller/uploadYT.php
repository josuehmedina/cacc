<?php
header('Content-Type: application/json');

$accessToken = $_POST['token'];
$metadata = $_POST['metadata'];
$fileType = $_POST['fileType'];

$ch = curl_init();

$url = 'https://www.googleapis.com/upload/youtube/v3/videos?uploadType=resumable&part=snippet,status';

curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $metadata); // ya es JSON desde JS
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $accessToken,
    'Content-Type: application/json; charset=UTF-8',
    'X-Upload-Content-Type: ' . $fileType
]);

$response = curl_exec($ch);
$header_size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $header_size);
$body = substr($response, $header_size);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

// Buscar encabezado 'Location' sin importar mayúsculas
$lines = explode("\n", $header);
$uploadUrl = null;
foreach ($lines as $line) {
    if (stripos($line, 'Location:') === 0) {
        $uploadUrl = trim(substr($line, strlen('Location:')));
        break;
    }
}

if ($http_code >= 200 && $http_code < 300 && $uploadUrl) {
    echo json_encode(['uploadUrl' => $uploadUrl]);
} else {
    http_response_code($http_code);
    echo json_encode([
        'error' => 'No se pudo obtener la URL de subida.',
        'http_code' => $http_code,
        'response_body' => $body,
        'response_header' => $header
    ]);
}

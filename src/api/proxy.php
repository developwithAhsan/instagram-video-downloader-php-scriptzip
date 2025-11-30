<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

if (!isset($_GET['url'])) {
    http_response_code(400);
    exit('Missing URL parameter');
}

$encodedUrl = $_GET['url'];
$url = base64_decode($encodedUrl);

if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
    http_response_code(400);
    exit('Invalid URL');
}

$allowedDomains = [
    'instagram.com',
    'cdninstagram.com',
    'fbcdn.net',
    'tiktokcdn.com',
    'tiktokcdn-us.com',
    'muscdn.com',
    'musical.ly',
    'byteoversea.com',
    'tikcdn.io',
    'ssstik.io'
];

$parsedUrl = parse_url($url);
$host = $parsedUrl['host'] ?? '';

$isAllowed = false;
foreach ($allowedDomains as $domain) {
    if (strpos($host, $domain) !== false) {
        $isAllowed = true;
        break;
    }
}

if (!$isAllowed) {
    http_response_code(403);
    exit('Domain not allowed');
}

$filename = isset($_GET['filename']) ? $_GET['filename'] : 'video.mp4';
$filename = preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
$filename = substr($filename, 0, 100);

$maxSize = 100 * 1024 * 1024;

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Referer: https://www.instagram.com/',
    'Accept: */*'
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 120);

$content = curl_exec($ch);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$downloadSize = curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);
curl_close($ch);

if ($httpCode !== 200 || !$content) {
    http_response_code(500);
    exit('Failed to fetch content');
}

if ($downloadSize > $maxSize) {
    http_response_code(413);
    exit('File too large');
}

$allowedTypes = ['video/mp4', 'video/webm', 'image/jpeg', 'image/png', 'image/gif', 'application/octet-stream'];
$isValidType = false;
foreach ($allowedTypes as $type) {
    if (strpos($contentType, $type) !== false || empty($contentType)) {
        $isValidType = true;
        break;
    }
}

if (!$isValidType) {
    http_response_code(415);
    exit('Invalid content type');
}

header('Content-Type: ' . ($contentType ?: 'application/octet-stream'));
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . strlen($content));
header('Cache-Control: no-cache, must-revalidate');
header('X-Content-Type-Options: nosniff');

echo $content;

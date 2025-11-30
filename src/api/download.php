<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once(__DIR__ . '/../config.php');
require_once(__DIR__ . '/../core/instagram.php');
require_once(__DIR__ . '/../core/youtube.php');
require_once(__DIR__ . '/../core/tiktok.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error_response('Invalid request method');
}

$input = json_decode(file_get_contents('php://input'), true);
$url = isset($input['url']) ? sanitize_input($input['url']) : '';

if (empty($url)) {
    error_response('Please enter a valid URL');
}

if (!is_valid_url($url)) {
    error_response('Invalid URL format');
}

$platform = detect_platform($url);

if (!$platform) {
    error_response('Unsupported platform. We support Instagram, YouTube, and TikTok.');
}

try {
    switch ($platform) {
        case 'instagram':
            $downloader = new InstagramDownloader($url);
            break;
        case 'youtube':
            $downloader = new YouTubeDownloader($url);
            break;
        case 'tiktok':
            $downloader = new TikTokDownloader($url);
            break;
        default:
            error_response('Unsupported platform');
    }
    
    $result = $downloader->getMedia();
    
    if ($result['success']) {
        success_response($result['data']);
    } else {
        error_response($result['error']);
    }
} catch (Exception $e) {
    error_response('An error occurred while processing your request');
}

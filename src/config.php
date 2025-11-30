<?php
session_start();

if(count(get_included_files()) == 1) exit("No direct script access allowed.");

define("VERSION", "1.0.0");
define("SITE_NAME", "VideoSave");
define("SITE_URL", "/");
define("SITE_DESCRIPTION", "Download videos from Instagram, YouTube, and TikTok for free. Fast, easy, and no registration required.");

$config = array(
    "tag-line" => " - Free Video Downloader",
    "description" => SITE_DESCRIPTION,
    "keywords" => "video downloader, instagram downloader, youtube downloader, tiktok downloader, free video download, save videos, download reels, download shorts"
);

function get_site_url() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $protocol . '://' . $host;
}

require_once(__DIR__ . "/core/functions.php");

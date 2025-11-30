<?php

class TikTokDownloader {
    private $url;
    
    public function __construct($url) {
        $this->url = $this->expandUrl($url);
    }
    
    private function expandUrl($url) {
        if (strpos($url, 'vm.tiktok.com') !== false || strpos($url, 'vt.tiktok.com') !== false) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_NOBODY, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_exec($ch);
            $finalUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
            curl_close($ch);
            return $finalUrl;
        }
        return $url;
    }
    
    private function extractVideoId() {
        if (preg_match('/\/video\/(\d+)/', $this->url, $matches)) {
            return $matches[1];
        }
        if (preg_match('/\/@[^\/]+\/video\/(\d+)/', $this->url, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    public function getMedia() {
        $videoId = $this->extractVideoId();
        
        if (!$videoId) {
            return ['success' => false, 'error' => 'Invalid TikTok URL'];
        }
        
        $videoData = $this->fetchVideoData($videoId);
        
        if (!$videoData) {
            return ['success' => false, 'error' => 'Could not fetch TikTok video'];
        }
        
        return ['success' => true, 'data' => $videoData];
    }
    
    private function fetchVideoData($videoId) {
        $embedUrl = "https://www.tiktok.com/embed/v2/{$videoId}";
        
        $headers = [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.5',
            'Referer: https://www.tiktok.com/'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $embedUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if (!$response) {
            return null;
        }
        
        $title = 'TikTok Video';
        $author = '';
        $thumbnail = '';
        $videoUrl = '';
        
        if (preg_match('/"downloadAddr":"([^"]+)"/', $response, $matches)) {
            $videoUrl = stripcslashes($matches[1]);
        }
        
        if (preg_match('/"playAddr":"([^"]+)"/', $response, $matches)) {
            if (empty($videoUrl)) {
                $videoUrl = stripcslashes($matches[1]);
            }
        }
        
        if (preg_match('/"cover":"([^"]+)"/', $response, $matches)) {
            $thumbnail = stripcslashes($matches[1]);
        }
        
        if (preg_match('/"nickname":"([^"]+)"/', $response, $matches)) {
            $author = $matches[1];
        }
        
        if (preg_match('/"desc":"([^"]+)"/', $response, $matches)) {
            $title = substr($matches[1], 0, 100);
        }
        
        $links = [];
        
        if (!empty($videoUrl)) {
            $links[] = [
                'url' => $videoUrl,
                'type' => 'video',
                'quality' => 'HD (No Watermark)',
                'format' => 'mp4'
            ];
        }
        
        $links[] = [
            'url' => "https://tikcdn.io/ssstik/{$videoId}",
            'type' => 'video',
            'quality' => 'HD',
            'format' => 'mp4'
        ];
        
        return [
            'platform' => 'tiktok',
            'title' => $title ?: 'TikTok Video',
            'author' => $author,
            'thumbnail' => $thumbnail,
            'videoId' => $videoId,
            'links' => $links
        ];
    }
}

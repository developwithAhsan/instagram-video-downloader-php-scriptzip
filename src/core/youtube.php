<?php

class YouTubeDownloader {
    private $url;
    private $videoId;
    
    public function __construct($url) {
        $this->url = $url;
        $this->videoId = $this->extractVideoId();
    }
    
    private function extractVideoId() {
        $patterns = [
            '/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/shorts\/([a-zA-Z0-9_-]{11})/',
            '/youtu\.be\/([a-zA-Z0-9_-]{11})/',
            '/youtube\.com\/v\/([a-zA-Z0-9_-]{11})/'
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $this->url, $matches)) {
                return $matches[1];
            }
        }
        
        return null;
    }
    
    public function getMedia() {
        if (!$this->videoId) {
            return ['success' => false, 'error' => 'Invalid YouTube URL'];
        }
        
        $videoInfo = $this->fetchVideoInfo();
        
        if (!$videoInfo) {
            return ['success' => false, 'error' => 'Could not fetch video information'];
        }
        
        return ['success' => true, 'data' => $videoInfo];
    }
    
    private function fetchVideoInfo() {
        $noembedUrl = "https://noembed.com/embed?url=https://www.youtube.com/watch?v=" . $this->videoId;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $noembedUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $data = json_decode($response, true);
        
        $title = $data['title'] ?? 'YouTube Video';
        $thumbnail = "https://img.youtube.com/vi/{$this->videoId}/maxresdefault.jpg";
        $author = $data['author_name'] ?? '';
        
        $links = [];
        
        $converterServices = [
            [
                'name' => 'Y2Mate',
                'url' => "https://www.y2mate.com/youtube/{$this->videoId}",
                'quality' => 'Multiple Qualities Available'
            ],
            [
                'name' => 'SaveFrom',
                'url' => "https://en.savefrom.net/1-youtube-video-downloader-1/#url=https://youtube.com/watch?v={$this->videoId}",
                'quality' => 'HD Quality Available'
            ],
            [
                'name' => 'SSYouTube',
                'url' => "https://ssyoutube.com/en/youtube-video-downloader/?url=https://www.youtube.com/watch?v={$this->videoId}",
                'quality' => 'Various Formats'
            ]
        ];
        
        foreach ($converterServices as $service) {
            $links[] = [
                'url' => $service['url'],
                'type' => 'external',
                'quality' => $service['quality'],
                'format' => $service['name'],
                'external' => true
            ];
        }
        
        return [
            'platform' => 'youtube',
            'title' => $title,
            'author' => $author,
            'thumbnail' => $thumbnail,
            'videoId' => $this->videoId,
            'links' => $links,
            'notice' => 'YouTube downloads are processed through trusted converter services. Click to open the converter.'
        ];
    }
}

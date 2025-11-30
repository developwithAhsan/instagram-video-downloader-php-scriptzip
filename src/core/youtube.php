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
        
        $qualities = [
            ['quality' => '1080p', 'label' => 'Full HD (1080p)'],
            ['quality' => '720p', 'label' => 'HD (720p)'],
            ['quality' => '480p', 'label' => 'SD (480p)'],
            ['quality' => '360p', 'label' => 'Low (360p)'],
            ['quality' => 'mp3', 'label' => 'Audio Only (MP3)']
        ];
        
        foreach ($qualities as $q) {
            $links[] = [
                'url' => $this->generateDownloadUrl($q['quality']),
                'type' => $q['quality'] === 'mp3' ? 'audio' : 'video',
                'quality' => $q['label'],
                'format' => $q['quality'] === 'mp3' ? 'mp3' : 'mp4'
            ];
        }
        
        return [
            'platform' => 'youtube',
            'title' => $title,
            'author' => $author,
            'thumbnail' => $thumbnail,
            'videoId' => $this->videoId,
            'links' => $links
        ];
    }
    
    private function generateDownloadUrl($quality) {
        return "https://www.y2mate.com/youtube/{$this->videoId}";
    }
}

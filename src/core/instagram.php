<?php

class InstagramDownloader {
    private $url;
    private $id;
    
    public function __construct($url) {
        $this->url = $url;
        $this->id = $this->extractId();
    }
    
    private function extractId() {
        $url = rtrim(preg_replace('/\?.*/', '', $this->url), '/') . '/';
        if (preg_match('/instagram\.com\/(?:.*\/*)(?:p|tv|reel|reels)\/([A-Za-z0-9_-]+)/u', $url, $matches)) {
            return $matches[1];
        }
        return null;
    }
    
    public function getMedia() {
        if (!$this->id) {
            return ['success' => false, 'error' => 'Invalid Instagram URL'];
        }
        
        $embedUrl = "https://www.instagram.com/p/{$this->id}/embed/captioned/";
        $content = $this->fetchContent($embedUrl);
        
        if (!$content) {
            return ['success' => false, 'error' => 'Could not fetch Instagram content'];
        }
        
        $result = $this->parseEmbed($content);
        
        if ($result) {
            return ['success' => true, 'data' => $result];
        }
        
        return ['success' => false, 'error' => 'Could not extract media from this post'];
    }
    
    private function parseEmbed($content) {
        $links = [];
        
        preg_match_all('/class="Content[^"]*"[^>]*>.*?<img[^>]*src="([^"]+)"/s', $content, $imgMatches);
        preg_match_all('/"video_url":"([^"]+)"/s', $content, $videoMatches);
        preg_match('/<img class="EmbeddedMediaImage"[^>]*src="([^"]+)"/s', $content, $singleImg);
        
        if (!empty($videoMatches[1])) {
            foreach ($videoMatches[1] as $videoUrl) {
                $videoUrl = stripcslashes($videoUrl);
                $links[] = [
                    'url' => $videoUrl,
                    'type' => 'video',
                    'quality' => 'HD',
                    'format' => 'mp4'
                ];
            }
        }
        
        if (!empty($singleImg[1])) {
            $imgUrl = html_entity_decode($singleImg[1]);
            $links[] = [
                'url' => $imgUrl,
                'type' => 'image',
                'quality' => 'HD',
                'format' => 'jpg'
            ];
        }
        
        preg_match('/"video_url":"([^"]+)"/s', $content, $directVideo);
        if (!empty($directVideo[1])) {
            $videoUrl = stripcslashes($directVideo[1]);
            if (!in_array($videoUrl, array_column($links, 'url'))) {
                $links[] = [
                    'url' => $videoUrl,
                    'type' => 'video',
                    'quality' => 'HD',
                    'format' => 'mp4'
                ];
            }
        }
        
        if (empty($links)) {
            preg_match_all('/src="(https:\/\/[^"]*?instagram[^"]*?\.jpg[^"]*?)"/s', $content, $allImages);
            if (!empty($allImages[1])) {
                foreach (array_unique($allImages[1]) as $imgUrl) {
                    if (strpos($imgUrl, 'static') === false) {
                        $links[] = [
                            'url' => html_entity_decode($imgUrl),
                            'type' => 'image',
                            'quality' => 'HD',
                            'format' => 'jpg'
                        ];
                    }
                }
            }
        }
        
        if (empty($links)) {
            return null;
        }
        
        $title = '';
        preg_match('/<div class="Caption"[^>]*>.*?<span[^>]*>([^<]+)/s', $content, $captionMatch);
        if (!empty($captionMatch[1])) {
            $title = substr(strip_tags($captionMatch[1]), 0, 100);
        }
        
        $thumbnail = '';
        if (!empty($links[0])) {
            $thumbnail = $links[0]['type'] === 'image' ? $links[0]['url'] : '';
        }
        preg_match('/"thumbnail_src":"([^"]+)"/s', $content, $thumbMatch);
        if (!empty($thumbMatch[1])) {
            $thumbnail = stripcslashes($thumbMatch[1]);
        }
        
        return [
            'platform' => 'instagram',
            'title' => $title ?: 'Instagram Media',
            'thumbnail' => $thumbnail,
            'links' => $links
        ];
    }
    
    private function fetchContent($url) {
        $headers = [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
            'Accept-Language: en-US,en;q=0.5',
            'Connection: keep-alive',
            'Upgrade-Insecure-Requests: 1'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return $response;
    }
}

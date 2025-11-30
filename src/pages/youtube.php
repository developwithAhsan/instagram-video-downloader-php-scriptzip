<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "YouTube Video Downloader - Download Videos & Shorts Free";
$pageDescription = "Download YouTube videos and shorts in HD quality. Save YouTube content in MP4 format. Fast, free, no registration required.";
$canonicalUrl = get_site_url() . "/pages/youtube.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="youtube downloader, download youtube videos, youtube to mp4, save youtube shorts, youtube video saver, free youtube download">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "YouTube Video Downloader",
        "description": "<?php echo htmlspecialchars($pageDescription); ?>",
        "url": "<?php echo htmlspecialchars($canonicalUrl); ?>",
        "applicationCategory": "MultimediaApplication",
        "operatingSystem": "All",
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "USD"
        }
    }
    </script>
</head>
<body>
    <header>
        <nav class="nav-container">
            <a href="/" class="logo">VideoSave</a>
            <button class="mobile-menu" aria-label="Menu">☰</button>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="/pages/instagram.php">Instagram</a></li>
                <li><a href="/pages/youtube.php" class="active">YouTube</a></li>
                <li><a href="/pages/tiktok.php">TikTok</a></li>
                <li><a href="/pages/faq.php">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" style="background: radial-gradient(ellipse at center top, rgba(255, 0, 0, 0.15) 0%, transparent 50%);">
            <div class="container">
                <h1>Download <span style="background: linear-gradient(135deg, #FF0000, #CC0000); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">YouTube</span> Videos</h1>
                <p>Save YouTube videos and shorts in HD quality. Choose from multiple resolutions including 1080p, 720p, and more.</p>
                
                <div class="download-box">
                    <form id="downloadForm">
                        <div class="input-wrapper">
                            <input type="url" id="urlInput" placeholder="Paste YouTube video/shorts link here..." required>
                            <button type="submit" class="btn-download" id="downloadBtn" style="background: linear-gradient(135deg, #FF0000, #CC0000);">
                                <span>Download</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="supported-platforms">
                        <span>Supports: Videos, Shorts, Music Videos, Playlists</span>
                    </div>
                    
                    <div id="loading" class="loading">
                        <div class="spinner"></div>
                        <p>Processing your request...</p>
                    </div>
                    
                    <div id="errorMessage" class="error-message"></div>
                    
                    <div id="results" class="results"></div>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2>YouTube Downloader Features</h2>
                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #FF0000, #CC0000);">🎬</div>
                        <h3>HD Quality</h3>
                        <p>Download YouTube videos in 1080p, 720p, 480p, or 360p. Choose the quality that suits your needs.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #FF0000, #CC0000);">📱</div>
                        <h3>YouTube Shorts</h3>
                        <p>Save YouTube Shorts videos easily. Perfect for keeping your favorite short-form content.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #FF0000, #CC0000);">🎵</div>
                        <h3>Audio Only</h3>
                        <p>Extract audio from YouTube videos in MP3 format for music and podcasts.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #FF0000, #CC0000);">⚡</div>
                        <h3>Fast Processing</h3>
                        <p>Our optimized servers process YouTube videos quickly for instant downloads.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="how-to">
            <div class="container">
                <h2>How to Download YouTube Videos</h2>
                <div class="steps">
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #FF0000, #CC0000);">1</div>
                        <h3>Copy YouTube Link</h3>
                        <p>Go to YouTube, find your video, and copy the URL from the address bar or share button.</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #FF0000, #CC0000);">2</div>
                        <h3>Paste URL Here</h3>
                        <p>Paste the YouTube video link into the input field above and click Download.</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #FF0000, #CC0000);">3</div>
                        <h3>Choose Quality</h3>
                        <p>Select your preferred video quality and format, then download to your device.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="container">
                <h2>YouTube Downloader FAQ</h2>
                <div class="faq-list">
                    <article class="faq-item">
                        <div class="faq-question">What video qualities are available?</div>
                        <div class="faq-answer">
                            <p>We offer multiple quality options including Full HD (1080p), HD (720p), SD (480p), and Low (360p). Audio-only MP3 is also available.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">Can I download YouTube Shorts?</div>
                        <div class="faq-answer">
                            <p>Yes, our tool fully supports YouTube Shorts. Just paste the Shorts URL and download in seconds.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">Is it safe to download YouTube videos?</div>
                        <div class="faq-answer">
                            <p>Yes, our service is completely safe. We don't require any software installation and respect your privacy.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content container">
            <div class="footer-section">
                <h4>VideoSave</h4>
                <p style="color: var(--text-secondary);">The fastest and easiest way to download videos from your favorite social media platforms.</p>
            </div>
            <div class="footer-section">
                <h4>Downloaders</h4>
                <ul>
                    <li><a href="/pages/instagram.php">Instagram Downloader</a></li>
                    <li><a href="/pages/youtube.php">YouTube Downloader</a></li>
                    <li><a href="/pages/tiktok.php">TikTok Downloader</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="/pages/faq.php">FAQ</a></li>
                    <li><a href="/pages/how-to-use.php">How to Use</a></li>
                    <li><a href="/pages/contact.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Legal</h4>
                <ul>
                    <li><a href="/pages/privacy.php">Privacy Policy</a></li>
                    <li><a href="/pages/terms.php">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom container">
            <p>&copy; <?php echo date('Y'); ?> VideoSave. All rights reserved.</p>
        </div>
    </footer>

    <script src="/assets/js/app.js"></script>
</body>
</html>

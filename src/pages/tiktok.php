<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "TikTok Video Downloader - Download TikTok Videos Without Watermark";
$pageDescription = "Download TikTok videos without watermark in HD quality. Save TikTok content for free. Fast, easy, no app required.";
$canonicalUrl = get_site_url() . "/pages/tiktok.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="tiktok downloader, download tiktok videos, tiktok no watermark, save tiktok, tiktok video saver, tiktok download without watermark">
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
        "name": "TikTok Video Downloader",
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
                <li><a href="/pages/youtube.php">YouTube</a></li>
                <li><a href="/pages/tiktok.php" class="active">TikTok</a></li>
                <li><a href="/pages/faq.php">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" style="background: radial-gradient(ellipse at center top, rgba(0, 242, 234, 0.1) 0%, rgba(255, 0, 80, 0.1) 50%, transparent 80%);">
            <div class="container">
                <h1>Download <span style="background: linear-gradient(135deg, #00f2ea, #ff0050); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">TikTok</span> Videos</h1>
                <p>Save TikTok videos without watermark in HD quality. Perfect for sharing and keeping your favorite content.</p>
                
                <div class="download-box">
                    <form id="downloadForm">
                        <div class="input-wrapper">
                            <input type="url" id="urlInput" placeholder="Paste TikTok video link here..." required>
                            <button type="submit" class="btn-download" id="downloadBtn" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">
                                <span>Download</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="supported-platforms">
                        <span>Supports: TikTok Videos, No Watermark Download</span>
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
                <h2>TikTok Downloader Features</h2>
                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">🚫</div>
                        <h3>No Watermark</h3>
                        <p>Download TikTok videos without the annoying watermark. Get clean, shareable content.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">📱</div>
                        <h3>All Devices</h3>
                        <p>Works on iPhone, Android, PC, and Mac. No app installation needed.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">⚡</div>
                        <h3>Super Fast</h3>
                        <p>Download TikTok videos in seconds. Our servers are optimized for speed.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">🎬</div>
                        <h3>HD Quality</h3>
                        <p>Save videos in original HD quality. No compression or quality loss.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="how-to">
            <div class="container">
                <h2>How to Download TikTok Videos</h2>
                <div class="steps">
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">1</div>
                        <h3>Copy TikTok Link</h3>
                        <p>Open TikTok app, find the video, tap Share, then Copy Link.</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">2</div>
                        <h3>Paste URL Here</h3>
                        <p>Paste the TikTok video link into the input field above and click Download.</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(135deg, #00f2ea, #ff0050);">3</div>
                        <h3>Save Video</h3>
                        <p>Click the download button to save the video without watermark to your device.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="container">
                <h2>TikTok Downloader FAQ</h2>
                <div class="faq-list">
                    <article class="faq-item">
                        <div class="faq-question">Can I download TikTok without watermark?</div>
                        <div class="faq-answer">
                            <p>Yes, our TikTok downloader removes the watermark, giving you clean videos perfect for sharing.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">Does it work with private TikTok videos?</div>
                        <div class="faq-answer">
                            <p>No, our tool only works with public TikTok videos. Private videos require account access.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">What formats are supported?</div>
                        <div class="faq-answer">
                            <p>TikTok videos are downloaded in MP4 format, which is compatible with all devices and platforms.</p>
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

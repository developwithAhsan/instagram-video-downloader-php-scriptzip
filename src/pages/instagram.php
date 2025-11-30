<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "Instagram Video Downloader - Download Reels, Stories & IGTV Free";
$pageDescription = "Download Instagram videos, reels, stories, and IGTV for free. Save Instagram content in HD quality without watermark. Fast, easy, no registration required.";
$canonicalUrl = get_site_url() . "/pages/instagram.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="instagram downloader, download instagram reels, save instagram videos, instagram story download, IGTV downloader, instagram video saver">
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
        "name": "Instagram Video Downloader",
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
                <li><a href="/pages/instagram.php" class="active">Instagram</a></li>
                <li><a href="/pages/youtube.php">YouTube</a></li>
                <li><a href="/pages/tiktok.php">TikTok</a></li>
                <li><a href="/pages/faq.php">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" style="background: radial-gradient(ellipse at center top, rgba(225, 48, 108, 0.15) 0%, transparent 50%);">
            <div class="container">
                <h1>Download <span style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Instagram</span> Videos</h1>
                <p>Save Instagram reels, stories, IGTV, and posts in HD quality. No watermark, no login required.</p>
                
                <div class="download-box">
                    <form id="downloadForm">
                        <div class="input-wrapper">
                            <input type="url" id="urlInput" placeholder="Paste Instagram video/reel link here..." required>
                            <button type="submit" class="btn-download" id="downloadBtn" style="background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);">
                                <span>Download</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="supported-platforms">
                        <span>Supports: Reels, Stories, IGTV, Posts, Carousel</span>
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
                <h2>Instagram Downloader Features</h2>
                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(45deg, #f09433, #dc2743);">📹</div>
                        <h3>Download Reels</h3>
                        <p>Save Instagram Reels in original quality. Perfect for keeping your favorite short videos.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(45deg, #f09433, #dc2743);">📖</div>
                        <h3>Save Stories</h3>
                        <p>Download Instagram stories before they disappear. Save memories from your favorite accounts.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(45deg, #f09433, #dc2743);">📺</div>
                        <h3>IGTV Videos</h3>
                        <p>Download longer IGTV content for offline viewing anytime, anywhere.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon" style="background: linear-gradient(45deg, #f09433, #dc2743);">🖼️</div>
                        <h3>Photos & Carousel</h3>
                        <p>Save single photos or entire carousel posts with multiple images.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="how-to">
            <div class="container">
                <h2>How to Download Instagram Videos</h2>
                <div class="steps">
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(45deg, #f09433, #dc2743);">1</div>
                        <h3>Copy Instagram Link</h3>
                        <p>Open Instagram app or website, find the video/reel you want, tap the three dots and select "Copy Link".</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(45deg, #f09433, #dc2743);">2</div>
                        <h3>Paste URL Here</h3>
                        <p>Paste the copied Instagram link into the input field above and click Download.</p>
                    </article>
                    <article class="step">
                        <div class="step-number" style="background: linear-gradient(45deg, #f09433, #dc2743);">3</div>
                        <h3>Download Video</h3>
                        <p>Click the download button to save the video to your device in HD quality.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="container">
                <h2>Instagram Downloader FAQ</h2>
                <div class="faq-list">
                    <article class="faq-item">
                        <div class="faq-question">Can I download private Instagram videos?</div>
                        <div class="faq-answer">
                            <p>No, our tool can only download content from public Instagram accounts. Private account content requires following the account.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">Is there a limit to how many videos I can download?</div>
                        <div class="faq-answer">
                            <p>No, there's no limit. You can download as many Instagram videos, reels, and stories as you want for free.</p>
                        </div>
                    </article>
                    <article class="faq-item">
                        <div class="faq-question">Will the video have a watermark?</div>
                        <div class="faq-answer">
                            <p>We download the original video quality without adding any watermarks. The content is saved exactly as uploaded.</p>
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

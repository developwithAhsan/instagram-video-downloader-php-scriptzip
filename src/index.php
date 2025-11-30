<?php
require_once(__DIR__ . '/config.php');
$pageTitle = "Free Video Downloader - Download Instagram, YouTube & TikTok Videos";
$pageDescription = "Download videos from Instagram, YouTube, and TikTok for free. Fast, easy, and no registration required. Save reels, shorts, and videos in HD quality.";
$canonicalUrl = get_site_url();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($config['keywords']); ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="VideoSave">
    
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($canonicalUrl); ?>">
    <meta property="og:site_name" content="VideoSave">
    
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebApplication",
        "name": "VideoSave",
        "description": "<?php echo htmlspecialchars($pageDescription); ?>",
        "url": "<?php echo htmlspecialchars($canonicalUrl); ?>",
        "applicationCategory": "MultimediaApplication",
        "operatingSystem": "All",
        "offers": {
            "@type": "Offer",
            "price": "0",
            "priceCurrency": "USD"
        },
        "featureList": [
            "Download Instagram videos and reels",
            "Download YouTube videos and shorts",
            "Download TikTok videos without watermark",
            "No registration required",
            "Free to use"
        ]
    }
    </script>
</head>
<body>
    <header>
        <nav class="nav-container">
            <a href="/" class="logo">VideoSave</a>
            <button class="mobile-menu" aria-label="Menu">☰</button>
            <ul class="nav-links">
                <li><a href="/" class="active">Home</a></li>
                <li><a href="/pages/instagram.php">Instagram</a></li>
                <li><a href="/pages/youtube.php">YouTube</a></li>
                <li><a href="/pages/tiktok.php">TikTok</a></li>
                <li><a href="/pages/faq.php">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h1>Download Videos from <span>Any Platform</span></h1>
                <p>Save your favorite videos from Instagram, YouTube, and TikTok instantly. Free, fast, and no registration required.</p>
                
                <div class="download-box">
                    <div class="platform-tabs">
                        <button class="platform-tab active" data-platform="all">
                            <span>All Platforms</span>
                        </button>
                        <button class="platform-tab instagram" data-platform="instagram">
                            <span>Instagram</span>
                        </button>
                        <button class="platform-tab youtube" data-platform="youtube">
                            <span>YouTube</span>
                        </button>
                        <button class="platform-tab tiktok" data-platform="tiktok">
                            <span>TikTok</span>
                        </button>
                    </div>
                    
                    <form id="downloadForm">
                        <div class="input-wrapper">
                            <input type="url" id="urlInput" placeholder="Paste Instagram, YouTube, or TikTok link here..." required>
                            <button type="submit" class="btn-download" id="downloadBtn">
                                <span>Download</span>
                            </button>
                        </div>
                    </form>
                    
                    <div class="supported-platforms">
                        <span>Supports: Reels, Stories, IGTV, Shorts, Videos</span>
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
                <h2>Why Choose VideoSave?</h2>
                <div class="features-grid">
                    <article class="feature-card">
                        <div class="feature-icon">⚡</div>
                        <h3>Lightning Fast</h3>
                        <p>Download videos instantly with our optimized servers. No waiting, no delays.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon">🔒</div>
                        <h3>100% Secure</h3>
                        <p>Your privacy is our priority. We don't store any personal data or downloaded content.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon">📱</div>
                        <h3>All Devices</h3>
                        <p>Works perfectly on desktop, tablet, and mobile. No app installation required.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon">🎬</div>
                        <h3>HD Quality</h3>
                        <p>Download videos in the highest available quality. Keep the original resolution.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon">🆓</div>
                        <h3>Completely Free</h3>
                        <p>No hidden fees, no subscriptions. Download unlimited videos for free.</p>
                    </article>
                    <article class="feature-card">
                        <div class="feature-icon">🌐</div>
                        <h3>Multi-Platform</h3>
                        <p>Support for Instagram, YouTube, and TikTok. All your favorite platforms in one place.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="how-to">
            <div class="container">
                <h2>How to Download Videos</h2>
                <div class="steps">
                    <article class="step">
                        <div class="step-number">1</div>
                        <h3>Copy the Link</h3>
                        <p>Find the video you want to download and copy its URL from the address bar or share button.</p>
                    </article>
                    <article class="step">
                        <div class="step-number">2</div>
                        <h3>Paste the URL</h3>
                        <p>Paste the copied link into the input field above and click the Download button.</p>
                    </article>
                    <article class="step">
                        <div class="step-number">3</div>
                        <h3>Download & Enjoy</h3>
                        <p>Choose your preferred quality and download the video to your device instantly.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="faq">
            <div class="container">
                <h2>Frequently Asked Questions</h2>
                <div class="faq-list">
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Is VideoSave free to use?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes, VideoSave is completely free to use. There are no hidden fees, subscriptions, or limitations. Download as many videos as you want without paying anything.</p>
                        </div>
                    </article>
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Which platforms are supported?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">We currently support Instagram (posts, reels, stories, IGTV), YouTube (videos, shorts), and TikTok videos. We're constantly working to add more platforms.</p>
                        </div>
                    </article>
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Do I need to create an account?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">No, you don't need to create an account or sign up. Just paste the video link and download instantly. We respect your privacy.</p>
                        </div>
                    </article>
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">What video quality can I download?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">We provide the highest available quality for each video. For YouTube, you can choose from multiple quality options including 1080p, 720p, and 480p.</p>
                        </div>
                    </article>
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Is it legal to download videos?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Downloading videos for personal use is generally allowed, but you should respect copyright laws. Always get permission before using downloaded content commercially.</p>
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
            <p>&copy; <?php echo date('Y'); ?> VideoSave. All rights reserved. This tool is for personal use only.</p>
        </div>
    </footer>

    <script src="/assets/js/app.js"></script>
</body>
</html>

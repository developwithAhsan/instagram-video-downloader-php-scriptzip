<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "How to Use VideoSave - Download Videos Guide";
$pageDescription = "Learn how to download videos from Instagram, YouTube, and TikTok using VideoSave. Step-by-step guide for all platforms.";
$canonicalUrl = get_site_url() . "/pages/how-to-use.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
    <meta name="robots" content="index, follow">
    
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl); ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="/assets/css/style.css">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "How to Download Videos with VideoSave",
        "description": "Learn how to download videos from Instagram, YouTube, and TikTok",
        "step": [
            {
                "@type": "HowToStep",
                "name": "Find the video",
                "text": "Open Instagram, YouTube, or TikTok and find the video you want to download"
            },
            {
                "@type": "HowToStep",
                "name": "Copy the link",
                "text": "Copy the video URL from the address bar or share button"
            },
            {
                "@type": "HowToStep",
                "name": "Paste and download",
                "text": "Paste the URL into VideoSave and click Download"
            }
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
                <li><a href="/">Home</a></li>
                <li><a href="/pages/instagram.php">Instagram</a></li>
                <li><a href="/pages/youtube.php">YouTube</a></li>
                <li><a href="/pages/tiktok.php">TikTok</a></li>
                <li><a href="/pages/faq.php">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" style="padding: 60px 20px 40px;">
            <div class="container">
                <h1>How to <span>Use</span> VideoSave</h1>
                <p>Complete guide to downloading videos from Instagram, YouTube, and TikTok</p>
            </div>
        </section>

        <section style="padding: 40px 20px;">
            <div class="container" style="max-width: 900px;">
                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                        <span style="background: linear-gradient(45deg, #f09433, #dc2743); padding: 10px 15px; border-radius: 12px;">IG</span>
                        How to Download Instagram Videos
                    </h2>
                    
                    <div style="display: grid; gap: 25px;">
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">1</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Open Instagram</h3>
                                <p style="color: var(--text-secondary);">Open the Instagram app on your phone or visit instagram.com on your browser. Navigate to the video, reel, or IGTV you want to download.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">2</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Copy the Link</h3>
                                <p style="color: var(--text-secondary);">Tap the three dots (...) on the post and select "Copy Link". On desktop, you can copy the URL from your browser's address bar.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">3</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Paste and Download</h3>
                                <p style="color: var(--text-secondary);">Go to our <a href="/pages/instagram.php" style="color: #667eea;">Instagram Downloader</a>, paste the link, and click Download. Your video will be ready in seconds!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                        <span style="background: linear-gradient(135deg, #FF0000, #CC0000); padding: 10px 15px; border-radius: 12px;">YT</span>
                        How to Download YouTube Videos
                    </h2>
                    
                    <div style="display: grid; gap: 25px;">
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #FF0000, #CC0000); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">1</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Find the Video</h3>
                                <p style="color: var(--text-secondary);">Go to YouTube and find the video or Short you want to download. Make sure it's a public video.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #FF0000, #CC0000); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">2</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Copy the URL</h3>
                                <p style="color: var(--text-secondary);">Copy the video URL from your browser's address bar, or click Share and then Copy Link on mobile.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #FF0000, #CC0000); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">3</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Choose Quality</h3>
                                <p style="color: var(--text-secondary);">Paste the link in our <a href="/pages/youtube.php" style="color: #667eea;">YouTube Downloader</a>, click Download, and choose your preferred quality (1080p, 720p, 480p, or MP3).</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color); margin-bottom: 30px;">
                    <h2 style="margin-bottom: 30px; display: flex; align-items: center; gap: 15px;">
                        <span style="background: linear-gradient(135deg, #00f2ea, #ff0050); padding: 10px 15px; border-radius: 12px;">TT</span>
                        How to Download TikTok Videos
                    </h2>
                    
                    <div style="display: grid; gap: 25px;">
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #00f2ea, #ff0050); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">1</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Open TikTok</h3>
                                <p style="color: var(--text-secondary);">Open the TikTok app and find the video you want to download without watermark.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #00f2ea, #ff0050); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">2</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Get the Link</h3>
                                <p style="color: var(--text-secondary);">Tap the Share button (arrow icon) and select "Copy Link" to copy the video URL.</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; gap: 20px; align-items: flex-start;">
                            <div style="min-width: 40px; height: 40px; background: linear-gradient(135deg, #00f2ea, #ff0050); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700;">3</div>
                            <div>
                                <h3 style="margin-bottom: 8px;">Download Without Watermark</h3>
                                <p style="color: var(--text-secondary);">Paste the link in our <a href="/pages/tiktok.php" style="color: #667eea;">TikTok Downloader</a> and download the video without the TikTok watermark!</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background: rgba(102, 126, 234, 0.1); border-radius: 16px; padding: 40px; border: 1px solid rgba(102, 126, 234, 0.3); text-align: center;">
                    <h2 style="margin-bottom: 15px;">Ready to Start?</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 25px;">Try our video downloader now - it's fast, free, and easy!</p>
                    <a href="/" style="display: inline-block; padding: 15px 40px; background: var(--primary-gradient); color: white; text-decoration: none; border-radius: 12px; font-weight: 600; font-size: 1.1rem;">Download Videos Now</a>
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

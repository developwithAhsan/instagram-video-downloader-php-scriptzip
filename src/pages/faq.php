<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "FAQ - Frequently Asked Questions | VideoSave";
$pageDescription = "Find answers to frequently asked questions about downloading videos from Instagram, YouTube, and TikTok using VideoSave.";
$canonicalUrl = get_site_url() . "/pages/faq.php";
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
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "Is VideoSave free to use?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Yes, VideoSave is completely free. There are no hidden fees, subscriptions, or download limits."
                }
            },
            {
                "@type": "Question",
                "name": "Which platforms are supported?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "We support Instagram (posts, reels, stories, IGTV), YouTube (videos, shorts), and TikTok videos."
                }
            },
            {
                "@type": "Question",
                "name": "Do I need to install any software?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "No, VideoSave works entirely in your web browser. No downloads or installations required."
                }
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
                <li><a href="/pages/faq.php" class="active">FAQ</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" style="padding: 60px 20px 40px;">
            <div class="container">
                <h1>Frequently Asked <span>Questions</span></h1>
                <p>Find answers to common questions about using VideoSave to download videos.</p>
            </div>
        </section>

        <section class="faq" style="padding-top: 20px;">
            <div class="container">
                <div class="faq-list">
                    <h2 style="margin-bottom: 30px;">General Questions</h2>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Is VideoSave completely free?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes, VideoSave is 100% free to use. There are no hidden fees, premium subscriptions, or download limits. You can download as many videos as you want without paying anything.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Do I need to create an account?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">No, you don't need to create an account or register. Simply paste the video URL and download instantly. We respect your privacy and don't require any personal information.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Which platforms does VideoSave support?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">VideoSave currently supports three major platforms: Instagram (posts, reels, stories, IGTV), YouTube (regular videos, shorts), and TikTok. We're continuously working to add more platforms.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Is it safe to use VideoSave?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Absolutely. VideoSave is completely safe to use. We don't require any software installation, and we don't collect or store your personal data. All downloads happen directly through your browser.</p>
                        </div>
                    </article>

                    <h2 style="margin: 40px 0 30px;">Instagram Questions</h2>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Can I download Instagram Reels?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes, you can download Instagram Reels in HD quality. Just copy the Reel's URL and paste it into our downloader. The video will be saved in MP4 format.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Can I download private Instagram content?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">No, VideoSave can only download content from public Instagram accounts. Private account content is protected and requires you to follow the account.</p>
                        </div>
                    </article>

                    <h2 style="margin: 40px 0 30px;">YouTube Questions</h2>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">What video qualities are available for YouTube?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">We offer multiple quality options including 1080p (Full HD), 720p (HD), 480p (SD), and 360p. Audio-only MP3 downloads are also available for music content.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Can I download YouTube Shorts?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes, YouTube Shorts are fully supported. Copy the Shorts URL and paste it to download the video in your preferred quality.</p>
                        </div>
                    </article>

                    <h2 style="margin: 40px 0 30px;">TikTok Questions</h2>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Can I download TikTok videos without watermark?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Yes, our TikTok downloader provides options to download videos without the TikTok watermark, giving you clean videos perfect for sharing or repurposing.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Why isn't my TikTok video downloading?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Make sure the TikTok video is from a public account and that you've copied the complete URL. If the video is set to private or has download restrictions, it may not be accessible.</p>
                        </div>
                    </article>

                    <h2 style="margin: 40px 0 30px;">Legal Questions</h2>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Is it legal to download videos?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Downloading videos for personal use is generally permitted. However, you should always respect copyright laws and obtain proper permissions before using content commercially or redistributing it.</p>
                        </div>
                    </article>
                    
                    <article class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                        <div class="faq-question" itemprop="name">Can I use downloaded videos for commercial purposes?</div>
                        <div class="faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">Commercial use of downloaded content typically requires permission from the original creator. Always contact the content owner for licensing information before using videos commercially.</p>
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

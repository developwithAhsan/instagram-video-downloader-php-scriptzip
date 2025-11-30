<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "Terms of Service | VideoSave";
$pageDescription = "Read our terms of service to understand the rules and guidelines for using VideoSave video downloader.";
$canonicalUrl = get_site_url() . "/pages/terms.php";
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
                <h1>Terms of <span>Service</span></h1>
                <p>Last updated: <?php echo date('F Y'); ?></p>
            </div>
        </section>

        <section style="padding: 40px 20px 80px;">
            <div class="container" style="max-width: 800px;">
                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color);">
                    <h2 style="margin-bottom: 20px;">Acceptance of Terms</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">By accessing and using VideoSave, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our service.</p>

                    <h2 style="margin-bottom: 20px;">Description of Service</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">VideoSave provides a free online tool that allows users to download publicly available videos from various social media platforms including Instagram, YouTube, and TikTok. The service is provided "as is" without warranties of any kind.</p>

                    <h2 style="margin-bottom: 20px;">Acceptable Use</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 15px;">You agree to use VideoSave only for:</p>
                    <ul style="color: var(--text-secondary); margin-bottom: 30px; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">Downloading videos for personal, non-commercial use</li>
                        <li style="margin-bottom: 10px;">Downloading content you have the right to access</li>
                        <li style="margin-bottom: 10px;">Downloading publicly available content only</li>
                    </ul>

                    <h2 style="margin-bottom: 20px;">Prohibited Activities</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 15px;">You agree NOT to:</p>
                    <ul style="color: var(--text-secondary); margin-bottom: 30px; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">Use the service for any illegal purpose</li>
                        <li style="margin-bottom: 10px;">Download copyrighted content without proper authorization</li>
                        <li style="margin-bottom: 10px;">Attempt to access private or restricted content</li>
                        <li style="margin-bottom: 10px;">Use automated systems or bots to access the service</li>
                        <li style="margin-bottom: 10px;">Redistribute downloaded content commercially without permission</li>
                        <li style="margin-bottom: 10px;">Interfere with or disrupt the service</li>
                    </ul>

                    <h2 style="margin-bottom: 20px;">Intellectual Property</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">All content downloaded through VideoSave remains the intellectual property of the original content creators. VideoSave does not claim ownership of any downloaded content. Users are responsible for respecting copyright laws and obtaining necessary permissions for content use.</p>

                    <h2 style="margin-bottom: 20px;">Disclaimer of Warranties</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">VideoSave is provided "as is" without any warranties, express or implied. We do not guarantee that the service will be uninterrupted, error-free, or that all videos can be downloaded. We are not responsible for any issues arising from the use of downloaded content.</p>

                    <h2 style="margin-bottom: 20px;">Limitation of Liability</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">To the fullest extent permitted by law, VideoSave shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the service.</p>

                    <h2 style="margin-bottom: 20px;">Third-Party Platforms</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">VideoSave is not affiliated with Instagram, YouTube, TikTok, or any other social media platform. Your use of those platforms is subject to their respective terms of service. We encourage you to review and comply with their policies.</p>

                    <h2 style="margin-bottom: 20px;">Service Modifications</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">We reserve the right to modify, suspend, or discontinue the service at any time without notice. We may also update these terms periodically, and continued use of the service constitutes acceptance of any changes.</p>

                    <h2 style="margin-bottom: 20px;">Contact</h2>
                    <p style="color: var(--text-secondary);">For questions about these Terms of Service, please visit our <a href="/pages/contact.php" style="color: #667eea;">contact page</a>.</p>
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

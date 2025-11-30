<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "Privacy Policy | VideoSave";
$pageDescription = "Read our privacy policy to understand how VideoSave handles your data and protects your privacy.";
$canonicalUrl = get_site_url() . "/pages/privacy.php";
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
                <h1>Privacy <span>Policy</span></h1>
                <p>Last updated: <?php echo date('F Y'); ?></p>
            </div>
        </section>

        <section style="padding: 40px 20px 80px;">
            <div class="container" style="max-width: 800px;">
                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color);">
                    <h2 style="margin-bottom: 20px;">Introduction</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">VideoSave ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your information when you use our video downloading service.</p>

                    <h2 style="margin-bottom: 20px;">Information We Collect</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 15px;">We collect minimal information to provide our service:</p>
                    <ul style="color: var(--text-secondary); margin-bottom: 30px; padding-left: 20px;">
                        <li style="margin-bottom: 10px;"><strong>Video URLs:</strong> The links you submit for downloading. These are processed temporarily and not stored.</li>
                        <li style="margin-bottom: 10px;"><strong>Usage Data:</strong> Anonymous analytics data such as page views and general usage patterns.</li>
                        <li style="margin-bottom: 10px;"><strong>Technical Data:</strong> Browser type, device type, and IP address for security and service optimization.</li>
                    </ul>

                    <h2 style="margin-bottom: 20px;">What We Don't Collect</h2>
                    <ul style="color: var(--text-secondary); margin-bottom: 30px; padding-left: 20px;">
                        <li style="margin-bottom: 10px;">Personal identification information (name, email, phone)</li>
                        <li style="margin-bottom: 10px;">Account credentials for any social media platform</li>
                        <li style="margin-bottom: 10px;">Downloaded video content (videos are streamed directly to your device)</li>
                    </ul>

                    <h2 style="margin-bottom: 20px;">How We Use Information</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">The limited information we collect is used to: provide and maintain our service, improve user experience, monitor for abuse and security threats, and analyze usage patterns to enhance functionality.</p>

                    <h2 style="margin-bottom: 20px;">Cookies</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">We use essential cookies to ensure proper functionality of our website. These cookies do not track personal information and are necessary for the service to work correctly.</p>

                    <h2 style="margin-bottom: 20px;">Third-Party Services</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">Our service may interact with third-party platforms (Instagram, YouTube, TikTok) to fetch video data. We do not control these platforms' privacy practices and recommend reviewing their privacy policies.</p>

                    <h2 style="margin-bottom: 20px;">Data Security</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">We implement appropriate security measures to protect any data processed through our service. However, no internet transmission is 100% secure, and we cannot guarantee absolute security.</p>

                    <h2 style="margin-bottom: 20px;">Children's Privacy</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">Our service is not intended for children under 13. We do not knowingly collect information from children under 13 years of age.</p>

                    <h2 style="margin-bottom: 20px;">Changes to This Policy</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 30px;">We may update this Privacy Policy periodically. Any changes will be posted on this page with an updated revision date.</p>

                    <h2 style="margin-bottom: 20px;">Contact Us</h2>
                    <p style="color: var(--text-secondary);">If you have questions about this Privacy Policy, please contact us through our <a href="/pages/contact.php" style="color: #667eea;">contact page</a>.</p>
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

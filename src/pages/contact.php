<?php
require_once(__DIR__ . '/../config.php');
$pageTitle = "Contact Us | VideoSave";
$pageDescription = "Get in touch with the VideoSave team. We're here to help with any questions about our video downloading service.";
$canonicalUrl = get_site_url() . "/pages/contact.php";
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
                <h1>Contact <span>Us</span></h1>
                <p>Have questions or feedback? We'd love to hear from you.</p>
            </div>
        </section>

        <section style="padding: 40px 20px 80px;">
            <div class="container" style="max-width: 600px;">
                <div style="background: var(--card-bg); border-radius: 16px; padding: 40px; border: 1px solid var(--border-color);">
                    <h2 style="margin-bottom: 30px; text-align: center;">Get In Touch</h2>
                    
                    <div style="margin-bottom: 30px;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💬</div>
                            <div>
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">General Inquiries</h3>
                                <p style="color: var(--text-secondary);">For general questions and feedback</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">🔧</div>
                            <div>
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">Technical Support</h3>
                                <p style="color: var(--text-secondary);">Having issues with downloads? Let us know</p>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 15px; padding: 20px; background: rgba(255,255,255,0.03); border-radius: 12px;">
                            <div style="width: 50px; height: 50px; background: var(--primary-gradient); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💡</div>
                            <div>
                                <h3 style="font-size: 1.1rem; margin-bottom: 5px;">Feature Requests</h3>
                                <p style="color: var(--text-secondary);">Have ideas for new features? Share them!</p>
                            </div>
                        </div>
                    </div>

                    <div style="text-align: center; padding: 30px; background: rgba(102, 126, 234, 0.1); border-radius: 12px;">
                        <h3 style="margin-bottom: 15px;">Before Contacting Us</h3>
                        <p style="color: var(--text-secondary); margin-bottom: 20px;">Check our FAQ page - your question might already be answered!</p>
                        <a href="/pages/faq.php" style="display: inline-block; padding: 12px 30px; background: var(--primary-gradient); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">View FAQ</a>
                    </div>

                    <div style="margin-top: 30px; padding-top: 30px; border-top: 1px solid var(--border-color);">
                        <h3 style="margin-bottom: 15px; text-align: center;">Response Time</h3>
                        <p style="color: var(--text-secondary); text-align: center;">We typically respond to inquiries within 24-48 hours during business days. Thank you for your patience!</p>
                    </div>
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

# VideoSave - Video Downloader Website

## Overview
VideoSave is a professional, SEO-friendly video downloader website that supports downloading videos from Instagram, YouTube, and TikTok. Built with PHP for the backend and modern HTML/CSS/JavaScript for the frontend.

## Project Structure
```
src/
├── index.php              # Main homepage
├── config.php             # Configuration file
├── sitemap.xml            # SEO sitemap
├── robots.txt             # Search engine robots file
├── api/
│   ├── download.php       # Main download API endpoint
│   └── proxy.php          # Proxy for downloading files
├── core/
│   ├── functions.php      # Helper functions
│   ├── instagram.php      # Instagram downloader class
│   ├── youtube.php        # YouTube downloader class
│   └── tiktok.php         # TikTok downloader class
├── pages/
│   ├── instagram.php      # Instagram dedicated page
│   ├── youtube.php        # YouTube dedicated page
│   ├── tiktok.php         # TikTok dedicated page
│   ├── faq.php            # FAQ page
│   ├── how-to-use.php     # How to use guide
│   ├── privacy.php        # Privacy policy
│   ├── terms.php          # Terms of service
│   └── contact.php        # Contact page
└── assets/
    ├── css/
    │   └── style.css      # Main stylesheet
    └── js/
        └── app.js         # Main JavaScript file
```

## Features
- Multi-platform support (Instagram, YouTube, TikTok)
- Modern, responsive dark-themed design
- SEO optimized with structured data (JSON-LD)
- No registration required
- Mobile-friendly interface
- Fast video processing

## SEO Implementation
- Semantic HTML5 markup
- Open Graph and Twitter Card meta tags
- Schema.org structured data (WebApplication, FAQPage, HowTo)
- XML Sitemap
- Robots.txt
- Canonical URLs
- Keyword-optimized content

## Technical Stack
- PHP 8.3 for backend
- Vanilla JavaScript (no framework dependencies)
- CSS3 with modern features (variables, gradients, grid, flexbox)
- Google Fonts (Inter)

## Running the Project
The project runs on PHP's built-in development server on port 5000:
```bash
php -S 0.0.0.0:5000 -t src
```

## Recent Changes
- November 30, 2025: Initial project creation with full multi-platform support

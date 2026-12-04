<?php
/**
 * Tursyn Movies - Main Landing Page (Security Hardened)
 */
declare(strict_types=1);

// Security Headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

$countFile = __DIR__ . '/download-count.txt';
$downloadCount = 0;
if (is_file($countFile) && is_readable($countFile)) {
    $rawCount = trim((string) @file_get_contents($countFile));
    if ($rawCount !== '' && ctype_digit($rawCount)) {
        $downloadCount = (int) $rawCount;
    }
}
$formattedCount = $downloadCount > 0 ? number_format($downloadCount) . '+' : 'Just Launched';

$apkPath = __DIR__ . '/apk/Tursyn-debug-logo-updated.apk';
$apkSizeMB = (is_file($apkPath) && is_readable($apkPath))
    ? round((int) @filesize($apkPath) / 1048576) . ' MB'
    : '86 MB';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <!-- Google Analytics GA4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-KP2RYJ7W29"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-KP2RYJ7W29');
  </script>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#0f1622">
  <title>Tursyn Movies | Free Open-Source Streaming for Android & Android TV</title>
  <meta name="description" content="Watch Movies, TV Shows, and Anime for free on Android Phones and Android TV. 100% free, open-source, zero tracking — no subscriptions, ever.">
  <link rel="canonical" href="https://tursynmovies.in/">

  <!-- Open Graph / Social Sharing -->
  <meta property="og:type" content="website">
  <meta property="og:url" content="https://tursynmovies.in/">
  <meta property="og:title" content="Tursyn Movies | Free Open-Source Streaming for Android & Android TV">
  <meta property="og:description" content="Thousands of Movies, TV Shows & Anime. 100% free, open-source, zero tracking. Download the official APK now.">
  <meta property="og:image" content="https://tursynmovies.in/assets/og-image.png">
  <meta name="twitter:card" content="summary_large_image">

  <link rel="icon" type="image/png" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/favicon.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
  <link rel="stylesheet" href="style.css">
</head>

<body>

<a href="#hero" class="skip-link">Skip to content</a>

<!--================ PRELOADER ================-->
<div class="preloader" id="preloader">
  <div class="preloader-logo">
    <div>Tursyn<span>Movies</span></div>
    <div class="preloader-ring"></div>
  </div>
</div>

<!--================ HEADER / NAVIGATION ================-->
<header>
  <nav class="navbar">
    <div class="container nav-container">
      <a href="#hero" class="logo">Tursyn<span>Movies</span></a>

      <ul class="nav-menu" id="navMenu">
        <li><a href="#hero" class="active">Home</a></li>
        <li><a href="#features">Features</a></li>
        <li><a href="#trust">Privacy</a></li>
        <li><a href="#community">Community</a></li>
        <li><a href="#help">Help &amp; Support</a></li>
      </ul>

      <div class="nav-actions">
        <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer" class="nav-telegram-btn" aria-label="Join our Telegram">
          <i class="fa-brands fa-telegram"></i>
        </a>
        <a href="download.php" class="nav-cta-btn magnetic btn-ripple">
          <i class="fa-solid fa-download"></i> <span>Get App</span>
        </a>
        <button class="nav-toggle" id="navToggle" type="button" aria-label="Toggle menu" aria-expanded="false">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </nav>
  <div class="nav-overlay" id="navOverlay"></div>
</header>

<!--================ HERO SECTION ================-->
<section class="hero" id="hero">
  <div class="overlay"></div>
  <div class="cursor-glow" id="heroGlow"></div>

  <div class="container hero-content">
    <div class="hero-left">
      <span class="small-title hero-badge">
        <i class="fa-solid fa-bolt"></i> 100% Free &bull; Open Source &bull; No Sign-Up
      </span>

      <h1>
        Unlimited Movies,<br>
        <span class="gradient-text">TV Shows &amp; Anime</span>
      </h1>

      <p>
        Stream thousands of titles on Android &amp; Android TV — completely free,
        privacy-respecting, and open-source. No subscriptions. No accounts. No nonsense.
      </p>

      <div class="hero-buttons">
        <a href="download.php" class="download-btn magnetic btn-ripple">
          <i class="fa-solid fa-download"></i> Download APK Now
        </a>
        <a href="#tutorial" class="tutorial-btn magnetic">
          <i class="fa-solid fa-circle-play"></i> Watch Tutorial
        </a>
      </div>

      <div class="hero-stats">
        <div>
          <h2><?php echo htmlspecialchars($formattedCount, ENT_QUOTES, 'UTF-8'); ?></h2>
          <p>Downloads</p>
        </div>
        <div>
          <h2>100%</h2>
          <p>Free Forever</p>
        </div>
        <div>
          <h2>0</h2>
          <p>Data Trackers</p>
        </div>
      </div>
    </div>

    <!-- INTERACTIVE PHONE MOCKUP -->
    <div class="hero-right">
      <div class="glow-effect"></div>
      <div class="phone-showcase">
        <div class="device-frame">
          <div class="notch"></div>
          <div class="screen">
            <img src="assets/screenshots/screen1.png" id="heroPhoneScreen" alt="Tursyn Movies App Interface" loading="eager">
          </div>
        </div>

        <!-- Interactive Screen Switcher Pills for Mobile & Desktop Users -->
        <div class="screen-switcher" role="tablist" aria-label="Preview App Screens">
          <button type="button" class="screen-pill active" data-screen="assets/screenshots/screen1.png">
            <i class="fa-solid fa-house"></i> Home
          </button>
          <button type="button" class="screen-pill" data-screen="assets/screenshots/screen2.png">
            <i class="fa-solid fa-film"></i> Details
          </button>
          <button type="button" class="screen-pill" data-screen="assets/screenshots/screen3.png">
            <i class="fa-solid fa-magnifying-glass"></i> Search
          </button>
          <button type="button" class="screen-pill" data-screen="assets/screenshots/screen5.png">
            <i class="fa-solid fa-tv"></i> TV Mode
          </button>
        </div>
      </div>
    </div>
  </div>

  <a href="#download" class="scroll-indicator" aria-label="Scroll down">
    <i class="fa-solid fa-chevron-down"></i>
  </a>
</section>

<!--================ DOWNLOAD SECTION ================-->
<section id="download" class="download">
  <div class="container">
    <div class="download-box">
      <span class="official-badge"><i class="fa-solid fa-circle-check"></i> OFFICIAL &bull; OPEN-SOURCE BUILD</span>
      <h2>Download Tursyn Movies</h2>
      <p>Get the latest verified APK for Android Phones and Android TV. Free forever, no tracking, no hidden permissions.</p>

      <div class="download-info">
        <div class="info-card"><h3>Version</h3><p>v1.0.0</p></div>
        <div class="info-card"><h3>APK Size</h3><p><?php echo htmlspecialchars($apkSizeMB, ENT_QUOTES, 'UTF-8'); ?></p></div>
        <div class="info-card"><h3>Android</h3><p>8.0+</p></div>
        <div class="info-card"><h3>Status</h3><p><i class="fa-solid fa-shield-check"></i> Verified</p></div>
      </div>

      <a href="download.php" class="main-download-btn magnetic btn-ripple">
        <i class="fa-solid fa-download"></i> Download Latest APK
      </a>

      <p class="download-note"><i class="fa-solid fa-shield-halved"></i> Download strictly from <strong>tursynmovies.in</strong></p>
      <p class="download-note"><a href="download-page.php"><i class="fa-solid fa-fingerprint"></i> View SHA-256 checksum &amp; platform details</a></p>
    </div>
  </div>
</section>

<!--================ TELEGRAM COMMUNITY BANNER ================-->
<section id="community" class="telegram-cta">
  <div class="container telegram-inner">
    <div class="telegram-text">
      <span class="small-title"><span class="pulse-dot"></span> STAY CONNECTED</span>
      <h2>Join Our Telegram Community</h2>
      <p>Get instant update notifications, new releases, direct support, and access to our open-source code — all in one place.</p>
    </div>
    <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer" class="telegram-btn magnetic btn-ripple">
      <i class="fa-brands fa-telegram"></i> Join Telegram Channel
    </a>
  </div>
</section>

<!--================ SETUP TUTORIAL SECTION ================-->
<section id="tutorial" class="tutorial-section">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-video"></i> VIDEO GUIDE</span>
      <h2>Setup Tutorial</h2>
      <p>Watch this quick guide to learn how to install extensions and configure your repositories in less than 2 minutes.</p>
    </div>

    <div class="video-wrapper">
      <div class="video-container">
        <iframe
          src="https://www.youtube.com/embed/W3kDVpSOArE"
          title="Tursyn Movies Setup Tutorial"
          loading="lazy"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen>
        </iframe>
      </div>
    </div>
  </div>
</section>

<!--================ FEATURES SECTION ================-->
<section id="features" class="features">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-wand-magic-sparkles"></i> PLATFORM CAPABILITIES</span>
      <h2>Why Choose Tursyn Movies?</h2>
      <p>Everything you need in one powerful streaming application.</p>
    </div>

    <div class="feature-grid">
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-film"></i></div>
        <h3>Movies &amp; TV Shows</h3>
        <p>Watch thousands of movies and TV shows aggregated seamlessly from multiple sources.</p>
      </div>
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-tv"></i></div>
        <h3>Android TV Support</h3>
        <p>Custom-built UI optimized specifically for remote navigation on Android TV.</p>
      </div>
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-bolt"></i></div>
        <h3>Fast Streaming</h3>
        <p>Smooth performance with lightning-fast buffer-free loading speeds.</p>
      </div>
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-globe"></i></div>
        <h3>Multiple Languages</h3>
        <p>Choose your preferred audio and subtitle language whenever you want.</p>
      </div>
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <h3>Powerful Search</h3>
        <p>Find movies, TV series, and anime titles within milliseconds.</p>
      </div>
      <div class="feature-card">
        <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Completely Free</h3>
        <p>No subscription. No hidden fees. Just install, set up your repository, and enjoy.</p>
      </div>
    </div>
  </div>
</section>

<!--================ TRUST & OPEN SOURCE SECTION ================-->
<section id="trust" class="trust-section">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-lock"></i> OUR PROMISE</span>
      <h2>Built on Trust. Not Tracking.</h2>
      <p>We believe entertainment should be free, private, and transparent — not a vehicle to harvest your data.</p>
    </div>

    <div class="trust-grid">
      <div class="trust-card">
        <div class="icon"><i class="fa-solid fa-code"></i></div>
        <h3>100% Open Source</h3>
        <p>Every line of code is available on request. Nothing hidden, nothing obfuscated — message us on Telegram anytime for the full source.</p>
      </div>
      <div class="trust-card">
        <div class="icon"><i class="fa-solid fa-user-shield"></i></div>
        <h3>Zero In-App Tracking</h3>
        <p>We don't run analytics inside the app, fingerprint your device, or sell your behavior to advertisers. What you watch stays yours.</p>
      </div>
      <div class="trust-card">
        <div class="icon"><i class="fa-solid fa-lock"></i></div>
        <h3>No Unnecessary Permissions</h3>
        <p>Tursyn Movies never asks for contacts, SMS, camera, or anything beyond what's required to stream content.</p>
      </div>
      <div class="trust-card">
        <div class="icon"><i class="fa-brands fa-telegram"></i></div>
        <h3>Real Human Support</h3>
        <p>Questions, bugs, or feature requests? Message us directly on Telegram — real people, real answers, no bots.</p>
      </div>
    </div>

    <div class="trust-manifesto">
      <i class="fa-solid fa-quote-left"></i>
      <p>"We built Tursyn Movies because we were tired of apps that demand your data in exchange for entertainment. No accounts. No ads that watch you back. No subscriptions. Just movies, shows, and anime — the way streaming should have always been."</p>
      <span>— The Tursyn Movies Team</span>
    </div>
  </div>
</section>

<!--================ SCREENSHOTS GALLERY ================-->
<section class="screenshots" id="screenshots">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-mobile-screen"></i> APP PREVIEW</span>
      <h2>Experience Tursyn Movies</h2>
      <p>Swipe or tap any screen below to inspect the interface in full screen.</p>
    </div>

    <div class="gallery">
      <div class="gallery-item"><img src="assets/screenshots/screen1.png" alt="Home Screen" loading="lazy"></div>
      <div class="gallery-item"><img src="assets/screenshots/screen2.png" alt="Movie Details" loading="lazy"></div>
      <div class="gallery-item"><img src="assets/screenshots/screen3.png" alt="Search" loading="lazy"></div>
      <div class="gallery-item"><img src="assets/screenshots/screen4.png" alt="Player" loading="lazy"></div>
      <div class="gallery-item"><img src="assets/screenshots/screen5.png" alt="Android TV" loading="lazy"></div>
      <div class="gallery-item"><img src="assets/screenshots/screen6.png" alt="Settings" loading="lazy"></div>
    </div>
  </div>
</section>

<!--================ HELP & SUPPORT SECTION ================-->
<section id="help" class="help-section">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-list-check"></i> SUPPORT CENTER</span>
      <h2>Interactive Setup Checklist</h2>
      <p>Tap each step below as you complete it on your phone or TV to track your setup progress.</p>
    </div>

    <!-- Interactive Setup Progress Bar -->
    <div class="setup-progress-box">
      <div class="setup-progress-header">
        <span id="setupProgressText">Setup Progress: <strong>0 / 7</strong> steps completed</span>
        <button type="button" id="resetStepsBtn" class="reset-steps-btn">Reset</button>
      </div>
      <div class="setup-progress-track">
        <div class="setup-progress-fill" id="setupProgressFill"></div>
      </div>
    </div>

    <div class="timeline" id="interactiveTimeline">
      <div class="timeline-item" data-step="1">
        <div class="timeline-number">01</div>
        <div class="timeline-content">
          <h3>Download the APK <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Download the latest official release package directly from our verified download portal.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="2">
        <div class="timeline-number">02</div>
        <div class="timeline-content">
          <h3>Select Language <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Choose your preferred interface language upon initial application launch.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="3">
        <div class="timeline-number">03</div>
        <div class="timeline-content">
          <h3>Choose Layout <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Select Phone Layout for mobile devices or Leanback Mode for Android TV.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="4">
        <div class="timeline-number">04</div>
        <div class="timeline-content">
          <h3>Open Settings <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Go to Settings &rarr; Extensions inside the main application menu.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="5">
        <div class="timeline-number">05</div>
        <div class="timeline-content">
          <h3>Select CSX Type <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Choose <b>CSX</b> as your active repository engine.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="6">
        <div class="timeline-number">06</div>
        <div class="timeline-content">
          <h3>Add Repository Link <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Paste the repository URL into both input fields and save your settings.</p>
        </div>
      </div>
      <div class="timeline-item" data-step="7">
        <div class="timeline-number">🎉</div>
        <div class="timeline-content">
          <h3>Install &amp; Stream <span class="step-check"><i class="fa-solid fa-check"></i> Done</span></h3>
          <p>Install your extensions and start streaming your favorite movies and shows.</p>
        </div>
      </div>
    </div>

    <div class="faq-container">
      <div class="section-title faq-heading">
        <h3>Frequently Asked Questions</h3>
      </div>

      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">Is Tursyn Movies completely free? <span>+</span></button>
        <div class="faq-answer"><p>Yes. Tursyn Movies is 100% free with no hidden charges, trial periods, or mandatory subscriptions.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">Does it support Android TV? <span>+</span></button>
        <div class="faq-answer"><p>Yes. It has a dedicated Android TV Leanback interface that works smoothly with TV remote controls.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">How do I configure repositories? <span>+</span></button>
        <div class="faq-answer"><p>Open Settings &rarr; Extensions, select CSX as the repository type, enter your repository link, and install the modules.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">Is it safe to install on my device? <span>+</span></button>
        <div class="faq-answer"><p>Yes. Always download the APK directly from tursynmovies.in and verify the SHA-256 checksum to ensure you have the untouched release.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">Is the app really open source? <span>+</span></button>
        <div class="faq-answer"><p>Yes. The full source code is available on request — just message us on <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer">Telegram</a>.</p></div>
      </div>
      <div class="faq-item">
        <button class="faq-question" type="button" aria-expanded="false">How do I update the app? <span>+</span></button>
        <div class="faq-answer"><p>Visit tursynmovies.in or join our Telegram channel — we announce every new release there first.</p></div>
      </div>
    </div>
  </div>
</section>

<!--================ FOUNDER & LEADERSHIP SECTION ================-->
<section id="leadership" class="leadership">
  <div class="container">
    <div class="section-title">
      <span class="small-title"><i class="fa-solid fa-crown"></i> EXECUTIVE BOARD</span>
      <h2>Founder &amp; Leadership</h2>
      <p>Meet the team driving platform operations, technical excellence, and user expansion.</p>
    </div>

    <div class="founder-showcase">
      <div class="founder-card">
        <div class="role-badge">👑 Founder &amp; Director</div>
        <h3>Vikram Kumawat</h3>
        <p class="institution">Vision &amp; Strategic Direction</p>
      </div>
    </div>

    <div class="leadership-grid">
      <div class="leadership-card">
        <div class="role-badge">⚡ Chief Executive Officer</div>
        <h3>Amit Kumar</h3>
        <p class="institution">Central University of Jharkhand (CUJ)</p>
      </div>
      <div class="leadership-card">
        <div class="role-badge">🚀 Marketing Team Leader</div>
        <h3>Rahul Raj</h3>
        <p class="institution">Central University of Jharkhand (CUJ)</p>
      </div>
    </div>
  </div>
</section>

<!--================ FOOTER ================-->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="logo">Tursyn<span>Movies</span></div>
        <p>Stream Movies, TV Shows &amp; Anime on Android and Android TV — free, open-source, and private.</p>
      </div>

      <div class="footer-links">
        <h4>Navigation</h4>
        <ul>
          <li><a href="#hero">Home</a></li>
          <li><a href="#tutorial">Video Tutorial</a></li>
          <li><a href="#features">Features</a></li>
          <li><a href="#leadership">Leadership</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h4>Help &amp; Resources</h4>
        <ul>
          <li><a href="#download">Download APK</a></li>
          <li><a href="#help">Setup Guide</a></li>
          <li><a href="#help">FAQs</a></li>
          <li><a href="download-page.php">Checksum Verification</a></li>
        </ul>
      </div>

      <div class="footer-links">
        <h4>Community</h4>
        <ul>
          <li><a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-telegram"></i> Telegram Channel</a></li>
          <li><a href="#trust"><i class="fa-solid fa-shield-halved"></i> Privacy &amp; Open Source</a></li>
          <li><a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer"><i class="fa-solid fa-code"></i> Request Source Code</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> Tursyn Movies. All Rights Reserved.</p>
      <p>Free Forever. Open Source. No Tracking.</p>
    </div>
  </div>
</footer>

<!--================ MOBILE THUMB NAVIGATION DOCK ================-->
<nav class="mobile-bottom-dock" aria-label="Quick Mobile Actions">
  <a href="download.php" class="dock-item dock-primary">
    <i class="fa-solid fa-download"></i>
    <span>Get APK</span>
  </a>
  <a href="#tutorial" class="dock-item">
    <i class="fa-solid fa-circle-play"></i>
    <span>Tutorial</span>
  </a>
  <a href="#help" class="dock-item">
    <i class="fa-solid fa-list-check"></i>
    <span>Setup</span>
  </a>
  <a href="download-page.php" class="dock-item">
    <i class="fa-solid fa-fingerprint"></i>
    <span>Verify</span>
  </a>
  <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer" class="dock-item">
    <i class="fa-brands fa-telegram"></i>
    <span>Telegram</span>
  </a>
</nav>

<script src="script.js"></script>
</body>
</html>
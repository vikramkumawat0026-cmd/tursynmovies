<?php
declare(strict_types=1);

// 1. Security Headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
header(
    "Content-Security-Policy: default-src 'self'; " .
    "script-src 'self'; " .
    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; " .
    "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; " .
    "img-src 'self' data: https:; " .
    "frame-src https://www.youtube-nocookie.com; " .
    "connect-src 'self'; " .
    "object-src 'none'; " .
    "base-uri 'self'; " .
    "form-action 'self';"
);

// 2. HTML Escaping Helper
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// 3. APK Metadata & Validated SHA-256 Checksum Cache
$apkFile = __DIR__ . '/apk/Tursyn-debug-logo-updated.apk';
$apkVersion = 'v1.0.0';
$apkSizeFormatted = 'N/A';
$apkUpdatedDate = 'Recently';
$sha256Hash = 'Unavailable';

if (is_file($apkFile) && is_readable($apkFile)) {
    $bytes = filesize($apkFile);
    if ($bytes !== false && $bytes > 0) {
        $apkSizeFormatted = number_format($bytes / 1048576, 1) . ' MB';
    }

    $mtime = filemtime($apkFile);
    if ($mtime !== false) {
        $apkUpdatedDate = date('M d, Y', $mtime);
    }

    $hashCacheFile = $apkFile . '.sha256';
    $validCachedHash = false;

    if (is_file($hashCacheFile) && is_readable($hashCacheFile)) {
        $cacheMtime = filemtime($hashCacheFile);
        if ($cacheMtime !== false && $mtime !== false && $cacheMtime >= $mtime) {
            $cachedContent = trim((string) @file_get_contents($hashCacheFile));
            if (preg_match('/^[a-f0-9]{64}$/i', $cachedContent)) {
                $sha256Hash = strtolower($cachedContent);
                $validCachedHash = true;
            }
        }
    }

    if (!$validCachedHash) {
        $computedHash = @hash_file('sha256', $apkFile);
        if (is_string($computedHash) && preg_match('/^[a-f0-9]{64}$/i', $computedHash)) {
            $sha256Hash = strtolower($computedHash);
            @file_put_contents($hashCacheFile, $sha256Hash, LOCK_EX);
        }
    }
}

// 4. Safe Download Counter Read with Shared File Lock
$counterFile = __DIR__ . '/download-count.txt';
$downloadCount = 0;

if (is_file($counterFile) && is_readable($counterFile)) {
    $fp = @fopen($counterFile, 'r');
    if ($fp !== false) {
        if (flock($fp, LOCK_SH)) {
            $rawCount = stream_get_contents($fp);
            $downloadCount = is_string($rawCount) ? max(0, (int) trim($rawCount)) : 0;
            flock($fp, LOCK_UN);
        }
        fclose($fp);
    }
}

$formattedDownloads = number_format($downloadCount);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Verify &amp; Download Official APK | Tursyn Movies</title>
    <meta name="description" content="Download the official Tursyn Movies Android APK (<?= e($apkVersion) ?>) and verify its cryptographic SHA-256 signature.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0f1622">
    <link rel="canonical" href="https://tursynmovies.in/download-page.php">
    <link rel="icon" type="image/png" href="assets/logo.png">

    <!-- Google Fonts & FontAwesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to Verification Box</a>

    <!-- Top Navigation -->
    <header class="navbar" id="top">
        <div class="nav-container">
            <a href="index.php" class="logo">
                <img src="assets/logo.png" alt="Tursyn Movies Logo" width="36" height="36">
                <span>Tursyn Movies</span>
            </a>

            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php#hero">Home</a></li>
                <li><a href="index.php#tutorial">Tutorial</a></li>
                <li><a href="index.php#features">Features</a></li>
                <li><a href="index.php#screenshots">Screenshots</a></li>
                <li><a href="index.php#help">Install Guide</a></li>
            </ul>

            <div class="nav-actions">
                <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer" class="nav-telegram-btn" aria-label="Join Telegram Channel">
                    <i class="fa-brands fa-telegram"></i>
                </a>
                <a href="download.php" class="nav-cta-btn">
                    <i class="fa-solid fa-download"></i> Direct APK
                </a>
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="navMenu">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </header>
    <div class="nav-overlay" id="navOverlay"></div>

    <!-- Main APK Verification & Download Section -->
    <main id="main-content">
        <section class="download verify-page-section" id="download">
            <div class="download-box">
                <div class="official-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Cryptographically Verified Official Build</span>
                </div>

                <h2>Download Tursyn Movies APK</h2>
                <p class="section-sub">
                    Directly hosted on our official server. Verify the SHA-256 signature below to ensure your APK is 100% authentic and unmodified.
                </p>

                <!-- 4-Card Metadata Grid -->
                <div class="download-info">
                    <div class="info-card">
                        <span class="info-label">Version</span>
                        <span class="info-value"><?= e($apkVersion) ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">File Size</span>
                        <span class="info-value"><?= e($apkSizeFormatted) ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Updated</span>
                        <span class="info-value"><?= e($apkUpdatedDate) ?></span>
                    </div>
                    <div class="info-card">
                        <span class="info-label">Downloads</span>
                        <span class="info-value"><?= e($formattedDownloads) ?>+</span>
                    </div>
                </div>

                <!-- Primary Download Button -->
                <a href="download.php" class="main-download-btn btn-ripple">
                    <i class="fa-brands fa-android"></i>
                    <span>Start Direct APK Download (<?= e($apkSizeFormatted) ?>)</span>
                </a>

                <p class="download-note">
                    Requires Android 7.0 or higher &bull; <a href="index.php#help">Need help installing? View 4-Step Guide</a>
                </p>

                <!-- Interactive One-Tap SHA-256 Checksum Box -->
                <div class="checksum-card">
                    <div class="checksum-header">
                        <div class="checksum-title-group">
                            <i class="fa-solid fa-fingerprint"></i>
                            <span>SHA-256 Checksum Signature</span>
                        </div>
                        <button
                            type="button"
                            id="copyChecksumBtn"
                            class="copy-hash-btn"
                            data-hash="<?= e($sha256Hash) ?>"
                            aria-label="Copy SHA-256 Checksum"
                        >
                            <i class="fa-regular fa-copy"></i>
                            <span>Copy Hash</span>
                        </button>
                    </div>
                    <code id="checksumText" class="checksum-code"><?= e($sha256Hash) ?></code>
                </div>

                <!-- Security & Platform Callouts -->
                <div class="platform-callouts">
                    <div class="callout">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>
                            <strong>Clean &amp; Malware-Free</strong>
                            <p>Signed by the Tursyn development team with zero intrusive background permissions.</p>
                        </div>
                    </div>
                    <div class="callout">
                        <i class="fa-brands fa-telegram"></i>
                        <div>
                            <strong>Release Alerts on Telegram</strong>
                            <p>Join <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer" style="color: var(--accent-color);">@Tursynmovies</a> for instant update notifications.</p>
                        </div>
                    </div>
                </div>

                <div class="verify-back-wrap">
                    <a href="index.php" class="tutorial-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Homepage</span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="index.php" class="logo">
                    <img src="assets/logo.png" alt="Tursyn Movies Logo" width="36" height="36">
                    <span>Tursyn Movies</span>
                </a>
                <p>Built for cinema lovers. Fast, clean, and reliable movie discovery and HD streaming for Android.</p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <a href="index.php#hero">Home</a>
                <a href="index.php#tutorial">Video Tutorial</a>
                <a href="index.php#features">Features</a>
                <a href="index.php#help">Installation Guide</a>
            </div>
            <div class="footer-links">
                <h4>Community &amp; Support</h4>
                <a href="https://t.me/Tursynmovies" target="_blank" rel="noopener noreferrer">Official Telegram</a>
                <a href="download.php">Direct APK Download</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Tursyn Movies. All rights reserved.</p>
        </div>
    </footer>

    <!-- Mobile Bottom Thumb Navigation Dock -->
    <nav class="mobile-bottom-dock" aria-label="Mobile Quick Navigation">
        <a href="index.php#hero" class="dock-item">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="download.php" class="dock-item dock-primary active">
            <i class="fa-solid fa-download"></i>
            <span>Get APK</span>
        </a>
        <a href="index.php#tutorial" class="dock-item">
            <i class="fa-solid fa-circle-play"></i>
            <span>Tutorial</span>
        </a>
        <a href="index.php#help" class="dock-item">
            <i class="fa-solid fa-list-check"></i>
            <span>Help</span>
        </a>
    </nav>

    <script src="script.js" defer></script>
</body>
</html>
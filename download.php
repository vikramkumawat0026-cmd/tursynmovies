<?php
declare(strict_types=1);

// 1. Restrict HTTP Methods to GET and HEAD only
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($requestMethod !== 'GET' && $requestMethod !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit('Method Not Allowed.');
}

// 2. Security Headers for Binary File Delivery
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Robots-Tag: noindex, nofollow');

// 3. Locate & Verify APK File
$apkFile = __DIR__ . '/apk/Tursyn-debug-logo-updated.apk';
$downloadFilename = 'Tursyn-Movies-v1.0.0.apk';
$counterFile = __DIR__ . '/download-count.txt';

if (!is_file($apkFile) || !is_readable($apkFile)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Error 404: Official APK file not found on the server.');
}

$fileSize = filesize($apkFile);
if ($fileSize === false || $fileSize <= 0) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Error 500: Unable to determine APK file size.');
}

// 4. Strict HTTP Range Parsing (Supports Mobile Pause & Resume Safely)
$start = 0;
$end = $fileSize - 1;
$isPartial = false;

if (isset($_SERVER['HTTP_RANGE'])) {
    $rangeHeader = trim((string) $_SERVER['HTTP_RANGE']);

    if (!preg_match('/^bytes=(\d*)-(\d*)$/', $rangeHeader, $matches)) {
        http_response_code(416);
        header("Content-Range: bytes */{$fileSize}");
        exit;
    }

    $startStr = $matches[1];
    $endStr = $matches[2];

    if ($startStr === '' && $endStr === '') {
        http_response_code(416);
        header("Content-Range: bytes */{$fileSize}");
        exit;
    }

    if ($startStr === '') {
        // Suffix byte range: bytes=-500 (last N bytes)
        $suffixLength = (int) $endStr;
        if ($suffixLength <= 0) {
            http_response_code(416);
            header("Content-Range: bytes */{$fileSize}");
            exit;
        }
        $start = max(0, $fileSize - $suffixLength);
        $end = $fileSize - 1;
    } else {
        $start = (int) $startStr;
        if ($endStr !== '') {
            $end = min($fileSize - 1, (int) $endStr);
        }
    }

    if ($start < 0 || $start >= $fileSize || $start > $end) {
        http_response_code(416);
        header("Content-Range: bytes */{$fileSize}");
        exit;
    }

    $isPartial = true;
}

// 5. Count Every Download Click Immediately (+1 on Every Click)
if ($requestMethod === 'GET' && (!$isPartial || $start === 0)) {
    $fpCount = @fopen($counterFile, 'c+');
    if ($fpCount !== false) {
        if (flock($fpCount, LOCK_EX)) {
            $rawCount = stream_get_contents($fpCount);
            $currentCount = is_string($rawCount) ? (int) trim($rawCount) : 0;
            if ($currentCount < 0) {
                $currentCount = 0;
            }
            $newCount = $currentCount + 1;
            ftruncate($fpCount, 0);
            rewind($fpCount);
            fwrite($fpCount, (string) $newCount);
            fflush($fpCount);
            flock($fpCount, LOCK_UN);
        }
        fclose($fpCount);
    }
}

// 6. Prepare Response Headers for APK Stream
$contentLength = ($end - $start) + 1;
$etag = '"' . dechex($fileSize) . '-' . dechex((int) filemtime($apkFile)) . '"';

if ($isPartial) {
    http_response_code(206);
    header("Content-Range: bytes {$start}-{$end}/{$fileSize}");
} else {
    http_response_code(200);
}

header('Content-Type: application/vnd.android.package-archive');
header('Content-Disposition: attachment; filename="' . $downloadFilename . '"');
header('Accept-Ranges: bytes');
header('Content-Length: ' . $contentLength);
header('ETag: ' . $etag);
header('Cache-Control: private, no-transform, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

if ($requestMethod === 'HEAD') {
    exit;
}

// 7. Clean Output Buffers & Stream APK in 64KB Chunks
while (ob_get_level() > 0) {
    ob_end_clean();
}

@set_time_limit(0);

$fpApk = fopen($apkFile, 'rb');
if ($fpApk === false) {
    http_response_code(500);
    exit;
}

if ($start > 0) {
    fseek($fpApk, $start);
}

$chunkSize = 65536; // 64 KB
$bytesRemaining = $contentLength;

while (!feof($fpApk) && $bytesRemaining > 0 && !connection_aborted()) {
    $readSize = ($bytesRemaining > $chunkSize) ? $chunkSize : $bytesRemaining;
    $buffer = fread($fpApk, $readSize);
    if ($buffer === false) {
        break;
    }
    echo $buffer;
    flush();
    $bytesRemaining -= strlen($buffer);
}

fclose($fpApk);
exit;
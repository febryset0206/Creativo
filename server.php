<?php

$publicPath = getcwd();

$uri = rawurldecode(
    parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/'
);

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

/*
|--------------------------------------------------------------------------
| Stream public storage files with HTTP byte-range support
|--------------------------------------------------------------------------
|
| PHP's built-in development server serves existing files directly and
| ignores Range requests for those static files. Media players need
| 206 Partial Content responses to seek reliably.
|
| This router intercepts /storage/* requests, validates that the requested
| file remains inside the public storage disk, and streams the requested
| byte range. All other requests continue through Laravel's normal router.
|
*/

if (str_starts_with($uri, '/storage/')) {
    if (! in_array($method, ['GET', 'HEAD'], true)) {
        http_response_code(405);
        header('Allow: GET, HEAD');
        exit;
    }

    $storageRoot = realpath(
        $publicPath.DIRECTORY_SEPARATOR.'storage'
    );

    $relativePath = substr($uri, strlen('/storage/'));

    // Reject malformed paths before resolving the public storage file.
    if (
        $storageRoot === false
        || $relativePath === ''
        || str_contains($relativePath, "\0")
        || str_contains($relativePath, '\\')
    ) {
        http_response_code(404);
        exit;
    }

    $segments = explode('/', $relativePath);

    foreach ($segments as $segment) {
        if ($segment === '' || $segment === '.' || $segment === '..') {
            http_response_code(404);
            exit;
        }
    }

    $candidatePath = $storageRoot.DIRECTORY_SEPARATOR.str_replace(
        '/',
        DIRECTORY_SEPARATOR,
        $relativePath
    );

    $filePath = realpath($candidatePath);

    $storagePrefix = rtrim(
        $storageRoot,
        DIRECTORY_SEPARATOR
    ).DIRECTORY_SEPARATOR;

    // realpath + prefix validation prevents traversal and symlink escape.
    if (
        $filePath === false
        || ! is_file($filePath)
        || ! str_starts_with($filePath, $storagePrefix)
        || ! is_readable($filePath)
    ) {
        http_response_code(404);
        exit;
    }

    clearstatcache(true, $filePath);

    $fileSize = filesize($filePath);
    $modifiedAt = filemtime($filePath);

    if ($fileSize === false || $modifiedAt === false) {
        http_response_code(500);
        exit;
    }

    $mimeType = function_exists('mime_content_type')
        ? (@mime_content_type($filePath) ?: 'application/octet-stream')
        : 'application/octet-stream';

    $lastModified = gmdate('D, d M Y H:i:s', $modifiedAt).' GMT';
    $etag = '"'.hash('sha256', $fileSize.':'.$modifiedAt).'"';

    $start = 0;
    $end = max(0, $fileSize - 1);
    $statusCode = 200;

    $rangeHeader = $method === 'GET'
        ? trim($_SERVER['HTTP_RANGE'] ?? '')
        : '';

    $ifRange = trim($_SERVER['HTTP_IF_RANGE'] ?? '');

    // If-Range mismatch means the client must receive the complete file.
    if (
        $rangeHeader !== ''
        && $ifRange !== ''
        && $ifRange !== $etag
        && $ifRange !== $lastModified
    ) {
        $rangeHeader = '';
    }

    if ($rangeHeader !== '' && preg_match('/^bytes=(\d*)-(\d*)$/i', $rangeHeader, $matches)) {
        $first = $matches[1];
        $last = $matches[2];

        if ($fileSize === 0 || ($first === '' && $last === '')) {
            http_response_code(416);
            header('Content-Range: bytes */'.$fileSize);
            header('Accept-Ranges: bytes');
            header('Content-Length: 0');
            exit;
        }

        if ($first === '') {
            // Suffix range: bytes=-500 requests the final 500 bytes.
            $suffixLength = (int) $last;

            if ($suffixLength <= 0) {
                http_response_code(416);
                header('Content-Range: bytes */'.$fileSize);
                header('Accept-Ranges: bytes');
                header('Content-Length: 0');
                exit;
            }

            $start = max(0, $fileSize - $suffixLength);
            $end = $fileSize - 1;
        } else {
            $start = (int) $first;
            $end = $last === '' ? $fileSize - 1 : (int) $last;

            if ($start >= $fileSize || $end < $start) {
                http_response_code(416);
                header('Content-Range: bytes */'.$fileSize);
                header('Accept-Ranges: bytes');
                header('Content-Length: 0');
                exit;
            }

            $end = min($end, $fileSize - 1);
        }

        $statusCode = 206;
    }

    $contentLength = $fileSize === 0
        ? 0
        : ($end - $start + 1);

    http_response_code($statusCode);

    header('Content-Type: '.$mimeType);
    header('Content-Disposition: inline');
    header('Accept-Ranges: bytes');
    header('Content-Length: '.$contentLength);
    header('Last-Modified: '.$lastModified);
    header('ETag: '.$etag);
    header('Cache-Control: public, max-age=3600');
    header('X-Content-Type-Options: nosniff');

    if ($statusCode === 206) {
        header('Content-Range: bytes '.$start.'-'.$end.'/'.$fileSize);
    }

    if ($method === 'HEAD' || $contentLength === 0) {
        exit;
    }

    $handle = fopen($filePath, 'rb');

    if ($handle === false) {
        // Headers may already be sent; terminate without exposing a path.
        exit;
    }

    if (fseek($handle, $start) !== 0) {
        fclose($handle);
        exit;
    }

    set_time_limit(0);

    $remaining = $contentLength;
    $chunkSize = 1024 * 64;

    while ($remaining > 0 && ! feof($handle)) {
        $readLength = min($chunkSize, $remaining);
        $chunk = fread($handle, $readLength);

        if ($chunk === false || $chunk === '') {
            break;
        }

        echo $chunk;

        $remaining -= strlen($chunk);

        if (connection_aborted()) {
            break;
        }

        flush();
    }

    fclose($handle);
    exit;
}

/*
|--------------------------------------------------------------------------
| Default Laravel development-server behavior
|--------------------------------------------------------------------------
|
| Existing public files (CSS, JavaScript, images, etc.) are still served
| directly by PHP's built-in server. Non-file requests are forwarded to
| Laravel's front controller.
|
*/

if ($uri !== '/') {
    $staticPath = $publicPath.DIRECTORY_SEPARATOR.str_replace(
        ['/', '\\'],
        DIRECTORY_SEPARATOR,
        ltrim($uri, '/\\')
    );

    if (is_file($staticPath)) {
        return false;
    }
}

$formattedDateTime = date('D M j H:i:s Y');
$requestMethod = $method;
$remoteAddress = ($_SERVER['REMOTE_ADDR'] ?? 'unknown').':'.($_SERVER['REMOTE_PORT'] ?? '0');

file_put_contents(
    'php://stdout',
    "[$formattedDateTime] $remoteAddress [$requestMethod] URI: $uri\n"
);

require_once $publicPath.DIRECTORY_SEPARATOR.'index.php';

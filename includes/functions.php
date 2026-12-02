<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_http_url($value): bool {
    if (!is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    $scheme = parse_url($value, PHP_URL_SCHEME);
    return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true);
}

function is_creative_image_path($value): bool {
    if (!is_string($value) || preg_match('#^assets/img/creative/[A-Za-z0-9][A-Za-z0-9._-]*\.(?:jpe?g|png|webp|gif|svg)$#i', $value) !== 1) {
        return false;
    }

    return is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $value));
}

function is_project_image_path($value): bool {
    if (!is_string($value) || preg_match('#^assets/img/projects/[A-Za-z0-9][A-Za-z0-9._-]*\.(?:jpe?g|png|webp|gif|svg)$#i', $value) !== 1) {
        return false;
    }

    return is_file(dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $value));
}

function creative_video_details($value): ?array {
    if (!is_string($value) || trim($value) === '') {
        return null;
    }

    $value = trim($value);
    if (preg_match('#^assets/videos?/[A-Za-z0-9][A-Za-z0-9._-]*\.mp4$#i', $value) === 1) {
        $localPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $value);
        if (!is_file($localPath)) {
            return null;
        }

        return ['type' => 'local', 'src' => $value];
    }

    if (!is_http_url($value)) {
        return null;
    }

    $host = strtolower((string)parse_url($value, PHP_URL_HOST));
    $path = (string)parse_url($value, PHP_URL_PATH);
    $query = [];
    parse_str((string)parse_url($value, PHP_URL_QUERY), $query);

    $youtubeHosts = ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'];
    if ($host === 'youtu.be' || in_array($host, $youtubeHosts, true)) {
        $videoId = '';
        if ($host === 'youtu.be') {
            $videoId = trim($path, '/');
        } elseif (isset($query['v']) && is_string($query['v'])) {
            $videoId = $query['v'];
        } elseif (preg_match('#^/(?:embed|shorts|live)/([^/]+)#', $path, $matches) === 1) {
            $videoId = $matches[1];
        }

        if (preg_match('/^[A-Za-z0-9_-]{11}$/', $videoId) !== 1) {
            return null;
        }

        return [
            'type' => 'youtube',
            'src' => 'https://www.youtube-nocookie.com/embed/' . $videoId . '?autoplay=1&rel=0',
            'thumbnail' => 'https://i.ytimg.com/vi/' . $videoId . '/maxresdefault.jpg',
            'fallback' => 'https://i.ytimg.com/vi/' . $videoId . '/hqdefault.jpg',
        ];
    }

    if (in_array($host, ['drive.google.com', 'docs.google.com'], true)) {
        $fileId = '';
        if (preg_match('#^/file/d/([A-Za-z0-9_-]+)#', $path, $matches) === 1) {
            $fileId = $matches[1];
        } elseif (isset($query['id']) && is_string($query['id'])) {
            $fileId = $query['id'];
        }

        if (preg_match('/^[A-Za-z0-9_-]+$/', $fileId) !== 1) {
            return null;
        }

        return [
            'type' => 'drive',
            'src' => 'https://drive.google.com/file/d/' . $fileId . '/preview',
        ];
    }

    if ($host === 'fb.watch' || $host === 'facebook.com' || preg_match('/(^|\.)facebook\.com$/', $host) === 1) {
        return [
            'type' => 'facebook',
            'src' => 'https://www.facebook.com/plugins/video.php?href=' . rawurlencode($value) . '&show_text=false',
        ];
    }

    return null;
}

function site_url(string $path = ''): string {
    $envUrl = getenv('SITE_URL');
    $base = '';
    if (is_string($envUrl) && $envUrl !== '') {
        $candidate = rtrim(trim($envUrl), '/');
        if (is_http_url($candidate)) {
            $base = $candidate;
        }
    } elseif (!empty($_SERVER['HTTP_HOST'])) {
        $isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
            || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https');
        $scheme = $isHttps ? 'https' : 'http';
        $scriptDir = str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/')));
        $scriptDir = rtrim($scriptDir, '/');
        $base = $scheme . '://' . $_SERVER['HTTP_HOST'] . $scriptDir;
    }

    $trimmedPath = ltrim($path, '/');
    if ($base === '') {
        return $trimmedPath;
    }

    return $trimmedPath === '' ? $base . '/' : $base . '/' . $trimmedPath;
}

<?php
// Local preview only: does for "php -S" what .htaccess does on Apache.
// php -S 127.0.0.1:8080 -t . router.php
if (PHP_SAPI !== 'cli-server') {
    http_response_code(404);
    exit;
}

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$go = static function (string $to): void {
    $query = $_SERVER['QUERY_STRING'] ?? '';
    header('Location: ' . $to . ($query !== '' ? '?' . $query : ''), true, 301);
};

if (preg_match('~^/(includes(/|$)|\.|router\.php$)~', $path)) {
    http_response_code(404);
    echo '404 Not Found';
    return true;
}
if (preg_match('~^/index(\.php|\.html)?$~', $path)) {
    $go('/');
    return true;
}
if (preg_match('~^/cupellation-furnace/?$~', $path)) {
    $go('/cupellation-furnace-brf12');
    return true;
}

$slug = $path === '/' ? 'index' : null;
if ($slug === null && preg_match('~^/([\w-]+)(\.php|\.html|/)?$~', $path, $m) && is_file(__DIR__ . "/$m[1].php")) {
    if (!empty($m[2])) {
        $go('/' . $m[1]);
        return true;
    }
    $slug = $m[1];
}
if ($slug !== null) {
    $_SERVER['SCRIPT_NAME'] = "/$slug.php";
    require __DIR__ . "/$slug.php";
    return true;
}
if (is_file(__DIR__ . $path)) {
    return false; // CSS, JS, images, PDFs
}
http_response_code(404);
echo '404 Not Found';

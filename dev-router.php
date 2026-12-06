<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = __DIR__ . '/public';

if (str_contains($uri, '..') || preg_match('#(^|/)\.#', $uri)) {
    http_response_code(403);
    exit('forbidden');
}

if ($uri !== '/' && file_exists($root . $uri) && !is_dir($root . $uri)) {
    return false;
}

if ($uri === '/' || $uri === '/index.php') {
    include $root . '/index.php';
    exit;
}

foreach (['links', 'guestbook', 'admin'] as $page) {
    if ($uri === '/' . $page . '.php') {
        include $root . '/' . $page . '.php';
        exit;
    }
    if (preg_match('#^/' . $page . '/?$#', $uri)) {
        header('Location: /' . $page . '.php', true, 301);
        exit;
    }
}

if (preg_match('#^/blog/([^/]+)\.php$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include $root . '/post.php';
    exit;
}

if (preg_match('#^/blog/([^/]+)/?$#', $uri, $m)) {
    header('Location: /blog/' . $m[1] . '.php', true, 301);
    exit;
}

if (str_starts_with($uri, '/post.php') && isset($_GET['slug'])) {
    header('Location: /blog/' . $_GET['slug'] . '.php', true, 301);
    exit;
}

http_response_code(404);
include $root . '/404.php';

<?php
require_once __DIR__ . '/../inc/data.php';
require_once __DIR__ . '/../inc/markdown.php';

function x($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
$host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
if (preg_match('/^[A-Za-z0-9.-]+(:\d+)?$/', $host) !== 1) {
    $host = 'localhost';
}
$base = $scheme . '://' . $host;
$posts = post_list();

$urls = [
    ['/', $posts[0]['meta']['publishedAt'] ?? null, 'daily', '1.0'],
    ['/links.php', null, 'monthly', '0.5'],
    ['/guestbook.php', null, 'daily', '0.5'],
];
foreach ($posts as $p) {
    $urls[] = ['/blog/' . $p['slug'] . '.php', $p['meta']['publishedAt'] ?? null, 'monthly', '0.8'];
}

header('Content-Type: text/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <?php foreach ($urls as $u): ?>
  <url>
    <loc><?php echo x($base . $u[0]); ?></loc>
    <?php if ($u[1]): ?><lastmod><?php echo x($u[1]); ?></lastmod><?php endif; ?>
    <changefreq><?php echo x($u[2]); ?></changefreq>
    <priority><?php echo x($u[3]); ?></priority>
  </url>
  <?php endforeach; ?>
</urlset>

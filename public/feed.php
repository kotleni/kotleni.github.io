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

header('Content-Type: text/xml; charset=UTF-8');
header('Content-Disposition: inline');
header('Cache-Control: no-cache');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0" xmlns:content="http://purl.org/rss/1.0/modules/content/">
  <channel>
    <title>kotleni</title>
    <link><?php echo x($base . '/'); ?></link>
    <description><?php echo x($bio['description']); ?></description>
    <language>en</language>
    <?php if ($posts): ?>
    <lastBuildDate><?php $d = new DateTimeImmutable($posts[0]['meta']['publishedAt'] ?? 'now'); echo $d->format(DATE_RSS); ?></lastBuildDate>
    <?php endif; ?>
    <?php foreach ($posts as $p): ?>
    <item>
      <title><?php echo x($p['meta']['title'] ?? $p['slug']); ?></title>
      <link><?php echo x($base . '/blog/' . $p['slug'] . '.php'); ?></link>
      <guid isPermaLink="false"><?php echo x($base . '/blog/' . $p['slug'] . '.php'); ?></guid>
      <description><?php echo x($p['meta']['description'] ?? ''); ?></description>
      <?php if (!empty($p['meta']['publishedAt'])): ?>
      <pubDate><?php echo (new DateTimeImmutable($p['meta']['publishedAt']))->format(DATE_RSS); ?></pubDate>
      <?php endif; ?>
      <content:encoded><![CDATA[<?php echo str_replace(']]>', ']]]]><![CDATA[>', $p['html']); ?>]]></content:encoded>
    </item>
    <?php endforeach; ?>
  </channel>
</rss>

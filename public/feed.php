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

ob_start();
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
<?php
$xml = ob_get_clean();

// Browsers (Accept: text/html) get a readable page instead of a download;
// feed readers and tools (no text/html Accept, or ?raw=1) get the raw XML.
header('Cache-Control: no-cache');
$accept = (string) ($_SERVER['HTTP_ACCEPT'] ?? '');
$wants_xml = isset($_GET['raw']) || !str_contains($accept, 'text/html');

if ($wants_xml) {
    header('Content-Type: text/xml; charset=UTF-8');
    header('Content-Disposition: inline');
    echo $xml;
    exit;
}

require_once __DIR__ . '/../inc/layout.php';
site_top('rss — kotleni', 'RSS feed of kotleni');
?>
  <h2>rss</h2>
  <p>subscribe with this feed url:<br />
  <code><?php echo e($base . '/feed.php'); ?></code></p>
  <p><a href="/feed.php?raw=1">raw xml</a></p>
  <ul class="posts">
    <?php foreach ($posts as $p): ?>
    <li>
      <a href="/blog/<?php echo e($p['slug']); ?>.php"><?php echo e($p['meta']['title'] ?? $p['slug']); ?></a>
      <br />
      <span class="dim"><?php echo e(short_date($p['meta']['publishedAt'] ?? '')); ?> — <?php echo e($p['meta']['description'] ?? ''); ?></span>
    </li>
    <?php endforeach; ?>
  </ul>
<?php
site_bottom(false);

<?php
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/counter.php';
require_once __DIR__ . '/badges.php';
require_once __DIR__ . '/smiles.php';

function site_top($title, $desc) {
    ?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="<?php echo e($desc); ?>" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <link rel="stylesheet" href="/css/style.css" />
    <link rel="alternate" type="application/rss+xml" title="kotleni rss" href="/feed.php" />
    <title><?php echo e($title); ?></title>
  </head>
  <body>
    <div class="wrap">
      <header>
        <h1>kotleni</h1>
      </header>
      <nav>
        <a href="/">about</a>
        <a href="/links.php">links</a>
        <a href="/guestbook.php">guestbook</a>
      </nav>
      <main>
    <?php
}

function site_bottom($footer = true) {
    global $badges;
    ?>
      </main>
      <?php if ($footer): ?>
      <footer>
        <p class="badges">
          <?php foreach ($badges as $b): ?>
          <?php if ($b['url']): ?><a href="<?php echo e($b['url']); ?>"><?php endif; ?><img src="<?php echo e($b['image']); ?>" alt="<?php echo e($b['label']); ?>" width="88" height="31" loading="lazy" /><?php if ($b['url']): ?></a><?php endif; ?>
          <?php endforeach; ?>
        </p>
        <p>you are visitor no. <?php echo visitor_no(); ?></p>
        <p>kotleni &middot; made with paws</p>
        <p><a href="/feed.php?raw=1">rss</a></p>
      </footer>
      <?php endif; ?>
    </div>
  </body>
</html>
    <?php
}

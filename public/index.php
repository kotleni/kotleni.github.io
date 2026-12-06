<?php
require_once __DIR__ . '/../inc/markdown.php';
require_once __DIR__ . '/../inc/layout.php';

$posts = post_list();

site_top('kotleni — about', 'Personal website of Viktor Varenik (@kotleni)');
?>
  <h2>Viktor Varenik</h2>
  <p><?php echo e($bio['description']); ?></p>
  <table class="facts">
    <tr><td>location</td><td><?php echo e($bio['location']); ?></td></tr>
    <tr><td>timezone</td><td><?php echo e(kyiv_offset()); ?></td></tr>
    <tr><td>age</td><td><?php echo age_years($bio['birthDate']); ?></td></tr>
    <tr><td>machines</td><td><?php echo e($bio['devices']); ?></td></tr>
    <tr><td>systems</td><td><?php echo e($bio['os']); ?></td></tr>
    <tr><td>languages</td><td><?php echo e(implode(', ', array_map(function ($l) { return $l['name'] . ' (' . $l['level'] . ')'; }, $languages))); ?></td></tr>
  </table>

  <h2>blog</h2>
  <ul class="posts">
    <?php foreach ($posts as $p): ?>
    <li>
      <a href="/blog/<?php echo e($p['slug']); ?>.php"><?php echo e($p['meta']['title']); ?></a>
      <br />
      <span class="dim"><?php echo e(short_date($p['meta']['publishedAt'])); ?> — <?php echo e($p['meta']['description']); ?></span>
    </li>
    <?php endforeach; ?>
  </ul>

  <?php if (false): ?>
  <h2>work</h2>
  <?php foreach ($jobs as $j): ?>
  <p>
    <b><?php echo e($j['title']); ?></b> at <?php if ($j['url']): ?><a href="<?php echo e($j['url']); ?>"><?php echo e($j['company']); ?></a><?php else: ?><?php echo e($j['company']); ?><?php endif; ?>, <?php echo e($j['dates']); ?>
    <br />
    <?php echo e($j['text']); ?>
  </p>
  <?php endforeach; ?>
  <?php endif; ?>
<?php
site_bottom();

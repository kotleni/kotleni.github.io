<?php
require_once __DIR__ . '/../inc/layout.php';

$groups = [];
foreach ($links as $l) {
    $groups[$l['group'] ?? ''][] = $l;
}

site_top('kotleni — links', 'Links of Viktor Varenik (@kotleni)');
?>
  <h2>links</h2>
  <p><?php echo e($links_intro); ?></p>
  <?php foreach ($groups as $title => $items): ?>
  <?php if ($title !== ''): ?><h3><?php echo e($title); ?></h3><?php endif; ?>
  <table class="facts">
    <?php foreach ($items as $l): ?>
    <tr><td><?php echo e($l['name']); ?></td><td><a href="<?php echo e($l['url']); ?>"><?php echo e($l['display']); ?></a></td></tr>
    <?php endforeach; ?>
  </table>
  <?php endforeach; ?>
<?php
site_bottom(false);

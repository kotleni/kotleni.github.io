<?php
require_once __DIR__ . '/../inc/layout.php';

site_top('kotleni — links', 'Links of Viktor Varenik (@kotleni)');
?>
  <h2>links</h2>
  <p><?php echo e($links_intro); ?></p>
  <table class="facts">
    <?php foreach ($links as $l): ?>
    <tr><td><?php echo e($l['name']); ?></td><td><a href="<?php echo e($l['url']); ?>"><?php echo e($l['display']); ?></a></td></tr>
    <?php endforeach; ?>
  </table>
<?php
site_bottom(false);

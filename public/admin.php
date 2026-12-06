<?php
require_once __DIR__ . '/../inc/auth.php';
require_once __DIR__ . '/../inc/layout.php';
require_once __DIR__ . '/../inc/markdown.php';
require_once __DIR__ . '/../inc/comments.php';

$csrf = csrf_token();
$env = env_load();
$configured = isset($env['ADMIN_PASSWORD']) && $env['ADMIN_PASSWORD'] !== '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'login' && $configured && hash_equals($env['ADMIN_PASSWORD'], (string) ($_POST['password'] ?? ''))) {
        jwt_cookie_set(jwt_issue());
    }
    if ($action === 'logout') {
        jwt_cookie_clear();
    }
    if (jwt_valid() && $action === 'comment_delete') {
        comment_delete($_POST['id'] ?? 0);
    }
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

if (!jwt_valid()) {
    site_top('admin login — kotleni', 'Admin login');
    ?>
  <h2>admin login</h2>
    <?php if (!$configured): ?>
  <p>Admin password is not set. Put ADMIN_PASSWORD in .env first.</p>
    <?php else: ?>
  <form method="post" action="/admin.php">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>" />
    <input type="hidden" name="action" value="login" />
    <p>password: <input type="password" name="password" /></p>
    <p><input type="submit" value="login" /></p>
  </form>
    <?php endif; ?>
    <?php
    site_bottom(false);
    exit;
}

$comments = comment_all();

site_top('admin — kotleni', 'Admin panel');
?>
  <h2>comments (<?php echo count($comments); ?>)</h2>
  <?php foreach ($comments as $c): ?>
  <p>
    <b><?php echo e($c['name']); ?></b> on <?php echo e($c['slug']); ?>, <?php echo e(date('m/d/y H:i', $c['created_at'])); ?><br />
    <?php echo nl2br(smiley_replace(e($c['text']))); ?><br />
    <form method="post" action="/admin.php" style="display:inline">
      <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>" />
      <input type="hidden" name="action" value="comment_delete" />
      <input type="hidden" name="id" value="<?php echo (int) $c['id']; ?>" />
      <input type="submit" value="delete" />
    </form>
  </p>
  <?php endforeach; ?>

  <h2>session</h2>
  <form method="post" action="/admin.php">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>" />
    <input type="hidden" name="action" value="logout" />
    <input type="submit" value="logout" />
  </form>
<?php
site_bottom(false);

<?php
require_once __DIR__ . '/../inc/markdown.php';
require_once __DIR__ . '/../inc/layout.php';
require_once __DIR__ . '/../inc/comments.php';
require_once __DIR__ . '/../inc/auth.php';

$slug = $_GET['slug'] ?? '';
$post = post_read($slug);

if (!$post) {
    http_response_code(404);
    site_top('not found — kotleni', 'Page not found');
    ?>
  <h2>not found</h2>
  <p>This page does not exist.</p>
  <p><a href="/">back home</a></p>
    <?php
    site_bottom(false);
    exit;
}

$csrf = csrf_token();

$draft_name = old_name();
$draft_text = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $smiley = $_POST['smiley'] ?? null;
    if (is_string($smiley) && array_key_exists($smiley, smiley_map())) {
        $draft_name = clean_name($_POST['name'] ?? '');
        $draft_text = trim(((string) ($_POST['text'] ?? '')) . ' ' . $smiley);
    } else {
        $draft_name = clean_name($_POST['name'] ?? '');
        $draft_text = (string) ($_POST['text'] ?? '');
        if (comment_add($slug, $draft_name, $draft_text)) {
            remember_name($draft_name);
            header('Location: /blog/' . $slug . '.php');
            exit;
        }
    }
}

$meta = $post['meta'];
if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/post.php')) {
    header('Location: /blog/' . $slug . '.php', true, 301);
    exit;
}
$comments = comment_list($slug);

if (isset($_GET['reply_to']) && $draft_text === '') {
    foreach ($comments as $c) {
        if ((int) $c['id'] === (int) $_GET['reply_to']) {
            $draft_text = '@' . $c['name'] . ' ';
            break;
        }
    }
}

site_top($meta['title'] . ' — kotleni', $meta['description']);
?>
  <p class="dim"><?php echo e(short_date($meta['publishedAt'])); ?></p>
  <div class="prose">
    <?php echo $post['html']; ?>
  </div>

  <h2>comments (<?php echo count($comments); ?>)</h2>
  <?php foreach ($comments as $c): ?>
  <p>
    <b><?php echo e($c['name']); ?></b>
    <span class="dim"><?php echo e(date('m/d/y H:i', $c['created_at'])); ?></span>
    <a href="/blog/<?php echo e($slug); ?>.php?reply_to=<?php echo (int) $c['id']; ?>#reply">reply</a><br />
    <?php echo nl2br(smiley_replace(e($c['text']))); ?>
  </p>
  <?php endforeach; ?>

  <h2>reply</h2>
  <form id="reply" method="post" action="/blog/<?php echo e($slug); ?>.php">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>" />
    <p>name:<br /><input type="text" name="name" size="30" maxlength="64" value="<?php echo e($draft_name); ?>" required /></p>
    <p>comment:<br /><textarea name="text" rows="4" cols="50" maxlength="5000"><?php echo e($draft_text); ?></textarea></p>
    <p><?php echo smiley_row(); ?></p>
    <p><input type="submit" value="post" /></p>
  </form>

  <p><a href="/">back home</a></p>
<?php
site_bottom(false);

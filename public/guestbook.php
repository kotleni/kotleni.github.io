<?php
require_once __DIR__ . '/../inc/layout.php';
require_once __DIR__ . '/../inc/comments.php';
require_once __DIR__ . '/../inc/auth.php';

$csrf = csrf_token();

$draft_name = old_name();
$draft_text = '';
if (isset($_GET['reply_to'])) {
    $comments = comment_list('guestbook');
    foreach ($comments as $c) {
        if ((int) $c['id'] === (int) $_GET['reply_to']) {
            $draft_text = '@' . $c['name'] . ' ';
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_check()) {
    $smiley = $_POST['smiley'] ?? null;
    if (is_string($smiley) && array_key_exists($smiley, smiley_map())) {
        $draft_name = clean_name($_POST['name'] ?? '');
        $draft_text = trim(((string) ($_POST['text'] ?? '')) . ' ' . $smiley);
        if (comment_len($draft_text) > 200) {
            $draft_text = function_exists('mb_substr') ? mb_substr($draft_text, 0, 200, 'UTF-8') : substr($draft_text, 0, 200);
        }
    } else {
        $draft_name = clean_name($_POST['name'] ?? '');
        $draft_text = (string) ($_POST['text'] ?? '');
        if (comment_add('guestbook', $draft_name, $draft_text, 200, true)) {
            remember_name($draft_name);
            header('Location: /guestbook.php');
            exit;
        }
    }
}

$comments = comment_list('guestbook');

site_top('kotleni — guestbook', 'Sign the guestbook');
?>
  <h2>guestbook</h2>

  <form id="reply" method="post" action="/guestbook.php">
    <input type="hidden" name="csrf" value="<?php echo e($csrf); ?>" />
    <p>name: <input type="text" name="name" size="20" maxlength="64" value="<?php echo e($draft_name); ?>" required />
    <input type="submit" value="post" /></p>
    <p>message (one line, 200 chars max):<br /><input type="text" name="text" size="40" maxlength="200" value="<?php echo e($draft_text); ?>" /></p>
    <p><?php echo smiley_row(); ?></p>
  </form>

  <h2>comments (<?php echo count($comments); ?>)</h2>
  <?php foreach (array_reverse($comments) as $c): ?>
  <p>
    <b><?php echo e($c['name']); ?></b>
    <span class="dim"><?php echo e(date('m/d/y H:i', $c['created_at'])); ?></span>
    <a href="/guestbook.php?reply_to=<?php echo (int) $c['id']; ?>#reply">reply</a><br />
    <?php echo smiley_replace(e($c['text'])); ?>
  </p>
  <?php endforeach; ?>
<?php
site_bottom(false);

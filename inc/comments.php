<?php
require_once __DIR__ . '/data.php';

function comments_db() {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $db = new SQLite3($dir . '/site.db');
    $db->busyTimeout(5000);
    $db->exec('CREATE TABLE IF NOT EXISTS comments (id INTEGER PRIMARY KEY AUTOINCREMENT, slug TEXT NOT NULL, name TEXT NOT NULL DEFAULT "", text TEXT NOT NULL, created_at INTEGER NOT NULL)');
    $db->exec('CREATE INDEX IF NOT EXISTS idx_comments_slug ON comments (slug, id)');
    $has_parent = false;
    $info = $db->query('PRAGMA table_info(comments)');
    while ($col = $info->fetchArray(SQLITE3_ASSOC)) {
        if ($col['name'] === 'parent_id') {
            $has_parent = true;
            break;
        }
    }
    if (!$has_parent) {
        $db->exec('ALTER TABLE comments ADD COLUMN parent_id INTEGER NOT NULL DEFAULT 0');
    }
    return $db;
}

function comment_len($s) {
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : strlen($s);
}

function clean_name($name) {
    $name = trim(preg_replace('/\s+/', ' ', (string) $name));
    if (strlen($name) > 64) {
        $name = substr($name, 0, 64);
    }
    return $name;
}

function remember_name($name) {
    setcookie('comment_name', $name, ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    $_COOKIE['comment_name'] = $name;
}

function old_name() {
    if (empty($_COOKIE['comment_name']) || !is_string($_COOKIE['comment_name'])) {
        return '';
    }
    return clean_name($_COOKIE['comment_name']);
}

function comment_add($slug, $name, $text, $max = 5000, $singleLine = false) {
    $name = clean_name($name);
    $text = trim($text);
    if ($singleLine) {
        $text = trim(preg_replace('/\s+/', ' ', $text));
    }
    if ($text === '' || comment_len($text) > $max) {
        return false;
    }
    if ($name === '') {
        return false;
    }
    if (strlen($name) > 64) {
        $name = substr($name, 0, 64);
    }
    $db = comments_db();
    $st = $db->prepare('INSERT INTO comments (slug, name, text, created_at) VALUES (:slug, :name, :text, :now)');
    $st->bindValue(':slug', $slug, SQLITE3_TEXT);
    $st->bindValue(':name', $name, SQLITE3_TEXT);
    $st->bindValue(':text', $text, SQLITE3_TEXT);
    $st->bindValue(':now', time(), SQLITE3_INTEGER);
    $ok = $st->execute() !== false;
    $db->close();
    return $ok;
}

function comment_list($slug) {
    $db = comments_db();
    $st = $db->prepare('SELECT id, name, text, created_at FROM comments WHERE slug = :slug ORDER BY id ASC');
    $st->bindValue(':slug', $slug, SQLITE3_TEXT);
    $res = $st->execute();
    $out = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $out[] = $row;
    }
    $db->close();
    return $out;
}

function comment_all() {
    $db = comments_db();
    $res = $db->query('SELECT id, slug, name, text, created_at FROM comments ORDER BY id DESC');
    $out = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $out[] = $row;
    }
    $db->close();
    return $out;
}

function comment_delete($id) {
    $db = comments_db();
    $st = $db->prepare('DELETE FROM comments WHERE id = :id');
    $st->bindValue(':id', (int) $id, SQLITE3_INTEGER);
    $st->execute();
    $db->close();
}

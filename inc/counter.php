<?php

function visitor_no() {
    $dir = __DIR__ . '/../data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    $db = new SQLite3($dir . '/counter.db');
    $db->busyTimeout(5000);
    $db->exec('CREATE TABLE IF NOT EXISTS counter (id INTEGER PRIMARY KEY CHECK (id = 1), hits INTEGER NOT NULL DEFAULT 0)');
    $db->exec('INSERT OR IGNORE INTO counter (id, hits) VALUES (1, 0)');
    $db->exec('UPDATE counter SET hits = hits + 1 WHERE id = 1');
    $n = (int) $db->querySingle('SELECT hits FROM counter WHERE id = 1');
    $db->close();
    return str_pad((string) $n, 6, '0', STR_PAD_LEFT);
}

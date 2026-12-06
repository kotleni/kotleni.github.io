<?php

function md_esc($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function md_inline($t) {
    $ph = [];
    $t = preg_replace_callback('/`([^`\n]+)`/', function ($m) use (&$ph) {
        $ph[] = '<code>' . md_esc($m[1]) . '</code>';
        return "\x00" . (count($ph) - 1) . "\x00";
    }, $t);
    $t = preg_replace_callback('/<[^<>\n]+>/', function ($m) use (&$ph) {
        $ph[] = $m[0];
        return "\x00" . (count($ph) - 1) . "\x00";
    }, $t);
    $t = md_esc($t);
    $t = preg_replace('/!\[([^\]\n]*)\]\(([^)\s\n]+)\)/', '<img alt="$1" src="$2">', $t);
    $t = preg_replace_callback('/\[([^\]\n]+)\]\(([^)\s\n]+)\)/', function ($m) {
        return '<a href="' . $m[2] . '">' . $m[1] . '</a>';
    }, $t);
    $t = preg_replace('/\*\*([^*\n]+)\*\*/', '<strong>$1</strong>', $t);
    $t = preg_replace('/\*([^*\n]+)\*/', '<em>$1</em>', $t);
    foreach ($ph as $i => $html) {
        $t = str_replace("\x00" . $i . "\x00", $html, $t);
    }
    return $t;
}

function md_para($lines) {
    $out = [];
    foreach ($lines as $line) {
        if (preg_match('/ {2,}$/', $line)) {
            $out[] = rtrim($line) . '<br>';
        } else {
            $out[] = $line;
        }
    }
    return '<p>' . md_inline(implode("\n", $out)) . '</p>';
}

function md_list($lines, $tag) {
    $items = [];
    foreach ($lines as $line) {
        $text = preg_replace($tag === 'ul' ? '/^[-*]\s+/' : '/^\d+\.\s+/', '', rtrim($line));
        $items[] = '<li>' . md_inline($text) . '</li>';
    }
    return '<' . $tag . '>' . implode('', $items) . '</' . $tag . '>';
}

function md_blocks($lines) {
    $html = '';
    $n = count($lines);
    $i = 0;
    while ($i < $n) {
        $line = $lines[$i];
        if (trim($line) === '') {
            $i++;
            continue;
        }
        if (str_starts_with($line, '```')) {
            $code = [];
            $i++;
            while ($i < $n && !str_starts_with($lines[$i], '```')) {
                $code[] = $lines[$i];
                $i++;
            }
            $i++;
            $html .= '<pre><code>' . md_esc(implode("\n", $code)) . '</code></pre>';
            continue;
        }
        if (preg_match('/^(#{1,4})\s+(.*)$/', $line, $m)) {
            $level = strlen($m[1]);
            $html .= '<h' . $level . '>' . md_inline($m[2]) . '</h' . $level . '>';
            $i++;
            continue;
        }
        if (preg_match('/^(-{3,}|\*{3,})\s*$/', trim($line))) {
            $html .= '<hr>';
            $i++;
            continue;
        }
        if (str_starts_with($line, '>')) {
            $quote = [];
            while ($i < $n && str_starts_with($lines[$i], '>')) {
                $quote[] = ltrim(substr($lines[$i], 1));
                $i++;
            }
            $html .= '<blockquote>' . md_para($quote) . '</blockquote>';
            continue;
        }
        if (preg_match('/^[-*]\s+/', $line)) {
            $items = [];
            while ($i < $n && preg_match('/^[-*]\s+/', $lines[$i])) {
                $items[] = $lines[$i];
                $i++;
            }
            $html .= md_list($items, 'ul');
            continue;
        }
        if (preg_match('/^\d+\.\s+/', $line)) {
            $items = [];
            while ($i < $n && preg_match('/^\d+\.\s+/', $lines[$i])) {
                $items[] = $lines[$i];
                $i++;
            }
            $html .= md_list($items, 'ol');
            continue;
        }
        $para = [];
        while ($i < $n && trim($lines[$i]) !== '' && !preg_match('/^(#{1,4}\s|```|[-*]\s|\d+\.\s|>)/', $lines[$i])) {
            $para[] = $lines[$i];
            $i++;
        }
        $html .= md_para($para);
    }
    return $html;
}

function post_read($slug) {
    if (!preg_match('/^[a-z0-9-]+$/', $slug)) {
        return null;
    }
    $file = __DIR__ . '/../posts/' . $slug . '.md';
    if (!is_file($file)) {
        return null;
    }
    $raw = file_get_contents($file);
    $meta = [];
    $body = $raw;
    if (str_starts_with($raw, "---\n")) {
        $end = strpos($raw, "\n---", 4);
        if ($end !== false) {
            foreach (explode("\n", substr($raw, 4, $end - 4)) as $line) {
                if (preg_match('/^(\w+):\s*"?(.*?)"?\s*$/', $line, $m)) {
                    $meta[$m[1]] = $m[2];
                }
            }
            $body = substr($raw, $end + 4);
        }
    }
    return ['meta' => $meta, 'html' => md_blocks(explode("\n", $body)), 'raw' => ltrim($body, "\n")];
}

function post_list() {
    $posts = [];
    foreach (glob(__DIR__ . '/../posts/*.md') as $file) {
        $slug = basename($file, '.md');
        $post = post_read($slug);
        if ($post) {
            $post['slug'] = $slug;
            $posts[] = $post;
        }
    }
    usort($posts, function ($a, $b) {
        return strcmp($b['meta']['publishedAt'], $a['meta']['publishedAt']);
    });
    return $posts;
}

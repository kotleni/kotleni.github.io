<?php
require_once __DIR__ . '/content.php';

// Site content lives in content/site.json; content_load() falls back to
// the defaults in inc/content.php if the file is missing or invalid.
$site = content_load();
$bio = $site['profile'];
$languages = $site['languages'];
$jobs = $site['experience'];
$links = $site['links'];
$links_intro = $site['links_intro'];
$badges = $site['badges'];

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function kyiv_offset() {
    $dt = new DateTime('now', new DateTimeZone('Europe/Kyiv'));
    $p = $dt->format('P');
    return 'GMT' . $p[0] . ((int) substr($p, 1, 2));
}

function age_years($birth) {
    return (int) floor((time() - strtotime($birth)) / 31556952);
}

function short_date($iso) {
    return date('m/d/y', strtotime($iso));
}


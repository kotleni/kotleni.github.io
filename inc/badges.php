<?php
require_once __DIR__ . '/content.php';

// Badges live in content/site.json (see inc/content.php);
// inc/data.php already sets $badges, this keeps the old include working standalone.
$badges = content_load()['badges'];

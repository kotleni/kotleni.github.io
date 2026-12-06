<?php

function env_load() {
    static $env = null;
    if ($env !== null) {
        return $env;
    }
    $env = [];
    foreach (['ADMIN_PASSWORD', 'ADMIN_JWT_SECRET'] as $key) {
        $from = getenv($key);
        if ($from !== false && $from !== '') {
            $env[$key] = $from;
        }
    }
    if (!isset($env['ADMIN_PASSWORD'])) {
        $file = __DIR__ . '/../.env';
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') {
                    continue;
                }
                $pos = strpos($line, '=');
                if ($pos !== false) {
                    $env[trim(substr($line, 0, $pos))] = trim(substr($line, $pos + 1));
                }
            }
        }
    }
    return $env;
}

function jwt_secret() {
    $env = env_load();
    if (!empty($env['ADMIN_JWT_SECRET'])) {
        return $env['ADMIN_JWT_SECRET'];
    }
    return $env['ADMIN_PASSWORD'] ?? '';
}

function b64u_encode($s) {
    return rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
}

function b64u_decode($s) {
    $pad = str_repeat('=', (4 - strlen($s) % 4) % 4);
    $out = base64_decode(strtr($s, '-_', '+/') . $pad, true);
    return $out === false ? '' : $out;
}

function jwt_issue() {
    $h = b64u_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
    $p = b64u_encode(json_encode(['sub' => 'admin', 'iat' => time(), 'exp' => time() + 3600]));
    $s = b64u_encode(hash_hmac('sha256', $h . '.' . $p, jwt_secret(), true));
    return $h . '.' . $p . '.' . $s;
}

function jwt_valid() {
    if (empty($_COOKIE['admin_token']) || !is_string($_COOKIE['admin_token'])) {
        return false;
    }
    $secret = jwt_secret();
    if ($secret === '') {
        return false;
    }
    $parts = explode('.', $_COOKIE['admin_token']);
    if (count($parts) !== 3) {
        return false;
    }
    list($h, $p, $s) = $parts;
    $expect = b64u_encode(hash_hmac('sha256', $h . '.' . $p, $secret, true));
    if (!hash_equals($expect, $s)) {
        return false;
    }
    $payload = json_decode(b64u_decode($p), true);
    if (!is_array($payload) || ($payload['sub'] ?? '') !== 'admin') {
        return false;
    }
    return isset($payload['exp']) && is_int($payload['exp']) && $payload['exp'] > time();
}

function jwt_cookie_set($token) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    setcookie('admin_token', $token, [
        'expires' => time() + 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $secure,
    ]);
    $_COOKIE['admin_token'] = $token;
}

function jwt_cookie_clear() {
    setcookie('admin_token', '', ['expires' => time() - 3600, 'path' => '/']);
    unset($_COOKIE['admin_token']);
}

function csrf_token() {
    if (!empty($_COOKIE['csrf_token']) && is_string($_COOKIE['csrf_token']) && preg_match('/^[a-f0-9]{32}$/', $_COOKIE['csrf_token'])) {
        return $_COOKIE['csrf_token'];
    }
    $t = bin2hex(random_bytes(16));
    setcookie('csrf_token', $t, ['expires' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
    $_COOKIE['csrf_token'] = $t;
    return $t;
}

function csrf_check() {
    return isset($_POST['csrf'], $_COOKIE['csrf_token'])
        && is_string($_POST['csrf'])
        && is_string($_COOKIE['csrf_token'])
        && hash_equals($_COOKIE['csrf_token'], $_POST['csrf']);
}

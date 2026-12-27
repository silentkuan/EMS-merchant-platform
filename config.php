<?php
function config($key)
{
    static $file = null;
    if ($file === null) {
        $path = __DIR__ . '/config.local.php';
        $file = is_file($path) ? require $path : require __DIR__ . '/config.example.php';
    }
    $env = getenv($key);
    return $env !== false ? $env : ($file[$key] ?? '');
}

// Merchants' payment keys are stored encrypted (AES-256-GCM, new random IV each time).
function app_key()
{
    $key = config('APP_KEY');
    if (strlen($key) < 32) exit('Set APP_KEY (32 characters or more) in config.local.php (see config.example.php).');
    return hash('sha256', $key, true);
}

function encrypt($text)
{
    if ((string) $text === '') return '';
    $iv = random_bytes(12);
    $data = openssl_encrypt($text, 'aes-256-gcm', app_key(), OPENSSL_RAW_DATA, $iv, $tag);
    return base64_encode($iv . $tag . $data);
}

function decrypt($text)
{
    $raw = base64_decode((string) $text, true);
    if ($raw === false || strlen($raw) < 29) return '';
    $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', app_key(), OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    return $plain === false ? '' : $plain;
}

// Moves an uploaded picture only when it really is a JPEG, PNG, WebP or GIF; anything else is dropped.
function move_uploaded_picture($tmp, $target)
{
    $types = [IMAGETYPE_JPEG => ['jpg', 'jpeg'], IMAGETYPE_PNG => ['png'], IMAGETYPE_WEBP => ['webp'], IMAGETYPE_GIF => ['gif']];
    $info = is_uploaded_file($tmp) ? @getimagesize($tmp) : false;
    $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
    if (!$info || !isset($types[$info[2]]) || !in_array($ext, $types[$info[2]], true)) return false;
    return move_uploaded_file($tmp, dirname($target) . '/' . basename($target));
}

// Problems go to the server log, never onto the page.
ini_set('display_errors', '0');
ini_set('log_errors', '1');

// These values are used in queries and on pages all over the shop, so they are made harmless once, here.
function clean_request()
{
    global $con;
    if (isset($_GET['merchant_name']) && !(is_string($_GET['merchant_name']) && preg_match('/^[\\p{L}\\p{N}._-]{1,80}$/u', $_GET['merchant_name']))) $_GET['merchant_name'] = '';
    foreach (['USER_ID', 'USER_LOGIN', 'USER_NAME', 'MERCHANT_ID', 'PROFILE_IMAGE'] as $name) {
        if (!isset($_COOKIE[$name])) continue;
        $value = is_string($_COOKIE[$name]) ? $_COOKIE[$name] : '';
        if ($name === 'PROFILE_IMAGE') $value = basename($value);
        $_COOKIE[$name] = $con->real_escape_string(htmlspecialchars($value, ENT_QUOTES));
    }
}

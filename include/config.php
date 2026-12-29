<?php
$docRoot = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/\\'));
$appRoot = str_replace('\\', '/', dirname(__DIR__));

if ($docRoot !== '' && str_starts_with(strtolower($appRoot), strtolower($docRoot))) {
    $relative = trim(substr($appRoot, strlen($docRoot)), '/');
    $web_root = $relative === '' ? '/' : '/' . $relative . '/';
} else {
    $web_root = '/';
}

defined('web_root') ? null : define('web_root', $web_root);
defined('server_root') ? null : define('server_root', $appRoot . '/');

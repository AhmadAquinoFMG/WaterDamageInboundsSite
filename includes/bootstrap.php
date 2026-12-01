<?php
$config = require __DIR__ . '/../config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$phoneTel = $config['phone_tel'];
$phoneDisplay = $config['phone_display'];

if (!empty($config['allow_phone_override']) && isset($_GET['phone'])) {
    $candidate = preg_replace('/[^0-9+]/', '', $_GET['phone']);
    if (preg_match('/^\+?[0-9]{10,15}$/', $candidate)) {
        $phoneTel = $candidate;
        $phoneDisplay = isset($_GET['display']) ? substr(trim($_GET['display']), 0, 30) : $candidate;
    }
}

$telHref = 'tel:' . $phoneTel;

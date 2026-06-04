<?php

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rupiah($value)
{
    $value = (int) $value;

    if ($value >= 1000000000) {
        $number = $value / 1000000000;
        return 'Rp' . rtrim(rtrim(number_format($number, 1, ',', '.'), '0'), ',') . ' M';
    }

    if ($value >= 1000000) {
        $number = $value / 1000000;
        return 'Rp' . rtrim(rtrim(number_format($number, 1, ',', '.'), '0'), ',') . ' jt';
    }

    return 'Rp' . number_format($value, 0, ',', '.');
}

function csrf_token()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_check($token)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], (string) $token);
}

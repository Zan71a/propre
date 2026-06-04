<?php

define('APP_NAME', 'FIND Luxury Real Estate');
$appUrl = getenv('APP_URL');
if (!$appUrl && getenv('VERCEL_URL')) {
    $appUrl = 'https://' . getenv('VERCEL_URL');
}
define('APP_URL', $appUrl ?: 'http://localhost/web1');
define('APP_DESCRIPTION', 'Luxury real estate digital experience for premium homes, agents, and property leads.');
define('WHATSAPP_NUMBER', '6281270001122');

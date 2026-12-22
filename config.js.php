<?php
require_once __DIR__ . '/includes/db.php';
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-cache');
echo 'window.SITE_CONFIG = ' . json_encode(siteConfig(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';';

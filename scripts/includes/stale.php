<?php declare(strict_types = 1);

$part = isset($_GET['wide']) ? 'wide' : 'narrow';
include __DIR__ . '/parts/' . $part . '.php';
include __DIR__ . '/../layout/sidebar.php';
require_once __DIR__ . '/../lib/functions.php';

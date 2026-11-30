<?php declare(strict_types = 1);

require_once __DIR__ . '/../bootstrap.php';

include __DIR__ . '/pages/' . basename((string) ($_GET['page'] ?? 'home')) . '.php';
include __DIR__ . '/../layout/header.php';

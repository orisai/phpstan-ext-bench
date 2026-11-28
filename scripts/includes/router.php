<?php declare(strict_types = 1);

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
include __DIR__ . '/pages/' . $page . '.php';
require $_SERVER['DOCUMENT_ROOT'] . '/config.php';

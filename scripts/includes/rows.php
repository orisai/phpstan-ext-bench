<?php declare(strict_types = 1);

if (isset($_GET['item'])) {
	$item = (string) $_GET['item'];
}

include __DIR__ . '/../layout/row.php';
$item = 'last';
include __DIR__ . '/../layout/row.php';

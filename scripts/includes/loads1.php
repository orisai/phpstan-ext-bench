<?php declare(strict_types = 1);

$id = (int) ($_GET['id'] ?? 0);
include __DIR__ . '/../layout/load1.php';
echo htmlspecialchars($heading) . $total . $page;

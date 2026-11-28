<?php declare(strict_types = 1);

$count = 1;
include __DIR__ . '/../layout/counter0.php';
include __DIR__ . '/../layout/counter1.php';
echo $count === null ? '-' : $count;

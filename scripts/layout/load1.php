<?php declare(strict_types = 1);

/**
 * @var int $id
 * @var-out string $heading
 * @var-out int $total
 */

$heading = $id > 0 ? 'Item ' . $id : null;
if ($id > 10) {
	$total = $id;
}

$page = 1;

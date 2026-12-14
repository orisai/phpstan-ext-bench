<?php declare(strict_types = 1);

/**
 * @var int $id
 * @orisai-spaghetti-var-out string $heading
 * @orisai-spaghetti-var-out int $total
 */

$heading = $id > 0 ? 'Item ' . $id : null;
if ($id > 10) {
	$total = $id;
}

$page = 1;

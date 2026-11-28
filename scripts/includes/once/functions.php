<?php declare(strict_types = 1);

require_once __DIR__ . '/helpers.php';

function once_format(string $s): string
{
	return once_escape($s);
}

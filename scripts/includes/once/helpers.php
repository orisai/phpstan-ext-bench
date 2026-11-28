<?php declare(strict_types = 1);

require_once __DIR__ . '/functions.php';

function once_escape(string $s): string
{
	return htmlspecialchars($s);
}

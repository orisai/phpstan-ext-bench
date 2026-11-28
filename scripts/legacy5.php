<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo5;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo5 $repository */
$repository = $container->getByType(Repo5::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy5_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 5';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy5_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

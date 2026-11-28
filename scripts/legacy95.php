<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo95;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo95 $repository */
$repository = $container->getByType(Repo95::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy95_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 95';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy95_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

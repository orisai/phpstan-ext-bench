<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo2;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo2 $repository */
$repository = $container->getByType(Repo2::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy2_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 2';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy2_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

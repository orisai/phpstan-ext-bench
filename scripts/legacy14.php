<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo14;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo14 $repository */
$repository = $container->getByType(Repo14::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy14_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 14';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy14_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

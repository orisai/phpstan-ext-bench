<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo38;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo38 $repository */
$repository = $container->getByType(Repo38::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy38_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 38';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy38_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

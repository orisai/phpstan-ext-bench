<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo56;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo56 $repository */
$repository = $container->getByType(Repo56::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy56_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 56';
include __DIR__ . '/layout/header.php';

foreach ($repository->findBy0('') as $row) {
	echo '<p>' . legacy56_format($row->getName()) . '</p>';
}

include __DIR__ . '/layout/footer.php';

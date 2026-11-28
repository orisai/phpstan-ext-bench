<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo51;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo51 $repository */
$repository = $container->getByType(Repo51::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy51_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 51';
include __DIR__ . '/layout/header.php';

$form = new AppForm();
$form->addText('name', 'Name')->setRequired();
$form->addEmail('email');
(new \Gen\Forms\Helpers\Helper7())->add($form, 'l51', false);
if ($entity !== null) {
	$form->addHidden('id', (string) $id);
	$form->setDefaults(['name' => $entity->getName()]);
}

$form->addSubmit('save', 'Save');
if ($form->isSuccess()) {
	$values = $form->getValues('array');
	$repository->save((string) $values['name']);
	if (isset($form['id'])) {
		echo legacy51_format((string) $form['id']->getValue());
	}

	header('Location: ?saved=1');
	exit;
}

echo $form;

include __DIR__ . '/layout/footer.php';

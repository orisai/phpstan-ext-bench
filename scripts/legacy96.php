<?php declare(strict_types = 1);

use Gen\Forms\AppForm;
use Gen\Model\Repo96;

require_once __DIR__ . '/bootstrap.php';

/** @var Repo96 $repository */
$repository = $container->getByType(Repo96::class);
$id = (int) ($_GET['id'] ?? 0);
$entity = $repository->find($id);

function legacy96_format(string $s): string
{
	return htmlspecialchars($s);
}

$title = 'Legacy 96';
include __DIR__ . '/layout/header.php';

$form = new AppForm();
$form->addText('name', 'Name')->setRequired();
$form->addEmail('email');
\Gen\Forms\Helpers\Helper12::add($form, 'l96', true);
if ($entity !== null) {
	$form->addHidden('id', (string) $id);
	$form->setDefaults(['name' => $entity->getName()]);
}

$form->addSubmit('save', 'Save');
if ($form->isSuccess()) {
	$values = $form->getValues('array');
	$repository->save((string) $values['name']);
	if (isset($form['id'])) {
		echo legacy96_format((string) $form['id']->getValue());
	}

	header('Location: ?saved=1');
	exit;
}

echo $form;

include __DIR__ . '/layout/footer.php';

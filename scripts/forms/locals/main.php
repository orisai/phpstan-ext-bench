<?php declare(strict_types = 1);

use Gen\Forms\AppContainer;
use Gen\Forms\AppForm;
use function PHPStan\dumpType;

$form = new AppForm();
$name = $form->addText('name');
$address = $form->addContainer('address');
$address->addText('street');
$rows = $form->addDynamic('rows', function (AppContainer $row): void {
	$row->addText('item');
	$row->addSubmit('remove')->addRemoveOnClick();
}, 1);
$rows->addSubmit('add')->addCreateOnClick();
dumpType($name);
dumpType($address['street']);
dumpType($address->getComponents());
dumpType($rows['add']);
foreach ($rows->getContainers() as $row) {
	dumpType($row['item']);
}

dumpType($rows->getComponents());
dumpType($address['stret']);

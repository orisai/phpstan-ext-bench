<?php declare(strict_types = 1);

use function PHPStan\dumpType;

dumpType($form);
dumpType($form['t0x0']);
dumpType($form['c0x1']);
dumpType($form['nope']);
if ($form->isSuccess()) {
	$values = $form->getValues();
	dumpType($values);
	dumpType($values->c0x1);
}

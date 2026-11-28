<?php declare(strict_types = 1);

use function PHPStan\dumpType;

dumpType($form);
dumpType($form['email']);
dumpType($form['nope']);
dumpType($form->getValues());
dumpType($form->getValues()->email);
$form->addText('late');
dumpType($form['late']);
